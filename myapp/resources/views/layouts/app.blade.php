<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Vehlle') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('scripts')
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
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

            .nav-dropdown {
                position: relative;
            }

            .nav-dropdown-toggle {
                text-decoration: none;
                color: #666;
                font-weight: 500;
                transition: color 0.3s ease;
                display: flex;
                align-items: center;
                gap: 0.3rem;
                cursor: pointer;
            }

            .nav-dropdown-toggle:hover {
                color: #1a1a1a;
            }

            .nav-dropdown-menu {
                position: absolute;
                top: 100%;
                right: 0;
                background: white;
                border: 1px solid #f0f0f0;
                border-radius: 0.5rem;
                min-width: 200px;
                margin-top: 0.5rem;
                box-shadow: 0 10px 30px rgba(26, 26, 26, 0.1);
                opacity: 0;
                visibility: hidden;
                transform: translateY(-10px);
                transition: all 0.3s ease;
            }

            .nav-dropdown:hover .nav-dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .nav-dropdown-menu a {
                display: block;
                padding: 0.75rem 1.5rem;
                color: #666;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .nav-dropdown-menu a:hover {
                background: #f5f5f5;
                color: #1a1a1a;
            }

            /* Page Header */
            .premium-header {
                background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
                border-bottom: 1px solid #f0f0f0;
                padding: 2rem;
            }

            .header-content {
                max-width: 1400px;
                margin: 0 auto;
            }

            /* Main Content */
            main {
                min-height: calc(100vh - 200px);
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
            }

            .footer-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
                margin-bottom: 2rem;
            }

            .footer-section h4 {
                margin-bottom: 1rem;
                font-weight: 700;
            }

            .footer-section ul {
                list-style: none;
            }

            .footer-section a {
                color: #ccc;
                text-decoration: none;
                font-size: 0.9rem;
                transition: color 0.3s ease;
                display: block;
                margin-bottom: 0.5rem;
            }

            .footer-section a:hover {
                color: white;
            }

            .footer-bottom {
                border-top: 1px solid #333;
                padding-top: 2rem;
                text-align: center;
                color: #999;
                font-size: 0.9rem;
            }

            @media (max-width: 768px) {
                .nav-center {
                    display: none;
                }

                .nav-container {
                    flex-wrap: wrap;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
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
                        <a href="/cart" class="cart-link">
                            🛒 Cart
                            @php
                                $cartCount = array_sum(session('cart', []));
                            @endphp
                            @if($cartCount > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                        @auth
                            <div class="nav-dropdown">
                                <span class="nav-dropdown-toggle">👤 {{ Auth::user()->name }}</span>
                                <div class="nav-dropdown-menu">
                                    <a href="/dashboard">Dashboard</a>
                                    <a href="/profile">Profile</a>
                                    <a href="/orders">Orders</a>
                                    <form method="POST" action="/logout" style="margin: 0;">
                                        @csrf
                                        <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1.5rem; background: none; border: none; color: #666; font-weight: 500; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='#f5f5f5'; this.style.color='#1a1a1a'" onmouseout="this.style.background='transparent'; this.style.color='#666'">Logout</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="/login" class="btn-nav btn-nav-secondary">Login</a>
                            <a href="/register" class="btn-nav btn-nav-primary">Sign Up</a>
                        @endauth
                    </div>
                </div>
            </nav>

            <!-- Page Header -->
            @isset($header)
                <header class="premium-header">
                    <div class="header-content">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Main Content -->
            <main>
                {{ $slot ?? '' }}
            </main>
        </div>

        <!-- Footer -->
        <footer>
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-section">
                        <h4>Shop</h4>
                        <ul>
                            <li><a href="/shop">All Products</a></li>
                            <li><a href="/shop">Appliances</a></li>
                            <li><a href="/shop">Kitchenware</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="/help">Help Center</a></li>
                            <li><a href="/contact">Contact Us</a></li>
                            <li><a href="/faq">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Company</h4>
                        <ul>
                            <li><a href="/about">About Us</a></li>
                            <li><a href="/careers">Careers</a></li>
                            <li><a href="/press">Press</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Legal</h4>
                        <ul>
                            <li><a href="/privacy">Privacy Policy</a></li>
                            <li><a href="/terms">Terms of Service</a></li>
                            <li><a href="/security">Security</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2025 Vehlle. All rights reserved. | Premium appliances for modern living.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
