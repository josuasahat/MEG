<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'Bank Sinergi Nusantara',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Bank+Sinergi&font=outfit',
                'website_url' => null,
            ],
            [
                'name' => 'Sumber Makmur Logistics',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Sumber+Makmur&font=outfit',
                'website_url' => null,
            ],
            [
                'name' => 'Cahaya Retail Group',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Cahaya+Retail&font=outfit',
                'website_url' => null,
            ],
            [
                'name' => 'Telkom Digital Nusantara',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Telkom+Digital&font=outfit',
                'website_url' => null,
            ],
            [
                'name' => 'Medika Sehat Indonesia',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Medika+Sehat&font=outfit',
                'website_url' => null,
            ],
            [
                'name' => 'Global Energi Bersih',
                'logo' => 'https://placehold.co/240x100/ffffff/203e7a?text=Global+Energi&font=outfit',
                'website_url' => null,
            ],
        ];

        foreach ($partners as $i => $data) {
            Partner::updateOrCreate(
                ['name' => $data['name']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
