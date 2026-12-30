@extends('includePage')

@section('content')

<div class="max-w-7xl mx-auto">
    <x-listing-header
        title="Insurance Providers"
        section="Billing"
        description="Manage insurance and corporate billing providers."
        :total="$insuranceProviders->total()"
        record-label="provider"
        :create-url="route('insurance-providers.create')"
        create-label="Add provider"
    />

    <form method="GET" action="{{ route('insurance-providers.index') }}" class="listing-toolbar" role="search" aria-label="Search insurance providers">
        <x-query-inputs :query="collect(request()->query())->reject(fn ($value, $key) => in_array($key, ['page', 'search'], true))->all()" />
        <label class="listing-search-field">
            <span class="sr-only">Search providers</span>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="10.8" cy="10.8" r="6.8"/>
                <path d="m16 16 5 5"/>
            </svg>
            <input type="search" name="search" value="{{ $search }}" placeholder="Provider, code, contact, or email">
        </label>
        <button type="submit" class="listing-filter-submit">Search</button>
        @if ($search !== '')
            <a class="listing-clear-filters" href="{{ route('insurance-providers.index', ['per_page' => request('per_page')]) }}">Clear search</a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-100 border-b border-slate-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Code</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Contact</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insuranceProviders as $provider)
                        <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-sm">
                                <span class="font-mono font-bold text-blue-700">{{ $provider->code }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700 font-medium">{{ $provider->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                @if($provider->contact)
                                    {{ $provider->contact }}<br>
                                @endif
                                @if($provider->email)
                                    <span class="text-xs">{{ $provider->email }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $provider->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $provider->is_active ? '✓ Active' : '✕ Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center gap-1 whitespace-nowrap">
                                    <x-action-button action="view" :href="route('insurance-providers.show', $provider)" :label="'View '.$provider->name" />
                                    <x-action-button action="edit" :href="route('insurance-providers.edit', $provider)" :label="'Edit '.$provider->name" />
                                    <form action="{{ route('insurance-providers.destroy', $provider) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <x-action-button action="delete" type="submit" :label="'Delete '.$provider->name" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-slate-500">No insurance providers found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$insuranceProviders" label="insurance providers" />
</div>

@endsection
