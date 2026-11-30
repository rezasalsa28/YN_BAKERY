<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#ABCB78] border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-wider hover:bg-[#93BC56] focus:bg-[#93BC56] active:bg-[#7D9F48] focus:outline-none focus:ring-2 focus:ring-[#ABCB78] focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm cursor-pointer']) }}>
    {{ $slot }}
</button>
