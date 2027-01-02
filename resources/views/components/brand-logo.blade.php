@props([
    'variant' => 'dark',
    'showText' => true,
    'size' => 'md',
])

@php
    $isLight = $variant === 'light';
    $badgeFill = $isLight ? '#FFFFFF' : '#09090B';
    $glyphFill = $isLight ? '#09090B' : '#FFFFFF';
    $mutedDotOpacity = $isLight ? '0.28' : '0.34';

    $iconSize = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-11 w-11',
        default => 'h-9 w-9',
    };

    $textClasses = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };

    $textColor = $isLight ? 'text-white' : 'text-zinc-950';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center gap-2.5 leading-none']) }}>
    <svg viewBox="0 0 48 48" class="block {{ $iconSize }} shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect width="48" height="48" rx="13" fill="{{ $badgeFill }}"/>
        <rect x="10.5" y="10.5" width="19" height="7" rx="3.5" fill="{{ $glyphFill }}"/>
        <circle cx="34" cy="14" r="3.5" fill="#10B981"/>
        <rect x="10.5" y="10.5" width="7" height="17" rx="3.5" fill="{{ $glyphFill }}"/>
        <rect x="10.5" y="20.5" width="27" height="7" rx="3.5" fill="{{ $glyphFill }}"/>
        <rect x="30.5" y="20.5" width="7" height="17" rx="3.5" fill="{{ $glyphFill }}"/>
        <circle cx="14" cy="34" r="3.5" fill="{{ $glyphFill }}" fill-opacity="{{ $mutedDotOpacity }}"/>
        <rect x="18.5" y="30.5" width="19" height="7" rx="3.5" fill="{{ $glyphFill }}"/>
    </svg>
    @if($showText)
        <span class="self-center {{ $textClasses }} font-semibold tracking-[-0.035em] leading-none {{ $textColor }}">SkillSlot</span>
    @endif
</span>
