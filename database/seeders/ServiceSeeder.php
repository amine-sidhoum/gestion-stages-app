<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nom_service' => 'Informatique',
                'responsable' => 'Responsable Informatique',
                'capacite'    => 10,
            ],
            [
                'nom_service' => 'Administration',
                'responsable' => 'Responsable Administration',
                'capacite'    => 8,
            ],
            [
                'nom_service' => 'Bibliothèque',
                'responsable' => 'Responsable Bibliothèque',
                'capacite'    => 5,
            ],
            [
                'nom_service' => 'Laboratoire',
                'responsable' => 'Responsable Laboratoire',
                'capacite'    => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['nom_service' => $service['nom_service']],
                [
                    'responsable' => $service['responsable'],
                    'capacite'    => $service['capacite'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }
    }
}
