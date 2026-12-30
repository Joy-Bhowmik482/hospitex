@extends('includePage')

@section('content')
<main class="mx-auto max-w-3xl space-y-6 p-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $test->exists ? 'Edit laboratory test' : 'Add laboratory test' }}</h1>

    @if($errors->any())
        <div class="rounded border border-red-300 bg-red-50 p-4 text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ $test->exists ? route('lab-tests.update', $test) : route('lab-tests.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf
        @if($test->exists) @method('PUT') @endif
        <label class="block">Code<input name="code" required maxlength="50" value="{{ old('code', $test->code) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="block">Test name<input name="name" required maxlength="255" value="{{ old('name', $test->name) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="block">Category<input name="category" maxlength="100" value="{{ old('category', $test->category) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="block">Specimen type<input name="specimen_type" maxlength="100" value="{{ old('specimen_type', $test->specimen_type) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="block">Unit<input name="unit" maxlength="50" value="{{ old('unit', $test->unit) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="block">Reference range<input name="reference_range" maxlength="255" value="{{ old('reference_range', $test->reference_range) }}" class="mt-1 w-full rounded border p-2"></label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $test->exists ? $test->is_active : true))> Active for new orders</label>
        <div class="flex gap-3">
            <button class="rounded bg-blue-700 px-4 py-2 text-white">Save test</button>
            <a href="{{ route('lab-tests.index') }}" class="rounded border px-4 py-2">Cancel</a>
        </div>
    </form>
</main>
@endsection
