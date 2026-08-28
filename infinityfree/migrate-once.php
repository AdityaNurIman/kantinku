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
    echo '<pre>storage:link dilewati (symlink tidak diizinkan): ' . $e->getMessage() . '</pre>';
    echo '<p>Alternatif: copy isi <code>storage/app/public</code> ke <code>public/storage</code> secara manual.</p>';
}

echo '<p><strong>SELESAI.</strong> Hapus migrate-once.php sekarang!</p>';
