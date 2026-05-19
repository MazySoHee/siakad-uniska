@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6] shadow-[4px_4px_0_0_rgba(0,0,0,1)]']) !!}>