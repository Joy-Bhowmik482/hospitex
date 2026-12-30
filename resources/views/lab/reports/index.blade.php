@extends('includePage')

@section('content')
<main class="mx-auto max-w-7xl space-y-6 p-6">
    <x-listing-header
        title="Laboratory Report"
        description="Counts are calculated from stored orders and result-verification states."
        section="Reports"
        :total="$report['data']['orders']->total()"
        record-label="laboratory order"
    />

    <form method="GET" action="{{ route('reports.lab') }}" class="grid gap-3 rounded-lg bg-white p-4 shadow md:grid-cols-3">
        <label>Period
            <select name="date_range" class="mt-1 w-full rounded border p-2">
                <option value="">All time</option>
                @foreach(['today' => 'Today', 'yesterday' => 'Yesterday', 'last7days' => 'Last 7 days', 'last30days' => 'Last 30 days', 'thismonth' => 'This month', 'lastmonth' => 'Last month', 'thisyear' => 'This year'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('date_range') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Start date<input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 w-full rounded border p-2"></label>
        <label>End date<input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 w-full rounded border p-2"></label>
        <label>Ordering doctor
            <select name="doctor_id" class="mt-1 w-full rounded border p-2">
                <option value="">All doctors</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected((string) request('doctor_id') === (string) $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Department
            <select name="department_id" class="mt-1 w-full rounded border p-2">
                <option value="">All departments</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Test type
            <select name="test_type" class="mt-1 w-full rounded border p-2">
                <option value="">All tests</option>
                @foreach($testTypes as $testType)
                    <option value="{{ $testType->code }}" @selected(request('test_type') === $testType->code)>{{ $testType->name }} ({{ $testType->code }})</option>
                @endforeach
            </select>
        </label>
        <div class="self-end"><button class="rounded bg-blue-700 px-4 py-2 text-white">Filter</button></div>
    </form>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach(['total_orders' => 'Total orders', 'pending_orders' => 'Pending orders', 'in_progress_orders' => 'In progress', 'verified_orders' => 'Verified orders', 'pending_results' => 'Pending results', 'unverified_results' => 'Unverified results', 'verified_results' => 'Verified results'] as $key => $label)
            <div class="rounded-lg bg-white p-4 shadow"><p class="text-sm text-slate-600">{{ $label }}</p><p class="text-2xl font-bold">{{ number_format($report['summary'][$key]) }}</p></div>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-3">Order</th><th class="p-3">Patient</th><th class="p-3">Ordered</th><th class="p-3">Tests</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
            <tbody>
                @forelse($report['data']['orders'] as $order)
                    <tr class="border-t">
                        <td class="p-3">{{ $order->order_no }}</td>
                        <td class="p-3">{{ $order->patient->first_name }} {{ $order->patient->last_name }}</td>
                        <td class="p-3">{{ $order->ordered_at->format('Y-m-d H:i') }}</td>
                        <td class="p-3">{{ $order->items->count() }}</td>
                        <td class="p-3">{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                        <td class="p-3"><a class="text-blue-700 underline" href="{{ route('lab-orders.show', $order) }}">Open order</a></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="6">No laboratory orders match this report.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$report['data']['orders']" label="laboratory orders" />
</main>
@endsection
