<?php

namespace App\Livewire\Vendor;

use App\Domain\ProductCatalog\Actions\UpdateProductAction;
use App\Domain\ProductCatalog\DTOs\CreateProductDTO;
use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductEdit extends Component
{
    protected string $productId;
    public Product $product;
    public string $name = '';
    public string $description = '';
    public string $price = '';
    public string $stock = '';
    public string $image_url = '';
    public string $status = 'active';

    protected array $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image_url' => 'nullable|url',
        'status' => 'required|in:draft,active,archived',
    ];

    public function mount(Product $product): void
    {
        if ($product->vendor->user_id !== Auth::id()) {
            abort(403);
        }

        $this->product = $product;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = (string) $product->price;
        $this->stock = (string) $product->stock;
        $this->image_url = $product->image_url ?? '';
        $this->status = $product->status->value;
    }

    public function save(UpdateProductAction $action): void
    {
        $this->validate();

        $dto = new CreateProductDTO(
            vendorId: $this->product->vendor_id,
            name: $this->name,
            description: $this->description,
            price: (float) $this->price,
            stock: (int) $this->stock,
            imageUrl: $this->image_url ?: null,
            status: $this->status,
        );

        $action->execute($this->product, $dto);

        session()->flash('message', 'Product updated successfully.');
        $this->redirect(route('vendor.products'), navigate: true);
    }

    public function render()
    {
        return view('livewire.vendor.product-edit')
            ->layout('layouts.app');
    }
}
