<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hospitex | Healthcare Management')</title>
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
    @include('components.list-system')
</head>
@php
    $currentUser = auth()->user();
    $currentRouteName = request()->route()?->getName();
    $isListPage = is_string($currentRouteName)
        && (str_ends_with($currentRouteName, '.index') || str_ends_with($currentRouteName, '.list'));
    $isAdmin = $currentUser?->isAdmin() ?? false;
    $canAccess = fn (string $permission): bool => $currentUser?->hasPermission($permission) ?? false;
    $roleLabel = $currentUser?->roles()->pluck('name')->join(', ') ?: 'Account';
    $operationalAttention = $operationalAttention ?? collect();
    $attentionCount = $operationalAttention
        ->sum('value');
    $canAccessAny = fn (array $permissions): bool => $isAdmin
        || collect($permissions)->contains(fn (string $permission): bool => $canAccess($permission));
    $primaryNavigation = collect([
        ['label' => 'Overview', 'icon' => 'overview', 'route' => 'dashboard', 'permissions' => ['view-dashboard']],
        ['label' => 'Patients', 'icon' => 'patient', 'route' => 'patients.index', 'permissions' => ['manage-patients']],
        ['label' => 'Appointments', 'icon' => 'calendar', 'route' => 'appointments.index', 'permissions' => ['manage-appointments']],
        ['label' => 'Care & beds', 'icon' => 'bed', 'route' => 'admissions.index', 'permissions' => ['manage-wards']],
        ['label' => 'Laboratory', 'icon' => 'laboratory', 'route' => 'lab-orders.index', 'permissions' => ['view-lab-reports', 'manage-lab', 'enter-lab-results', 'verify-lab-results']],
        ['label' => 'Billing', 'icon' => 'billing', 'route' => 'invoices.index', 'permissions' => ['manage-billing']],
        ['label' => 'Inventory', 'icon' => 'inventory', 'route' => 'inventory-items.index', 'permissions' => ['manage-inventory']],
        ['label' => 'Reports', 'icon' => 'report', 'route' => 'reports.index', 'permissions' => ['manage-reports', 'view-reports']],
        ['label' => 'Administration', 'icon' => 'settings', 'route' => 'users.index', 'admin' => true],
    ])->filter(function (array $item) use ($isAdmin, $canAccessAny): bool {
        return ($item['admin'] ?? false) ? $isAdmin : $canAccessAny($item['permissions']);
    })->map(function (array $item): array {
        $item['url'] = route($item['route']);

        return $item;
    })->values();
@endphp
@if (request()->routeIs('dashboard'))
<body class="font-sans">
@else
<body class="font-sans hospitex-type">
@endif
    <a class="skip-link" href="#main-content">Skip to main content</a>
    @include('components.notifications')

    <header class="app-header">
        <div class="app-header-inner">
            <div class="app-brand">
                <x-hospitex-wordmark href="{{ route('dashboard') }}" />
            </div>

            @if ($currentUser && Route::has('search'))
                <form action="{{ route('search') }}" method="GET" class="global-search" role="search">
                    <label class="sr-only" for="global-search">Search Hospitex records</label>
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                    <input id="global-search" name="q" type="search" value="{{ request('q') }}"
                           placeholder="Search patients, appointments, reports..."
                           autocomplete="off" maxlength="100">
                    <button type="submit">Search</button>
                </form>
            @else
                <div></div>
            @endif

            <div class="app-header-actions">
                @if ($currentUser)
                    @if ($operationalAttention->isNotEmpty())
                        <details class="operational-attention-menu">
                            <summary class="header-alert-link operational-attention-trigger"
                                     aria-label="Operational attention: {{ $attentionCount }} items"
                                     title="Operational attention">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" />
                            </svg>
                            @if ($attentionCount > 0)
                                <span data-action-icon-badge class="header-alert-count" aria-hidden="true">{{ $attentionCount > 99 ? '99+' : $attentionCount }}</span>
                            @endif
                            </summary>
                            <div class="operational-attention-panel">
                                <h2>Operational attention</h2>
                                @if ($attentionCount > 0)
                                    <ul>
                                        @foreach ($operationalAttention as $item)
                                            <li>
                                                <a href="{{ $item['url'] }}">
                                                    <span>
                                                        <strong>{{ $item['label'] }}</strong>
                                                        <small>{{ $item['detail'] }}</small>
                                                    </span>
                                                    <span class="operational-attention-item-count">{{ $item['value'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="operational-attention-empty">No operational items need attention.</p>
                                @endif
                            </div>
                        </details>
                    @endif
                    <x-print-button />
                    <button class="theme-toggle" type="button" data-theme-toggle
                            aria-label="Switch to night mode" aria-pressed="false" title="Switch to night mode">
                        <svg class="theme-toggle-moon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.2 15.6A8.5 8.5 0 0 1 8.4 3.8 8.5 8.5 0 1 0 20.2 15.6Z"/>
                        </svg>
                        <svg class="theme-toggle-sun" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                        </svg>
                    </button>
                    <details class="profile-menu">
                        <summary aria-label="Open account menu">
                            <span class="profile-avatar" aria-hidden="true">{{ mb_substr($currentUser->name, 0, 1) }}</span>
                            <span class="profile-label">
                                <strong>{{ $currentUser->name }}</strong>
                                <span>{{ $roleLabel }}</span>
                            </span>
                            <svg aria-hidden="true" width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.2 7.5a.75.75 0 0 1 1.06 0L10 11.19l3.74-3.7a.75.75 0 1 1 1.05 1.07l-4.27 4.22a.75.75 0 0 1-1.05 0L5.2 8.56a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
                            </svg>
                        </summary>
                        <div class="profile-menu-panel">
                            <p class="mb-1 font-semibold">{{ $currentUser->name }}</p>
                            <p class="mb-4 text-sm text-slate-500">{{ $currentUser->email }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="app-button-primary w-full">Sign out</button>
                            </form>
                        </div>
                    </details>
                @endif
            </div>
        </div>
        <nav class="app-nav" aria-label="Primary navigation">
            <div class="app-nav-inner">
                @foreach ($primaryNavigation as $item)
                    @php
                        $activePattern = str_ends_with($item['route'], '.index')
                            ? str_replace('.index', '.*', $item['route'])
                            : $item['route'];
                        $isCurrent = request()->routeIs($activePattern);
                    @endphp
                    <a class="app-nav-link gap-1{{ $isCurrent ? ' is-active' : '' }}"
                       href="{{ $item['url'] }}"
                       @if ($isCurrent) aria-current="page" @endif>
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            @switch($item['icon'])
                                @case('overview')
                                    <path d="M4 19V5m0 14h16M7 15l4-4 3 3 5-6"/>
                                    @break
                                @case('patient')
                                    <circle cx="12" cy="8" r="3.5"/>
                                    <path d="M4 21a8 8 0 0 1 16 0"/>
                                    @break
                                @case('calendar')
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 11h18"/>
                                    @break
                                @case('bed')
                                    <path d="M3 20v-9M3 16h18v4M21 13v7"/>
                                    <circle cx="7" cy="12" r="2"/>
                                    <path d="M10 13h8a3 3 0 0 1 3 3"/>
                                    @break
                                @case('laboratory')
                                    <path d="M9 3h6M10 3v6l-5.5 9.2A1.8 1.8 0 0 0 6 21h12a1.8 1.8 0 0 0 1.5-2.8L14 9V3M7.5 15h9"/>
                                    @break
                                @case('billing')
                                    <path d="M5 3h14v18l-3-2-4 2-4-2-3 2zM8 8h8M8 12h8M8 16h4"/>
                                    @break
                                @case('inventory')
                                    <path d="m3 7 9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/>
                                    @break
                                @case('report')
                                    <path d="M4 20V11M10 20V4M16 20v-7M22 20V8M2 20h21"/>
                                    @break
                                @case('settings')
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8z"/>
                                    @break
                            @endswitch
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main-content" class="app-main{{ $isListPage ? ' app-list-view' : '' }}">
        @include('components.print.branding')
        @yield('content')
    </main>

    <footer class="app-footer">© {{ date('Y') }} Hospitex · Healthcare Management System</footer>

    @stack('scripts')
    @include('components.action-icons')
    @vite('resources/js/print.js')
</body>
</html>
