<x-layouts.main>
    <section class="relative isolate overflow-hidden bg-[#f4ebe4] text-[#241d19] md:min-h-[440px]">
        <div
            class="relative z-10 flex flex-col items-start justify-center px-6 py-10 sm:px-10 md:min-h-[440px] md:w-[62%] md:px-12 lg:px-16 my-4">
            <h1 id="hero-title" class="max-w-xl text-left text-4xl font-bold leading-tight sm:text-5xl"></h1>
            <p class="mt-5 max-w-lg text-base leading-relaxed sm:text-lg">
                Barroc Intens levert hoogwaardige koffieapparaten, uitstekende service en de beste koffiebonen.
            </p>
            <a href="{{ route('main.products') }}"
                class="mt-7 inline-flex items-center gap-2 rounded-full bg-[#2b201b] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#44352d] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffd700]">
                Bekijk onze apparaten
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div
            class="relative h-72 overflow-hidden bg-gradient-to-br from-[#e2c7ab] via-[#9a7a5e] to-[#261d18] sm:h-80 md:absolute md:inset-y-0 md:right-0 md:h-auto md:w-[52%] md:[clip-path:ellipse(100%_110%_at_100%_50%)]">
            <img src="{{ asset('assets/koffie/machine-bit-deluxe.png') }}"
                alt="Professionele Barroc Intens espressomachine"
                class="absolute inset-0 h-full w-full object-cover object-center">
        </div>
    </section>

    <div class="flex flex-col items-center justify-center gap-2 py-8 text-[#241d19] sm:flex-row text-3xl">
        <p>kwaliteit</p>
        <span class="block h-6 w-1 bg-[#ffd700]"></span>
        <p>Professionele service</p>
        <span class="block h-6 w-1 bg-[#ffd700]"></span>
        <p>Personlijke advice</p>
    </div>

    <section class="px-4 py-12 text-[#212121] sm:px-6 sm:py-16 lg:px-8">
        <h2 class="mb-8 text-center text-4xl font-extrabold uppercase leading-none sm:text-5xl">Onze koffiemachines</h2>
        <div class="mx-auto grid max-w-4xl gap-5 md:grid-cols-2">
            @if (isset($products) && $products->isNotEmpty())
                @foreach ($products->take(2) as $product)
                    <article
                        class="group overflow-hidden rounded-2xl border border-[#212121]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative flex h-48 items-center justify-center bg-[#eeece5] p-6 sm:h-56">
                            <span
                                class="absolute left-4 top-4 rounded-full bg-[#212121] px-3 py-1 font-roboto text-xs font-bold uppercase tracking-wider text-[#ffd700]">
                                {{ $product->category }}
                            </span>
                            <img src="{{ asset('assets/koffie/' . $product->image) }}" alt="{{ $product->name }}"
                                class="h-full w-full object-contain transition duration-300 group-hover:scale-105">
                        </div>
                        <div class="flex min-h-44 flex-col p-5">
                            <h3 class="text-2xl font-bold uppercase leading-tight">{{ $product->name }}</h3>
                            <p class="mt-3 font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                                {{ $product->description }}
                            </p>
                            <div class="mt-auto flex items-end justify-between gap-4 border-t border-[#212121]/10 pt-5">
                                <span class="font-roboto text-xs font-semibold uppercase tracking-wider text-[#625b4b]">Prijs</span>
                                <p class="text-2xl font-extrabold text-[#212121]">
                                    €{{ number_format($product->price, 2, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="col-span-full rounded-2xl border border-[#212121]/10 bg-white px-6 py-12 text-center shadow-sm sm:px-10 sm:py-16">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#ffd700]/20 text-[#212121]">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h18l-1.5 12h-15L3 8Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8a4 4 0 0 1 8 0M9 13h.01M15 13h.01" />
                        </svg>
                    </div>
                    <h3 class="mt-5 text-2xl font-bold uppercase sm:text-3xl">Er zijn nog geen producten</h3>
                    <p class="mx-auto mt-3 max-w-lg font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                        Ons assortiment wordt binnenkort toegevoegd. Kom later nog eens kijken of neem contact met ons op.
                    </p>
                    <a
                        href="{{ route('main.contact') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#212121] px-5 py-3 font-roboto text-sm font-semibold text-white transition-colors hover:bg-[#44352d] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffd700]"
                    >
                        Neem contact op
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <script>
        const heroTitle = document.getElementById('hero-title');
        const titleTexts = [{
                text: 'Heerlijke wakkere koffie',
                before: 'Heerl',
                after: 'ke wakkere koffie'
            },
            {
                text: 'Vlammend lekkere koffie',
                before: 'Vl',
                after: 'mmend lekkere koffie'
            },
            {
                text: 'Super hete koffie',
                before: 'S',
                after: 'per hete koffie'
            },
        ];

        const selectedTitle = titleTexts[Math.floor(Math.random() * titleTexts.length)];
        const accent = document.createElement('span');
        accent.className = 'inline-block h-[0.9em] w-[0.25em] -skew-x-12 bg-[#ffd700] align-baseline mx-1';
        accent.setAttribute('aria-hidden', 'true');

        heroTitle.setAttribute('aria-label', selectedTitle.text);
        heroTitle.replaceChildren(
            document.createTextNode(selectedTitle.before),
            accent,
            document.createTextNode(selectedTitle.after)
        );
    </script>
</x-layouts.main>
