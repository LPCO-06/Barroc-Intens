<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('allows admins to access the user list', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->get(route('filament.admin.resources.users.index'))
        ->assertOk();
});

it('forbids non-admins from user management pages', function () {
    $employee = User::factory()->create(['role' => 'Sales']);
    $record = User::factory()->create(['role' => 'Finance']);

    $this->actingAs($employee);

    $this->get(route('filament.admin.resources.users.index'))
        ->assertForbidden();

    $this->get(route('filament.admin.resources.users.create'))
        ->assertForbidden();

    $this->get(route('filament.admin.resources.users.edit', ['record' => $record]))
        ->assertForbidden();
});

it('allows non-admin users to access the dashboard', function () {
    $employee = User::factory()->create(['role' => 'Sales']);

    $this->actingAs($employee)
        ->get(route('filament.admin.pages.dashboard'))
        ->assertOk();
});

it('stores a newly created user password as a hash', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'New User',
            'email' => 'new-user@example.com',
            'password' => 'plain-text-password',
            'role' => 'Sales',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::query()->where('email', 'new-user@example.com')->firstOrFail();

    expect(Hash::check('plain-text-password', $user->password))->toBeTrue();
});

it('hashes an updated password and keeps an unchanged password when the field is empty', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $user = User::factory()->create(['password' => Hash::make('original-password')]);

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->fillForm(['password' => 'updated-password'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Hash::check('updated-password', $user->refresh()->password))->toBeTrue();

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->fillForm(['password' => ''])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Hash::check('updated-password', $user->refresh()->password))->toBeTrue();
});
