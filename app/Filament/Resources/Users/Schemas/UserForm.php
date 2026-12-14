<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->saved(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Textarea::make('two_factor_secret')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at'),
                TextInput::make('phone_number')
                    ->tel(),
                Select::make('role')
                    ->options([
                        'Admin' => 'Admin',
                        'HoofdMaintenance' => 'Hoofd maintenance',
                        'Maintenance' => 'Maintenance',
                        'Inkoop' => 'Inkoop',
                        'Finance' => 'Finance',
                        'Sales' => 'Sales',
                        'Hoofdplanner' => 'Hoofdplanner',
                    ])
                    ->required(),
                TextInput::make('branch'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
