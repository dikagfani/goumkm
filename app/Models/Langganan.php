<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Langganan extends Model
{
    protected $table = 'langganans';
    protected $primaryKey = 'id_langganan';

    protected $fillable = [
        'id_umkm', 'id_paket', 'tanggal_mulai', 
        'tanggal_berakhir', 'status_langganan'
    ];

    public function umkm()
    {
        return $this->belongsTo(UMKM::class, 'id_umkm', 'id_umkm');
    }

    public function paketLangganan()
    {
        return $this->belongsTo(PaketLangganan::class, 'id_paket', 'id_paket');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_langganan', 'id_langganan');
    }
}