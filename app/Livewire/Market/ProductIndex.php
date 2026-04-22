<?php

namespace App\Livewire\Market;

use App\Domain\Cart\Actions\AddToCartAction;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $vendorFilter = '';
    public string $minPrice = '';
    public string $maxPrice = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::with('vendor')
            ->active()
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->when($this->vendorFilter, fn($q) => $q->where('vendor_id', $this->vendorFilter))
            ->when($this->minPrice, fn($q) => $q->where('price', '>=', $this->minPrice))
            ->when($this->maxPrice, fn($q) => $q->where('price', '<=', $this->maxPrice))
            ->paginate(12);



        $vendors = Vendor::orderBy('shop_name')->get();

        return view('livewire.market.product-index', compact('products', 'vendors'))
            ->layout('layouts.app');
    }

    public function addToCart(string $productId): void
    {
        if (!Auth::check()) {
            $this->redirect(route('login'));
            return;
        }

        try {
            $product = Product::findOrFail($productId);
            (new AddToCartAction())->execute($product);
            session()->flash('message', 'Added to cart!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }
}
