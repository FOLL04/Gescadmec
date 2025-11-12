<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Niveau;
use Illuminate\Support\Facades\DB;


class NiveauSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $niveaux = [
            ['code' => 'A1', 'nom' => 'Niveau Débutant 1', 'duree_standard_mois' => 3],
            ['code' => 'A2', 'nom' => 'Niveau Débutant 2', 'duree_standard_mois' => 3],
            ['code' => 'B1', 'nom' => 'Niveau Intermédiaire 1', 'duree_standard_mois' => 3],
            ['code' => 'B2', 'nom' => 'Niveau Intermédiaire 2', 'duree_standard_mois' => 3],
            ['code' => 'C1', 'nom' => 'Niveau Avancé 1', 'duree_standard_mois' => 3],
            ['code' => 'C2', 'nom' => 'Niveau Avancé 2', 'duree_standard_mois' => 3],
        ];

        foreach ($niveaux as $niveau) {
            Niveau::updateOrCreate(
                ['code' => $niveau['code']], // critère d’unicité
                $niveau // données à insérer ou mettre à jour
            );
        }
    }
}
