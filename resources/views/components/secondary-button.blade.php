<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-white border border-[#ABCB78] rounded-full font-semibold text-xs text-[#93BC56] uppercase tracking-wider shadow-sm hover:bg-[#EEFED7] focus:outline-none focus:ring-2 focus:ring-[#ABCB78] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
