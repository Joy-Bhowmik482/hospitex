@extends('includePage')

@section('content')
<main class="mx-auto max-w-6xl space-y-6 p-6">
    <x-listing-header
        title="Laboratory test catalog"
        section="Laboratory"
        description="Manage the tests available for new orders."
        :total="$tests->total()"
        record-label="test"
        :create-url="route('lab-tests.create')"
        create-label="Add test"
    />

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-3">Code</th><th class="p-3">Test</th><th class="p-3">Specimen</th><th class="p-3">Reference range</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
            <tbody>
                @forelse($tests as $test)
                    <tr class="border-t">
                        <td class="p-3">{{ $test->code }}</td>
                        <td class="p-3">{{ $test->name }}</td>
                        <td class="p-3">{{ $test->specimen_type ?: '-' }}</td>
                        <td class="p-3">{{ $test->reference_range ?: '-' }} {{ $test->unit }}</td>
                        <td class="p-3">{{ $test->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="p-3"><a class="text-blue-700 underline" href="{{ route('lab-tests.edit', $test) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="6">No laboratory tests have been configured.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$tests" label="laboratory tests" />
</main>
@endsection
