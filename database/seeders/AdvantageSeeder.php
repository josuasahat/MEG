<?php

namespace Database\Seeders;

use App\Models\Advantage;
use Illuminate\Database\Seeder;

class AdvantageSeeder extends Seeder
{
    public function run(): void
    {
        $advantages = [
            'Tim ahli (Senior Developer, UI/UX, DevOps).',
            'Penggunaan teknologi modern (React, Node.js, Go, Python).',
            'Metodologi Agile/Scrum untuk transparansi progres.',
            'Jaminan keamanan dan NDA (Non-Disclosure Agreement).',
            'Layanan maintenance terdedikasi setelah peluncuran.',
        ];

        foreach ($advantages as $i => $text) {
            Advantage::updateOrCreate(
                ['text' => $text],
                ['order' => $i, 'is_active' => true]
            );
        }
    }
}
