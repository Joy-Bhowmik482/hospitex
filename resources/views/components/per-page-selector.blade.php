@props(['paginator'])
@php($selectId = 'listing-per-page-'.\Illuminate\Support\Str::uuid())

<form method="GET" action="{{ url()->current() }}" class="listing-per-page-form">
    <x-query-inputs :query="collect(request()->query())->reject(fn ($value, $key) => $key === 'page' || $key === 'per_page' || str_ends_with((string) $key, '_page'))->all()" />
    <label for="{{ $selectId }}" class="listing-per-page-label">Records per page</label>
    <select id="{{ $selectId }}" name="per_page" class="listing-per-page-select" onchange="this.form.submit()">
        @foreach ([20, 30, 50] as $pageSize)
            <option value="{{ $pageSize }}" @selected($paginator->perPage() === $pageSize)>{{ $pageSize }}</option>
        @endforeach
    </select>
</form>
