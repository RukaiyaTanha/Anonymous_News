@php
    $isModal = $isModal ?? false;
@endphp

<section class="auth-card {{ $isModal ? 'auth-card--overlay' : '' }}">
    <header class="auth-header">
        <h1>Create account</h1>
        <p>Create your account to submit evidence-based reports and monitor review progress.</p>
    </header>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf
        <input type="hidden" name="auth_form" value="register">

        <div class="auth-field">
            <x-input-label for="register_name" :value="__('Name')" class="auth-label" />
            <x-text-input id="register_name" class="auth-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label for="register_email" :value="__('Email')" class="auth-label" />
            <x-text-input id="register_email" class="auth-input" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label for="register_password" :value="__('Password')" class="auth-label" />

            <div class="auth-password-wrap" x-data="{ showPassword: false }">
                <x-text-input id="register_password" class="auth-input"
                              type="password"
                              x-bind:type="showPassword ? 'text' : 'password'"
                              name="password"
                              required autocomplete="new-password" />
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

        <div class="auth-field">
            <x-input-label for="register_password_confirmation" :value="__('Confirm Password')" class="auth-label" />

            <div class="auth-password-wrap" x-data="{ showPassword: false }">
                <x-text-input id="register_password_confirmation" class="auth-input"
                              type="password"
                              x-bind:type="showPassword ? 'text' : 'password'"
                              name="password_confirmation" required autocomplete="new-password" />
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

            <x-input-error :messages="$errors->get('password_confirmation')" class="auth-error" />
        </div>

        <div class="auth-row actions-row">
            @if($isModal)
                <button type="button" class="auth-link-btn" @click="authModal = 'login'">
                    {{ __('Already registered? Log in') }}
                </button>
            @else
                <a class="auth-link" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
            @endif

            <button type="submit" class="auth-submit auth-submit--register">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</section>
