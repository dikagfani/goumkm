<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoUMKM extends Model
{
    protected $table = 'foto_umkms';
    protected $primaryKey = 'id_foto';

    protected $fillable = ['id_umkm', 'nama_file', 'keterangan'];

    public function umkm()
    {
        return $this->belongsTo(UMKM::class, 'id_umkm', 'id_umkm');
    }
}