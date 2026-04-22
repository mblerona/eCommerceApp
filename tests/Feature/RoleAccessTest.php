<?php

namespace Tests\Feature;

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Models\User;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Enums\ProductStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_access_cart(): void
    {
        $response = $this->get(route('cart'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function guest_cannot_access_checkout(): void
    {
        $response = $this->get(route('checkout'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function guest_cannot_access_vendor_products(): void
    {
        $response = $this->get(route('vendor.products'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function buyer_can_access_cart(): void
    {
        $buyer = User::factory()->create(['role' => UserRole::Buyer]);
        $response = $this->actingAs($buyer)->get(route('cart'));
        $response->assertOk();
    }

    /** @test */
    public function vendor_cannot_edit_another_vendors_product(): void
    {
        // Vendors should only manage their own products.
        // Attempting to edit another vendor's product must be forbidden.
        $vendorUser1 = User::factory()->create(['role' => UserRole::Vendor]);
        $vendorUser2 = User::factory()->create(['role' => UserRole::Vendor]);

        $vendor2 = Vendor::factory()->create(['user_id' => $vendorUser2->id]);
        $product = Product::factory()->create([
            'vendor_id' => $vendor2->id,
            'status' => ProductStatus::Active,
        ]);

        $response = $this->actingAs($vendorUser1)
            ->get(route('vendor.products.edit', $product));

        $response->assertForbidden();
    }
}
