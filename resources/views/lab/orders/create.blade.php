@extends('includePage')

@section('content')
<main class="mx-auto max-w-4xl space-y-6 p-6">
    <h1 class="text-2xl font-bold text-slate-900">Create laboratory order</h1>
    @if($errors->any())
        <div class="rounded border border-red-300 bg-red-50 p-4 text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('lab-orders.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow">
        @csrf
        <label class="block">Patient
            <select name="patient_id" required class="mt-1 w-full rounded border p-2">
                <option value="">Select a patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>{{ $patient->first_name }} {{ $patient->last_name }} ({{ $patient->email }})</option>
                @endforeach
            </select>
        </label>
        <label class="block">Ordering doctor (optional)
            <select name="doctor_id" class="mt-1 w-full rounded border p-2">
                <option value="">Not specified</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
            </select>
        </label>
        <fieldset class="space-y-2">
            <legend class="font-semibold">Tests to order</legend>
            @forelse($tests as $test)
                <label class="flex items-start gap-2 rounded border p-3">
                    <input type="checkbox" name="test_ids[]" value="{{ $test->id }}" @checked(in_array($test->id, old('test_ids', [])))>
                    <span><strong>{{ $test->name }}</strong> ({{ $test->code }})<br><span class="text-sm text-slate-600">{{ $test->specimen_type ?: 'Specimen unspecified' }}; reference {{ $test->reference_range ?: 'not specified' }} {{ $test->unit }}</span></span>
                </label>
            @empty
                <p class="text-slate-600">Create an active test in the catalog before placing an order.</p>
            @endforelse
        </fieldset>
        <label class="block">Clinical notes<textarea name="clinical_notes" maxlength="5000" rows="4" class="mt-1 w-full rounded border p-2">{{ old('clinical_notes') }}</textarea></label>
        <div class="flex gap-3">
            <button class="rounded bg-blue-700 px-4 py-2 text-white">Place order</button>
            <a href="{{ route('lab-orders.index') }}" class="rounded border px-4 py-2">Cancel</a>
        </div>
    </form>
</main>
@endsection
