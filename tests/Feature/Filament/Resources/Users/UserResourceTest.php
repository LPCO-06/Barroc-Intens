<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
