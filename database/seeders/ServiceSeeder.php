<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Custom Web Development',
                'icon' => 'monitor',
                'description' => 'Aplikasi web skala enterprise, portal B2B, dan SaaS yang cepat, aman, serta responsif.',
                'benefits' => ['Performa Tinggi', 'Arsitektur Microservices', 'SEO Friendly'],
            ],
            [
                'title' => 'Mobile App Development',
                'icon' => 'smartphone',
                'description' => 'Aplikasi iOS dan Android native atau cross-platform dengan UX yang intuitif.',
                'benefits' => ['React Native / Flutter', 'Offline Support', 'Push Notifications'],
            ],
            [
                'title' => 'UI/UX Design',
                'icon' => 'layers',
                'description' => 'Desain antarmuka modern yang tidak hanya indah secara visual namun sangat fungsional.',
                'benefits' => ['Wireframing', 'Prototyping', 'Usability Testing'],
            ],
            [
                'title' => 'Data & Cloud Architecture',
                'icon' => 'database',
                'description' => 'Migrasi cloud, manajemen database, dan optimalisasi infrastruktur yang aman.',
                'benefits' => ['AWS / GCP', 'High Availability', 'Data Security'],
            ],
            [
                'title' => 'IT Consulting & Audit',
                'icon' => 'search',
                'description' => 'Penilaian infrastruktur IT Anda saat ini dan penyusunan peta jalan digitalisasi.',
                'benefits' => ['Code Review', 'Tech Stack Strategy', 'Cost Optimization'],
            ],
            [
                'title' => 'Maintenance & Support',
                'icon' => 'check-circle-2',
                'description' => 'Dukungan teknis purna jual, pembaruan keamanan, dan optimalisasi sistem berkala.',
                'benefits' => ['SLA Terjamin', 'Monitoring 24/7', 'Bug Fixing Cepat'],
            ],
        ];

        foreach ($services as $i => $data) {
            Service::updateOrCreate(
                ['title' => $data['title']],
                $data + ['order' => $i, 'is_active' => true]
            );
        }
    }
}
