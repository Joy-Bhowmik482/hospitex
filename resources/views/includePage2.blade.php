<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('contentTitle', 'Hospitex | Healthcare Management')</title>
    <meta name="theme-color" content="#123b35">
    @include('components.theme-script')
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#197c6b',
                        secondary: '#123b35',
                        darknav: '#123b35'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui']
                    }
                }
            }
        };
    </script>
    @include('components.design-system')
    @include('components.form-system')
    @include('components.typography')
</head>
<body class="auth-page hospitex-type">
    @include('components.notifications')
    <main id="main-content" class="w-full">
        @yield('content')
    </main>
    @stack('scripts')
    @include('components.action-icons')
    <script>
        document.addEventListener('click', function (event) {
            const toggle = event.target.closest('[data-password-toggle]');
            if (!toggle) {
                return;
            }

            const input = document.getElementById(toggle.dataset.target);
            if (!input) {
                return;
            }

            const isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            const label = isVisible ? 'Show password' : 'Hide password';
            toggle.setAttribute('aria-label', label);
            window.refreshActionIcon(toggle, label);
            toggle.setAttribute('aria-pressed', String(!isVisible));
        });

        document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const button = form.querySelector('[data-loading-label]');
                if (button) {
                    button.disabled = true;
                    button.classList.add('is-loading');
                    window.refreshActionIcon(button, button.dataset.loadingLabel);
                }
            });
        });
    </script>
</body>
</html>
