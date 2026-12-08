<nav>
    <div class="py-4 bg-[#212121] text-[#ffd700] flex items-center justify-between px-8">
        <div>
            <img src="{{ asset('assets/logo-groot/Logo1_groot.png') }}" alt="Logo" class="h-12 w-auto">
        </div>
        <ul class="flex items-center gap-4 font-roboto">
            <li><a href="{{ route('main.home') }}" class="hover:text-[#e6c200]">Home</a></li>
            <li><a href="{{ route('main.products') }}" class="hover:text-[#e6c200]">Producten</a></li>
            <li>
                <a href="{{ route('main.contact') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-[#ffd700] px-5 py-2 text-sm font-semibold text-[#212121] transition-colors hover:bg-[#e6c200] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffd700]">
                    Neem contact op
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
