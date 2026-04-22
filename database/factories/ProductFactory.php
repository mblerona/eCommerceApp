<?php

namespace Database\Factories;

use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Domain\ProductCatalog\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    private static array $products = [
        ['name' => 'Wireless Noise-Cancelling Headphones', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'],
        ['name' => 'Mechanical Keyboard RGB', 'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400'],
        ['name' => 'Running Shoes Pro', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400'],
        ['name' => 'Leather Wallet Slim', 'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=400'],
        ['name' => 'Stainless Steel Water Bottle', 'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400'],
        ['name' => 'Yoga Mat Premium', 'image' => 'https://images.unsplash.com/photo-1601925228008-f6dab8baf09e?w=400'],
        ['name' => 'Sunglasses Polarized', 'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400'],
        ['name' => 'Backpack Urban 30L', 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400'],
        ['name' => 'Desk Lamp LED Adjustable', 'image' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400'],
        ['name' => 'Ceramic Coffee Mug', 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400'],
        ['name' => 'Smartwatch Fitness Tracker', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400'],
        ['name' => 'Portable Bluetooth Speaker', 'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400'],
        ['name' => 'Linen Throw Blanket', 'image' => 'https://images.unsplash.com/photo-1580301762395-21ce84d00bc6?w=400'],
        ['name' => 'Wooden Chess Set', 'image' => 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?w=400'],
        ['name' => 'Air Purifier Compact', 'image' => 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?w=400'],
    ];

    public function definition(): array
    {
        $product = $this->faker->randomElement(self::$products);

        return [
            'vendor_id' => Vendor::factory(),
            'name' => $product['name'],
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->randomFloat(2, 9.99, 499.99),
            'stock' => $this->faker->numberBetween(5, 100),
            'image_url' => $product['image'],
            'status' => ProductStatus::Active,
        ];
    }
}
