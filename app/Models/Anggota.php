<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Anggota extends Model
{
    use HasFactory;

    /**
     * Name tabel yang digunakan oleh model ini.
     * 
     * @var string
     */
    protected $table = 'anggota';

    /**
     * Kolom yang dapat diisi secara massal.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_anggota',
        'nama',
        'email',
        'telepon',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'pekerjaan',
        'tanggal_daftar',
        'status',
    ];

    /**
     * Tipe casting untuk atribut model.
     * 
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
    ];

    /**
     * Accesor untuk menghitung usia anggota berdasarkan tanggal lahir.
     */
    public function getUmurAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    /**
     * Accesor untuk lama menjadi anggota (dalam hari).
     */
    public function getLamaMenjadiAnggotaAttribute(): int
    {
        return Carbon::parse($this->tanggal_daftar)->diffInDays(now());
    }

    /**
     * Scope untuk filter anggota berdasarkan status aktif.
     */
    public function scopeAktif($query)
    {
        return $query->whereRaw('LOWER(status) = ?', ['aktif']);
    }

    /**
     * Set status anggota menjadi lowercase sebelum disimpan.
     */
    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = strtolower($value);
    }

    /**
     * Scope untuk filter berdassarkan jenis kelamin.
     */
    public function scopeJenisKelamin($query, $jenisKelamin)
    {
        return $query->where('jenis_kelamin', $jenisKelamin);
    }

    /**
     * Accessor untuk status_badge.
     */
    public function getStatusBadgeAttribute(): string
    {
        if (strtolower($this->status) === 'aktif') {
            return '<span class="badge bg-success">Aktif</span>';
        }
        return '<span class="badge bg-secondary">Nonaktif</span>';
    }

    /**
     * Accessor untuk kategori_usia.
     */
    public function getKategoriUsiaAttribute(): string
    {
        $umur = Carbon::parse($this->tanggal_lahir)->age;
        if ($umur < 20) {
            return 'Remaja';
        } elseif ($umur >= 20 && $umur <= 50) {
            return 'Dewasa';
        } else {
            return 'Senior';
        }
    }

    /**
     * Scope untuk terdaftar di bulan ini.
     */
    public function scopeTerdaftarBulanIni($query)
    {
        return $query->whereMonth('tanggal_daftar', Carbon::now()->month)
            ->whereYear('tanggal_daftar', Carbon::now()->year);
    }
}
