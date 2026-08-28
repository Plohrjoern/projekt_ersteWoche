<?php

namespace Database\Seeders;

use App\Models\Kurs;
use Illuminate\Database\Seeder;

class KursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kurs::create([
            'kurs' => 'HTML',
            'bezeichnung' => 'Webseiten-Strukturen erstellen',
        ]);

        Kurs::create([
            'kurs' => 'CSS',
            'bezeichnung' => 'Webseiten stylen und designen',
        ]);

        Kurs::create([
            'kurs' => 'JavaScript',
            'bezeichnung' => 'Interaktivität und Logik hinzufügen',
        ]);
    }
}
