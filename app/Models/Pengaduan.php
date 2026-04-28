<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_kategori',
        'judul_laporan',
        'isi_laporan',
        'lokasi',
        'foto',
        'status',
        'dilihat_admin',
        'tanggal_pengaduan',
    ];

    protected $dates = ['tanggal_pengaduan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_pengaduan', 'id_pengaduan')->orderBy('id_tanggapan', 'asc');
    }
}
