<x-frontend-layout>
    @section('title', 'Terms of Service - Sajilo Bazar')

    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold text-secondary mb-8">Terms of Service</h1>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6 text-gray-600 leading-relaxed">
                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">1. Acceptance of Terms</h2>
                        <p>By accessing and using Sajilo Bazar ("the Platform"), you agree to be bound by these Terms of Service. If you do not agree with any part of these terms, you may not use our services.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">2. User Accounts</h2>
                        <p>To access certain features, you must create an account. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to provide accurate, current, and complete information during registration.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">3. Vendor Responsibilities</h2>
                        <p>Vendors using the Platform agree to:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Provide accurate product descriptions and pricing</li>
                            <li>Fulfill orders in a timely manner</li>
                            <li>Comply with all applicable laws and regulations</li>
                            <li>Maintain appropriate inventory levels</li>
                            <li>Handle customer inquiries and complaints professionally</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">4. Orders and Payments</h2>
                        <p>All orders are subject to product availability. We reserve the right to cancel any order at our discretion. Payment must be completed before an order is processed. Prices are subject to change without prior notice.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">5. Shipping and Delivery</h2>
                        <p>Delivery times are estimates and may vary. We are not responsible for delays caused by shipping carriers or circumstances beyond our control. Risk of loss and title for items pass to you upon delivery.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">6. Returns and Refunds</h2>
                        <p>Returns are accepted within 7 days of delivery for items in their original condition. Refunds will be processed within 5-7 business days after the returned item is received and inspected. Certain items may be non-returnable.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">7. Intellectual Property</h2>
                        <p>All content on the Platform, including text, graphics, logos, and software, is the property of Sajilo Bazar or its content suppliers and is protected by intellectual property laws.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">8. Limitation of Liability</h2>
                        <p>Sajilo Bazar shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of the Platform. Our total liability shall not exceed the amount paid by you for the specific transaction.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">9. Changes to Terms</h2>
                        <p>We reserve the right to modify these terms at any time. Continued use of the Platform after changes constitutes acceptance of the modified terms.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">10. Contact</h2>
                        <p>For questions about these Terms of Service, please contact us at <a href="mailto:info@vendormarket.com" class="text-primary hover:underline">info@vendormarket.com</a>.</p>
                    </div>

                    <p class="text-sm text-gray-400 pt-4 border-t border-gray-100">Last updated: {{ date('F d, Y') }}</p>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
