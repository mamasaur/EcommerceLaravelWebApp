<x-guest-layout>
    <div class="mb-6">
        <h2 class="section-title text-center">Set New Password</h2>
        <p class="subtitle text-center">Enter your new password below</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" placeholder="your@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="form-group">
            <x-input-label for="password" :value="__('New Password')" />
            <x-text-input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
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
            <button type="submit" class="btn-primary">{{ __('Reset Password') }}</button>

            <div class="text-center text-sm">
                <a href="{{ route('login') }}" class="text-link">{{ __('Back to login') }}</a>
            </div>
        </div>
    </form>
</x-guest-layout>
