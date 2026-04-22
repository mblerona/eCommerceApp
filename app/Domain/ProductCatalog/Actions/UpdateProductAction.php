<?php

namespace App\Domain\ProductCatalog\Actions;

use App\Domain\ProductCatalog\DTOs\CreateProductDTO;
use App\Domain\ProductCatalog\Models\Product;

class UpdateProductAction
{
    public function execute(Product $product, CreateProductDTO $dto): Product
    {
        $product->update([
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'stock' => $dto->stock,
            'image_url' => $dto->imageUrl,
            'status' => $dto->status,
        ]);

        return $product->fresh();
    }
}
