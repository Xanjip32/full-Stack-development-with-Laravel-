<header class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200">
    <nav class="container mx-auto px-4 py-3">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-shopping-bag text-white text-lg"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="text-xl font-extrabold text-primary tracking-tight">Sajilo</span>
                        <span class="text-xl font-extrabold text-secondary tracking-tight">Bazar</span>
                        <p class="text-[10px] text-gray-400 -mt-1 font-medium">सजिलो बजार</p>
                    </div>
                </a>
                
                <!-- Search Bar -->
                <div class="hidden md:flex items-center relative">
                   <form action="{{ route('products') }}" method="GET">
                     <input type="text"
                           name = "q"
                           placeholder="Search products, brands, categories..." 
                           class="w-96 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary-light">
                    <button type="submit" class="absolute right-3 text-gray-500 hover:text-primary">
                        <i class="fas fa-search"></i>
                    </button>
                   </form>
                </div>
            </div>

            <!-- Right Menu -->
            <div class="flex items-center space-x-4">
                @auth('dokan')
                <!-- Vendor Menu -->
                <a href="{{ url('/dokan') }}" 
                   class="hidden md:inline-flex items-center px-4 py-2 bg-amber-500 text-white rounded-full hover:bg-amber-600 transition-colors text-sm font-medium">
                    <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                </a>
                <form method="POST" action="#" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-red-500 border border-red-500 rounded-full hover:bg-red-500 hover:text-white transition-colors text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
                @else
                @auth
                <!-- Wishlist -->
                <a href="#" class="text-gray-700 hover:text-primary transition-colors relative">
                    <i class="fas fa-heart text-xl"></i>
                    <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                </a>

                <!-- Cart -->
                <a href="#" class="text-gray-700 hover:text-primary transition-colors relative">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="absolute -top-1 -right-2 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                </a>

                <!-- User Menu -->
                <div class="relative">
                    <button id="userMenuButton" data-dropdown-toggle="userDropdown" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-primary transition-colors">
                        <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center">
                            <span class="text-primary font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200">
                        <ul class="py-2 text-sm">
                            <li><a href="{{ route('profile') }}" class="block px-4 py-2 hover:bg-primary-light hover:text-primary">Profile</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-primary-light hover:text-primary">My Orders</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-primary-light hover:text-primary">Wishlist</a></li>
                            <li><hr class="my-1"></li>
                            <li>
                                <form method="POST" action="#">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-primary-light hover:text-primary">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @else
                <!-- Guest: Login -->
                <a href="#" class="px-4 py-2 text-primary border border-primary rounded-full hover:bg-primary hover:text-white transition-colors text-sm font-medium">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                @endauth
                @endauth

                <!-- Mobile Menu Toggle -->
                <button id="mobileMenuToggle" class="lg:hidden text-gray-700 hover:text-primary">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden mt-4 pt-4 border-t border-gray-200">
            <div class="space-y-3">
                <div class="relative">
                    <form action="{{ route('products') }}" method="GET">
                        <input type="text" 
                               name="q"
                               placeholder="Search products..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:border-primary">
                    </form>
                </div>
                <div class="flex flex-col space-y-2">
                    @auth('dokan')
                    <a href="{{ url('/dokan') }}" class="text-amber-600 hover:text-amber-700 font-medium"><i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
                    <form method="POST" action="#" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-600 font-medium"><i class="fas fa-sign-out-alt mr-2"></i> Logout</button>
                    </form>
                    @else
                    <a href="{{ route('dokan.index') }}" class="text-gray-700 hover:text-primary">Sell</a>
                    @auth
                    <a href="#" class="text-gray-700 hover:text-primary">Wishlist</a>
                    <a href="#" class="text-gray-700 hover:text-primary">Cart</a>
                    <a href="{{ route('profile') }}" class="text-gray-700 hover:text-primary">Profile</a>
                    <a href="#" class="text-gray-700 hover:text-primary">My Orders</a>
                    @else
                    <a href="#" class="text-gray-700 hover:text-primary">Login</a>
                    @endauth
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    mobileToggle.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });
});
</script>
