<div class="space-y-6">
    <section class="space-y-3">
        <h2 class="text-base font-semibold text-gray-950 dark:text-white">Bestelstatus</h2>

        @php($workOrders = $company->maintenanceRequests->flatMap->workOrders)

        @if ($workOrders->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Geen werkorders bekend.</p>
        @else
            <div class="space-y-3">
                @foreach ($company->maintenanceRequests as $request)
                    @foreach ($request->workOrders as $workOrder)
                        <article class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                            <h3 class="font-medium text-gray-950 dark:text-white">
                                Werkorder #{{ $workOrder->id }} — {{ ucfirst(str_replace('_', ' ', $request->request_type)) }}
                            </h3>
                            <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Status aanvraag</dt>
                                    <dd>{{ ucfirst(str_replace('_', ' ', $request->status)) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Gepland</dt>
                                    <dd>
                                        {{ $workOrder->scheduled_date?->format('d-m-Y') ?? 'Niet ingepland' }}
                                        @if ($workOrder->scheduled_time)
                                            om {{ substr($workOrder->scheduled_time, 0, 5) }}
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Afgeleverd</dt>
                                    <dd>{{ $workOrder->is_delivered ? 'Ja' : 'Nee' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Afgerond</dt>
                                    <dd>{{ $workOrder->is_completed ? 'Ja' : 'Nee' }}</dd>
                                </div>
                            </dl>
                        </article>
                    @endforeach
                @endforeach
            </div>
        @endif
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-semibold text-gray-950 dark:text-white">Factuurstatus</h2>

        @forelse ($company->invoices as $invoice)
            <article class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                <h3 class="font-medium text-gray-950 dark:text-white">
                    Factuur {{ $invoice->invoice_number }}
                </h3>
                <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                        <dd>{{ ucfirst(str_replace('_', ' ', $invoice->status)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Bedrag</dt>
                        <dd>{{ $invoice->amount }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Vervaldatum</dt>
                        <dd>{{ $invoice->due_date?->format('d-m-Y') }}</dd>
                    </div>
                    @if ($invoice->paid_at)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Betaald op</dt>
                            <dd>{{ $invoice->paid_at->format('d-m-Y') }}</dd>
                        </div>
                    @endif
                </dl>
            </article>
        @empty
            <p class="text-sm text-gray-500 dark:text-gray-400">Geen facturen bekend.</p>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-semibold text-gray-950 dark:text-white">Leaseafspraken</h2>

        @forelse ($company->quotes as $quote)
            <article class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                <h3 class="font-medium text-gray-950 dark:text-white">Offerte #{{ $quote->id }}</h3>
                <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                        <dd>{{ ucfirst(str_replace('_', ' ', $quote->status)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Looptijd</dt>
                        <dd>{{ $quote->contract_duration_months }} maanden</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Digitaal ondertekend</dt>
                        <dd>{{ $quote->signed_digitally ? 'Ja' : 'Nee' }}</dd>
                    </div>
                    @if ($quote->signed_at)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Ondertekend op</dt>
                            <dd>{{ $quote->signed_at->format('d-m-Y') }}</dd>
                        </div>
                    @endif
                </dl>
            </article>
        @empty
            <p class="text-sm text-gray-500 dark:text-gray-400">Geen leaseafspraken bekend.</p>
        @endforelse
    </section>
</div>
