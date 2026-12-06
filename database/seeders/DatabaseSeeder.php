<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // On a live server set ADMIN_EMAIL and ADMIN_PASSWORD before the first seed
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mainepicglobal.com')],
            [
                'name' => 'Admin PT Main Epic Global',
                'password' => bcrypt(env('ADMIN_PASSWORD', 'password123')),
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
