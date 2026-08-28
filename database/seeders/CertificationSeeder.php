<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'ISO 27001 - Information Security Management',
                'issuer' => 'BSI Group',
                'year' => '2023',
                'type' => 'certification',
                'image' => 'https://placehold.co/160x160/ffffff/203e7a?text=ISO+27001&font=outfit',
            ],
            [
                'name' => 'Google Cloud Partner',
                'issuer' => 'Google Cloud',
                'year' => '2022',
                'type' => 'certification',
                'image' => 'https://placehold.co/160x160/ffffff/203e7a?text=GCP+Partner&font=outfit',
            ],
            [
                'name' => 'Juara 1 Startup Digital Award',
                'issuer' => 'Kementerian Komunikasi dan Digital',
                'year' => '2023',
                'type' => 'award',
                'image' => 'https://placehold.co/160x160/ffffff/d89319?text=Startup+Award&font=outfit',
            ],
            [
                'name' => 'Best IT Solution Provider',
                'issuer' => 'Indonesia Tech Awards',
                'year' => '2024',
                'type' => 'award',
                'image' => 'https://placehold.co/160x160/ffffff/d89319?text=Tech+Awards&font=outfit',
            ],
        ];

        foreach ($items as $i => $data) {
            Certification::updateOrCreate(
                ['name' => $data['name']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
