<?php

namespace Database\Seeders;

use App\Models\CompanyValue;
use Illuminate\Database\Seeder;

class CompanyValueSeeder extends Seeder
{
    public function run(): void
    {
        $values = [
            [
                'title' => 'Inovasi Tanpa Henti',
                'description' => 'Kami selalu mengeksplorasi teknologi terbaru untuk memberikan solusi terbaik.',
                'icon' => 'zap',
                'color' => 'gold',
            ],
            [
                'title' => 'Integritas & Transparansi',
                'description' => 'Kejujuran adalah pondasi dari setiap baris kode dan komunikasi kami.',
                'icon' => 'shield-check',
                'color' => 'navy',
            ],
            [
                'title' => 'Kolaborasi Kuat',
                'description' => 'Sukses klien adalah sukses kami. Kami bekerja sebagai perpanjangan tim Anda.',
                'icon' => 'users',
                'color' => 'teal',
            ],
            [
                'title' => 'Kualitas Tanpa Kompromi',
                'description' => 'Standar kode tinggi, pengujian ketat, dan arsitektur yang terukur.',
                'icon' => 'trophy',
                'color' => 'gold',
            ],
        ];

        foreach ($values as $i => $data) {
            CompanyValue::updateOrCreate(
                ['title' => $data['title']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
