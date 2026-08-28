<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'FinDash - Financial Dashboard',
                'category' => 'Web Application',
                'client_name' => 'Bank Sinergi Nusantara',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800',
                'tags' => ['React', 'Node.js', 'PostgreSQL'],
            ],
            [
                'title' => 'MedCare - Telemedicine App',
                'category' => 'Mobile Application',
                'client_name' => 'Medika Sehat Indonesia',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&q=80&w=800',
                'tags' => ['Flutter', 'Firebase', 'WebRTC'],
            ],
            [
                'title' => 'LogisTrack - SCM System',
                'category' => 'Enterprise System',
                'client_name' => 'Sumber Makmur Logistics',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=800',
                'tags' => ['Vue.js', 'Go', 'AWS'],
            ],
        ];

        foreach ($portfolios as $i => $data) {
            Portfolio::updateOrCreate(
                ['title' => $data['title']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
