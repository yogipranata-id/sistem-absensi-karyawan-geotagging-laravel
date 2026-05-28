<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory;

    protected $table = 'divisi';
    protected $primaryKey = 'id_divisi';
    protected $fillable = ['nama_divisi'];

    // Relasi ke User (Karyawan)
    public function users()
    {
        return $this->hasMany(User::class, 'id_divisi', 'id_divisi');
    }
}