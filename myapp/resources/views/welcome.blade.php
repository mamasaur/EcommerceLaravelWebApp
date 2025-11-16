<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vehlle - Premium Appliances & Kitchenware</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                background: #ffffff;
                color: #1a1a1a;
                line-height: 1.6;
            }

            /* Navigation */
            nav {
                position: fixed;
                top: 0;
                width: 100%;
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

            .nav-links {
                display: flex;
                gap: 2rem;
                list-style: none;
            }

            .nav-links a {
                text-decoration: none;
                color: #666;
                font-weight: 500;
                font-size: 0.95rem;
                transition: color 0.3s ease;
            }

            .nav-links a:hover {
                color: #1a1a1a;
            }

            .nav-actions {
                display: flex;
                gap: 1rem;
                align-items: center;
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

            .btn-nav-outline {
                border: 1.5px solid #1a1a1a;
                color: #1a1a1a;
                background: transparent;
            }

            .btn-nav-outline:hover {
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

            /* Hero Section */
            .hero {
                margin-top: 70px;
                min-height: 90vh;
                display: flex;
                align-items: center;
                background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
                position: relative;
                overflow: hidden;
            }

            .hero::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -20%;
                width: 800px;
                height: 800px;
                background: radial-gradient(circle, rgba(26, 26, 26, 0.03) 0%, transparent 70%);
                border-radius: 50%;
            }

            .hero::after {
                content: '';
                position: absolute;
                bottom: -30%;
                left: -15%;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(26, 26, 26, 0.02) 0%, transparent 70%);
                border-radius: 50%;
            }

            .hero-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 2rem;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
                align-items: center;
                position: relative;
                z-index: 2;
            }

            .hero-content h1 {
                font-size: 4rem;
                font-weight: 800;
                line-height: 1.1;
                margin-bottom: 1.5rem;
                letter-spacing: -1px;
            }

            .hero-content .highlight {
                background: linear-gradient(135deg, #1a1a1a, #666);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .hero-content p {
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 2rem;
                line-height: 1.8;
            }

            .hero-buttons {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .btn-primary {
                padding: 1rem 2.5rem;
                background: #1a1a1a;
                color: white;
                border: none;
                border-radius: 0.5rem;
                font-weight: 700;
                font-size: 1rem;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background: #333;
                transform: translateY(-2px);
                box-shadow: 0 10px 30px rgba(26, 26, 26, 0.2);
            }

            .btn-secondary {
                padding: 1rem 2.5rem;
                background: transparent;
                color: #1a1a1a;
                border: 2px solid #1a1a1a;
                border-radius: 0.5rem;
                font-weight: 700;
                font-size: 1rem;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s ease;
            }

            .btn-secondary:hover {
                background: #1a1a1a;
                color: white;
            }

            .hero-visual {
                display: flex;
                align-items: center;
                justify-content: center;
                perspective: 1000px;
            }

            .hero-image {
                width: 100%;
                max-width: 400px;
                height: auto;
                border-radius: 1rem;
                box-shadow: 0 20px 60px rgba(26, 26, 26, 0.15);
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }

            /* Features Section */
            .features {
                padding: 6rem 2rem;
                background: white;
                position: relative;
            }

            .features-container {
                max-width: 1400px;
                margin: 0 auto;
            }

            .section-title {
                font-size: 2.5rem;
                font-weight: 800;
                text-align: center;
                margin-bottom: 1rem;
                letter-spacing: -0.5px;
            }

            .section-subtitle {
                text-align: center;
                color: #666;
                font-size: 1.1rem;
                margin-bottom: 4rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .feature-card {
                padding: 2rem;
                border-radius: 1rem;
                background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
                border: 1px solid #f0f0f0;
                transition: all 0.3s ease;
            }

            .feature-card:hover {
                transform: translateY(-8px);
                border-color: #e0e0e0;
                box-shadow: 0 20px 40px rgba(26, 26, 26, 0.08);
            }

            .feature-icon {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .feature-card h3 {
                font-size: 1.3rem;
                font-weight: 700;
                margin-bottom: 0.8rem;
            }

            .feature-card p {
                color: #666;
                line-height: 1.7;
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
            }

            .footer-content {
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
            }

            .footer-section a:hover {
                color: white;
            }

            .footer-bottom {
                border-top: 1px solid #333;
                padding-top: 2rem;
                color: #999;
                font-size: 0.9rem;
            }

            @media (max-width: 768px) {
                .hero-container {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .hero-content h1 {
                    font-size: 2.5rem;
                }

                .nav-links {
                    display: none;
                }

                .hero {
                    margin-top: 60px;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav>
            <div class="nav-container">
                <a href="/" class="nav-brand">Vehlle</a>
                <ul class="nav-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="/shop">Shop</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="nav-actions">
                    @auth
                        <a href="/dashboard" class="btn-nav btn-nav-outline">Dashboard</a>
                        <form method="POST" action="/logout" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-nav btn-nav-primary">Logout</button>
                        </form>
                    @else
                        <a href="/login" class="btn-nav btn-nav-outline">Login</a>
                        <a href="/register" class="btn-nav btn-nav-primary">Sign Up</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-container">
                <div class="hero-content">
                    <h1>Premium Appliances <span class="highlight">for Modern Living</span></h1>
                    <p>Discover our curated collection of high-end kitchen appliances and kitchenware designed for the discerning home chef.</p>
                    <div class="hero-buttons">
                        @auth
                            <a href="/shop" class="btn-primary">Explore Shop</a>
                            <a href="/cart" class="btn-secondary">View Cart</a>
                        @else
                            <a href="/shop" class="btn-primary">Start Shopping</a>
                            <a href="/register" class="btn-secondary">Create Account</a>
                        @endauth
                    </div>
                </div>
                <div class="hero-visual">
                    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=500&h=500&fit=crop" alt="Premium Kitchen" class="hero-image">
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features" id="features">
            <div class="features-container">
                <h2 class="section-title">Why Choose Vehlle</h2>
                <p class="section-subtitle">Elevate your culinary experience with quality and sophistication</p>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🌟</div>
                        <h3>Premium Selection</h3>
                        <p>Handpicked appliances and kitchenware from the world's leading manufacturers.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">✨</div>
                        <h3>Expert Curation</h3>
                        <p>Every product is selected for quality, durability, and design excellence.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🚚</div>
                        <h3>Fast Shipping</h3>
                        <p>Quick and reliable delivery to get your items when you need them.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💎</div>
                        <h3>Luxury Experience</h3>
                        <p>Premium packaging and white-glove service for every order.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure Payment</h3>
                        <p>Advanced encryption and secure payment processing for peace of mind.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🤝</div>
                        <h3>Expert Support</h3>
                        <p>Dedicated customer service team ready to assist you anytime.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="footer-container">
                <div class="footer-content">
                    <div class="footer-section">
                        <h4>Company</h4>
                        <ul>
                            <li><a href="/about">About Us</a></li>
                            <li><a href="/careers">Careers</a></li>
                            <li><a href="/press">Press</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="/help">Help Center</a></li>
                            <li><a href="/contact">Contact</a></li>
                            <li><a href="/faq">FAQ</a></li>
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
                    <p>&copy; 2025 Vehlle. All rights reserved. | Designed with care for modern homes.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
