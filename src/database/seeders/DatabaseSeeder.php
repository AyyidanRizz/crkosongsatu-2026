<?php

namespace Database\Seeders;

use App\Models\Subjek;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            WaliMuridSeeder::class,
            StudentSeeder::class,
            JadwalSeeder::class,
            MataPelajaranSeeder::class
        ]);
    }
}
