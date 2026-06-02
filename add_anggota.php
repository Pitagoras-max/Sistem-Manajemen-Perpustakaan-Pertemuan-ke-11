<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\Anggota::create([
    'kode_anggota' => 'A-9999',
    'nama' => 'M. Risqi Agung Pratama',
    'email' => 'siswabaru@gmail.com',
    'telepon' => '081234567890',
    'alamat' => 'Jl. Sudirman',
    'tanggal_lahir' => '2006-01-24',
    'jenis_kelamin' => 'Laki-laki',
    'pekerjaan' => 'Mahasiswa',
    'tanggal_daftar' => now(),
    'status' => 'aktif'
]);

echo "Selesai";
