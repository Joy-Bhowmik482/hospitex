@extends('includePage')

@section('content')

<div class="max-w-7xl mx-auto">
    <x-listing-header
        title="Admission Management"
        section="Inpatient care"
        description="Track current admissions, responsible clinicians, and discharge status."
        :total="$admissions->total()"
        record-label="admission"
        :create-url="route('admissions.create')"
        create-label="New admission"
    />

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
            <span class="text-xl">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- No Admissions Message -->
    @if ($admissions->isEmpty())
        <x-listing-empty
            title="No admissions found"
            description="There are no inpatient admissions to display."
            :action-url="route('admissions.create')"
            action-label="Create first admission"
        />
    @else
        <!-- Admissions Table -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-50 to-blue-100 border-b border-slate-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Admission No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Patient</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Doctor</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Department</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Admitted Date</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($admissions as $admission)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $admission->admission_no }}</td>
                                <td class="px-6 py-4">
                                    {{ $admission->patient->first_name ?? 'N/A' }} {{ $admission->patient->last_name ?? '' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $admission->doctor->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        {{ $admission->department->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ $admission->admitted_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                        {{ $admission->status === 'Admitted' ? 'bg-green-100 text-green-800' : ($admission->status === 'Discharged' ? 'bg-slate-100 text-slate-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $admission->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex gap-2 justify-center">
                                        <x-action-button action="view" :href="route('admissions.show', $admission)" :label="'View admission '.$admission->admission_no" />
                                        <x-action-button action="edit" :href="route('admissions.edit', $admission)" :label="'Edit admission '.$admission->admission_no" />
                                        <form action="{{ route('admissions.destroy', $admission) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-action-button action="delete" type="submit" :label="'Delete admission '.$admission->admission_no" />
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<x-pagination :paginator="$admissions" label="admissions" />
@endsection
