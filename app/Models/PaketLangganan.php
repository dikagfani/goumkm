<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLangganan extends Model
{
    protected $table = 'paket_langganans';
    protected $primaryKey = 'id_paket';

    protected $fillable = ['nama_paket', 'harga', 'durasi', 'status_paket'];

    public function langganans()
    {
        return $this->hasMany(Langganan::class, 'id_paket', 'id_paket');
    }
}