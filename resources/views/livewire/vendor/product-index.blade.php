<div>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">My Products</h1>
            <a href="{{ route('vendor.products.create') }}" wire:navigate
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                + Add Product
            </a>
        </div>

        @if(session('message'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Product</th>
                    <th class="px-6 py-3 text-left">Price</th>
                    <th class="px-6 py-3 text-left">Stock</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <img src="{{ $product->image_url }}" class="w-10 h-10 rounded object-cover" />
                            <span class="font-medium text-gray-800">{{ $product->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-700">${{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $product->stock }}</td>
                        <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $product->status->value === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $product->status->value }}
                                </span>
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('vendor.products.edit', $product) }}" wire:navigate
                               class="text-blue-600 hover:underline text-xs">Edit</a>
                            <button
                                wire:click="deleteProduct('{{ $product->id }}')"
                                wire:confirm="Are you sure you want to delete this product?"
                                wire:loading.attr="disabled"
                                class="text-red-500 hover:underline text-xs">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No products yet. Add your first one!</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</div>
