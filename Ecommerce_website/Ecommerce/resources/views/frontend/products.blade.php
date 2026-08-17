<x-frontend-layout>
    @section('title', 'All Products - Sajilo Bazar')

    <!-- Products Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="mb-8">
                @if ($q)
                <h1 class="text-3xl font-bold text-secondary">Search Results for "{{ $q }}"</h1>
                <p class="text-gray-600 mt-2">Showing results for your search query</p>
                @else
                <h1 class="text-3xl font-bold text-secondary">All Products</h1>
                <p class="text-gray-600 mt-2">Browse our complete collection of products</p>
                @endif
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <x-product-card :product="$product" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No products available yet.</p>
            </div>
            @endif
        </div>
    </section>
</x-frontend-layout>
