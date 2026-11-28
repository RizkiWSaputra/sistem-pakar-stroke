<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\GejalaSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$root = __DIR__;
$database = $root . '/database/demo-dosen.sqlite';
$private = $root . '/storage/app/private';
if (PHP_SAPI !== 'cli' || !is_file($root . '/vendor/autoload.php') || !is_dir($private)) {
    fwrite(STDERR, "Jalankan Mulai Uji.cmd dari folder paket demo yang sudah diekstrak.\n");
    exit(1);
}
if (is_file($root . '/bootstrap/cache/config.php') || getenv('DB_CONNECTION') !== 'sqlite'
    || str_replace('\\', '/', (string) getenv('DB_DATABASE')) !== str_replace('\\', '/', $database)
    || getenv('DB_URL')) {
    fwrite(STDERR, "Konfigurasi database berbeda dari konfigurasi paket demo.\n");
    exit(1);
}

$lock = fopen($private . '/setup.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX)) {
    throw new RuntimeException('Gagal mengunci proses persiapan demo.');
}
try {
    if (!is_file($root . '/.env')) {
        $key = base64_encode(random_bytes(32));
        if (file_put_contents($root . '/.env', "APP_KEY=base64:{$key}\n") === false) {
            throw new RuntimeException('Kunci aplikasi lokal gagal disimpan.');
        }
    }
    if (!is_file($database) && !touch($database)) {
        throw new RuntimeException('Database demo gagal dibuat.');
    }

    require $root . '/vendor/autoload.php';
    $app = require $root . '/bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();
    if (DB::connection()->getDriverName() !== 'sqlite'
        || realpath(DB::connection()->getDatabaseName()) !== realpath($database)) {
        throw new RuntimeException('Lokasi database demo tidak sesuai.');
    }
    if (Artisan::call('migrate', ['--force' => true]) !== 0) {
        throw new RuntimeException(Artisan::output());
    }

    $accountFile = $private . '/akun-demo.json';
    if (!is_file($accountFile)) {
        if (User::exists()) {
            throw new RuntimeException('File akun hilang. Ekstrak ZIP ke folder baru untuk memulai ulang.');
        }
        $accounts = [
            'admin' => ['name' => 'Admin Uji', 'email' => 'admin@uji.example.test'],
            'user' => ['name' => 'Pengguna Uji', 'email' => 'pengguna@uji.example.test'],
        ];
        foreach ($accounts as $role => $account) {
            $accounts[$role]['password'] = bin2hex(random_bytes(10));
        }
        if (file_put_contents($accountFile . '.tmp', json_encode($accounts, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)) === false
            || !rename($accountFile . '.tmp', $accountFile)) {
            throw new RuntimeException('Kredensial demo gagal disimpan.');
        }
    }
    $accounts = json_decode(file_get_contents($accountFile), true, flags: JSON_THROW_ON_ERROR);
    // Build the initial fixture once. Subsequent launches preserve edits made by the examiner.
    if (!DB::connection()->getSchemaBuilder()->hasTable('demo_initialized')) {
        DB::transaction(function () use ($accounts) {
            (new GejalaSeeder())->run();
            foreach ($accounts as $role => $account) {
                $user = new User($account);
                $user->role = $role;
                $user->saveOrFail();
            }
            $timestamps = ['created_at' => now(), 'updated_at' => now()];
            $conclusion = DB::table('kesimpulans')->insertGetId([
                'kode_kesimpulan' => 'K99', 'nama_kesimpulan' => 'Hasil simulasi untuk pengujian',
                'deskripsi' => 'Contoh perhitungan dengan data fiktif.',
                'rekomendasi' => 'Gunakan hasil ini untuk memeriksa alur aplikasi.',
                'is_active' => true,
            ] + $timestamps);
            $rule = DB::table('aturans')->insertGetId([
                'kode_aturan' => 'R99', 'kesimpulan_id' => $conclusion, 'operator' => 'AND',
                'deskripsi' => 'Aturan simulasi G01 dengan bobot contoh 0,8 untuk pengujian fungsi.',
                'is_active' => true,
            ] + $timestamps);
            DB::table('aturan_details')->insert([
                'aturan_id' => $rule, 'gejala_id' => DB::table('gejalas')->where('kode_gejala', 'G01')->sole()->id,
                'cf_pakar' => 0.8,
            ] + $timestamps);
            DB::statement('CREATE TABLE demo_initialized (version INTEGER PRIMARY KEY)');
            DB::table('demo_initialized')->insert(['version' => 1]);
        });
    }
    foreach ($accounts as $account) {
        echo PHP_EOL, $account['name'], PHP_EOL, 'Email: ', $account['email'], PHP_EOL,
            'Kata sandi awal: ', $account['password'], PHP_EOL;
    }
} finally {
    flock($lock, LOCK_UN);
    fclose($lock);
}
