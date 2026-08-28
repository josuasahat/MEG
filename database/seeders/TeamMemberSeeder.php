<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $team = [
            [
                'name' => 'Budi Santoso',
                'role' => 'Chief Executive Officer',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400&h=400',
                'description' => '10+ tahun pengalaman memimpin transformasi digital di berbagai perusahaan enterprise.',
            ],
            [
                'name' => 'Sarah Wijaya',
                'role' => 'Chief Technology Officer',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400&h=400',
                'description' => 'Mantan arsitek sistem di tech giant, ahli dalam skalabilitas cloud & microservices.',
            ],
            [
                'name' => 'Kevin Pratama',
                'role' => 'Head of Design',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=400&h=400',
                'description' => 'Spesialis UI/UX yang obsesif terhadap detail desain yang human-centric.',
            ],
        ];

        foreach ($team as $i => $data) {
            TeamMember::updateOrCreate(
                ['name' => $data['name']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
