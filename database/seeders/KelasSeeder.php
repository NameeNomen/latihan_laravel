<?php

namespace Database\Seeders;
use App\Models\Kelas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    
    public function run(): void
    {
        Kelas::create(['NamaKelas'=> 'Kelas A']);
        Kelas::create(['NamaKelas'=> 'Kelas B']);
        Kelas::create(['NamaKelas'=> 'Kelas C']);
    }
}
