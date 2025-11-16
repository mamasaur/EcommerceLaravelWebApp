<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'puzzle_verification_token' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $verificationData = Cache::get("puzzle_verified_{$value}");
                    
                    if (!$verificationData || !is_array($verificationData)) {
                        $fail('Please complete the puzzle verification.');
                        return;
                    }

                    // Verify the verification is recent (within last 5 minutes)
                    if (now()->timestamp - $verificationData['verified_at'] > 300) {
                        Cache::forget("puzzle_verified_{$value}");
                        $fail('Puzzle verification expired. Please verify again.');
                        return;
                    }

                    // Verify the IP matches to prevent token reuse
                    if ($verificationData['client_ip'] !== request()->ip()) {
                        $fail('Invalid verification. Please try again.');
                        return;
                    }
                },
            ],
            'g-recaptcha-response' => [
                'required',
                function ($attribute, $value, $fail) {
                    $response = Http::asForm()->withoutVerifying()->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => config('captcha.secret'),
                        'response' => $value,
                        'remoteip' => $this->ip(),
                    ]);

                    $body = $response->json();

                    if (empty($body['success']) || $body['success'] !== true) {
                        $fail('reCAPTCHA verification failed. Please try again.');
                    }
                },
            ],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
