<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContentSeeder::class);

        // Local convenience account; create a real one with `php artisan admin:create`.
        if (app()->isLocal()) {
            User::firstOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
                ['name' => 'Kamrul Hasan', 'password' => env('ADMIN_PASSWORD', 'password')],
            );
        }
    }
}
