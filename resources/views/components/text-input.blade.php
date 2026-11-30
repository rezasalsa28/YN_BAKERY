@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] rounded-xl shadow-sm text-gray-800']) }}>
