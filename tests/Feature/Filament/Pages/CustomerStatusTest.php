<?php

use App\Filament\Pages\CustomerStatus;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Quote;
use App\Models\User;
use App\Models\WorkOrder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('shows a sales user all customer status records in the details modal', function () {
    $sales = User::factory()->create(['role' => 'Sales']);
    $company = Company::factory()->create(['name' => 'Acme Coffee']);
    $invoice = Invoice::factory()->create([
        'company_id' => $company->id,
        'quote_id' => null,
        'invoice_number' => 'INV-100',
        'amount' => '123.45',
        'status' => 'herinnering',
        'due_date' => '2026-03-15',
        'paid_at' => null,
    ]);
    $quote = Quote::query()->create([
        'company_id' => $company->id,
        'intake_id' => null,
        'created_by' => $sales->id,
        'status' => 'goedgekeurd',
        'contract_duration_months' => 24,
        'signed_digitally' => true,
        'signed_at' => '2026-01-15 12:00:00',
        'sent_at' => null,
        'intake_id_id' => $sales->id,
        'created_by_id' => $sales->id,
    ]);
    $request = MaintenanceRequest::factory()->create([
        'company_id' => $company->id,
        'request_type' => 'levering_apparaat',
        'status' => 'ingepland',
    ]);
    $workOrder = WorkOrder::factory()->create([
        'request_id' => $request->id,
        'scheduled_date' => '2026-02-20',
        'scheduled_time' => '10:30:00',
        'is_delivered' => true,
        'is_completed' => false,
    ]);

    $this->actingAs($sales)
        ->get(route('filament.admin.pages.customer-status'))
        ->assertOk();

    Livewire::test(CustomerStatus::class)
        ->mountAction(TestAction::make('viewDetails')->table($company))
        ->assertActionMounted(TestAction::make('viewDetails')->table($company))
        ->assertMountedActionModalSee([
            'Acme Coffee',
            'Bestelstatus',
            'Werkorder #'.$workOrder->id,
            'Ingepland',
            '20-02-2026',
            '10:30',
            'Afgeleverd',
            'Factuurstatus',
            $invoice->invoice_number,
            'Herinnering',
            '123.45',
            '15-03-2026',
            'Leaseafspraken',
            'Offerte #'.$quote->id,
            'Goedgekeurd',
            '24 maanden',
            '15-01-2026',
        ]);
});
