@props(['product'])

<a href="{{ route('product.detail', $product->slug) }}" class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow overflow-hidden group">
    <div class="relative overflow-hidden">
        @if($product->images && count($product->images) > 0)
        <img src="{{ asset('storage/' . $product->images[0]) }}" 
             alt="{{ $product->name }}" 
             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
        @else
        <img src="https://picsum.photos/seed/product{{ $product->id }}/300/300" 
             alt="{{ $product->name }}" 
             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
        @endif
        @if($product->discount > 0)
        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">Sale</span>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-gray-800 font-semibold mt-2 hover:text-primary transition-colors">{{ $product->name }}</h3>
        <div class="flex items-center justify-between mt-2">
            <div>
                @if($product->discount > 0)
                <span class="text-primary font-bold">Rs. {{ number_format($product->price - $product->discount, 2) }}</span>
                <span class="text-gray-400 text-sm line-through ml-2">Rs. {{ number_format($product->price, 2) }}</span>
                @else
                <span class="text-primary font-bold">Rs. {{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            <button class="bg-primary text-white px-3 py-1 rounded-full text-sm hover:bg-primary-dark transition-colors">
                <i class="fas fa-shopping-cart mr-1"></i> Add
            </button>
        </div>
        @if($product->dokan)
        <div class="mt-2 text-xs text-gray-500">
            <i class="fas fa-store"></i> {{ $product->dokan->shop_name ?? 'Vendor' }}
        </div>
        @endif
    </div>
</a>
