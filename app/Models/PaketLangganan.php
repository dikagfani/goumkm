<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLangganan extends Model
{
    protected $table = 'paket_langganans';
    protected $primaryKey = 'id_paket';
    public $incrementing = true;
    public $timestamps = false; // kalau migration tidak pakai timestamps

    protected $fillable = [
        'nama_paket',
        'harga',
        'durasi',
        'status_paket',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'durasi' => 'integer',
    ];

    public function langganans(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_paket', 'id_paket');
    }
}