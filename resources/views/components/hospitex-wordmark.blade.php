@props(['href' => null, 'compact' => false, 'inverse' => false])

<a href="{{ $href ?? route('dashboard') }}"
   class="brand-wordmark{{ $compact ? ' brand-wordmark--compact' : '' }}"
   aria-label="Hospitex Healthcare Management System">
    <x-hospitex-mark class="brand-mark" :inverse="$inverse" />
    <span class="brand-wordmark-copy">
        <span class="brand-wordmark-label"><span>HOSPI</span><span class="brand-wordmark-accent">TEX</span></span>
        @unless ($compact)
            <span class="brand-wordmark-tagline">Healthcare Management System</span>
        @endunless
    </span>
</a>
