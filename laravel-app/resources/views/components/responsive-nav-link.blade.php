@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#00BCD4] text-start text-base font-bold text-[#0097A7] bg-cyan-50 focus:outline-none focus:text-[#00838F] focus:bg-cyan-100 focus:border-[#0097A7] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-500 hover:text-[#00BCD4] hover:bg-cyan-50/50 hover:border-[#00BCD4]/50 focus:outline-none focus:text-[#00BCD4] focus:bg-cyan-50/50 focus:border-[#00BCD4]/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
