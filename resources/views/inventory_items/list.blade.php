@extends('includePage')

@section('content')

<div class="max-w-7xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="listing-page-header">
            <div class="listing-page-heading">
                <div class="listing-page-copy">
                    <span class="listing-page-eyebrow">Inventory</span>
                    <h1>Consumables</h1>
                    <p>Manage disposable and regularly used medical items inventory.</p>
                </div>
                <div class="listing-page-actions flex gap-3">
                <div class="listing-header-total" aria-label="{{ number_format($inventoryItems->total()) }} items">
                    <strong>{{ number_format($inventoryItems->total()) }}</strong>
                    <span>items</span>
                </div>
                <button id="inventory-export" type="button" @if($inventoryItems->isEmpty()) disabled @endif class="listing-secondary-action disabled:cursor-not-allowed disabled:opacity-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export
                </button>
                <x-print-button class="listing-secondary-action" />
                <a href="{{ route('inventory-items.create') }}" class="listing-primary-action">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add Item
                </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Items</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $totalItems }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Low Stock Items</p>
                    <p class="text-2xl font-bold text-red-600">{{ $lowStockCount }}</p>
                </div>
                <div class="bg-red-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Expiring Soon</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $expiringSoonCount }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Value</p>
                    <p class="text-2xl font-bold text-slate-800">${{ number_format($totalValue, 0) }}</p>
                </div>
                <div class="bg-indigo-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    @if($lowStockCount > 0)
    <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
        <div class="flex items-start gap-4">
            <div class="bg-red-100 p-2 rounded-lg">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-red-800 mb-2">Low Stock Alert</h3>
                <p class="text-red-700 mb-3">{{ $lowStockCount }} items are running low on stock and need to be reordered.</p>
                <a href="{{ route('inventory-items.index', array_merge(request()->except('page'), ['stock_status' => 'low-stock'])) }}" class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">View Low Stock Items</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Expiring Items Alert -->
    @if($expiringSoonCount > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-6">
        <div class="flex items-start gap-4">
            <div class="bg-yellow-100 p-2 rounded-lg">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-yellow-800 mb-2">Items Expiring Soon</h3>
                <p class="text-yellow-700 mb-3">{{ $expiringSoonCount }} items will expire within the next 30 days.</p>
                <a href="{{ route('inventory-items.index', array_merge(request()->except('page'), ['expiry_status' => 'expiring-soon'])) }}" class="inline-flex items-center bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">View Expiring Items</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Search and Filter Section -->
    <form id="inventory-toolbar" action="{{ route('inventory-items.index') }}" method="GET" class="inventory-toolbar bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="inventory-search" class="block text-sm font-medium text-slate-700 mb-2">Search items</label>
                <input id="inventory-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Item name, SKU, or unit..." class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="inventory-category" class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                <select id="inventory-category" name="category" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="" {{ ($filters['category'] ?? '') === '' ? 'selected' : '' }}>All categories</option>
                    @foreach ($inventoryCategories as $category)
                        <option value="{{ mb_strtolower($category) }}" @selected(($filters['category'] ?? '') === mb_strtolower($category))>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="inventory-stock-status" class="block text-sm font-medium text-slate-700 mb-2">Stock status</label>
                <select id="inventory-stock-status" name="stock_status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="" {{ ($filters['stock_status'] ?? '') === '' ? 'selected' : '' }}>All items</option>
                    <option value="in-stock" @selected(($filters['stock_status'] ?? '') === 'in-stock')>In stock</option>
                    <option value="low-stock" @selected(($filters['stock_status'] ?? '') === 'low-stock')>Low stock</option>
                    <option value="out-of-stock" @selected(($filters['stock_status'] ?? '') === 'out-of-stock')>Out of stock</option>
                </select>
            </div>
            <div>
                <label for="inventory-expiry-status" class="block text-sm font-medium text-slate-700 mb-2">Expiry status</label>
                <select id="inventory-expiry-status" name="expiry_status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="" {{ ($filters['expiry_status'] ?? '') === '' ? 'selected' : '' }}>All items</option>
                    <option value="expiring-soon" @selected(($filters['expiry_status'] ?? '') === 'expiring-soon')>Expiring within 30 days</option>
                    <option value="expired" @selected(($filters['expiry_status'] ?? '') === 'expired')>Expired</option>
                    <option value="valid" @selected(($filters['expiry_status'] ?? '') === 'valid')>Valid</option>
                    <option value="no-expiry" @selected(($filters['expiry_status'] ?? '') === 'no-expiry')>No expiry date</option>
                </select>
            </div>
        </div>
        <div class="flex gap-3 mt-4">
            <button id="inventory-apply-filters" type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Apply filters</button>
            <a id="inventory-clear-filters" href="{{ route('inventory-items.index') }}" class="inline-flex items-center bg-slate-100 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-200 transition">Clear filters</a>
        </div>
    </form>

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
            <span class="text-xl">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- No Items Message -->
    @if ($inventoryItems->isEmpty())
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-12 text-center">
            <div class="text-6xl mb-4">📦</div>
            <h3 class="text-xl font-semibold text-slate-800 mb-2">No Inventory Items Found</h3>
            <p class="text-slate-600 mb-6">{{ $totalItems === 0 ? 'There are no inventory items in the system yet.' : 'No items match the selected search and filters.' }} Click the button below to add a new item.</p>
            <a href="{{ route('inventory-items.create') }}" class="inline-block bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:shadow-lg transition">
                Add Your First Item
            </a>
        </div>
    @else
        <!-- Inventory Items List Table -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">Inventory Items</h3>
                <p class="text-sm text-slate-600">Complete list of all consumable items</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" data-inventory-table>
                    <!-- Table Header -->
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-50 to-blue-100 border-b border-slate-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Item Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">SKU</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Category</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Qty on Hand</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Reorder Level</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Unit</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Supplier</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-700">Expiry Date</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <!-- Table Body -->
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($inventoryItems as $item)
                            <tr class="hover:bg-slate-50 transition"
                                data-inventory-row
                                data-search="{{ mb_strtolower($item->name . ' ' . ($item->sku ?? '') . ' ' . ($item->supplier ?? '')) }}"
                                data-category="{{ mb_strtolower($item->category ?? 'General') }}"
                                data-stock-status="{{ $item->qty_on_hand <= 0 ? 'out-of-stock' : ($item->qty_on_hand <= $item->reorder_level ? 'low-stock' : 'in-stock') }}"
                                data-low-stock="{{ $item->qty_on_hand <= $item->reorder_level ? 'true' : 'false' }}"
                                data-expiry-status="{{ !$item->expiry_date ? 'no-expiry' : ($item->expiry_date->lt(today()) ? 'expired' : ($item->expiry_date->lte(today()->addDays(30)) ? 'expiring-soon' : 'valid')) }}">
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                        {{ $item->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-slate-900 font-mono">{{ $item->sku ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $item->category ?? 'General' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-medium
                                        @if($item->qty_on_hand <= $item->reorder_level) text-red-600
                                        @elseif($item->qty_on_hand <= $item->reorder_level * 1.5) text-yellow-600
                                        @else text-green-600 @endif">
                                        {{ $item->qty_on_hand }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-slate-700">{{ $item->reorder_level ?? 0 }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $item->unit ?? 'Each' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $item->supplier ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    @if($item->expiry_date)
                                        <span class="@if($item->expiry_date->lt(today())) text-red-600 @elseif($item->expiry_date->lte(today()->addDays(30))) text-yellow-600 @else text-slate-700 @endif">
                                            {{ $item->expiry_date->format('M d, Y') }}
                                        </span>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($item->qty_on_hand <= 0) bg-red-100 text-red-800
                                        @elseif($item->qty_on_hand <= $item->reorder_level) bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        @if($item->qty_on_hand <= 0) Out of Stock
                                        @elseif($item->qty_on_hand <= $item->reorder_level) Low Stock
                                        @else In Stock @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('inventory-items.show', $item) }}" class="text-blue-600 hover:text-blue-800 p-1 rounded transition" title="View Details">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('inventory-items.edit', $item) }}" class="text-yellow-600 hover:text-yellow-800 p-1 rounded transition" title="Edit Item">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('inventory-items.show', $item) }}#add-movement" class="text-green-600 hover:text-green-800 p-1 rounded transition" aria-label="Add stock to {{ $item->name }}" title="Add Stock">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('inventory-items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 p-1 rounded transition" title="Delete Item">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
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
    <x-pagination :paginator="$inventoryItems" label="items" />
</div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.querySelector('[data-inventory-table]');
            const rows = table ? Array.from(table.querySelectorAll('[data-inventory-row]')) : [];
            const exportButton = document.getElementById('inventory-export');

            if (exportButton && table) {
                exportButton.addEventListener('click', function () {
                    const headers = Array.from(table.querySelectorAll('thead th'))
                        .slice(0, 9)
                        .map(function (cell) { return cell.textContent.trim(); });
                    const visibleRows = rows;
                    const csvCell = function (value) {
                        const text = value.replace(/\r?\n/g, ' ').trim();
                        const safeText = /^[\t\r ]*[=+\-@]/.test(text) ? `'${text}` : text;
                        return `"${safeText.replace(/"/g, '""')}"`;
                    };
                    const csv = '\uFEFF' + [headers]
                        .concat(visibleRows.map(function (row) {
                            return Array.from(row.querySelectorAll('td'))
                                .slice(0, 9)
                                .map(function (cell) { return cell.textContent.trim(); });
                        }))
                        .map(function (line) { return line.map(csvCell).join(','); })
                        .join('\r\n');
                    const downloadUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
                    const downloadLink = document.createElement('a');
                    downloadLink.href = downloadUrl;
                    downloadLink.download = 'hospitex-inventory-items.csv';
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    downloadLink.remove();
                    URL.revokeObjectURL(downloadUrl);
                });
            }

        });
    </script>
@endpush