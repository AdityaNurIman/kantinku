<?php
/**
 * Trigger migrasi & seed lewat browser (karena InfinityFree tidak ada SSH).
 *
 * Cara pakai:
 *   1. Upload file ini ke root htdocs (sejajar app/, vendor/, public/).
 *   2. Buka: https://DOMAIN-KAMU/migrate-once.php?token=TOKEN_RAHASIA
 *   3. Lihat output migrate + seed.
 *   4. HAPUS file ini setelah selesai (jangan biarkan ada di server!).
 */

$token = 'c53f617208eda49b';

if (($_GET['token'] ?? '') !== $token) {
    http_response_code(403);
    exit('Forbidden');
}

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

try {
    // Hapus semua tabel dulu (shared host kadang gagal drop lewat migrate:fresh).
    \Illuminate\Support\Facades\Schema::dropAllTables();
    echo '<pre>=== dropAllTables: ok ===</pre>';
} catch (\Throwable $e) {
    echo '<pre>dropAllTables dilewati: ' . $e->getMessage() . '</pre>';
}

try {
    Artisan::call('migrate', ['--force' => true]);
    echo '<pre>=== migrate ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    echo '<pre>migrate ERROR: ' . $e->getMessage() . '</pre>';
}

try {
    Artisan::call('db:seed', ['--force' => true]);
    echo '<pre>=== seed ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    echo '<pre>seed ERROR: ' . $e->getMessage() . '</pre>';
}

// storage:link sering gagal kalau symlink() di-disable oleh shared host.
try {
    Artisan::call('storage:link', ['--force' => true]);
    echo '<pre>=== storage:link ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    // Fallback: copy isi storage/app/public ke public/storage secara manual.
    $src = __DIR__ . '/storage/app/public';
    $dst = __DIR__ . '/public/storage';
    if (is_dir($src)) {
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($src, \FilesystemIterator::SKIP_DOTS));
        foreach ($rii as $file) {
            if ($file->isFile()) {
                $target = $dst . '/' . $rii->getSubPathName();
                if (!is_dir(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                copy($file->getPathname(), $target);
            }
        }
        echo '<pre>=== storage:link (copy fallback) selesai ===</pre>';
    } else {
        echo '<pre>storage:link dilewati: ' . $e->getMessage() . '</pre>';
    }
}

echo '<p><strong>SELESAI.</strong> Hapus migrate-once.php sekarang!</p>';
