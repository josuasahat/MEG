<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        User::firstOrCreate(
            ['email' => 'admin@mainepicglobal.com'],
            [
                'name' => 'Admin PT Main Epic Global',
                'password' => bcrypt('password123'),
            ]
        );

        $this->call([
            ServiceSeeder::class,
            PortfolioSeeder::class,
            TeamMemberSeeder::class,
            PartnerSeeder::class,
            CertificationSeeder::class,
            CompanyValueSeeder::class,
            AdvantageSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
