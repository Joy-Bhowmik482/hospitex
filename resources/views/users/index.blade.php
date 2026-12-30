@extends('includePage')

@section('content')
<div class="listing-page listing-page--users">
    <x-listing-header
        title="User Management"
        section="Administration"
        description="Manage system access, account status, and role assignments."
        :total="$stats->total ?? 0"
        record-label="user account"
        :create-url="route('users.create')"
        create-label="Add user"
    />

    <section class="listing-metrics" aria-label="User account overview">
        <article class="listing-metric-card listing-metric-card--total">
            <span class="listing-metric-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <span class="listing-metric-label">Total users</span>
            <strong>{{ number_format($stats->total ?? 0) }}</strong>
            <span class="listing-metric-note">Registered accounts</span>
        </article>
        <article class="listing-metric-card listing-metric-card--active">
            <span class="listing-metric-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </span>
            <span class="listing-metric-label">Active</span>
            <strong>{{ number_format($stats->active ?? 0) }}</strong>
            <span class="listing-metric-note">Can sign in</span>
        </article>
        <article class="listing-metric-card listing-metric-card--inactive">
            <span class="listing-metric-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M9 9l6 6m0-6-6 6"/>
                </svg>
            </span>
            <span class="listing-metric-label">Inactive</span>
            <strong>{{ number_format($stats->inactive ?? 0) }}</strong>
            <span class="listing-metric-note">Access disabled</span>
        </article>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="listing-results-card" aria-labelledby="users-list-title">
        <div class="listing-results-header">
            <div>
                <span class="listing-section-kicker">Directory</span>
                <h2 id="users-list-title">System users</h2>
                <p>Review access, recent sign-ins, and assigned roles.</p>
            </div>
            <span class="listing-results-count">{{ number_format($users->total()) }} {{ \Illuminate\Support\Str::plural('account', $users->total()) }}</span>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="listing-toolbar" role="search" aria-label="Filter users">
            <x-query-inputs :query="collect(request()->query())->reject(fn ($value, $key) => in_array($key, ['page', 'search', 'status', 'sort', 'direction'], true))->all()" />
            <label class="listing-search-field">
                <span class="sr-only">Search users</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="10.8" cy="10.8" r="6.8"/>
                    <path d="m16 16 5 5"/>
                </svg>
                <input type="search" name="search" value="{{ $search }}" placeholder="Search name or email">
            </label>

            <label class="listing-filter-control">
                <span>Status</span>
                <select name="status">
                    <option value="all" @selected($status === 'all')>All statuses</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </label>

            <label class="listing-filter-control">
                <span>Sort by</span>
                <select name="sort">
                    <option value="created" @selected($sort === 'created')>Recently added</option>
                    <option value="name" @selected($sort === 'name')>Name</option>
                    <option value="email" @selected($sort === 'email')>Email</option>
                    <option value="last_login" @selected($sort === 'last_login')>Last login</option>
                </select>
            </label>

            <label class="listing-sort-direction">
                <span class="sr-only">Sort direction</span>
                <select name="direction" aria-label="Sort direction">
                    <option value="asc" @selected($direction === 'asc')>Ascending</option>
                    <option value="desc" @selected($direction === 'desc')>Descending</option>
                </select>
            </label>

            <button type="submit" class="listing-filter-submit">Apply</button>
            @if ($search !== '' || $status !== 'all' || $sort !== 'created' || $direction !== 'asc')
                <a class="listing-clear-filters" href="{{ route('users.index') }}">Clear filters</a>
            @endif
        </form>

        @if ($search !== '' || $status !== 'all')
            <div class="listing-active-filters" aria-label="Active filters">
                <span>Filtered by</span>
                @if ($search !== '')
                    <span class="listing-filter-chip">Search: {{ $search }}</span>
                @endif
                @if ($status !== 'all')
                    <span class="listing-filter-chip">Status: {{ ucfirst($status) }}</span>
                @endif
                <a href="{{ route('users.index', array_filter(['search' => $search, 'per_page' => request('per_page')])) }}">Reset filters</a>
            </div>
        @endif

        @if ($users->isEmpty())
            <x-listing-empty
                title="No matching users"
                :description="$search !== '' || $status !== 'all' ? 'Try adjusting your filters, or clear them to see every account.' : 'Create an account to begin managing access to Hospitex.'"
                :action-url="$search !== '' || $status !== 'all' ? route('users.index') : route('users.create')"
                :action-label="$search !== '' || $status !== 'all' ? 'Clear filters' : 'Add first user'"
            />
        @else
            <div class="listing-table-viewport">
                <table class="listing-table listing-table--users">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Last login</th>
                            <th scope="col">Status</th>
                            <th scope="col">Roles</th>
                            <th scope="col" class="listing-action-heading">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="listing-user-name">
                                    <div class="listing-person">
                                        <span class="listing-avatar" aria-hidden="true">
                                            {{ collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                                        </span>
                                        <span class="listing-person-copy">
                                            <strong>{{ $user->name }}</strong>
                                            <small>{{ $user->roles->pluck('name')->join(' · ') ?: 'No assigned role' }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <a class="listing-email" href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                </td>
                                <td>
                                    @if ($user->last_login_at)
                                        <time class="listing-login-time" datetime="{{ $user->last_login_at->toIso8601String() }}">
                                            <strong>{{ $user->last_login_at->format('M d, Y') }}</strong>
                                            <small>{{ $user->last_login_at->format('g:i A') }}</small>
                                        </time>
                                    @else
                                        <span class="listing-never-login"><span aria-hidden="true"></span>Never signed in</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="listing-status-badge {{ $user->is_active ? 'listing-status-badge--active' : 'listing-status-badge--inactive' }}">
                                        <span aria-hidden="true"></span>{{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="listing-role-chips">
                                        @forelse ($user->roles as $role)
                                            <span class="listing-role-chip">{{ $role->name }}</span>
                                        @empty
                                            <span class="listing-role-empty">No roles</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="listing-action-cell">
                                    <x-action-buttons class="user-actions">
                                        <x-action-button action="view" :href="route('users.show', $user)" :label="'View '.$user->name" />
                                        <x-action-button action="edit" :href="route('users.edit', $user)" :label="'Edit '.$user->name" />
                                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <x-action-button action="delete" type="submit" :label="'Delete '.$user->name" confirm="Delete this user? This action cannot be undone." />
                                        </form>
                                    </x-action-buttons>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-pagination :paginator="$users" label="users" />
    </section>
</div>
@endsection
