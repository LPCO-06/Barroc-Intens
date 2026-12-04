<x-layouts.main>
    <section class="px-4 py-12 text-[#212121] sm:px-6 sm:py-16 lg:px-8">
        <div class="mx-auto max-w-6xl">
            <header class="mb-10 border-l-4 border-[#ffd700] pl-5 sm:mb-12">
                <p class="font-roboto text-xs font-bold uppercase tracking-[0.2em] text-[#625b4b]">Barroc Intens</p>
                <h1 class="mt-2 text-4xl font-extrabold uppercase leading-none sm:text-5xl">Contact met Barroc Intens</h1>
                <p class="mt-4 max-w-2xl font-roboto text-base leading-relaxed text-[#514d46] sm:text-lg">
                    Heeft u een vraag of opmerking? We helpen u graag verder.
                </p>
            </header>

            <div class="grid gap-8 md:grid-cols-2 md:items-start lg:gap-12">
                <section class="py-2">
                    <h2 class="text-2xl font-bold uppercase leading-tight sm:text-3xl">Neem contact op</h2>
                    <p class="mt-3 max-w-md font-roboto text-sm leading-relaxed text-[#625b4b] sm:text-base">
                        Stuur ons een e-mail. Ons team neemt zo snel mogelijk contact met u op.
                    </p>

                    <div class="mt-7 grid gap-4">
                        <a
                            href="mailto:info@barroc-intens.nl"
                            class="rounded-2xl border border-[#212121]/10 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffd700]"
                        >
                            <span class="font-roboto text-xs font-bold uppercase tracking-[0.15em] text-[#625b4b]">E-mail</span>
                            <span class="mt-1 block text-xl font-bold">info@barroc-intens.nl</span>
                        </a>

                        <div class="rounded-2xl border border-[#212121]/10 bg-white p-5 shadow-sm">
                            <span class="font-roboto text-xs font-bold uppercase tracking-[0.15em] text-[#625b4b]">Locatie</span>
                            <span class="mt-1 block text-xl font-bold">Breda, Nederland</span>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-[#212121]/10 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-2xl font-bold uppercase leading-tight sm:text-3xl">Stuur ons een bericht</h2>

                    <form action="#" method="POST" class="mt-6 grid gap-5">
                        @csrf
                        <div>
                            <label for="name" class="font-roboto text-sm font-semibold text-[#212121]">Naam</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                autocomplete="name"
                                required
                                class="mt-2 block w-full rounded-lg border border-[#212121]/20 bg-[#fdfcf9] px-4 py-3 font-roboto text-sm text-[#212121] placeholder:text-[#625b4b]/70 focus:border-[#212121] focus:outline-none focus:ring-2 focus:ring-[#ffd700]"
                            >
                        </div>

                        <div>
                            <label for="email" class="font-roboto text-sm font-semibold text-[#212121]">E-mail</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                autocomplete="email"
                                required
                                class="mt-2 block w-full rounded-lg border border-[#212121]/20 bg-[#fdfcf9] px-4 py-3 font-roboto text-sm text-[#212121] placeholder:text-[#625b4b]/70 focus:border-[#212121] focus:outline-none focus:ring-2 focus:ring-[#ffd700]"
                            >
                        </div>

                        <div>
                            <label for="message" class="font-roboto text-sm font-semibold text-[#212121]">Bericht</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                class="mt-2 block w-full resize-y rounded-lg border border-[#212121]/20 bg-[#fdfcf9] px-4 py-3 font-roboto text-sm text-[#212121] placeholder:text-[#625b4b]/70 focus:border-[#212121] focus:outline-none focus:ring-2 focus:ring-[#ffd700]"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-full bg-[#ffd700] px-6 py-3 font-roboto text-sm font-bold text-[#212121] transition-colors hover:bg-[#e6c200] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#212121] sm:w-auto"
                        >
                            Verstuur bericht
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </section>
</x-layouts.main>
