@extends('includePage2')

@section('contentTitle', 'Sign in | Hospitex')

@section('content')
<div class="auth-shell">
    <aside class="auth-aside">
        <div>
            <x-hospitex-wordmark href="{{ route('login') }}" inverse />
        </div>
        <div class="auth-aside-copy">
            <h1>Care teams, connected.</h1>
            <p>Manage patient care and hospital operations in one clear, dependable workspace.</p>
        </div>
        <x-hospitex-care-illustration class="auth-illustration" />
        <p class="auth-aside-footnote">A smarter way to manage healthcare.</p>
    </aside>

    <section class="auth-content" aria-labelledby="login-title">
        <div class="auth-mobile-brand"><x-hospitex-wordmark href="{{ route('login') }}" /></div>
        <h2 id="login-title">Welcome back</h2>
        <p class="auth-subtitle">Sign in to continue to your Hospitex workspace.</p>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800" role="alert">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="auth-form" data-loading-form>
            @csrf
            <div class="auth-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       autocomplete="username" inputmode="email" required autofocus>
            </div>

            <div class="auth-field">
                <div class="auth-password-row">
                    <label for="password">Password</label>
                    <button class="password-toggle" type="button" data-password-toggle data-target="password"
                            aria-label="Show password" aria-pressed="false">Show</button>
                </div>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="auth-submit" data-loading-label="Signing in...">Sign in</button>
        </form>

        <p class="auth-footer">
            New to Hospitex?
            <a class="auth-link" href="{{ route('register') }}">Create an account</a>
        </p>
    </section>
</div>
@endsection
