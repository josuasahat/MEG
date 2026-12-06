<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Prepares the database on each deploy (Vercel runs it during the build, see
| the "vercel" script in composer.json): runs pending migrations, and fills
| in the starter content only while the database has no users yet, so content
| edited in the admin panel is never overwritten.
*/
Artisan::command('meg:provision', function () {
    if (env('VERCEL') && !env('DB_URL') && !env('DATABASE_URL') && !env('DB_HOST')) {
        $this->error('Database belum diatur. Hubungkan database Postgres (Neon) ke project Vercel ini, atau isi DB_URL, lalu deploy ulang.');

        return 1;
    }

    $this->call('migrate', ['--force' => true]);

    if (User::query()->doesntExist()) {
        $this->info('Database masih kosong: mengisi konten awal dan akun admin.');
        $this->call('db:seed', ['--force' => true]);
    }

    return 0;
})->purpose('Run migrations and seed starter content on a fresh database');
