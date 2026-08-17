<x-frontend-layout>
    @section('title', 'Become a Vendor - VendorMarket')

    <section class="py-12 from-primary-light/20 to-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Page Header -->
                <div class="text-center mb-8">
                    <div class="inline-block p-3 bg-primary/10 rounded-full mb-4">
                        <i class="fas fa-store text-3xl text-primary"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-secondary mb-2">
                        Become a Vendor
                    </h1>
                    <p class="text-gray-600 text-lg">
                        Join our marketplace and start selling your products to thousands of customers
                    </p>
                </div>

                <!-- Registration Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3">
                        <!-- Left Side - Benefits -->
                        <div class="md:col-span-1 bg-gradient-to-br from-primary to-primary-dark p-6 text-white">
                            <div class="h-full flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-bold mb-4">Why Join Us?</h3>
                                    <ul class="space-y-4">
                                        <li class="flex items-start space-x-3">
                                            <i class="fas fa-check-circle text-primary-light mt-1"></i>
                                            <div>
                                                <h4 class="font-semibold">Easy Setup</h4>
                                                <p class="text-sm text-primary-light">Get started in minutes with our
                                                    simple registration</p>
                                            </div>
                                        </li>
                                        <li class="flex items-start space-x-3">
                                            <i class="fas fa-check-circle text-primary-light mt-1"></i>
                                            <div>
                                                <h4 class="font-semibold">Low Commission</h4>
                                                <p class="text-sm text-primary-light">Competitive rates starting from
                                                    just 5%</p>
                                            </div>
                                        </li>
                                        <li class="flex items-start space-x-3">
                                            <i class="fas fa-check-circle text-primary-light mt-1"></i>
                                            <div>
                                                <h4 class="font-semibold">Reach More Customers</h4>
                                                <p class="text-sm text-primary-light">Access to our growing customer
                                                    base</p>
                                            </div>
                                        </li>
                                        <li class="flex items-start space-x-3">
                                            <i class="fas fa-check-circle text-primary-light mt-1"></i>
                                            <div>
                                                <h4 class="font-semibold">Secure Payments</h4>
                                                <p class="text-sm text-primary-light">Fast and secure payment processing
                                                </p>
                                            </div>
                                        </li>
                                        <li class="flex items-start space-x-3">
                                            <i class="fas fa-check-circle text-primary-light mt-1"></i>
                                            <div>
                                                <h4 class="font-semibold">24/7 Support</h4>
                                                <p class="text-sm text-primary-light">Dedicated support team for vendors
                                                </p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="mt-6 p-4 bg-white/10 backdrop-blur-sm rounded-lg">
                                    <p class="text-sm text-primary-light font-medium">
                                        <i class="fas fa-users mr-2"></i>
                                        1000+ vendors already trust us
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - Registration Form -->
                        <div class="md:col-span-2 p-6 md:p-8">
                            <h3 class="text-xl font-bold text-secondary mb-2">Vendor Registration</h3>
                            <p class="text-gray-500 text-sm mb-6">Fill in the details below to create your vendor
                                account</p>

                            <!-- Success Message -->
                            @if (session('success'))
                                <div
                                    class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center space-x-3">
                                    <i class="fas fa-check-circle text-xl"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            <!-- Error Messages -->
                            @if ($errors->any())
                                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('dokan.store') }}" method="POST" class="space-y-5">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Full Name -->
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-user text-primary mr-1"></i> Full Name <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('name') border-red-500 @enderror"
                                            placeholder="Enter your full name" required>
                                        @error('name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-envelope text-primary mr-1"></i> Email Address <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('email') border-red-500 @enderror"
                                            placeholder="Enter your email address" required>
                                        @error('email')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>



                                    <!-- Dokan Name -->
                                    <div>
                                        <label for="dokan_name" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-store text-primary mr-1"></i> Store Name <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="dokan_name" id="dokan_name"
                                            value="{{ old('dokan_name') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('dokan_name') border-red-500 @enderror"
                                            placeholder="Enter your store/business name" required>
                                        @error('dokan_name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Contact -->
                                    <div>
                                        <label for="contact" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-phone text-primary mr-1"></i> Contact Number <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="contact" id="contact" value="{{ old('contact') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('contact') border-red-500 @enderror"
                                            placeholder="Enter your contact number" required>
                                        @error('contact')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- PAN Number -->
                                    <div>
                                        <label for="pan_no" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-id-card text-primary mr-1"></i> PAN Number <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="pan_no" id="pan_no" value="{{ old('pan_no') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition @error('pan_no') border-red-500 @enderror"
                                            placeholder="Enter your PAN number" required>
                                        @error('pan_no')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Terms and Conditions -->
                                    <div class="flex items-start space-x-3">
                                        <input type="checkbox" name="terms" id="terms"
                                            class="mt-1 w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary"
                                            required>
                                        <label for="terms" class="text-sm text-gray-600">
                                            I agree to the
                                            <a href="{{ route('terms') }}" target="_blank"
                                                class="text-primary hover:underline">Terms and Conditions</a>
                                            and
                                            <a href="{{ route('policy') }}" target="_blank"
                                                class="text-primary hover:underline">Privacy Policy</a>
                                            <span class="text-red-500">*</span>
                                        </label>
                                    </div>
                                    @error('terms')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror

                                    <!-- Submit Button -->
                                    <button type="submit"
                                        class="w-full py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors font-semibold flex items-center justify-center space-x-2">
                                        <i class="fas fa-store"></i>
                                        <span>Register as Vendor</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </button>

                                    <div class="text-center text-sm text-gray-500 mt-4">
                                        Already have a vendor account?
                                        <a href="#" class="text-primary hover:underline font-medium">Login
                                            here</a>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 text-center">
                        <i class="fas fa-clock text-2xl text-primary mb-2"></i>
                        <h4 class="font-semibold text-sm">Quick Approval</h4>
                        <p class="text-xs text-gray-500">Most applications approved within 24 hours</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 text-center">
                        <i class="fas fa-credit-card text-2xl text-primary mb-2"></i>
                        <h4 class="font-semibold text-sm">Secure Payments</h4>
                        <p class="text-xs text-gray-500">Regular payments directly to your account</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 text-center">
                        <i class="fas fa-headset text-2xl text-primary mb-2"></i>
                        <h4 class="font-semibold text-sm">Dedicated Support</h4>
                        <p class="text-xs text-gray-500">Get help from our vendor support team</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
