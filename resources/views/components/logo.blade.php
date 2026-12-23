@props(['size' => 'md', 'variant' => 'dark'])

@php
    $sizes = ['sm' => 'h-8 w-8', 'md' => 'h-10 w-10', 'lg' => 'h-14 w-14'];
    $iconSize = $sizes[$size] ?? $sizes['md'];
    $textColor = $variant === 'light' ? 'text-white' : 'text-gray-900';
    $subColor  = $variant === 'light' ? 'text-amber-400' : 'text-amber-600';
@endphp

<div class="flex items-center gap-3">
    <!-- TNT Hexagon Logo (Construction Style) -->
    <div class="{{ $iconSize }} flex-shrink-0 rounded-xl bg-gradient-to-br from-amber-500 via-orange-600 to-amber-700
                flex items-center justify-center shadow-lg shadow-amber-500/30 ring-1 ring-white/20">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" class="h-2/3 w-2/3">
            <path d="M11.644 1.59a.75.75 0 01.712 0l9.75 5.25a.75.75 0 010 1.32l-9.75 5.25a.75.75 0 01-.712 0l-9.75-5.25a.75.75 0 010-1.32l9.75-5.25z" />
            <path d="M3.265 10.602l7.668 4.129a2.25 2.25 0 002.134 0l7.668-4.13 1.37.739a.75.75 0 010 1.32l-9.75 5.25a.75.75 0 01-.71 0l-9.75-5.25a.75.75 0 010-1.32l1.37-.738z" />
            <path d="M10.933 19.231l-7.668-4.13-1.37.739a.75.75 0 000 1.32l9.75 5.25c.221.12.489.12.71 0l9.75-5.25a.75.75 0 000-1.32l-1.37-.738-7.668 4.13a2.25 2.25 0 01-2.134-.001z" />
        </svg>
    </div>

    <!-- Branding Text -->
    <div class="leading-tight">
        <div class="text-sm font-bold {{ $textColor }} tracking-tight">TNT CONSTRUCTION</div>
        <div class="text-[10px] font-medium {{ $subColor }} uppercase tracking-widest">& Trading PLC</div>
    </div>
</div>
