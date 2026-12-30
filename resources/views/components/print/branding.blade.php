@php
    $printProfile = $printProfile ?? [];
    $hospitalName = $printProfile['site.name'] ?? 'Hospitex';
    $logoUrl = $printProfile['branding.logo_url'] ?? null;
    $logoSource = $logoUrl
        ? (\Illuminate\Support\Str::startsWith($logoUrl, ['http://', 'https://', 'data:']) ? $logoUrl : asset(ltrim($logoUrl, '/')))
        : null;
@endphp

<header class="hospitex-print-brand" data-print-document-header>
    <div class="hospitex-print-brand-identity">
        @if ($logoSource)
            <img class="hospitex-print-logo" src="{{ $logoSource }}" alt="{{ $hospitalName }} logo">
        @else
            <x-hospitex-mark class="hospitex-print-logo" :size="42" />
        @endif
        <div>
            <strong>{{ $hospitalName }}</strong>
            @if (!empty($printProfile['site.address']))
                <span>{{ $printProfile['site.address'] }}</span>
            @endif
            <span class="hospitex-print-contact">
                @if (!empty($printProfile['site.phone']))
                    <span>{{ $printProfile['site.phone'] }}</span>
                @endif
                @if (!empty($printProfile['site.email']))
                    <span>{{ $printProfile['site.email'] }}</span>
                @endif
            </span>
        </div>
    </div>
    <div class="hospitex-print-document-meta">
        <strong data-print-document-title></strong>
        <span data-print-generated-row><span data-print-generated-at></span></span>
        <span data-print-reference></span>
    </div>
</header>

<footer class="hospitex-print-footer" data-print-document-footer>
    <span>{{ $hospitalName }}</span>
    <span data-print-generated-row><span data-print-footer-generated-at></span></span>
</footer>
