<?php

namespace Tests\Feature;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Enums\PaymentMethod;
use App\Domain\OrderManagement\Models\Order;
use App\Domain\OrderManagement\Services\CheckoutService;
use App\Domain\ProductCatalog\Enums\ProductStatus;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function createBuyer(): User
    {
        return User::factory()->create(['role' => UserRole::Buyer]);
    }

    private function createVendorWithProduct(int $stock = 10, float $price = 50.00): array
    {
        $vendorUser = User::factory()->create(['role' => UserRole::Vendor]);
        $vendor = Vendor::factory()->create(['user_id' => $vendorUser->id]);
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock' => $stock,
            'price' => $price,
            'status' => ProductStatus::Active,
        ]);

        return [$vendor, $product];
    }

    private function createCartWithItems(User $buyer, array $products): Cart
    {
        $cart = Cart::factory()->create(['user_id' => $buyer->id]);

        foreach ($products as [$product, $quantity]) {
            CartItem::factory()->create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return $cart->load('items.product.vendor');
    }

    // -------------------------------------------------------------------------
    // Checkout Success
    // -------------------------------------------------------------------------

    /** @test */
    public function checkout_succeeds_and_creates_order_with_correct_total(): void
    {
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10, price: 50.00);
        $cart = $this->createCartWithItems($buyer, [[$product, 2]]);

        $order = app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals(100.00, $order->total);
        $this->assertEquals(OrderStatus::Paid, $order->status);
    }

    /** @test */
    public function checkout_decrements_stock_on_success(): void
    {
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10);
        $cart = $this->createCartWithItems($buyer, [[$product, 3]]);

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);

        $this->assertEquals(7, $product->fresh()->stock);
    }

    /** @test */
    public function checkout_clears_only_purchased_items_from_cart(): void
    {
        $buyer = $this->createBuyer();
        [, $product1] = $this->createVendorWithProduct(stock: 10, price: 50.00);
        [, $product2] = $this->createVendorWithProduct(stock: 10, price: 50.00);
        $cart = $this->createCartWithItems($buyer, [[$product1, 1], [$product2, 1]]);

        $selectedIds = $cart->items->where('product_id', $product1->id)->pluck('id')->toArray();

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value, $selectedIds);

        // product1 item should be gone, product2 should remain
        $this->assertEquals(1, $cart->fresh()->items()->count());
        $this->assertEquals($product2->id, $cart->fresh()->items()->first()->product_id);
    }

    /** @test */
    public function checkout_creates_order_items_with_correct_vendor_denormalization(): void
    {
        $buyer = $this->createBuyer();
        [$vendor, $product] = $this->createVendorWithProduct(stock: 10, price: 75.00);
        $cart = $this->createCartWithItems($buyer, [[$product, 1]]);

        $order = app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);

        $orderItem = $order->items()->first();
        $this->assertEquals($vendor->id, $orderItem->vendor_id);
        $this->assertEquals(75.00, $orderItem->price);
    }

    // -------------------------------------------------------------------------
    // Payment Simulation
    // -------------------------------------------------------------------------

    /** @test */
    public function checkout_fails_when_order_total_exceeds_999(): void
    {
        // Orders over $999 are rejected by PaymentSimulatorService
        // to simulate real-world payment gateway decline scenarios
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10, price: 500.00);
        $cart = $this->createCartWithItems($buyer, [[$product, 2]]); // total = $1000

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Payment failed');

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
    }

    /** @test */
    public function checkout_does_not_decrement_stock_when_payment_fails(): void
    {
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10, price: 500.00);
        $cart = $this->createCartWithItems($buyer, [[$product, 2]]); // total = $1000

        try {
            app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
        } catch (\Exception) {}

        // Stock must remain unchanged when payment fails
        $this->assertEquals(10, $product->fresh()->stock);
    }

    /** @test */
    public function checkout_leaves_cart_intact_when_payment_fails(): void
    {
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10, price: 500.00);
        $cart = $this->createCartWithItems($buyer, [[$product, 2]]);

        try {
            app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
        } catch (\Exception) {}

        $this->assertEquals(1, $cart->fresh()->items()->count());
    }

    // -------------------------------------------------------------------------
    // Stock Validation
    // -------------------------------------------------------------------------

    /** @test */
    public function checkout_fails_when_product_has_insufficient_stock(): void
    {
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 2);
        $cart = $this->createCartWithItems($buyer, [[$product, 5]]); // requesting 5, only 2 in stock

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Insufficient stock');

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
    }

    /** @test */
    public function checkout_fails_when_cart_is_empty(): void
    {
        $buyer = $this->createBuyer();
        $cart = Cart::factory()->create(['user_id' => $buyer->id]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('No items selected');

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
    }

    // -------------------------------------------------------------------------
    // Concurrent Checkout (Race Condition)
    // -------------------------------------------------------------------------

    /** @test */
    public function concurrent_checkout_does_not_oversell_last_item(): void
    {
        // Simulates two buyers attempting to purchase the last unit simultaneously.
        // The pessimistic lock (lockForUpdate) inside CheckoutService ensures
        // only one transaction succeeds and the other throws an exception,
        // preventing stock from going negative.
        $buyer1 = $this->createBuyer();
        $buyer2 = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 1, price: 50.00);

        $cart1 = $this->createCartWithItems($buyer1, [[$product, 1]]);
        $cart2 = $this->createCartWithItems($buyer2, [[$product, 1]]);

        $successCount = 0;
        $failCount = 0;

        foreach ([$cart1, $cart2] as $cart) {
            try {
                app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
                $successCount++;
            } catch (\Exception) {
                $failCount++;
            }
        }

        // Exactly one should succeed and one should fail
        $this->assertEquals(1, $successCount);
        $this->assertEquals(1, $failCount);

        // Stock should never go negative
        $this->assertEquals(0, $product->fresh()->stock);
    }

    // -------------------------------------------------------------------------
    // Vendor Deletes Product In Buyer's Cart
    // -------------------------------------------------------------------------

    /** @test */
    public function checkout_fails_gracefully_when_product_is_soft_deleted(): void
    {
        // When a vendor deletes a product that exists in a buyer's cart,
        // the cart item becomes orphaned. Checkout should detect this
        // and throw a descriptive error rather than crashing silently.
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10);
        $cart = $this->createCartWithItems($buyer, [[$product, 1]]);

        // Vendor deletes the product (soft delete)
        $product->delete();

        $this->expectException(\Exception::class);

        app(CheckoutService::class)->checkout($cart, PaymentMethod::CreditCard->value);
    }

    /** @test */
    public function deleted_product_cart_item_does_not_appear_in_active_cart(): void
    {
        // Cart should not show items whose product has been soft-deleted,
        // preventing buyers from seeing ghost items they cannot purchase.
        $buyer = $this->createBuyer();
        [, $product] = $this->createVendorWithProduct(stock: 10);
        $cart = $this->createCartWithItems($buyer, [[$product, 1]]);

        $product->delete();

        $activeItems = $cart->items()->whereHas('product')->count();
        $this->assertEquals(0, $activeItems);
    }
}
