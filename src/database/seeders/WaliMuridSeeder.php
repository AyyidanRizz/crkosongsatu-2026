<?php

namespace Database\Seeders;

use App\Models\WaliMurid;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WaliMuridSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        WaliMurid::firstOrCreate([
            'name'=>'Asep',
            'email'=>'AsepGanteng@example.com',
            'phone'=>'088765432122'
        ]);
    }
}
