@props(['class' => ''])

<div {{ $attributes->class(['app-action-buttons', $class]) }}>
    {{ $slot }}
</div>
