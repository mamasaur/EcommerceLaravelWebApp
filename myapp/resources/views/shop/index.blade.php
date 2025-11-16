<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Vehlle</title>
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
            padding: 3rem 2rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .page-header p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Category Section */
        .category-section {
            margin-bottom: 4rem;
        }

        .category-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
            letter-spacing: -0.3px;
        }

        .category-title .badge {
            display: inline-block;
            background: #1a1a1a;
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-left: 1rem;
            vertical-align: middle;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .product-card {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: #e0e0e0;
            box-shadow: 0 15px 40px rgba(26, 26, 26, 0.1);
        }

        .product-image-wrapper {
            width: 100%;
            height: 280px;
            overflow: hidden;
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 1rem;
        }

        .product-image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(26, 26, 26, 0) 0%, rgba(26, 26, 26, 0.05) 100%);
        }

        .product-info {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #999;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            align-self: flex-start;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.6rem;
            color: #1a1a1a;
            line-height: 1.4;
            min-height: 2.8em;
        }

        .product-description {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 1.2rem;
            line-height: 1.5;
            flex: 1;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f0f0f0;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            white-space: nowrap;
        }

        .btn-add-to-cart {
            flex: 1;
            padding: 0.75rem 1rem;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 0.4rem;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 100px;
        }

        .btn-add-to-cart:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 26, 26, 0.2);
        }

        .btn-add-to-cart:active {
            transform: translateY(0);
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h4 {
            margin-bottom: 1rem;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
            display: block;
            margin-bottom: 0.6rem;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 2rem;
            text-align: center;
            color: #999;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }

            .nav-center {
                display: none;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 1rem;
            }

            .product-image-wrapper {
                height: 200px;
            }

            .product-name {
                font-size: 0.9rem;
                min-height: auto;
            }

            .product-price {
                font-size: 1.1rem;
            }

            .category-title {
                font-size: 1.5rem;
            }

            .page-content {
                padding: 2rem 1rem;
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
        <div class="page-header">
            <h1>Premium Shop</h1>
            <p>Curated collection of high-end appliances and kitchenware</p>
        </div>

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

        <!-- APPLIANCES Section -->
        <div class="category-section">
            <h2 class="category-title">
                APPLIANCES
                <span class="badge">4 Products</span>
            </h2>
            
            <div class="products-grid">
                <!-- Panasonic Rice Cooker -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://m.media-amazon.com/images/I/61bJz7sFz9L._SL1500_.jpg" alt="Panasonic SRCEZ18 Rice Cooker" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">APPLIANCES</div>
                        <div class="product-name">Panasonic SRCEZ18</div>
                        <div class="product-description">Premium rice cooker with advanced heating technology</div>
                        <div class="product-footer">
                            <div class="product-price">₱3,349</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="1">
                                <input type="hidden" name="product_name" value="Panasonic SRCEZ18">
                                <input type="hidden" name="product_price" value="3349">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Nutribullet Blender -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://nutribullet.ph/cdn/shop/files/nutribullet600motorbaseC.jpg?v=1717477489&width=1200" alt="Nutribullet 600 Motorbase" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">APPLIANCES</div>
                        <div class="product-name">Nutribullet® 600 Motorbase</div>
                        <div class="product-description">Powerful blender in Nickel finish, perfect for smoothies</div>
                        <div class="product-footer">
                            <div class="product-price">₱3,000</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="2">
                                <input type="hidden" name="product_name" value="Nutribullet 600 Motorbase">
                                <input type="hidden" name="product_price" value="3000">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Hanabishi Oven -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://myhanabishi.com/cdn/shop/files/HEO12SS.jpg?v=1751515571" alt="Hanabishi Electric Oven" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">APPLIANCES</div>
                        <div class="product-name">Hanabishi Electric Oven 120L</div>
                        <div class="product-description">Large capacity electric oven for professional baking</div>
                        <div class="product-footer">
                            <div class="product-price">₱13,680</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="3">
                                <input type="hidden" name="product_name" value="Hanabishi Electric Oven 120L">
                                <input type="hidden" name="product_price" value="13680">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Toshiba Refrigerator -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://i0.wp.com/jnrappliances.com.ph/wp-content/uploads/2024/02/45.png?fit=1080%2C1080&ssl=1" alt="Toshiba Refrigerator" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">APPLIANCES</div>
                        <div class="product-name">TOSHIBA GR-RT252WE(52)</div>
                        <div class="product-description">Advanced refrigerator with energy-saving technology</div>
                        <div class="product-footer">
                            <div class="product-price">₱15,795</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="4">
                                <input type="hidden" name="product_name" value="TOSHIBA GR-RT252WE(52)">
                                <input type="hidden" name="product_price" value="15795">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KITCHENWARE Section -->
        <div class="category-section">
            <h2 class="category-title">
                KITCHENWARE
                <span class="badge">4 Products</span>
            </h2>
            
            <div class="products-grid">
                <!-- Cookware Set -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://www.ikea.com/ph/en/images/products/annons-5-piece-cookware-set-glass-stainless-steel__43510_pe139263_s5.jpg?f=xl" alt="ANNONS Cookware Set" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">KITCHENWARE</div>
                        <div class="product-name">ANNONS 5-Piece Cookware Set</div>
                        <div class="product-description">Glass and stainless steel cookware for every kitchen</div>
                        <div class="product-footer">
                            <div class="product-price">₱699</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="5">
                                <input type="hidden" name="product_name" value="ANNONS 5-Piece Cookware Set">
                                <input type="hidden" name="product_price" value="699">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Chef's Knife -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://www.ikea.com/ph/en/images/products/ikea-365-chefs-knife-stainless-steel__0710374_pe727502_s5.jpg?f=xl" alt="Chef's Knife" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">KITCHENWARE</div>
                        <div class="product-name">Chef's Knife, Stainless Steel</div>
                        <div class="product-description">Professional 20cm chef's knife for precise cutting</div>
                        <div class="product-footer">
                            <div class="product-price">₱799</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="6">
                                <input type="hidden" name="product_name" value="Chef's Knife">
                                <input type="hidden" name="product_price" value="799">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Glass Food Container -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://www.ikea.com/ph/en/images/products/ikea-365-food-container-with-lid-rectangular-glass-plastic__0594322_pe675641_s5.jpg?f=xl" alt="Food Container" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">KITCHENWARE</div>
                        <div class="product-name">Food Container with Lid</div>
                        <div class="product-description">Rectangular glass and plastic 1.0L food storage container</div>
                        <div class="product-footer">
                            <div class="product-price">₱199</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="7">
                                <input type="hidden" name="product_name" value="Food Container with Lid">
                                <input type="hidden" name="product_price" value="199">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Non-Stick Frying Pan -->
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="https://www.ikea.com/ph/en/images/products/ikea-365-frying-pan-stainless-steel-non-stick-coating__1275925_pe930754_s5.jpg?f=xl" alt="Non-Stick Frying Pan" class="product-image">
                        <div class="product-image-overlay"></div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">KITCHENWARE</div>
                        <div class="product-name">Frying Pan, Non-Stick</div>
                        <div class="product-description">20cm stainless steel pan with non-stick coating</div>
                        <div class="product-footer">
                            <div class="product-price">₱399</div>
                            <form action="/cart/add" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="product_id" value="8">
                                <input type="hidden" name="product_name" value="Frying Pan Non-Stick">
                                <input type="hidden" name="product_price" value="399">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add-to-cart">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                <p>&copy; 2025 Vehlle. Premium appliances and kitchenware for modern living.</p>
            </div>
        </div>
    </footer>
</body>
</html>
