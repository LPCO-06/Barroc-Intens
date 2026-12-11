<x-layouts.main>
    <section class="bg-[#f5f3ed] px-4 py-12 text-[#212121] sm:px-6 sm:py-16 lg:px-8">
        <div class="mx-auto max-w-6xl">
            <header class="mb-10 border-l-4 border-[#ffd700] pl-5 sm:mb-12">
                <p class="font-roboto text-xs font-bold uppercase tracking-[0.2em] text-[#625b4b]">Barroc Intens</p>
                <h1 class="mt-2 text-4xl font-extrabold uppercase leading-none sm:text-5xl">Onze koffiemachines</h1>
                <p class="mt-4 max-w-2xl font-roboto text-base leading-relaxed text-[#514d46] sm:text-lg">
                    Ontdek de machine die bij jouw koffiemoment past.
                </p>
            </header>

            <div class="grid gap-6 md:grid-cols-2 lg:gap-8">
                @if (isset($products) && $products->isNotEmpty())
                    @foreach ($products as $product)
                        <article
                            class="group overflow-hidden rounded-2xl border border-[#212121]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative flex h-64 items-center justify-center bg-[#eeece5] p-8 sm:h-72">
                                <span
                                    class="absolute left-5 top-5 rounded-full bg-[#212121] px-3 py-1 font-roboto text-xs font-bold uppercase tracking-wider text-[#ffd700]">
                                    {{ $product->category }}
                                </span>
                                <img src="{{ asset('assets/koffie/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="h-full w-full object-contain transition duration-300 group-hover:scale-105">
                            </div>
                            <div class="flex min-h-52 flex-col p-6 sm:p-8">
                                <h2 class="text-3xl font-bold uppercase leading-tight">{{ $product->name }}</h2>
                                <p class="mt-3 font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                                    {{ $product->description }}
                                </p>
                                <div
                                    class="mt-auto flex items-end justify-between gap-4 border-t border-[#212121]/10 pt-5">
                                    <span
                                        class="font-roboto text-xs font-semibold uppercase tracking-wider text-[#625b4b]">Prijs</span>
                                    <p class="text-3xl font-extrabold text-[#212121]">
                                        €{{ number_format($product->price, 2, ',', '.') }}</p>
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
                        <h2 class="mt-5 text-2xl font-bold uppercase sm:text-3xl">Er zijn nog geen producten</h2>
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
        </div>
    </section>
</x-layouts.main>
