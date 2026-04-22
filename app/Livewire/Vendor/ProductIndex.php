<?php

namespace App\Livewire\Vendor;

use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public function deleteProduct(string $id): void
    {
        $product = Product::findOrFail($id);

        if ($product->vendor->user_id !== Auth::id()) {
            abort(403);
        }

        $product->delete();

        $this->dispatch('$refresh');
        session()->flash('message', 'Product deleted successfully.');
    }

    public function render()
    {
        $vendor = Auth::user()->vendor;

        $products = Product::with('vendor')
            ->where('vendor_id', $vendor?->id)
            ->paginate(10);

        return view('livewire.vendor.product-index', compact('products'))
            ->layout('layouts.app');
    }

    // TODO: Vendor deletes product with active orders — soft delete prevents data loss
// but active orders (paid/shipped) still reference this product. A production
// solution would prevent deletion if the product has non-delivered orders,
// or at minimum warn the vendor before deletion.
}
