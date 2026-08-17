<x-frontend-layout>
    @section('title', 'Privacy Policy - Sajilo Bazar')

    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold text-secondary mb-8">Privacy Policy</h1>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6 text-gray-600 leading-relaxed">
                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">1. Information We Collect</h2>
                        <p>We collect information you provide directly to us, including:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Name, email address, and contact details</li>
                            <li>Shipping and billing addresses</li>
                            <li>Payment information</li>
                            <li>Account credentials</li>
                            <li>Communication with our support team</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">2. How We Use Your Information</h2>
                        <p>We use the information we collect to:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Process and fulfill your orders</li>
                            <li>Send order updates and notifications</li>
                            <li>Improve our services and user experience</li>
                            <li>Communicate with you about products and promotions</li>
                            <li>Detect and prevent fraud or unauthorized access</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">3. Information Sharing</h2>
                        <p>We do not sell your personal information. We may share your information with:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Vendors to fulfill your orders</li>
                            <li>Payment processors for transaction processing</li>
                            <li>Shipping carriers for delivery</li>
                            <li>Legal authorities when required by law</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">4. Data Security</h2>
                        <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the Internet is 100% secure.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">5. Cookies</h2>
                        <p>We use cookies and similar technologies to enhance your browsing experience, analyze site traffic, and personalize content. You can control cookies through your browser settings.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">6. Your Rights</h2>
                        <p>You have the right to:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Access your personal information</li>
                            <li>Correct inaccurate data</li>
                            <li>Request deletion of your data</li>
                            <li>Opt-out of marketing communications</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">7. Data Retention</h2>
                        <p>We retain your personal information for as long as your account is active or as needed to provide you services. We will also retain your information as necessary to comply with legal obligations.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">8. Changes to This Policy</h2>
                        <p>We may update this Privacy Policy from time to time. We will notify you of any material changes by posting the new policy on this page with an updated effective date.</p>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-secondary mb-3">9. Contact Us</h2>
                        <p>If you have questions about this Privacy Policy, please contact us at <a href="mailto:info@vendormarket.com" class="text-primary hover:underline">info@vendormarket.com</a>.</p>
                    </div>

                    <p class="text-sm text-gray-400 pt-4 border-t border-gray-100">Last updated: {{ date('F d, Y') }}</p>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
