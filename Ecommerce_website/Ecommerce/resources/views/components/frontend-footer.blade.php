<footer class="bg-secondary text-white mt-16">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-xl font-bold text-primary-light mb-4">Sajilo Bazar</h3>
                <p class="text-gray-400 text-sm">Your trusted multi-vendor marketplace for quality products from verified sellers.</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-primary-light transition-colors"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-gray-400 hover:text-primary-light transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-primary-light transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-primary-light transition-colors"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">About Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">Contact</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">FAQ</a></li>
                    <li><a href="{{ route('policy') }}" class="text-gray-400 hover:text-primary-light transition-colors">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- For Vendors -->
            <div>
                <h4 class="font-semibold text-white mb-4">For Vendors</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('dokan.index') }}" class="text-gray-400 hover:text-primary-light transition-colors">Become a Seller</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">Vendor Dashboard</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">Selling Tips</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-primary-light transition-colors">Commission Rates</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-semibold text-white mb-4">Contact Us</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><i class="fas fa-phone mr-2"></i> +977-1-1234567</li>
                    <li><i class="fas fa-envelope mr-2"></i> info@vendormarket.com</li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Kathmandu, Nepal</li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-8 pt-8 border-t border-gray-700 text-center text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} Sajilo Bazar. All rights reserved. Made with <i class="fas fa-heart text-red-500"></i> in Nepal</p>
        </div>
    </div>
</footer>