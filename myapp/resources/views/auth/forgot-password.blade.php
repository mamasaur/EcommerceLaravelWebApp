<x-guest-layout>
    <div class="mb-6">
        <h2 class="section-title text-center">Reset Password</h2>
        <p class="subtitle text-center">Enter your email to receive a password reset link</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="your@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Google reCAPTCHA -->
        <div class="form-group">
            <div class="g-recaptcha" data-sitekey="{{ config('captcha.sitekey') }}"></div>
            <x-input-error :messages="$errors->get('g-recaptcha-response')" />
        </div>

        <!-- Sliding Puzzle Captcha -->
        <div class="form-group">
            <x-sliding-puzzle-captcha />
            <x-input-error :messages="$errors->get('puzzle_verification_token')" />
        </div>

        <div class="flex flex-col gap-4">
            <button type="submit" class="btn-primary">{{ __('Send Reset Link') }}</button>

            <div class="text-center text-sm">
                <a href="{{ route('login') }}" class="text-link">{{ __('Back to login') }}</a>
            </div>
        </div>
    </form>
</x-guest-layout>
