<?php

namespace App\Livewire\Vendor;

use App\Domain\ProductCatalog\Actions\CreateProductAction;
use App\Domain\ProductCatalog\DTOs\CreateProductDTO;
use App\Domain\ProductCatalog\Enums\ProductStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductCreate extends Component
{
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

    public function save(CreateProductAction $action): void
    {
        $this->validate();

        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            abort(403);
        }

        $dto = new CreateProductDTO(
            vendorId: $vendor->id,
            name: $this->name,
            description: $this->description,
            price: (float) $this->price,
            stock: (int) $this->stock,
            imageUrl: $this->image_url ?: null,
            status: $this->status,
        );

        $action->execute($dto);

        session()->flash('message', 'Product created successfully.');
        $this->redirect(route('vendor.products'), navigate: true);
    }

    public function render()
    {
        return view('livewire.vendor.product-create')
            ->layout('layouts.app');
    }
}
