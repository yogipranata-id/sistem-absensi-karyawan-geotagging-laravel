<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $primaryKey = 'id'; // Nama primary key adalah 'id'
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'id_divisi',
        'alamat',
        'no_telp',
    ];

    protected $hidden = [ 'password', 'remember_token' ];

    protected function casts(): array
    {
        return [ 'email_verified_at' => 'datetime', 'password' => 'hashed' ];
    }

    // Relasi ke Divisi
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }

    // Relasi ke Absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_karyawan', 'id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }
}