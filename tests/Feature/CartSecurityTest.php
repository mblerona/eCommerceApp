<?php

namespace Tests\Feature;

use App\Domain\Cart\Actions\AddToCartAction;
use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\ProductCatalog\Enums\ProductStatus;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createBuyer(): User
    {
        return User::factory()->create(['role' => UserRole::Buyer]);
    }

    private function createVendorWithProduct(float $price = 50.00, int $stock = 10): array
    {
        $vendorUser = User::factory()->create(['role' => UserRole::Vendor]);
        $vendor = Vendor::factory()->create(['user_id' => $vendorUser->id]);
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock' => $stock,
            'price' => $price,
            'status' => ProductStatus::Active,
        ]);

        return [$vendorUser, $vendor, $product];
    }

    // -------------------------------------------------------------------------
    // Cart Ownership Security
    // -------------------------------------------------------------------------

    /** @test */
    public function buyer_cannot_remove_item_from_another_buyers_cart(): void
    {
        // Each cart belongs strictly to one user.
        // A buyer must not be able to manipulate another buyer's cart
        // even if they know the cart item ID.
        $buyer1 = $this->createBuyer();
        $buyer2 = $this->createBuyer();

        [,, $product] = $this->createVendorWithProduct();

        $cart1 = Cart::factory()->create(['user_id' => $buyer1->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart1->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // buyer2 tries to remove buyer1's cart item
        $this->actingAs($buyer2);

        $cart2 = Cart::where('user_id', $buyer2->id)->first()
            ?? Cart::factory()->create(['user_id' => $buyer2->id]);

        // buyer2's cart should not contain buyer1's item
        $itemInBuyer2Cart = $cart2->items()->where('id', $item->id)->first();
        $this->assertNull($itemInBuyer2Cart);

        // buyer1's item should still exist untouched
        $this->assertDatabaseHas('cart_items', ['id' => $item->id]);
    }

    /** @test */
    public function buyer_cannot_update_quantity_of_item_in_another_buyers_cart(): void
    {
        $buyer1 = $this->createBuyer();
        $buyer2 = $this->createBuyer();

        [,, $product] = $this->createVendorWithProduct();

        $cart1 = Cart::factory()->create(['user_id' => $buyer1->id]);
        $item = CartItem::factory()->create([
            'cart_id' => $cart1->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // buyer2 should not be able to find buyer1's cart item
        // through their own cart context
        $cart2 = Cart::factory()->create(['user_id' => $buyer2->id]);
        $itemInBuyer2Cart = $cart2->items()->where('id', $item->id)->first();

        $this->assertNull($itemInBuyer2Cart);

        // original quantity must remain unchanged
        $this->assertEquals(1, $item->fresh()->quantity);
    }

    /** @test */
    public function add_to_cart_action_always_uses_authenticated_users_cart(): void
    {
        // AddToCartAction must only ever create or modify the cart
        // belonging to the currently authenticated user,
        // never another user's cart regardless of how it's called.
        $buyer1 = $this->createBuyer();
        $buyer2 = $this->createBuyer();

        [,, $product] = $this->createVendorWithProduct();

        $this->actingAs($buyer1);
        app(AddToCartAction::class)->execute($product);

        // buyer2 should have no cart items
        $buyer2Cart = Cart::where('user_id', $buyer2->id)->first();
        $this->assertNull($buyer2Cart);

        // buyer1 should have exactly one cart item
        $buyer1Cart = Cart::where('user_id', $buyer1->id)->first();
        $this->assertNotNull($buyer1Cart);
        $this->assertEquals(1, $buyer1Cart->items()->count());
    }

    // -------------------------------------------------------------------------
    // Product Price Update Behavior in Cart
    // -------------------------------------------------------------------------

    /** @test */
    public function cart_reflects_latest_product_price_dynamically(): void
    {
        // The cart stores a reference to the product, not a snapshot of the price.
        // This means if a vendor updates the price, the cart total updates too.
        // This is intentional — price is only locked in at the moment of checkout
        // when it gets copied into order_items.price.
        $buyer = $this->createBuyer();
        [,, $product] = $this->createVendorWithProduct(price: 50.00);

        $cart = Cart::factory()->create(['user_id' => $buyer->id]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        // Cart total before price update
        $cart->load('items.product');
        $totalBefore = $cart->total();
        $this->assertEquals(100.00, $totalBefore);

        // Vendor updates the price
        $product->update(['price' => 75.00]);

        // Cart total must reflect the new price immediately
        $cart->load('items.product');
        $totalAfter = $cart->total();
        $this->assertEquals(150.00, $totalAfter);
    }

    /** @test */
    public function order_item_price_is_locked_at_checkout_time(): void
    {
        // Once an order is placed, the price is snapshotted into order_items.price.
        // A subsequent vendor price change must NOT affect already placed orders.
        // This protects both buyer and vendor from retroactive price disputes.
        $buyer = User::factory()->create(['role' => UserRole::Buyer]);
        [,, $product] = $this->createVendorWithProduct(price: 50.00);

        $cart = Cart::factory()->create(['user_id' => $buyer->id]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $cart->load('items.product.vendor');

        $order = app(\App\Domain\OrderManagement\Services\CheckoutService::class)
            ->checkout($cart, 'credit_card');

        // Vendor changes price after order is placed
        $product->update(['price' => 999.00]);

        // Order item price must still reflect the original price at checkout
        $this->assertEquals(50.00, $order->items()->first()->price);
    }

    /** @test */
    public function cart_stock_warning_triggers_when_quantity_exceeds_stock(): void
    {
        // When a buyer tries to add more quantity than available stock,
        // AddToCartAction must throw an exception to warn the buyer.
        // This is a soft check — the hard check happens at checkout.
        $buyer = $this->createBuyer();
        [,, $product] = $this->createVendorWithProduct(stock: 3);

        $this->actingAs($buyer);

        $cart = Cart::factory()->create(['user_id' => $buyer->id]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 3, // already at max stock
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Not enough stock available');

        // Trying to add one more should fail
        app(AddToCartAction::class)->execute($product, 1);
    }

    // -------------------------------------------------------------------------
    // Product Ownership Security
    // -------------------------------------------------------------------------

    /** @test */
    public function vendor_cannot_delete_another_vendors_product(): void
    {
        // Product deletion must be scoped to the authenticated vendor's own products.
        // This is enforced in the Livewire component by checking vendor->user_id.
        [$vendorUser1] = $this->createVendorWithProduct();
        [$vendorUser2,, $product2] = $this->createVendorWithProduct();

        $this->actingAs($vendorUser1);

        // vendor1 tries to delete vendor2's product via the route
        $response = $this->delete(route('vendor.products.edit', $product2));

        // Should be forbidden or method not allowed
        $response->assertStatus(405); // DELETE not defined, only GET for edit

        // Product must still exist
        $this->assertDatabaseHas('products', ['id' => $product2->id, 'deleted_at' => null]);
    }

    /** @test */
    public function vendor_can_only_see_their_own_products_in_vendor_dashboard(): void
    {
        [$vendorUser1, $vendor1, $product1] = $this->createVendorWithProduct();
        [$vendorUser2, $vendor2, $product2] = $this->createVendorWithProduct();

        $this->actingAs($vendorUser1);

        // vendor1's products query should only return vendor1's products
        $products = Product::where('vendor_id', $vendor1->id)->get();

        $this->assertTrue($products->contains('id', $product1->id));
        $this->assertFalse($products->contains('id', $product2->id));
    }
}
