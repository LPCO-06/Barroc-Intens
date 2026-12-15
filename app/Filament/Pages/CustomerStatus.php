<?php

namespace App\Filament\Pages;

use App\Models\Company;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

class CustomerStatus extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.customer-status';

    public function table(Table $table): Table
    {
        return $table
            ->query(Company::query())
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
            ])
            ->recordActions([
                Action::make('viewDetails')
                    ->label('View details')
                    ->modalHeading(fn (Company $record): string => $record->name)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(fn (Company $record): View => view(
                        'filament.pages.customer-status-details',
                        [
                            'company' => $record->load([
                                'invoices',
                                'quotes',
                                'maintenanceRequests.workOrders',
                            ]),
                        ],
                    )),
            ]);
    }
}
