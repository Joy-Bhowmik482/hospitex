@extends('includePage')

@section('content')
@php($hasFilters = request()->filled('user_id') || request()->filled('action') || request()->filled('date_from') || request()->filled('date_to') || request()->filled('route'))

<div class="mx-auto max-w-7xl space-y-6">
    <x-listing-header
        title="Activity Logs"
        description="Track user activity and system actions across the application."
        section="Administration"
        :total="$logs->total()"
        record-label="activity log"
    >
        <x-slot:actions>
            <a href="{{ route('activity-logs.login-history') }}" class="listing-secondary-action">Login History</a>
            <a href="{{ route('activity-logs.audit-trail') }}" class="listing-secondary-action">Audit Trail</a>
        </x-slot:actions>
    </x-listing-header>

    <form method="GET" action="{{ route('activity-logs.index') }}" class="listing-toolbar" aria-label="Activity log filters">
        <label class="listing-filter-control">
            User
            <select name="user_id">
                <option value="">All users</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="listing-filter-control">
            Action
            <select name="action">
                <option value="">All actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                @endforeach
            </select>
        </label>

        <label class="listing-filter-control">
            From date
            <input type="date" name="date_from" value="{{ request('date_from') }}">
        </label>

        <label class="listing-filter-control">
            To date
            <input type="date" name="date_to" value="{{ request('date_to') }}">
        </label>

        <label class="listing-filter-control">
            Route or module
            <input type="search" name="route" value="{{ request('route') }}" placeholder="Filter by route">
        </label>

        <button type="submit" class="listing-filter-submit">Apply filters</button>
        @if ($hasFilters)
            <a href="{{ route('activity-logs.index') }}" class="listing-clear-filters">Clear filters</a>
        @endif
    </form>

    @if ($logs->isEmpty())
        <x-listing-empty
            title="No activity recorded"
            :description="$hasFilters ? 'No activity matches these filters. Clear them to review all recorded events.' : 'System actions will appear here as users interact with Hospitex.'"
            :action-url="$hasFilters ? route('activity-logs.index') : null"
            :action-label="$hasFilters ? 'Clear filters' : null"
        />
    @else
        <section class="listing-results-card" aria-label="Activity log records">
            <div class="listing-table-viewport">
                <table class="listing-table">
                    <thead>
                        <tr>
                            <th scope="col">Time</th>
                            <th scope="col">User</th>
                            <th scope="col">Action</th>
                            <th scope="col">Description</th>
                            <th scope="col">Route</th>
                            <th scope="col">IP address</th>
                            <th scope="col" class="listing-action-heading">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td><time datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->format('M d, Y g:i A') }}</time></td>
                                <td>
                                    <strong>{{ $log->user->name ?? 'System' }}</strong>
                                    @if ($log->user?->email)
                                        <small class="block text-slate-500">{{ $log->user->email }}</small>
                                    @endif
                                </td>
                                <td><span class="listing-filter-chip">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                <td>{{ $log->description ?: '—' }}</td>
                                <td><code>{{ $log->route ?: '—' }}</code></td>
                                <td><code>{{ $log->ip_address ?: '—' }}</code></td>
                                <td class="listing-action-cell">
                                    <x-action-buttons>
                                        <x-action-button action="view" :href="route('activity-logs.show', $log)" label="View activity log details" />
                                    </x-action-buttons>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <x-pagination :paginator="$logs" label="activity logs" />
</div>
@endsection
