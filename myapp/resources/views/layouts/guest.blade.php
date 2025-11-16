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
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @stack('head-scripts')
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
                color: #1a1a1a;
                min-height: 100vh;
            }

            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }

            .auth-wrapper {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
                max-width: 1200px;
                width: 100%;
                align-items: center;
            }

            .auth-visual {
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .auth-visual-content {
                text-align: center;
            }

            .auth-visual-icon {
                font-size: 6rem;
                margin-bottom: 2rem;
            }

            .auth-visual h2 {
                font-size: 2rem;
                font-weight: 800;
                margin-bottom: 1rem;
                letter-spacing: -0.5px;
            }

            .auth-visual p {
                color: #666;
                font-size: 1.1rem;
                line-height: 1.7;
            }

            .auth-form-wrapper {
                background: white;
                padding: 3rem;
                border-radius: 1rem;
                box-shadow: 0 10px 40px rgba(26, 26, 26, 0.1);
                border: 1px solid #f0f0f0;
            }

            .auth-header {
                text-align: center;
                margin-bottom: 2rem;
            }

            .auth-header h1 {
                font-size: 1.8rem;
                font-weight: 800;
                margin-bottom: 0.5rem;
                letter-spacing: -0.3px;
            }

            .auth-header p {
                color: #666;
                font-size: 0.95rem;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-label {
                display: block;
                margin-bottom: 0.6rem;
                font-weight: 600;
                font-size: 0.9rem;
                color: #2c2c2c;
            }

            .form-input {
                width: 100%;
                padding: 0.9rem 1rem;
                border: 1.5px solid #e0e0e0;
                border-radius: 0.5rem;
                font-size: 0.95rem;
                font-family: inherit;
                transition: all 0.3s ease;
                background: white;
            }

            .form-input:focus {
                outline: none;
                border-color: #1a1a1a;
                box-shadow: 0 0 0 3px rgba(26, 26, 26, 0.05);
            }

            .form-input::placeholder {
                color: #999;
            }

            .form-error {
                color: #dc2626;
                font-size: 0.8rem;
                margin-top: 0.4rem;
            }

            .checkbox-container {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 1.5rem;
            }

            .checkbox-container input[type="checkbox"] {
                width: 1.1rem;
                height: 1.1rem;
                border: 1.5px solid #e0e0e0;
                border-radius: 0.3rem;
                cursor: pointer;
                accent-color: #1a1a1a;
            }

            .checkbox-label {
                color: #666;
                font-size: 0.9rem;
                cursor: pointer;
            }

            .btn-primary {
                width: 100%;
                padding: 1rem;
                background: #1a1a1a;
                color: white;
                border: none;
                border-radius: 0.5rem;
                font-weight: 700;
                font-size: 0.95rem;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-bottom: 1rem;
            }

            .btn-primary:hover {
                background: #333;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(26, 26, 26, 0.2);
            }

            .btn-primary:active {
                transform: translateY(0);
            }

            .form-divider {
                text-align: center;
                margin: 2rem 0;
                color: #ccc;
            }

            .form-links {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 0.9rem;
            }

            .form-link {
                color: #1a1a1a;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }

            .form-link:hover {
                color: #666;
            }

            .auth-switch {
                text-align: center;
                margin-top: 2rem;
                padding-top: 2rem;
                border-top: 1px solid #f0f0f0;
                color: #666;
                font-size: 0.9rem;
            }

            .auth-switch a {
                color: #1a1a1a;
                text-decoration: none;
                font-weight: 700;
            }

            .auth-switch a:hover {
                text-decoration: underline;
            }

            .g-recaptcha {
                margin: 1.5rem 0;
            }

            @media (max-width: 768px) {
                .auth-wrapper {
                    grid-template-columns: 1fr;
                }

                .auth-visual {
                    display: none;
                }

                .auth-form-wrapper {
                    padding: 2rem;
                }

                .form-links {
                    flex-direction: column;
                    gap: 0.5rem;
                }
            }
        </style>
    </head>
    <body x-data>
        <div class="auth-container">
            <div class="auth-wrapper">
                <div class="auth-visual">
                    <div class="auth-visual-content">
                        <div class="auth-visual-icon">✨</div>
                        <h2>Welcome to Vehlle</h2>
                        <p>Discover premium appliances and kitchenware for your modern home. Experience luxury at every step.</p>
                    </div>
                </div>

                <div class="auth-form-wrapper">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
