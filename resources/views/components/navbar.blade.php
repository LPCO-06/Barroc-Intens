<nav>
    <div class="py-4 bg-[#212121] text-[#ffd700] flex items-center justify-between px-8">
        <div>
            <img src="{{ asset('assets/logo-groot/Logo1_groot.png') }}" alt="Logo" class="h-12 w-auto">
        </div>
        <ul class="flex space-x-4 font-roboto">
            <li><a href="{{ route('main.home') }}">Home</a></li>
            <li><a href="{{ route('main.products') }}">Products</a></li>
            <li><a href="{{ route('main.contact') }}">Contact</a></li>
        </ul>
    </div>
</nav>
