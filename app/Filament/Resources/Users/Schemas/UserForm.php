<?php

namespace App\Filament\Resources\Users\Schemas;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone_number'),
                TextInput::make('branch'),
                TextInput::make('password')->password()->required(),
                Select::make('role')
                ->options([
                    'Admin' => 'Admin',
                    'HoofdMaintenance' => 'HoofdMaintenance',
                    'Maintenance' => 'Maintenance',
                    'Inkoop' => 'Inkoop',
                    'Finance' => 'Finance',
                    'Sales' => 'Sales',
                    'Hoofdplanner' => 'Hoofdplanner',
                ])
                ->required(),
            ]);
    }
}
