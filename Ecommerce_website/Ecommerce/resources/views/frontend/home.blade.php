<x-frontend-layout>
    @section('title', 'Sajilo Bazar - Easy Shopping for Everyone')
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary-light to-white py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/2 space-y-6">
                    <h1 class="text-4xl md:text-5xl font-bold text-secondary leading-tight">
                        Discover Amazing Products from<br>
                        <span class="text-primary">Trusted Vendors</span>
                    </h1>
                    <p class="text-gray-600 text-lg">Shop from thousands of products across various categories. Support local vendors and get the best deals.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#products" class="px-6 py-3 bg-primary text-white rounded-full hover:bg-primary-dark transition-colors font-medium">
                            <i class="fas fa-shopping-bag mr-2"></i> Start Shopping
                        </a>
                        <a href="{{ route('dokan.index') }}" class="px-6 py-3 border-2 border-primary text-primary rounded-full hover:bg-primary hover:text-white transition-colors font-medium">
                            <i class="fas fa-store mr-2"></i> Become a Vendor
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2 mt-8 md:mt-0">
                    <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f?w=600&h=400&fit=crop" alt="Shopping" class="w-full max-w-md mx-auto rounded-2xl shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-secondary">Featured Products</h2>
                <a href="{{ route('products') }}" class="text-primary hover:text-primary-dark font-medium">View All <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <x-product-card :product="$product" />
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No products available yet.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Dokan Registration Request Section -->
    <section class="py-16 bg-gradient-to-r from-primary to-primary-dark text-white">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto">
                <div class="text-5xl mb-4">🏪</div>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Start Your Online Business?</h2>
                <p class="text-lg mb-8 text-primary-light">Join thousands of vendors who are already selling on our platform. Set up your online store today and reach millions of customers!</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-left">
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg">
                        <div class="text-3xl mb-2">📝</div>
                        <h3 class="font-semibold mb-1">Easy Registration</h3>
                        <p class="text-sm text-primary-light">Simple signup process with minimal documentation</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg">
                        <div class="text-3xl mb-2">💰</div>
                        <h3 class="font-semibold mb-1">Low Commission</h3>
                        <p class="text-sm text-primary-light">Competitive commission rates for all vendors</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg">
                        <div class="text-3xl mb-2">📦</div>
                        <h3 class="font-semibold mb-1">Fast Shipping</h3>
                        <p class="text-sm text-primary-light">Integrated logistics for quick deliveries</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="{{ route('dokan.index') }}" 
                       class="px-8 py-3 bg-white text-primary rounded-full hover:bg-gray-100 transition-colors font-semibold">
                        <i class="fas fa-store mr-2"></i> Apply Now
                    </a>
                    <a href="#" 
                       class="px-8 py-3 border-2 border-white text-white rounded-full hover:bg-white hover:text-primary transition-colors font-semibold">
                        <i class="fas fa-info-circle mr-2"></i> Learn More
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle"></i>
                        <span>1000+ Active Vendors</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle"></i>
                        <span>50,000+ Products</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle"></i>
                        <span>99% Customer Satisfaction</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
                        <h2 class="text-2xl font-bold text-secondary mb-8 text-center">Why Choose Sajilo Bazar?</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl text-primary mb-3">🛡️</div>
                    <h4 class="font-semibold">Secure Shopping</h4>
                    <p class="text-sm text-gray-600">100% secure payment gateway</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl text-primary mb-3">🚚</div>
                    <h4 class="font-semibold">Fast Delivery</h4>
                    <p class="text-sm text-gray-600">Free shipping on orders over Rs.5000</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl text-primary mb-3">💎</div>
                    <h4 class="font-semibold">Quality Products</h4>
                    <p class="text-sm text-gray-600">Handpicked products from trusted vendors</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl text-primary mb-3">🤝</div>
                    <h4 class="font-semibold">24/7 Support</h4>
                    <p class="text-sm text-gray-600">Dedicated customer support team</p>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>