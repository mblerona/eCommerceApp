<?php

namespace Database\Seeders;

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Domain\ProductCatalog\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Admin,
        ]);

        // Buyer only
        User::factory()->create([
            'name' => 'John Buyer',
            'email' => 'buyer@test.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Buyer,
        ]);

        // BuyerVendor (both)
        $bothUser = User::factory()->create([
            'name' => 'Sara Both',
            'email' => 'both@test.com',
            'password' => bcrypt('password'),
            'role' => UserRole::BuyerVendor,
        ]);

        $bothVendor = Vendor::create([
            'user_id' => $bothUser->id,
            'shop_name' => 'SaraShop',
            'description' => 'I buy and sell!',
        ]);

        Product::factory()->count(4)->create([
            'vendor_id' => $bothVendor->id,
        ]);

        // Vendors only
        $vendorUsers = [
            ['name' => 'Alice Vendor', 'email' => 'alice@test.com', 'shop' => 'TechHaven', 'desc' => 'Best tech gadgets online'],
            ['name' => 'Bob Vendor', 'email' => 'bob@test.com', 'shop' => 'StyleHub', 'desc' => 'Fashion for everyone'],
            ['name' => 'Carol Vendor', 'email' => 'carol@test.com', 'shop' => 'GadgetZone', 'desc' => 'Latest gadgets and accessories'],
            ['name' => 'Dave Vendor', 'email' => 'dave@test.com', 'shop' => 'HomeNest', 'desc' => 'Everything for your home'],
        ];

        foreach ($vendorUsers as $v) {
            $user = User::factory()->create([
                'name' => $v['name'],
                'email' => $v['email'],
                'password' => bcrypt('password'),
                'role' => UserRole::Vendor,
            ]);

            $vendor = Vendor::create([
                'user_id' => $user->id,
                'shop_name' => $v['shop'],
                'description' => $v['desc'],
            ]);

            Product::factory()->count(4)->create([
                'vendor_id' => $vendor->id,
            ]);
        }
    }
}
