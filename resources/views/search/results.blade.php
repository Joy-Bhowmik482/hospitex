@extends('includePage')

@section('title', 'Search | Hospitex')

@section('content')
<section aria-labelledby="search-title">
    <header class="dashboard-intro">
        <div>
            <h1 id="search-title">Search Hospitex</h1>
            @if ($query !== '')
                <p>Results matching <strong>{{ $query }}</strong>.</p>
            @else
                <p>Search patients, staff, appointments, laboratory orders, invoices, inventory, and reports.</p>
            @endif
        </div>
    </header>

    @if ($query === '')
        <div class="dashboard-panel">
            <p class="dashboard-empty">Enter a name, record number, status, or identifier in the search bar above.</p>
        </div>
    @else
        <div class="search-results-grid">
            @foreach ($groups as $group)
                <section class="search-results-panel" aria-labelledby="search-{{ $group['key'] }}">
                    <h2 id="search-{{ $group['key'] }}">
                        {{ $group['title'] }}
                        <span class="text-sm font-normal text-slate-500">({{ $results[$group['key']]->count() }})</span>
                    </h2>
                    @forelse ($results[$group['key']] as $record)
                        @php
                            $label = match ($group['key']) {
                                'patients' => trim($record->first_name . ' ' . $record->last_name),
                                'doctors' => $record->name,
                                'appointments' => $record->appointment_no,
                                'lab_orders' => $record->order_no,
                                'invoices' => $record->invoice_no,
                                'inventory_items' => $record->name,
                                'reports' => $record->name,
                                default => 'Record',
                            };
                            $details = match ($group['key']) {
                                'patients' => $record->email ?: $record->phone,
                                'doctors' => $record->specialization ?: $record->department?->name,
                                'appointments' => trim(($record->patient?->first_name ?? '') . ' ' . ($record->patient?->last_name ?? '')) . ' · ' . $record->status,
                                'lab_orders' => trim(($record->patient?->first_name ?? '') . ' ' . ($record->patient?->last_name ?? '')) . ' · ' . ucfirst(str_replace('_', ' ', $record->status)),
                                'invoices' => trim(($record->patient?->first_name ?? '') . ' ' . ($record->patient?->last_name ?? '')) . ' · ' . $record->status,
                                'inventory_items' => trim(($record->sku ?? '') . ' · ' . $record->unit),
                                'reports' => ucfirst($record->type) . ' report',
                                default => '',
                            };
                        @endphp
                        <a class="search-result" href="{{ route($group['route'], $record) }}">
                            {{ $label }}
                            <span>{{ $details }}</span>
                        </a>
                    @empty
                        <p class="search-empty">No {{ strtolower($group['title']) }} found.</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    @endif
</section>
@endsection
