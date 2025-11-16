<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Vehlle</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: white;
            color: #1a1a1a;
        }

        /* Navigation */
        nav {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f0f0f0;
            z-index: 1000;
            padding: 1rem 2rem;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #1a1a1a;
            text-decoration: none;
        }

        .nav-center {
            display: flex;
            gap: 3rem;
            flex: 1;
            justify-content: center;
        }

        .nav-center a {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-center a:hover {
            color: #1a1a1a;
        }

        .nav-right {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .cart-link {
            position: relative;
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .cart-link:hover {
            color: #1a1a1a;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .btn-nav {
            padding: 0.6rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-nav-secondary {
            border: 1.5px solid #1a1a1a;
            color: #1a1a1a;
            background: transparent;
        }

        .btn-nav-secondary:hover {
            background: #1a1a1a;
            color: white;
        }

        .btn-nav-primary {
            background: #1a1a1a;
            color: white;
        }

        .btn-nav-primary:hover {
            background: #333;
        }

        /* Page Content */
        .page-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            letter-spacing: -0.5px;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-color: #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #7f1d1d;
            border-color: #fca5a5;
        }

        /* Cart Grid */
        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        /* Cart Items */
        .cart-items {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table thead {
            background: #f5f5f5;
            border-bottom: 1px solid #e0e0e0;
        }

        .cart-table th {
            padding: 1.2rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
            color: #1a1a1a;
        }

        .cart-table td {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-table tr:last-child td {
            border-bottom: none;
        }

        .cart-table tr:hover {
            background: #fafafa;
        }

        .item-info h4 {
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .item-info p {
            font-size: 0.85rem;
            color: #666;
        }

        .quantity-control {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid #e0e0e0;
            border-radius: 0.4rem;
            text-align: center;
            font-weight: 600;
        }

        .btn-update {
            padding: 0.5rem 1rem;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 0.4rem;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            background: #333;
        }

        .btn-remove {
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            background: none;
            border: none;
            cursor: pointer;
        }

        .btn-remove:hover {
            color: #991b1b;
        }

        .cart-actions {
            padding: 1.5rem;
            border-top: 1px solid #f0f0f0;
        }

        .btn-clear {
            font-size: 0.9rem;
            color: #666;
            text-decoration: none;
            font-weight: 600;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .btn-clear:hover {
            color: #dc2626;
        }

        /* Order Summary */
        .order-summary {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 0.75rem;
            padding: 2rem;
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .summary-title {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
            font-size: 0.95rem;
        }

        .summary-row.total {
            border: none;
            border-top: 2px solid #f0f0f0;
            padding-top: 1rem;
            margin-top: 1rem;
            font-weight: 800;
            font-size: 1.2rem;
            color: #1a1a1a;
        }

        .summary-total-value {
            color: #dc2626;
            font-size: 1.3rem;
        }

        .checkout-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-checkout {
            padding: 1rem;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-checkout:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 26, 26, 0.2);
        }

        .btn-checkout:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .btn-continue {
            padding: 1rem;
            border: 2px solid #e0e0e0;
            background: white;
            color: #1a1a1a;
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-continue:hover {
            border-color: #1a1a1a;
            background: #f5f5f5;
        }

        /* Empty Cart */
        .empty-cart {
            grid-column: 1 / -1;
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 0.75rem;
            padding: 4rem 2rem;
            text-align: center;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: #666;
            margin-bottom: 2rem;
        }

        .btn-back {
            padding: 1rem 2rem;
            background: #1a1a1a;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-back:hover {
            background: #333;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
                top: auto;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .cart-table {
                font-size: 0.85rem;
            }

            .cart-table th,
            .cart-table td {
                padding: 0.8rem;
            }

            .quantity-control {
                flex-wrap: wrap;
            }

            .quantity-input {
                width: 50px;
            }

            .nav-center {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="/" class="nav-brand">Vehlle</a>
            <div class="nav-center">
                <a href="/">Home</a>
                <a href="/shop">Shop</a>
                <a href="/#features">Features</a>
            </div>
            <div class="nav-right">
                <a href="/cart" class="cart-link" style="color: #1a1a1a;">
                    🛒 Cart
                    @php
                        $cartCount = array_sum(session('cart', []));
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
                @auth
                    <a href="/dashboard" class="btn-nav btn-nav-secondary">Dashboard</a>
                    <form method="POST" action="/logout" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-nav btn-nav-primary">Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn-nav btn-nav-secondary">Login</a>
                    <a href="/register" class="btn-nav btn-nav-primary">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="page-content">
        <h1 class="page-title">Shopping Cart</h1>

        @if (session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                ✗ {{ session('error') }}
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="cart-container">
                <!-- Cart Items Table -->
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $productId => $item)
                                <tr>
                                    <td>
                                        <div class="item-info">
                                            <h4>{{ $item['product']->name }}</h4>
                                            @if($item['product']->category)
                                                <p>{{ $item['product']->category }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>₱{{ number_format($item['product']->price, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $productId) }}" method="POST" class="quantity-control">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock ?? 999 }}" class="quantity-input">
                                            <button type="submit" class="btn-update">Update</button>
                                        </form>
                                    </td>
                                    <td>₱{{ number_format($item['subtotal'], 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $productId) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-remove">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="cart-actions">
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear the entire cart?');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-clear">Clear Cart</button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3 class="summary-title">Order Summary</h3>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($cartTotal, 2) }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Items</span>
                        <span>{{ array_sum(session('cart', [])) }}</span>
                    </div>

                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="summary-total-value">₱{{ number_format($cartTotal, 2) }}</span>
                    </div>

                    <div class="checkout-buttons">
                        @auth
                            <a href="{{ route('checkout.checkout') }}" class="btn-checkout">Proceed to Checkout</a>
                        @else
                            <button disabled class="btn-checkout">Proceed to Checkout</button>
                            <p style="text-align: center; font-size: 0.9rem; color: #666; margin: 0;">
                                <a href="{{ route('login') }}" style="color: #1a1a1a; font-weight: 600;">Login</a> or 
                                <a href="{{ route('register') }}" style="color: #1a1a1a; font-weight: 600;">register</a> to checkout
                            </p>
                        @endauth
                        <a href="{{ route('shop.index') }}" class="btn-continue">Continue Shopping</a>
                    </div>
                </div>
            </div>
        @else
            <div class="cart-container">
                <div class="empty-cart">
                    <div class="empty-icon">🛒</div>
                    <h2 class="empty-title">Your cart is empty</h2>
                    <p class="empty-text">Start shopping to add items to your cart!</p>
                    <a href="{{ route('shop.index') }}" class="btn-back">Back to Shop</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Vehlle. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
