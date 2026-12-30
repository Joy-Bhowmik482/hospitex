@props([
    'action',
    'href' => null,
    'label' => null,
    'type' => 'button',
    'confirm' => null,
    'permission' => null,
])

@php
    $actionLabels = [
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ];

    if (! array_key_exists($action, $actionLabels)) {
        throw new \InvalidArgumentException('Unsupported action button type: '.$action);
    }

    $label = $label ?: $actionLabels[$action];
    $attributes = $attributes->merge([
        'class' => 'app-icon-only app-record-action app-record-action--'.$action,
        'aria-label' => $label,
        'title' => $label,
        'data-action-type' => $action,
        'data-action-tooltip' => $actionLabels[$action],
    ]);

    if ($confirm) {
        $attributes = $attributes->merge(['data-confirm-message' => $confirm]);
    }

    $canRender = $permission === null || (auth()->user()?->hasPermission($permission) ?? false);
@endphp

@if ($canRender)
    @if ($href)
        <a href="{{ $href }}" {{ $attributes }}>
    @else
        <button type="{{ $type }}" {{ $attributes }}>
    @endif
        <svg class="app-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            @switch($action)
                @case('view')
                    <path d="M2 12s3.7-7 10-7 10 7 10 7-3.7 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                    @break
                @case('edit')
                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>
                    @break
                @case('delete')
                    <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                    @break
            @endswitch
        </svg>
    @if ($href)
        </a>
    @else
        </button>
    @endif
@endif
