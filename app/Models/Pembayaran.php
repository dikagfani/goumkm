<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_langganan', 'tanggal_pembayaran', 
        'jumlah_pembayaran', 'bukti_pembayaran', 'status_pembayaran'
    ];

    public function langganan()
    {
        return $this->belongsTo(Langganan::class, 'id_langganan', 'id_langganan');
    }
}