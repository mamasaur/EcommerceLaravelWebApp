<x-guest-layout>
    <div class="auth-header">
        <h1>Create Account</h1>
        <p>Join Vehlle for premium shopping experience</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="John Doe" required autofocus autocomplete="name" />
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="your@email.com" required autocomplete="username" />
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-input" placeholder="••••••••" required autocomplete="new-password" />
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" placeholder="••••••••" required autocomplete="new-password" />
            @error('password_confirmation')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- reCAPTCHA -->
        <div class="form-group">
            {!! app('captcha')->renderJs() !!}
            {!! app('captcha')->display() !!}
            @if ($errors->has('g-recaptcha-response'))
                <div class="form-error">{{ $errors->first('g-recaptcha-response') }}</div>
            @endif
        </div>

        <button type="submit" class="btn-primary">Create Account</button>
    </form>

    <div class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
</x-guest-layout>
