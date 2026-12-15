<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\CoffeeMachine;
use App\Models\CoffeeBean;
use App\Models\Material;
use App\Models\IntakeNote;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\WorkOrder;
use App\Models\WorkOrderAssignee;
use App\Models\WorkOrderRequiredMaterial;
use App\Models\PlannerSchedule;
use App\Models\ContactInquiry;
use App\Models\Notification;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // 1. USERS (Strikt 2 Admin users, niet meer en niet minder)
        // =====================================================================
        $adminUsers = collect([
            User::create([
                'name' => 'Sander de Vries',
                'email' => 's.devries@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210001',
                'role' => 'admin',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Anouk van Dijk',
                'email' => 'a.vandijk@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '040-2910002',
                'role' => 'admin',
                'branch' => 'Eindhoven',
                'is_active' => true,
            ]),
        ]);

        $salesUsers = collect([
            User::create([
                'name' => 'Daan Vermeulen',
                'email' => 'd.vermeulen@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210010',
                'role' => 'sales',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Lotte Bakker',
                'email' => 'l.bakker@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210011',
                'role' => 'sales',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Thijs Hendriks',
                'email' => 't.hendriks@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '040-2910012',
                'role' => 'sales',
                'branch' => 'Eindhoven',
                'is_active' => true,
            ]),
        ]);

        $financeUsers = collect([
            User::create([
                'name' => 'Mirjam Janssen',
                'email' => 'm.janssen@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210020',
                'role' => 'finance',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Bram Peters',
                'email' => 'b.peters@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210021',
                'role' => 'finance',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
        ]);

        $inkoopUsers = collect([
            User::create([
                'name' => 'Kees van den Berg',
                'email' => 'k.vandenberg@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '076-5210030',
                'role' => 'inkoop',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
        ]);

        $hoofdMaintenance = User::create([
            'name' => 'Jeroen Willems',
            'email' => 'j.willems@barroc-intens.nl',
            'password' => Hash::make('Barroc2026!'),
            'phone_number' => '076-5210040',
            'role' => 'hoofd_maintenance',
            'branch' => 'Breda',
            'is_active' => true,
        ]);

        $hoofdPlanner = User::create([
            'name' => 'Femke Brouwer',
            'email' => 'f.brouwer@barroc-intens.nl',
            'password' => Hash::make('Barroc2026!'),
            'phone_number' => '076-5210045',
                'role' => 'hoofdplanner',
            'branch' => 'Breda',
            'is_active' => true,
        ]);

        $maintenanceUsers = collect([
            User::create([
                'name' => 'Rick Meijer',
                'email' => 'r.meijer@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '06-12345601',
                'role' => 'maintenance',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Niels de Groot',
                'email' => 'n.degroot@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '06-12345602',
                'role' => 'maintenance',
                'branch' => 'Breda',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Sven Kuipers',
                'email' => 's.kuipers@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '06-12345603',
                'role' => 'maintenance',
                'branch' => 'Eindhoven',
                'is_active' => true,
            ]),
            User::create([
                'name' => 'Tom van Leeuwen',
                'email' => 't.vanleeuwen@barroc-intens.nl',
                'password' => Hash::make('Barroc2026!'),
                'phone_number' => '06-12345604',
                'role' => 'maintenance',
                'branch' => 'Eindhoven',
                'is_active' => false, // Inactieve medewerker om filter te testen
            ]),
        ]);

        // =====================================================================
        // 2. COFFEE MACHINES & COFFEE BEANS (Catalogus)
        // =====================================================================
        $machines = collect([
            CoffeeMachine::create([
                'name' => 'Barroc Intens Bit Light',
                'description' => 'Compacte zakelijke volautomaat voor kleine kantoren en vergaderruimtes tot 25 medewerkers.',
                'specifications' => 'Capaciteit: 80 kopjes/dag | Bonenreservoir: 1.2 kg | Wateraansluiting of 4L tank | 230V / 1850W',
                'price' => 2450.00,
                'is_available' => true,
                'is_top_selling' => false,
                'is_new' => false,
            ]),
            CoffeeMachine::create([
                'name' => 'Barroc Intens Bit Deluxe',
                'description' => 'Krachtige dubbele-molen koffiemachine met versmelkopschuimer en 10-inch touchscreen.',
                'specifications' => 'Capaciteit: 200 kopjes/dag | 2x Bonenreservoir: 1.5 kg | Vaste wateraansluiting | Automatische reiniging',
                'price' => 4295.00,
                'is_available' => true,
                'is_top_selling' => true,
                'is_new' => false,
            ]),
            CoffeeMachine::create([
                'name' => 'Barroc Intens Italian Pro X2',
                'description' => 'High-capacity horeca- en bedrijfsoplossing voor grote kantoorpanden en bedrijfskantines.',
                'specifications' => 'Capaciteit: 450 kopjes/dag | 3x Bonenreservoir | Dubbele uitloop | Telemetrie-koppeling',
                'price' => 6850.00,
                'is_available' => true,
                'is_top_selling' => true,
                'is_new' => true,
            ]),
            CoffeeMachine::create([
                'name' => 'Barroc Intens Espresso One',
                'description' => 'Strak vormgegeven espresso- en lungo-automaat voor showrooms en ontvangstbalies.',
                'specifications' => 'Capaciteit: 120 kopjes/dag | Bonenreservoir: 1.5 kg | Fluisterstille keramische schijven',
                'price' => 3190.00,
                'is_available' => true,
                'is_top_selling' => false,
                'is_new' => true,
            ]),
            CoffeeMachine::create([
                'name' => 'Barroc Intens Classic V1 (Uitlopend)',
                'description' => 'Vorig generatie model, momenteel niet beschikbaar voor nieuwe lease- of koopcontracten.',
                'specifications' => 'Capaciteit: 150 kopjes/dag | Bonenreservoir: 1.0 kg',
                'price' => 2890.00,
                'is_available' => false,
                'is_top_selling' => false,
                'is_new' => false,
            ]),
        ]);

        $beans = collect([
            CoffeeBean::create([
                'name' => 'Barroc Gold Crema 100% Arabica',
                'roast_level' => 'medium',
                'flavor_notes' => 'Zachte tonen van geroosterde hazelnoot, karamel en een vleugje melkchocolade.',
                'price_per_kg' => 19.50,
                'is_available' => true,
            ]),
            CoffeeBean::create([
                'name' => 'Intens Dark Espresso Blend',
                'roast_level' => 'dark',
                'flavor_notes' => 'Krachtige body met pure cacao, gebrande amandel en een rijke cremalaag.',
                'price_per_kg' => 18.75,
                'is_available' => true,
            ]),
            CoffeeBean::create([
                'name' => 'Breda Morning Roast (Medium-Dark)',
                'roast_level' => 'medium_dark',
                'flavor_notes' => 'Volle smaak met kruidige ondertoon en subtiele zoetheid van rietsuiker.',
                'price_per_kg' => 17.95,
                'is_available' => true,
            ]),
            CoffeeBean::create([
                'name' => 'Barroc Swiss Water Decaf',
                'roast_level' => 'medium',
                'flavor_notes' => '100% cafeïnevrij zonder smaakverlies, tonen van honing en geroosterd brood.',
                'price_per_kg' => 21.25,
                'is_available' => true,
            ]),
        ]);

        // =====================================================================
        // 3. MATERIALS (Verbruiksmaterialen & Instrumenten voor Maintenance/Inkoop)
        // =====================================================================
        $materials = collect([
            Material::create([
                'name' => 'Zetgroep O-ring Set (EPDM)',
                'sku' => 'MAT-10011',
                'unit' => 'set',
                'is_consumable' => true,
                'stock_quantity' => 85,
                'min_stock_level' => 20,
            ]),
            Material::create([
                'name' => 'Brita Purity C150 Quell ST Waterfilter',
                'sku' => 'MAT-10024',
                'unit' => 'stuks',
                'is_consumable' => true,
                'stock_quantity' => 34,
                'min_stock_level' => 15,
            ]),
            Material::create([
                'name' => 'Barroc Reinigingstabletten (pot 100 stuks)',
                'sku' => 'MAT-10038',
                'unit' => 'stuks',
                'is_consumable' => true,
                'stock_quantity' => 62,
                'min_stock_level' => 25,
            ]),
            Material::create([
                'name' => 'Melksysteem Reiniger Vloeibaar',
                'sku' => 'MAT-10042',
                'unit' => 'liter',
                'is_consumable' => true,
                'stock_quantity' => 12,
                'min_stock_level' => 15, // Bewust onder min_stock_level voor Inkoop alert
            ]),
            Material::create([
                'name' => 'Keramische Maalschijven Set 64mm',
                'sku' => 'MAT-10059',
                'unit' => 'set',
                'is_consumable' => true,
                'stock_quantity' => 19,
                'min_stock_level' => 8,
            ]),
            Material::create([
                'name' => 'Digitale Druk- & Temperatuurmeter Kit',
                'sku' => 'INS-20001',
                'unit' => 'set',
                'is_consumable' => false, // Instrument: wordt niet permanent afgeschreven
                'stock_quantity' => 6,
                'min_stock_level' => 2,
            ]),
            Material::create([
                'name' => 'Torx & Precisie Schroevendraaierset',
                'sku' => 'INS-20002',
                'unit' => 'set',
                'is_consumable' => false,
                'stock_quantity' => 8,
                'min_stock_level' => 3,
            ]),
        ]);

        // =====================================================================
        // 4. COMPANIES (B2B Klanten met willekeurig Sales ownership)
        // =====================================================================
        $companiesData = [
            [
                'name' => 'Van der Valk Hotel Breda',
                'kvk_number' => '20094812',
                'address' => 'Princenhagelaan 5',
                'postal_code' => '4813 DA',
                'city' => 'Breda',
                'phone_number' => '076-5226055',
                'email' => 'inkoop@breda.valk.nl',
                'employee_count' => 145,
                'contact_person' => 'Martijn van der Valk',
            ],
            [
                'name' => 'De Kroon Advocaten & Notarissen',
                'kvk_number' => '20148932',
                'address' => 'Ginnekenweg 142',
                'postal_code' => '4818 JK',
                'city' => 'Breda',
                'phone_number' => '076-5319800',
                'email' => 'office@dekroonadvocaten.nl',
                'employee_count' => 38,
                'contact_person' => 'Sophie de Kroon',
            ],
            [
                'name' => 'Brabant Logistiek & Transport B.V.',
                'kvk_number' => '18076543',
                'address' => 'Minervum 7042',
                'postal_code' => '4817 ZL',
                'city' => 'Breda',
                'phone_number' => '076-5714420',
                'email' => 'facilitair@brabantlogistiek.nl',
                'employee_count' => 210,
                'contact_person' => 'Henk van Gils',
            ],
            [
                'name' => 'TechCampus Eindhoven B.V.',
                'kvk_number' => '17234901',
                'address' => 'High Tech Campus 27',
                'postal_code' => '5656 AE',
                'city' => 'Eindhoven',
                'phone_number' => '040-2305510',
                'email' => 'facilities@techcampuseindhoven.nl',
                'employee_count' => 320,
                'contact_person' => 'Nadia El Idrissi',
            ],
            [
                'name' => 'Brouwerij & Proeflokaal De Beyerd',
                'kvk_number' => '20012398',
                'address' => 'Boschstraat 26',
                'postal_code' => '4811 GH',
                'city' => 'Breda',
                'phone_number' => '076-5214265',
                'email' => 'beheer@beyerd.nl',
                'employee_count' => 24,
                'contact_person' => 'Piet de Jongh',
            ],
            [
                'name' => 'MediZorg Kliniek Tilburg',
                'kvk_number' => '18099812',
                'address' => 'Spoorlaan 318',
                'postal_code' => '5038 CC',
                'city' => 'Tilburg',
                'phone_number' => '013-5448890',
                'email' => 'receptie@medizorgtilburg.nl',
                'employee_count' => 95,
                'contact_person' => 'Dr. Claire Verhoeven',
            ],
        ];

        $companies = collect($companiesData)->map(function ($data) use ($salesUsers) {
            return Company::create(array_merge($data, [
                'created_by' => $salesUsers->random()->id,
            ]));
        });

        // =====================================================================
        // 5. INTAKE NOTES, QUOTES, QUOTE ITEMS & INVOICES (End-to-end Sales -> Finance)
        // =====================================================================
        $quoteStatuses = ['concept', 'te_beoordelen', 'goedgekeurd', 'goedgekeurd', 'afgekeurd', 'te_beoordelen'];
        $invoiceCounter = 1;

        foreach ($companies as $index => $company) {
            $salesOwner = $salesUsers->random();
            $machine = $machines->where('is_available', true)->random();
            $bean = $beans->random();
            $machineQty = rand(1, 4);
            $beanKgQty = $machineQty * 15;

            $intake = IntakeNote::create([
                'company_id' => $company->id,
                'sales_user_id' => $salesOwner->id,
                'cups_per_day' => $company->employee_count * 3,
                'desired_machine_count' => $machineQty,
                'recommended_machine_id' => $machine->id,
                'preferred_bean_id' => $bean->id,
                'wants_maintenance_contract' => true,
                'maintenance_frequency' => $company->employee_count > 100 ? 'Maandelijks' : 'Per kwartaal',
                'notes' => 'Klant wil vaste wateraansluiting op elke verdieping en snelle responstijd bij storingen.',
            ]);

            $status = $quoteStatuses[$index % count($quoteStatuses)];
            $isApproved = $status === 'goedgekeurd';
            $isRejected = $status === 'afgekeurd';
            $isReviewed = $isApproved || $isRejected;

            $totalMachines = $machine->price * $machineQty;
            $totalBeans = $bean->price_per_kg * $beanKgQty;
            $maintenanceFee = 350.00 * $machineQty;
            $grandTotal = $totalMachines + $totalBeans + $maintenanceFee;

            $quote = Quote::create([
                'company_id' => $company->id,
                'intake_id' => $intake->id,
                'created_by' => $salesOwner->id,
                'reviewed_by' => $isReviewed ? $financeUsers->random()->id : null,
                'status' => $status,
                'rejection_reason' => $isRejected ? 'Kredietcheck onvoldoende voor levering op rekening; aanbetaling van 50% vereist.' : null,
                'contract_duration_months' => 12,
                'total_amount' => $grandTotal,
                'signed_digitally' => $isApproved,
                'signed_at' => $isApproved ? Carbon::now()->subDays(rand(5, 20)) : null,
                'sent_at' => $status !== 'concept' ? Carbon::now()->subDays(rand(10, 25)) : null,
            ]);

            QuoteItem::create([
                'quote_id' => $quote->id,
                'machine_id' => $machine->id,
                'bean_id' => null,
                'description' => $machine->name . ' (Koop / Zakelijk)',
                'quantity' => $machineQty,
                'unit_price' => $machine->price,
            ]);

            QuoteItem::create([
                'quote_id' => $quote->id,
                'machine_id' => null,
                'bean_id' => $bean->id,
                'description' => $bean->name . ' (Startpakket per kg)',
                'quantity' => $beanKgQty,
                'unit_price' => $bean->price_per_kg,
            ]);

            QuoteItem::create([
                'quote_id' => $quote->id,
                'machine_id' => null,
                'bean_id' => null,
                'description' => 'Jaarlijks All-in Onderhoudscontract (12 maanden)',
                'quantity' => $machineQty,
                'unit_price' => 350.00,
            ]);

            // Alleen bij digitaal ondertekende, goedgekeurde offertes een factuur aanmaken
            if ($isApproved) {
                $isPaid = ($index % 2 === 0);
                Invoice::create([
                    'quote_id' => $quote->id,
                    'company_id' => $company->id,
                    'invoice_number' => sprintf('FAC-2026-%04d', $invoiceCounter++),
                    'amount' => $grandTotal,
                    'status' => $isPaid ? 'betaald' : 'verzonden',
                    'due_date' => Carbon::now()->addDays($isPaid ? -5 : 21)->toDateString(),
                    'paid_at' => $isPaid ? Carbon::now()->subDays(2) : null,
                    'sent_at' => Carbon::now()->subDays(9),
                ]);
            }
        }

        // =====================================================================
        // 6. MAINTENANCE REQUESTS, WORK ORDERS, ASSIGNEES, REQUIRED MATERIALS & SCHEDULES
        // =====================================================================
        $requestsSpecs = [
            [
                'company' => $companies[0],
                'machine' => $machines[2],
                'request_type' => 'storing',
                'department_location' => 'Ontbijtzaal Begane Grond',
                'responsible_person' => 'Martijn van der Valk',
                'priority' => 1,
                'status' => 'ingepland',
                'description' => 'Foutcode E14: Melkopschuimer bouwt geen stoomdruk op tijdens ochtendspits.',
                'delivery_device_count' => 0,
                'is_delivered' => false,
                'is_completed' => false,
                'date_offset' => 0, // Vandaag op tablet van monteur
                'time' => '09:30:00',
            ],
            [
                'company' => $companies[1],
                'machine' => $machines[1],
                'request_type' => 'levering_apparaat',
                'department_location' => 'Pantry 2e Verdieping',
                'responsible_person' => 'Sophie de Kroon',
                'priority' => 2,
                'status' => 'ingepland',
                'description' => 'Nieuwe plaatsing en aansluiting van 2x Barroc Intens Bit Deluxe inclusief waterfilter.',
                'delivery_device_count' => 2,
                'is_delivered' => false,
                'is_completed' => false,
                'date_offset' => 0, // Vandaag leveren
                'time' => '13:00:00',
            ],
            [
                'company' => $companies[2],
                'machine' => $machines[1],
                'request_type' => 'herhaaldelijk_checkup',
                'department_location' => 'Chauffeurskantine Noord',
                'responsible_person' => 'Henk van Gils',
                'priority' => 2,
                'status' => 'afgerond',
                'description' => 'Periodieke kwartaalbeurt: zetgroep revisie en vervangen Brita waterfilter.',
                'delivery_device_count' => 0,
                'is_delivered' => false,
                'is_completed' => true,
                'date_offset' => -3,
                'time' => '10:00:00',
            ],
            [
                'company' => $companies[3],
                'machine' => $machines[2],
                'request_type' => 'levering_apparaat',
                'department_location' => 'Gebouw 27 - Centrale Hal',
                'responsible_person' => 'Nadia El Idrissi',
                'priority' => 1,
                'status' => 'aanpak_ready',
                'description' => 'Levering van 3 nieuwe Italian Pro X2 machines na akkoord offerte.',
                'delivery_device_count' => 3,
                'is_delivered' => false,
                'is_completed' => false,
                'date_offset' => 2,
                'time' => '08:30:00',
            ],
            [
                'company' => $companies[4],
                'machine' => $machines[0],
                'request_type' => 'voorraad_op',
                'department_location' => 'Bar & Keuken',
                'responsible_person' => 'Piet de Jongh',
                'priority' => 3,
                'status' => 'nieuw',
                'description' => 'Reinigingstabletten en waterfilters op locatie zijn bijna op.',
                'delivery_device_count' => 0,
                'is_delivered' => false,
                'is_completed' => false,
                'date_offset' => null, // Nog niet ingepland door Hoofd-maintenance
                'time' => null,
            ],
        ];

        $activeMechanics = $maintenanceUsers->where('is_active', true)->values();

        foreach ($requestsSpecs as $spec) {
            $request = MaintenanceRequest::create([
                'company_id' => $spec['company']->id,
                'machine_id' => $spec['machine']->id,
                'request_type' => $spec['request_type'],
                'department_location' => $spec['department_location'],
                'responsible_person' => $spec['responsible_person'],
                'priority' => $spec['priority'],
                'status' => $spec['status'],
                'description' => $spec['description'],
            ]);

            // Alleen werkbon en planning aanmaken als de aanvraag al is opgepakt (niet 'nieuw')
            if ($spec['date_offset'] !== null) {
                $leadMechanic = $activeMechanics->random();
                $coMechanic = $activeMechanics->where('id', '!=', $leadMechanic->id)->random();
                $scheduledDate = Carbon::now()->addDays($spec['date_offset'])->toDateString();

                $workOrder = WorkOrder::create([
                    'request_id' => $request->id,
                    'lead_user_id' => $leadMechanic->id,
                    'scheduled_date' => $scheduledDate,
                    'scheduled_time' => $spec['time'],
                    'delivery_device_count' => $spec['delivery_device_count'],
                    'is_delivered' => $spec['is_delivered'],
                    'is_completed' => $spec['is_completed'],
                    'notes' => $spec['is_completed']
                        ? 'O-ringen vervangen, drukpomp getest op 9 bar. Klant akkoord getekend.'
                        : 'Instrumenten en onderdelen staan klaar in magazijn Breda.',
                    'completed_at' => $spec['is_completed'] ? Carbon::now()->subDays(3)->setTime(12, 15) : null,
                ]);

                // Koppel lead + eventuele tweede monteur in pivot tabel
                WorkOrderAssignee::create([
                    'work_order_id' => $workOrder->id,
                    'user_id' => $leadMechanic->id,
                ]);

                if ($spec['delivery_device_count'] >= 2) {
                    WorkOrderAssignee::create([
                        'work_order_id' => $workOrder->id,
                        'user_id' => $coMechanic->id,
                    ]);
                }

                // Koppel benodigde materialen & instrumenten aan werkbon
                $pickedMaterials = $materials->random(2);
                foreach ($pickedMaterials as $mat) {
                    $reqQty = $mat->is_consumable ? rand(1, 3) : 1;
                    $usedQty = ($spec['is_completed'] && $mat->is_consumable) ? $reqQty : 0;

                    WorkOrderRequiredMaterial::create([
                        'work_order_id' => $workOrder->id,
                        'material_id' => $mat->id,
                        'required_quantity' => $reqQty,
                        'used_quantity' => $usedQty,
                    ]);
                }

                // Koppel aan PlannerSchedule voor Hoofd-maintenance & Hoofdplanner
                PlannerSchedule::create([
                    'user_id' => $leadMechanic->id,
                    'work_order_id' => $workOrder->id,
                    'schedule_date' => $scheduledDate,
                    'start_time' => $spec['time'],
                    'end_time' => Carbon::parse($spec['time'])->addHours(2)->format('H:i:s'),
                    'maintenance_method' => $spec['request_type'] === 'levering_apparaat' ? 'Installatie & Levering' : 'Storing & Revisie',
                    'schedule_type' => 'taak',
                    'approval_status' => 'goedgekeurd',
                    'approved_by' => $hoofdMaintenance->id,
                ]);

                // Melding voor monteur als er nieuwe koffieapparaten bezorgd moeten worden
                if ($spec['request_type'] === 'levering_apparaat') {
                    Notification::create([
                        'user_id' => $leadMechanic->id,
                        'type' => 'levering_apparaat',
                        'title' => 'Nieuwe apparaatlevering ingepland',
                        'message' => "Lever {$spec['delivery_device_count']}x {$spec['machine']->name} af bij {$spec['company']->name} ({$spec['company']->city}) op {$scheduledDate}.",
                        'read_at' => null,
                    ]);
                }
            }
        }

        // Extra beschikbaarheid/vakantie-items in PlannerSchedules voor realistisch roosteroverzicht
        PlannerSchedule::create([
            'user_id' => $activeMechanics[1]->id,
            'work_order_id' => null,
            'schedule_date' => Carbon::now()->addDays(4)->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'maintenance_method' => null,
            'schedule_type' => 'vakantie',
            'approval_status' => 'in_behandeling',
            'approved_by' => $hoofdPlanner->id,
        ]);

        // =====================================================================
        // 7. CONTACT INQUIRIES (Publieke website aanvragen)
        // =====================================================================
        ContactInquiry::create([
            'company_name' => 'Studio Zuid Architecten',
            'contact_name' => 'Eva van der Meer',
            'email' => 'eva@studiozuid.nl',
            'phone_number' => '076-8890123',
            'interested_machine_id' => $machines[1]->id,
            'message' => 'Wij verhuizen volgende maand met 30 collega’s naar een nieuw kantoor in Breda en zoeken een proefplaatsing voor de Bit Deluxe.',
            'confirmation_sent' => true,
        ]);

        ContactInquiry::create([
            'company_name' => 'Autobedrijf De Baronie',
            'contact_name' => 'Marco Koster',
            'email' => 'm.koster@autobedrijfdebaronie.nl',
            'phone_number' => '0162-451290',
            'interested_machine_id' => $machines[3]->id,
            'message' => 'Graag ontvangen wij vrijblijvend informatie over de aanschaf en onderhoudskosten van de Espresso One voor onze wachtruimte.',
            'confirmation_sent' => true,
        ]);

        ContactInquiry::create([
            'company_name' => 'Basisschool De Regenboog',
            'contact_name' => 'Karin Smits',
            'email' => 'directie@obsderegenboog.nl',
            'phone_number' => null,
            'interested_machine_id' => null,
            'message' => 'Welke machine adviseren jullie voor een lerarenkamer met 45 docenten?',
            'confirmation_sent' => false,
        ]);
    }
}