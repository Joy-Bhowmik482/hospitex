@extends('includePage')

@section('content')
@php
    $currentUser = auth()->user();
    $canManage = $currentUser->isAdmin() || $currentUser->hasPermission('manage-lab');
    $canEnterResults = $currentUser->isAdmin() || $currentUser->hasPermission('enter-lab-results');
    $canVerifyResults = $currentUser->isAdmin() || $currentUser->hasPermission('verify-lab-results');
@endphp
<main class="mx-auto max-w-6xl space-y-6 p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Order {{ $order->order_no }}</h1>
            <p class="text-slate-700">{{ $order->patient->first_name }} {{ $order->patient->last_name }} | {{ $order->ordered_at->format('Y-m-d H:i') }}</p>
            <p class="mt-1 text-sm text-slate-600">Status: {{ str_replace('_', ' ', ucfirst($order->status)) }} | Requested by {{ $order->requester?->name ?: 'Former user' }}</p>
            @if($order->clinical_notes)<p class="mt-2 text-sm">Clinical notes: {{ $order->clinical_notes }}</p>@endif
        </div>
        <div class="flex gap-2">
            @if($order->status === 'verified')
                <x-print-button :href="route('lab-orders.print', $order)" label="Print final report" class="rounded bg-slate-800 px-4 py-2 text-white" />
            @endif
            @if($canManage && $order->status === 'pending')
                <form method="POST" action="{{ route('lab-orders.cancel', $order) }}">@csrf<button class="rounded border border-red-300 px-4 py-2 text-red-700">Cancel order</button></form>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="rounded border border-red-300 bg-red-50 p-4 text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="space-y-4">
        @foreach($items as $item)
            <section class="space-y-4 rounded-lg bg-white p-5 shadow">
                <div class="flex flex-wrap justify-between gap-2">
                    <h2 class="text-lg font-semibold">{{ $item->test_name_snapshot }} ({{ $item->test_code_snapshot }})</h2>
                    <span class="rounded bg-slate-100 px-3 py-1">{{ ucfirst($item->status) }}</span>
                </div>
                <p class="text-sm text-slate-600">Specimen: {{ $item->specimen_type_snapshot ?: 'Not specified' }} | Reference: {{ $item->reference_range_snapshot ?: 'Not specified' }} {{ $item->unit_snapshot }}</p>
                @if($item->status !== 'pending')
                    <div class="rounded bg-slate-50 p-3">
                        <p><strong>Result:</strong> {{ $item->result_value }} {{ $item->unit_snapshot }}</p>
                        @if($item->result_notes)<p><strong>Notes:</strong> {{ $item->result_notes }}</p>@endif
                        <p class="text-sm text-slate-600">Entered by {{ $item->enteredBy?->name ?: 'Former user' }} at {{ $item->entered_at?->format('Y-m-d H:i') }}</p>
                        @if($item->status === 'verified')
                            <p class="text-sm text-green-800">Verified by {{ $item->verifiedBy?->name ?: 'Former user' }} at {{ $item->verified_at?->format('Y-m-d H:i') }}</p>
                        @else
                            <p class="text-sm font-semibold text-amber-800">Unverified result - not final</p>
                        @endif
                    </div>
                @endif

                @if($canEnterResults && $item->status !== 'verified' && $order->status !== 'cancelled')
                    <form method="POST" action="{{ route('lab-orders.results.store', [$order, $item]) }}" class="grid gap-3 border-t pt-4 md:grid-cols-2">
                        @csrf
                        <label class="block">Result value
                            <input name="result_value" required maxlength="5000" value="{{ old('result_value', $item->result_value) }}" class="mt-1 w-full rounded border p-2">
                        </label>
                        <label class="block">Result notes
                            <input name="result_notes" maxlength="5000" value="{{ old('result_notes', $item->result_notes) }}" class="mt-1 w-full rounded border p-2">
                        </label>
                        <button class="w-fit rounded bg-blue-700 px-4 py-2 text-white">Save as unverified</button>
                    </form>
                @endif

                @if($canVerifyResults && $item->status === 'entered' && $item->entered_by !== $currentUser->id)
                    <form method="POST" action="{{ route('lab-orders.results.verify', [$order, $item]) }}">
                        @csrf
                        <button class="rounded bg-green-700 px-4 py-2 text-white">Verify result</button>
                    </form>
                @elseif($canVerifyResults && $item->status === 'entered')
                    <p class="text-sm text-amber-800">A different user must verify this result.</p>
                @endif
            </section>
        @endforeach
    </div>
    <x-pagination :paginator="$items" label="laboratory results" />
    <a href="{{ route('lab-orders.index') }}" class="inline-block text-blue-700 underline">Back to orders</a>
</main>
@endsection
