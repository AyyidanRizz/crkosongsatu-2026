<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Student::firstOrCreate([
            'name'=>'John Doe',
            'email'=>'johndoe@example.com',
            'phone'=>'081234567844',
            'wali_murid_id'=> 1,
        ]);
    }
}
