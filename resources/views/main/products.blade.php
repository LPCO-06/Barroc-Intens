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
                <article class="group overflow-hidden rounded-2xl border border-[#212121]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative flex h-64 items-center justify-center bg-[#eeece5] p-8 sm:h-72">
                        <span class="absolute left-5 top-5 rounded-full bg-[#ffd700] px-3 py-1 font-roboto text-xs font-bold uppercase tracking-wider text-[#212121]">
                            Deluxe
                        </span>
                        <img
                            src="{{ asset('assets/koffie/machine-bit-deluxe.png') }}"
                            alt="Barroc Intens koffiemachine Bit Deluxe"
                            class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="flex min-h-52 flex-col p-6 sm:p-8">
                        <h2 class="text-3xl font-bold uppercase leading-tight">Machine Bit Deluxe</h2>
                        <p class="mt-3 font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                            De perfecte koffiemachine voor iedereen.
                        </p>
                        <div class="mt-auto flex items-end justify-between gap-4 border-t border-[#212121]/10 pt-5">
                            <span class="font-roboto text-xs font-semibold uppercase tracking-wider text-[#625b4b]">Prijs</span>
                            <p class="text-3xl font-extrabold text-[#212121]">€59,99</p>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-[#212121]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative flex h-64 items-center justify-center bg-[#eeece5] p-8 sm:h-72">
                        <span class="absolute left-5 top-5 rounded-full bg-[#212121] px-3 py-1 font-roboto text-xs font-bold uppercase tracking-wider text-[#ffd700]">
                            Light
                        </span>
                        <img
                            src="{{ asset('assets/koffie/machine-bit-light.png') }}"
                            alt="Barroc Intens koffiemachine Bit Light"
                            class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="flex min-h-52 flex-col p-6 sm:p-8">
                        <h2 class="text-3xl font-bold uppercase leading-tight">Machine Bit Light</h2>
                        <p class="mt-3 font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                            De perfecte koffiemachine voor iedereen.
                        </p>
                        <div class="mt-auto flex items-end justify-between gap-4 border-t border-[#212121]/10 pt-5">
                            <span class="font-roboto text-xs font-semibold uppercase tracking-wider text-[#625b4b]">Prijs</span>
                            <p class="text-3xl font-extrabold text-[#212121]">€39,99</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</x-layouts.main>
