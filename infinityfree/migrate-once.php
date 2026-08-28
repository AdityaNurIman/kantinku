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
use Illuminate\Support\Facades\DB;

// Buang config cache usang biar setting terbaru (termasuk engine InnoDB) kebaca.
@unlink(__DIR__ . '/bootstrap/cache/config.php');
@unlink(__DIR__ . '/bootstrap/cache/services.php');

echo '<pre>=== MIGRATE-ONCE v3 ===</pre>';

// 1. Hapus SEMUA tabel secara mentah (lewati error kalau ada).
try {
    DB::statement('SET FOREIGN_KEY_CHECKS=0');
    $tables = DB::select('SHOW TABLES');
    $key = 'Tables_in_' . DB::getDatabaseName();
    foreach ($tables as $t) {
        DB::statement('DROP TABLE IF EXISTS `' . $t->$key . '`');
    }
    DB::statement('SET FOREIGN_KEY_CHECKS=1');
    echo '<pre>=== drop tables: ok (' . count($tables) . ' tabel) ===</pre>';
} catch (\Throwable $e) {
    echo '<pre>drop tables ERROR: ' . $e->getMessage() . '</pre>';
}

// 2. Migrasi bersih.
try {
    Artisan::call('migrate', ['--force' => true]);
    echo '<pre>=== migrate ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    echo '<pre>migrate ERROR: ' . $e->getMessage() . '</pre>';
}

// 3. Seed.
try {
    Artisan::call('db:seed', ['--force' => true]);
    echo '<pre>=== seed ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    echo '<pre>seed ERROR: ' . $e->getMessage() . '</pre>';
}

// 4. storage:link sering gagal kalau symlink() di-disable oleh shared host.
try {
    Artisan::call('storage:link', ['--force' => true]);
    echo '<pre>=== storage:link ===' . "\n" . Artisan::output() . '</pre>';
} catch (\Throwable $e) {
    $src = __DIR__ . '/storage/app/public';
    $dst = __DIR__ . '/public/storage';
    if (is_dir($src)) {
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        $rii = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($src, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($rii as $file) {
            if ($file->isFile()) {
                $target = $dst . '/' . $rii->getSubPathName();
                if (!is_dir(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                copy($file->getPathname(), $target);
            }
        }
        echo '<pre>=== storage copy fallback: ok ===</pre>';
    } else {
        echo '<pre>storage dilewati: ' . $e->getMessage() . '</pre>';
    }
}

echo '<p><strong>SELESAI.</strong> Hapus migrate-once.php sekarang!</p>';
