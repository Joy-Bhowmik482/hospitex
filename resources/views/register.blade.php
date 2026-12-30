@extends('includePage2')

@section('contentTitle', 'Create account | Hospitex')

@section('content')
<div class="auth-shell">
    <aside class="auth-aside">
        <div>
            <x-hospitex-wordmark href="{{ route('register') }}" inverse />
        </div>
        <div class="auth-aside-copy">
            <h1>Better workflows start here.</h1>
            <p>Create your Hospitex account to work with the hospital's shared operational workspace.</p>
        </div>
        <x-hospitex-care-illustration class="auth-illustration" />
        <p class="auth-aside-footnote">New active accounts currently have full application access.</p>
    </aside>

    <section class="auth-content" aria-labelledby="register-title">
        <div class="auth-mobile-brand"><x-hospitex-wordmark href="{{ route('register') }}" /></div>
        <h2 id="register-title">Create your account</h2>
        <p class="auth-subtitle">Enter your details to get started.</p>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800" role="alert">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" class="auth-form" data-loading-form>
            @csrf
            <div class="auth-field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       autocomplete="name" maxlength="255" required>
            </div>

            <div class="auth-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       autocomplete="email" inputmode="email" required>
            </div>

            <div class="auth-field">
                <div class="auth-password-row">
                    <label for="password">Password</label>
                    <button class="password-toggle" type="button" data-password-toggle data-target="password"
                            aria-label="Show password" aria-pressed="false">Show</button>
                </div>
                <input id="password" name="password" type="password" minlength="8"
                       autocomplete="new-password" aria-describedby="password-requirements" required>
                <span id="password-requirements" class="auth-help">Use at least 8 characters.</span>
            </div>

            <div class="auth-field">
                <div class="auth-password-row">
                    <label for="password_confirmation">Confirm password</label>
                    <button class="password-toggle" type="button" data-password-toggle data-target="password_confirmation"
                            aria-label="Show password" aria-pressed="false">Show</button>
                </div>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8"
                       autocomplete="new-password" required>
            </div>

            <button type="submit" class="auth-submit" data-loading-label="Creating account...">Create account</button>
        </form>

        <p class="auth-footer">
            Already have an account?
            <a class="auth-link" href="{{ route('login') }}">Sign in</a>
        </p>
    </section>
</div>
@endsection
