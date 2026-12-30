@props(['inverse' => false])
@php
    $wordmarkColor = $inverse ? '#ffffff' : '#123b35';
    $taglineColor = $inverse ? '#d2e8e1' : '#687a75';
@endphp
<table role="presentation" style="width:auto;margin:0 auto 12px;border:0;border-collapse:collapse;">
    <tr>
        <td style="padding:0 9px 0 0;border:0;vertical-align:middle;">
            <x-hospitex-mark :inverse="$inverse" :size="42" class="report-brand-mark" />
        </td>
        <td style="padding:0;border:0;vertical-align:middle;text-align:left;">
            <strong style="display:block;color:{{ $wordmarkColor }};font-family:Inter,Arial,sans-serif;font-size:15px;letter-spacing:2px;">HOSPITEX</strong>
            <span style="display:block;margin-top:3px;color:{{ $taglineColor }};font-family:Inter,Arial,sans-serif;font-size:8px;letter-spacing:.5px;">HEALTHCARE MANAGEMENT SYSTEM</span>
        </td>
    </tr>
</table>
