@props([
    'title',
    'description',
    'section',
    'total' => null,
    'recordLabel' => 'records',
    'secondaryUrl' => null,
    'secondaryLabel' => null,
    'createUrl' => null,
    'createLabel' => null,
])

@php($countLabel = \Illuminate\Support\Str::plural($recordLabel, $total))

<header class="listing-page-header">
    <nav class="listing-breadcrumbs" aria-label="Breadcrumb">
        <ol>
            <li><a href="{{ route('dashboard') }}">Overview</a></li>
            <li aria-hidden="true">/</li>
            <li>{{ $section }}</li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ $title }}</li>
        </ol>
    </nav>

    <div class="listing-page-heading">
        <div class="listing-page-copy">
            <span class="listing-page-eyebrow">{{ $section }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>

        <div class="listing-page-actions">
            @if ($total !== null)
                <div class="listing-header-total" aria-label="{{ number_format($total) }} {{ $countLabel }}">
                    <strong>{{ number_format($total) }}</strong>
                    <span>{{ $countLabel }}</span>
                </div>
            @endif

            @if ($secondaryUrl && $secondaryLabel)
                <a class="listing-secondary-action" href="{{ $secondaryUrl }}">{{ $secondaryLabel }}</a>
            @endif

            @if ($createUrl && $createLabel)
                <a class="listing-primary-action" href="{{ $createUrl }}">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>{{ $createLabel }}</span>
                </a>
            @endif

            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    </div>
</header>
