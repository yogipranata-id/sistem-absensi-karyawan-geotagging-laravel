<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    protected $fillable = [
        'id_karyawan',
        'tanggal',
        'jam_masuk',
        'lokasi_masuk',
        'jam_keluar',
        'lokasi_keluar',
    ];

    // Relasi ke User (Karyawan)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_karyawan', 'id');
    }
}