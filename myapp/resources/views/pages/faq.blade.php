<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-script gold-accent text-5xl mb-2">Vehlle</h1>
            <h2 class="section-title mb-1">FAQ</h2>
            <p class="text-sm text-yellow-600 font-semibold">Frequently Asked Questions</p>
        </div>
    </x-slot>

    <div class="py-16">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- FAQ Items -->
            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">How do I place an order?</h3>
                    <p class="text-gray-700">
                        You can browse our meal kits through the shop, add items to your cart, and proceed to checkout. You'll need to create an account and provide delivery information.
                    </p>
                </div>

                <!-- FAQ Item 2 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">What payment methods do you accept?</h3>
                    <p class="text-gray-700">
                        We accept all major credit cards, debit cards, and digital payment methods. Your payment information is secure and encrypted.
                    </p>
                </div>

                <!-- FAQ Item 3 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Can I modify my order?</h3>
                    <p class="text-gray-700">
                        Orders can be modified before they ship. Please contact our support team immediately if you need to make changes. Once shipped, modifications are no longer possible.
                    </p>
                </div>

                <!-- FAQ Item 4 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">What about subscription cancellations?</h3>
                    <p class="text-gray-700">
                        You can cancel your subscription anytime from your account dashboard. No hidden fees or penalties. Your subscription will remain active through the current billing period.
                    </p>
                </div>

                <!-- FAQ Item 5 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Do you offer dietary accommodations?</h3>
                    <p class="text-gray-700">
                        Yes! We offer vegan, vegetarian, gluten-free, and allergy-friendly meal kits. You can specify your dietary preferences when placing an order.
                    </p>
                </div>

                <!-- FAQ Item 6 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">How long are meal kits good for?</h3>
                    <p class="text-gray-700">
                        Most meal kits are good for 5-7 days when stored properly in the refrigerator. Each kit comes with detailed storage instructions.
                    </p>
                </div>

                <!-- FAQ Item 7 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Do you deliver everywhere?</h3>
                    <p class="text-gray-700">
                        We currently deliver to most urban and suburban areas. Check our website to see if delivery is available in your location.
                    </p>
                </div>

                <!-- FAQ Item 8 -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">What if I have an issue with my order?</h3>
                    <p class="text-gray-700">
                        Our customer support team is here to help! Contact us through our <a href="{{ route('contact') }}" class="text-yellow-600 hover:text-yellow-700 font-semibold">contact form</a> or visit our <a href="{{ route('help-center') }}" class="text-yellow-600 hover:text-yellow-700 font-semibold">help center</a> for assistance.
                    </p>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="mt-12 card-luxury rounded-2xl p-8 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Didn't find your answer?</h3>
                <p class="text-gray-700 mb-6">
                    Our support team is ready to help you. Get in touch with us for any additional questions.
                </p>
                <a href="{{ route('contact') }}" class="inline-block bg-yellow-600 text-white px-8 py-3 rounded-lg hover:bg-yellow-700 transition font-semibold">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
