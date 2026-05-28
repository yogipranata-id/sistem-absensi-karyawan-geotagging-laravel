@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-plantation-500 focus:ring-4 focus:ring-plantation-100 transition-all duration-200 outline-none disabled:bg-gray-100 disabled:cursor-not-allowed']) !!}>