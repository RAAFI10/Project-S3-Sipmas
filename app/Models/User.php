<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ========== PENTING ==========
    protected $table = 'user'; // karena migration pakai 'user', bukan 'users'
    protected $primaryKey = 'id_user';
    public $timestamps = false; // Menggunakan w_dibuat, bukan timestamps
    protected $dates = ['w_dibuat'];

    // Untuk auth Laravel, karena PK bukan 'id'
    public function getAuthIdentifierName()
    {
        return 'id_user';
    }

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'w_dibuat',
    ];

    protected $hidden = [
        'remember_token',
    ];

    // Hash password otomatis
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    // Relasi ke pengaduan
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_user', 'id_user')->orderBy('id_pengaduan', 'asc');
    }

    // Relasi ke tanggapan
    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_user', 'id_user')->orderBy('id_tanggapan', 'asc');
    }
}
