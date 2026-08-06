<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Vexia',
            'email' => 'admin@vexia.com',
            'password' => 'password',
            'address' => 'Av. Principal 123',
            'phone' => '555-0100',
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@vexia.com',
            'password' => 'password',
            'address' => 'Calle Secundaria 456',
            'phone' => '555-0200',
            'is_admin' => false,
        ]);

        $this->call(CatalogSeeder::class);
    }
}
