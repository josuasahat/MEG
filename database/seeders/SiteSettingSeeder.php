<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::setMany([
            'company_name' => 'PT Main Epic Global',
            'company_tagline' => 'Mitra Transformasi Digital untuk Bisnis Anda',
            'hero_image' => '',
            'hero_badge' => 'Software House Terdepan di Indonesia',
            'hero_title_line1' => 'Membangun Masa Depan',
            'hero_title_line2' => 'Digital Anda',
            'hero_subtitle' => 'Kami mengubah ide brilian Anda menjadi produk perangkat lunak tangguh, terukur, dan berpusat pada pengguna yang mendorong pertumbuhan bisnis.',
            'business_field' => 'Jasa Pengembangan Perangkat Lunak (Software House) & Konsultasi Teknologi Informasi',
            'about_paragraph_1' => 'PT Main Epic Global lahir dari visi untuk menjembatani kesenjangan antara bisnis konvensional dan ekosistem digital modern. Kami memulai perjalanan ini sebagai tim kecil yang penuh semangat di Indonesia.',
            'about_paragraph_2' => 'Sebagai perusahaan pengembang perangkat lunak (software house) profesional, kami berspesialisasi dalam merancang, membangun, dan memelihara aplikasi web dan mobile kustom yang menyelesaikan tantangan bisnis nyata.',
            'vision_text' => 'Menjadi katalisator transformasi digital terkemuka yang memberdayakan bisnis global melalui inovasi teknologi.',
            'mission_text' => 'Menghadirkan solusi teknologi mutakhir yang solutif, terukur, dan berdampak positif bagi efisiensi klien.',
            'stat_projects' => '85+',
            'stat_clients' => '40+',
            'stat_years' => '6',
            'stat_satisfaction' => '99%',
            'contact_address' => "Jl. Rasuna Said, Kuningan\nJakarta Selatan, Indonesia",
            'contact_email' => 'hello@mainepicglobal.com',
            'contact_phone' => '+62 21 555 1234',
            'contact_website' => 'https://mainepicglobal.com',
            'social_facebook' => '#',
            'social_twitter' => '#',
            'social_linkedin' => '#',
            'social_instagram' => '#',
        ]);
    }
}
