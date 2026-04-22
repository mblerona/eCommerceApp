<?php

namespace Database\Factories;

use App\Domain\ProductCatalog\Models\Vendor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        $shops = [
            'TechHaven', 'StyleHub', 'GadgetZone', 'FreshThreads',
            'HomeNest', 'SportsPeak', 'BookCorner', 'GreenLeaf'
        ];

        return [
            'user_id' => User::factory(),
            'shop_name' => $this->faker->unique()->randomElement($shops),
            'description' => $this->faker->sentence(12),
        ];
    }
}
