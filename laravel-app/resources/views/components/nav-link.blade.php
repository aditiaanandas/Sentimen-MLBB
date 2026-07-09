@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#00BCD4] text-sm font-bold leading-5 text-[#00BCD4] focus:outline-none focus:border-[#0097A7] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-500 hover:text-[#00BCD4] hover:border-[#00BCD4]/50 focus:outline-none focus:text-[#00BCD4] focus:border-[#00BCD4]/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
