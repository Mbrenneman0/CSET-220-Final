<?php

namespace Database\Seeders;

use App\Models\Medication;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = require database_path('data/MedicationList.php');
        foreach($names as $name){
            Medication::firstOrCreate([
                Medication::MEDICATION_NAME => $name,
            ]);
        }
    }
}
