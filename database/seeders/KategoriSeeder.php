<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Programming', 'deskripsi' => 'Buku seputar pemrograman', 'icon' => 'code-slash', 'warna' => 'primary'],
            ['nama_kategori' => 'Database', 'deskripsi' => 'Buku seputar basis data', 'icon' => 'database', 'warna' => 'success'],
            ['nama_kategori' => 'Web Design', 'deskripsi' => 'Buku seputar desain web', 'icon' => 'palette', 'warna' => 'info'],
            ['nama_kategori' => 'Networking', 'deskripsi' => 'Buku seputar jaringan komputer', 'icon' => 'wifi', 'warna' => 'warning'],
            ['nama_kategori' => 'Data Science', 'deskripsi' => 'Buku seputar ilmu data', 'icon' => 'graph-up', 'warna' => 'danger'],
        ];

        foreach ($kategori as $k) {
            \App\Models\Kategori::create($k);
        }
    }
}
