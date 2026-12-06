<?php

/*
| Vercel entry point. The PHP runtime (vercel-php) sends every request that
| is not a static file in public/ here, and Laravel takes it from there.
|
| The deployed code is read-only and only /tmp can be written, so Laravel's
| writable storage (compiled views, logs, local cache) is moved there. Defaults
| below apply only when the variable is not set in the Vercel project.
*/

$defaults = [
    'LARAVEL_STORAGE_PATH' => '/tmp/storage',
    'LOG_CHANNEL' => 'stderr',            // logs show up in Vercel's runtime logs
    'SESSION_SECURE_COOKIE' => 'true',
    'MEDIA_DISK' => 's3',                 // uploads go to the R2 / S3 bucket, never to the lambda's disk
];

// Laravel writes these manifests to bootstrap/cache; the build creates them,
// but if one is missing it must be written somewhere writable
foreach (['APP_PACKAGES_CACHE' => 'packages', 'APP_SERVICES_CACHE' => 'services'] as $key => $file) {
    if (!is_file(__DIR__ . "/../bootstrap/cache/{$file}.php")) {
        $defaults[$key] = "/tmp/{$file}.php";
    }
}

foreach ($defaults as $key => $value) {
    if (getenv($key) === false && !isset($_ENV[$key]) && !isset($_SERVER[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $_SERVER[$key] = $value;
    }
}

$storage = $_ENV['LARAVEL_STORAGE_PATH'] ?? getenv('LARAVEL_STORAGE_PATH');
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app/public', 'app/private'] as $dir) {
    if (!is_dir("{$storage}/{$dir}")) {
        @mkdir("{$storage}/{$dir}", 0755, true);
    }
}

require __DIR__ . '/../public/index.php';
