@php
    $isModal = $isModal ?? false;
@endphp

<section class="auth-card {{ $isModal ? 'auth-card--overlay' : '' }}">
    <header class="auth-header">
        <h1>Welcome back</h1>
        <p>Sign in to manage reports, track moderation, and follow verified updates.</p>
    </header>

    <x-auth-session-status class="auth-status" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <input type="hidden" name="auth_form" value="login">

        <div class="auth-field">
            <x-input-label for="login_email" :value="__('Email')" class="auth-label" />
            <x-text-input id="login_email" class="auth-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label for="login_password" :value="__('Password')" class="auth-label" />

            <div class="auth-password-wrap" x-data="{ showPassword: false }">
                <x-text-input id="login_password" class="auth-input"
                              type="password"
                              x-bind:type="showPassword ? 'text' : 'password'"
                              name="password"
                              required autocomplete="current-password" />
                <button type="button" class="auth-password-toggle"
                        aria-label="{{ __('Toggle password visibility') }}"
                        x-bind:aria-pressed="showPassword"
                        @click="showPassword = !showPassword">
                    <svg x-show="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-cloak x-show="showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 3 18 18" />
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.9" />
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.5 10.5 0 0 0 4-.8" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <div class="auth-row remember-row">
            <label for="remember_me" class="remember-label">
                <input id="remember_me" type="checkbox" class="remember-checkbox" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if($isModal)
                <button type="button" class="auth-link-btn" @click="authModal = 'register'">
                    {{ __('Need an account? Register') }}
                </button>
            @endif
        </div>

        <div class="auth-row actions-row">
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="auth-submit auth-submit--login">
                {{ __('Log in') }}
            </button>
        </div>

        @if(! $isModal && Route::has('register'))
            <p class="auth-note auth-foot-note">
                {{ __('New here?') }}
                <a class="auth-link" href="{{ route('register') }}">{{ __('Create an account') }}</a>
            </p>
        @endif
    </form>
</section>
