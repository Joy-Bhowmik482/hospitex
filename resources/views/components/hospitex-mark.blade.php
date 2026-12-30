@props([
    'inverse' => false,
    'size' => 52,
    'class' => 'brand-mark',
])

@php
    $leftColor = $inverse ? '#f5fffb' : '#146858';
    $rightColor = $inverse ? '#2bc6a3' : '#23a78f';
    $bridgeColor = '#146858';
    $orbitColor = $inverse ? '#63e0c3' : '#197c6b';
@endphp

<svg class="{{ $class }}" width="{{ (int) $size }}" height="{{ (int) round($size * 0.8) }}" viewBox="0 0 96 76" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <path d="M7 61c14 13 34 14 54 4 15-8 26-21 30-38" stroke="{{ $orbitColor }}" stroke-width="5" stroke-linecap="round"/>
    <path d="M22 7h15v60H22a9 9 0 0 1-9-9V16a9 9 0 0 1 9-9Z" fill="{{ $leftColor }}"/>
    <path d="M59 7h15a9 9 0 0 1 9 9v42a9 9 0 0 1-9 9H59V7Z" fill="{{ $rightColor }}"/>
    <path d="M36 28h23v20H36z" fill="{{ $bridgeColor }}"/>
    <path d="M16 39h18l7-10 8 20 7-10h22" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
