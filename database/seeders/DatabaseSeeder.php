<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Maarten Pulles',
            'email' => 'maarten.pulles@barroc-intens.nl',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Jorris Pulles',
            'email' => 'jorris.pulles@barroc-intens.nl',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'is_active' => true,
        ]);

        User::factory(10)->create([
            'role' => fn () => fake()->randomElement([
                'HoofdMaintenance',
                'Maintenance',
                'Inkoop',
                'Finance',
                'Sales',
                'Hoofdplanner',
            ]),
        ]);

        Material::factory(10)->create();
    }
}
