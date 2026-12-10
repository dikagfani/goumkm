<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * 1. Ubah Primary Key sesuai ERD (default Laravel adalah 'id')
     */
    protected $primaryKey = 'id_user';

    /**
     * 2. Sesuaikan field yang boleh diisi massal (Mass Assignment)
     * Ganti 'name' menjadi 'nama', dan tambahkan 'role'
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    /**
     * 3. Field yang disembunyikan saat dikonversi ke array/JSON (keamanan)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 4. Timestamps
     * Sesuai ERD Anda sebelumnya, hanya ada 'created_at'. 
     * Kita matikan default timestamps Laravel (yang memaksa ada updated_at).
     * (Jika nanti Anda menambahkan updated_at di migration, hapus baris ini)
     */
    public $timestamps = false;

    /**
     * 5. Casting tipe data
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'created_at' => 'datetime',
        ];
    }

    /**
     * 6. Relasi ke Model UMKM
     * Satu User bisa mengelola banyak UMKM (1:N)
     */
    public function umkms()
    {
        return $this->hasMany(UMKM::class, 'id_user', 'id_user');
    }
}