<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Cari anggota dengan email 'siswabaru@gmail.com' atau kode 'A-9999'
$anggota = App\Models\Anggota::where('kode_anggota', 'A-9999')->first();

if ($anggota) {
    // Ubah datanya
    $anggota->nama = 'M. Risqi Agung Pratama';
    $anggota->tanggal_lahir = '2006-01-24';
    $anggota->save();
    echo "Data berhasil diubah!";
} else {
    echo "Data tidak ditemukan.";
}
