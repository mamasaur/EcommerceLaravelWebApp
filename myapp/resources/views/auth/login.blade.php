<x-guest-layout>
    <div class="auth-header">
        <h1>Welcome Back</h1>
        <p>Sign in to your Vehlle account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="your@email.com" required autofocus autocomplete="username" />
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-input" placeholder="••••••••" required autocomplete="current-password" />
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="checkbox-container">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me" class="checkbox-label">Remember me</label>
        </div>

        <!-- Google reCAPTCHA -->
        <div class="form-group">
            <div class="g-recaptcha" data-sitekey="{{ config('captcha.sitekey') }}"></div>
            @error('g-recaptcha-response')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sliding Puzzle Captcha -->
        <div class="form-group">
            <x-sliding-puzzle-captcha />
            @error('puzzle_verification_token')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Sign In</button>

        <div class="form-links">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="form-link">Forgot password?</a>
            @endif
            <a href="{{ route('register') }}" class="form-link">Create account</a>
        </div>
    </form>

    <div class="auth-switch">
        Don't have an account? <a href="{{ route('register') }}">Sign up</a>
    </div>
</x-guest-layout>
