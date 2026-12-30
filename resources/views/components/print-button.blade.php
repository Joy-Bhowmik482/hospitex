@props([
    'label' => 'Print',
    'href' => null,
    'target' => null,
    'onclick' => 'window.print()',
    'class' => '',
])

@php
    $classes = trim('hospitex-print-button ' . $class);
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($target) target="{{ $target }}" @endif
       class="{{ $classes }}" title="Print" aria-label="Print">
@else
    <button type="button" class="{{ $classes }}" title="Print" aria-label="Print" onclick="{{ $onclick }}">
@endif
    <svg data-print-icon aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <path d="M7 14h10v7H7zM17 11h.01"/>
    </svg>
    <span>{{ $label }}</span>
@if ($href)
    </a>
@else
    </button>
@endif
