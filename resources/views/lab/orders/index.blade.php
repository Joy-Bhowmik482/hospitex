@extends('includePage')

@section('content')
<main class="mx-auto max-w-7xl space-y-6 p-6">
    <x-listing-header
        title="Laboratory orders"
        section="Laboratory"
        description="Results remain unverified until reviewed by another authorized user."
        :total="$orders->total()"
        record-label="order"
        :create-url="(auth()->user()->isAdmin() || auth()->user()->hasPermission('manage-lab')) ? route('lab-orders.create') : null"
        create-label="New order"
    />

    @if ($orderFilter === 'active')
        <div class="rounded-lg border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm text-cyan-800" role="status">
            Showing laboratory orders awaiting completion.
            <a href="{{ route('lab-orders.index') }}" class="ml-2 font-semibold underline">View all orders</a>
        </div>
    @elseif ($orderFilter === 'unverified')
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="status">
            Showing orders with results awaiting verification.
            <a href="{{ route('lab-orders.index') }}" class="ml-2 font-semibold underline">View all orders</a>
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-3">Order</th><th class="p-3">Patient</th><th class="p-3">Ordered</th><th class="p-3">Tests</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-t">
                        <td class="p-3">{{ $order->order_no }}</td>
                        <td class="p-3">{{ $order->patient->first_name }} {{ $order->patient->last_name }}</td>
                        <td class="p-3">{{ $order->ordered_at->format('Y-m-d H:i') }}</td>
                        <td class="p-3">{{ $order->items_count }}</td>
                        <td class="p-3">{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                        <td class="p-3"><a class="text-blue-700 underline" href="{{ route('lab-orders.show', $order) }}">Open</a></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="6">No laboratory orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$orders" label="laboratory orders" />
</main>
@endsection
