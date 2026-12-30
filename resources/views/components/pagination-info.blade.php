@props(['paginator', 'label' => 'records'])

@php($label = \Illuminate\Support\Str::plural($label, $paginator->total()))

@if ($paginator->total() === 0)
    <p class="listing-pagination-info" role="status" aria-live="polite">No records found.</p>
@else
    <p class="listing-pagination-info" role="status" aria-live="polite">
        Showing <span>{{ number_format($paginator->firstItem()) }}–{{ number_format($paginator->lastItem()) }}</span>
        of <span>{{ number_format($paginator->total()) }}</span> {{ $label }}
    </p>
@endif
