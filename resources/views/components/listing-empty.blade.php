@props([
    'title',
    'description',
    'actionUrl' => null,
    'actionLabel' => null,
])

<section class="listing-empty-state" role="status" aria-live="polite">
    <span class="listing-empty-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 5h16v14H4z"/>
            <path d="M8 9h8M8 13h5"/>
        </svg>
    </span>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    @if ($actionUrl && $actionLabel)
        <a class="listing-primary-action" href="{{ $actionUrl }}">{{ $actionLabel }}</a>
    @endif
</section>
