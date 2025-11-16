<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-script gold-accent text-5xl mb-2">Vehlle</h1>
                <h2 class="section-title mb-1">Checkout</h2>
                <p class="text-sm text-yellow-600 font-semibold">Complete Your Order</p>
            </div>
        </div>
    </x-slot>

    <div class="py-16">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form" class="space-y-6">
                        @csrf

                        <!-- Shipping Information -->
                        <div class="card-luxury rounded-2xl p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Shipping Information</h3>
                            
                            @if ($errors->any())
                                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <ul class="list-disc list-inside text-sm text-red-600">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="space-y-4">
                                <div>
                                    <label for="shipping_name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                                    <input id="shipping_name" type="text" name="shipping_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-yellow-500 @error('shipping_name') border-red-500 @enderror" value="{{ old('shipping_name', auth()->user()->name) }}" required autofocus>
                                    @error('shipping_name')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_address" class="block text-sm font-semibold text-gray-700 mb-2">Street Address *</label>
                                    <input id="shipping_address" type="text" name="shipping_address" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-yellow-500 @error('shipping_address') border-red-500 @enderror" value="{{ old('shipping_address') }}" required>
                                    @error('shipping_address')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_city" class="block text-sm font-semibold text-gray-700 mb-2">City *</label>
                                    <input id="shipping_city" type="text" name="shipping_city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-yellow-500 @error('shipping_city') border-red-500 @enderror" value="{{ old('shipping_city') }}" required>
                                    @error('shipping_city')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                                    <input id="shipping_phone" type="tel" name="shipping_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-yellow-500 @error('shipping_phone') border-red-500 @enderror" value="{{ old('shipping_phone') }}" required>
                                    @error('shipping_phone')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Notice -->
                        <div class="card-luxury rounded-2xl p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Payment Method</h3>
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm text-blue-800">For this tutorial, we are using a "Cash on Delivery" placeholder. No payment is required at checkout.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <a href="{{ route('cart.index') }}" class="flex-1 text-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-bold hover:border-gray-500">
                                Back to Cart
                            </a>
                            <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="card-luxury rounded-2xl p-6 sticky top-20">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Your Order</h3>
                        
                        <div class="space-y-3 mb-6 border-b border-gray-200 pb-6">
                            @php
                                $cart = session()->get('cart', []);
                                $cartItems = [];
                                $subtotal = 0;
                                
                                foreach ($cart as $productId => $quantity) {
                                    $product = \App\Models\Product::find($productId);
                                    if ($product) {
                                        $itemTotal = $product->price * $quantity;
                                        $cartItems[] = [
                                            'product' => $product,
                                            'quantity' => $quantity,
                                            'subtotal' => $itemTotal,
                                        ];
                                        $subtotal += $itemTotal;
                                    }
                                }
                            @endphp

                            @foreach($cartItems as $item)
                                <div class="text-sm">
                                    <div class="flex justify-between text-gray-900">
                                        <span class="font-semibold">{{ $item['product']->name }}</span>
                                        <span>${{ number_format($item['subtotal'], 2) }}</span>
                                    </div>
                                    <div class="text-gray-600">Qty: {{ $item['quantity'] }} × ${{ number_format($item['product']->price, 2) }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-3 mb-6 pb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal:</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping:</span>
                                <span class="text-sm">Free</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax (est.):</span>
                                <span>${{ number_format($subtotal * 0.08, 2) }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between text-xl font-bold text-gray-900 border-t border-gray-200 pt-4">
                            <span>Total:</span>
                            <span class="gold-accent">${{ number_format($subtotal * 1.08, 2) }}</span>
                        </div>

                        <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                            <p class="text-sm text-green-800 font-semibold">✓ Secure Checkout</p>
                            <p class="text-xs text-green-700 mt-1">Your information is safe and encrypted</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
