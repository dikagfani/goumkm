<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UMKM extends Model
{
    protected $table = 'umkms';
    protected $primaryKey = 'id_umkm';

    protected $fillable = [
        'id_user', 'id_kategori', 'nama_umkm', 'deskripsi', 
        'alamat', 'no_whatsapp', 'instagram', 'status_verifikasi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function langganans()
    {
        return $this->hasMany(Langganan::class, 'id_umkm', 'id_umkm');
    }

    public function fotoUmkms()
    {
        return $this->hasMany(FotoUMKM::class, 'id_umkm', 'id_umkm');
    }
}