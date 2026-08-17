<x-frontend-layout>
    @section('title', $product->name . ' - Sajilo Bazar')

    @push('styles')
    <style>
        .thumbnail-active {
            border-color: var(--color-primary, #e74c3c) !important;
            opacity: 1 !important;
        }
    </style>
    @endpush

    <section class="py-8 bg-white">
        <div class="container mx-auto px-4">
            <!-- Breadcrumb -->
            <nav class="mb-6 text-sm">
                <ol class="flex items-center space-x-2 text-gray-500">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">Home</a></li>
                    <li><span>/</span></li>
                    <li><a href="{{ route('products') }}" class="hover:text-primary">Products</a></li>
                    <li><span>/</span></li>
                    <li class="text-gray-800">{{ $product->name }}</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Product Images Gallery -->
                <div>
                    <!-- Main Image -->
                    <div class="mb-4">
                        @if($product->images && count($product->images) > 0)
                        <img id="mainImage" 
                             src="{{ asset('storage/' . $product->images[0]) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-96 object-cover rounded-lg shadow-md">
                        @else
                        <img id="mainImage" 
                             src="https://picsum.photos/seed/product{{ $product->id }}/600/600" 
                             alt="{{ $product->name }}" 
                             class="w-full h-96 object-cover rounded-lg shadow-md">
                        @endif
                    </div>

                    <!-- Thumbnails -->
                    @if($product->images && count($product->images) > 1)
                    <div class="flex space-x-2 overflow-x-auto pb-2">
                        @foreach($product->images as $index => $image)
                        <button onclick="changeImage('{{ asset('storage/' . $image) }}', this)"
                                class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 border-transparent opacity-70 hover:opacity-100 transition-opacity {{ $index === 0 ? 'thumbnail-active' : '' }}">
                            <img src="{{ asset('storage/' . $image) }}" 
                                 alt="{{ $product->name }} {{ $index + 1 }}" 
                                 class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                    <!-- Price -->
                    <div class="mb-6">
                        @if($product->discount > 0)
                        <div class="flex items-center space-x-3">
                            <span class="text-3xl font-bold text-primary">Rs. {{ number_format($product->price - $product->discount, 2) }}</span>
                            <span class="text-xl text-gray-400 line-through">Rs. {{ number_format($product->price, 2) }}</span>
                            <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">
                                -{{ round(($product->discount / $product->price) * 100) }}% OFF
                            </span>
                        </div>
                        @else
                        <span class="text-3xl font-bold text-primary">Rs. {{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Description -->
                    @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-600 uppercase mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{!! nl2br(e($product->description)) !!}</p>
                    </div>
                    @endif

                    <!-- Description -->
                    @if($product->tags && count($product->tags) > 0)
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-600 uppercase mb-2">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->tags as $tag)
                            <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Vendor Info -->
                    @if($product->dokan)
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-sm font-semibold text-gray-600 uppercase mb-2">Sold By</h3>
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white font-bold">
                                {{ substr($product->dokan->shop_name ?? 'V', 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $product->dokan->shop_name ?? 'Vendor' }}</p>
                                <p class="text-sm text-gray-500">Trusted Seller</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quantity & Add to Cart -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-600 uppercase mb-2">Quantity</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center border rounded-lg">
                                <button onclick="updateQuantity(-1)" class="px-4 py-2 text-gray-600 hover:bg-gray-100">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" class="w-16 text-center border-0 focus:ring-0">
                                <button onclick="updateQuantity(1)" class="px-4 py-2 text-gray-600 hover:bg-gray-100">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="button" class="flex-1 px-6 py-3 bg-primary text-white rounded-full hover:bg-primary-dark transition-colors font-semibold">
                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                        </button>
                        <button class="px-6 py-3 border-2 border-primary text-primary rounded-full hover:bg-primary hover:text-white transition-colors font-semibold">
                            <i class="far fa-heart mr-2"></i> Wishlist
                        </button>
                    </div>

                    <!-- Product Meta -->
                    <div class="mt-6 pt-6 border-t text-sm text-gray-500 space-y-2">
                        <p><i class="fas fa-check-circle text-green-500 mr-2"></i> In Stock</p>
                        <p><i class="fas fa-truck text-primary mr-2"></i> Free delivery on orders over Rs. 5000</p>
                        <p><i class="fas fa-undo text-primary mr-2"></i> 7 Day Return Policy</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- More from this Vendor -->
@if($relatedProducts->count() > 0)
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-secondary mb-8">More from {{ $product->dokan->shop_name ?? 'this Vendor' }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <x-product-card :product="$relatedProduct" />
            @endforeach
        </div>
    </div>
</section>
@endif

    @push('scripts')
    <script>
        function changeImage(src, thumbnail) {
            document.getElementById('mainImage').src = src;
            
            // Remove active class from all thumbnails
            document.querySelectorAll('.thumbnail-active').forEach(el => {
                el.classList.remove('thumbnail-active');
            });
            
            // Add active class to clicked thumbnail
            thumbnail.classList.add('thumbnail-active');
        }

        function updateQuantity(change) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + change;
            if (value < 1) value = 1;
            input.value = value;
        }
    </script>
    @endpush
</x-frontend-layout>
