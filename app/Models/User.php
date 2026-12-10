<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'password', 'role'];

    public function umkms()
    {
        return $this->hasMany(UMKM::class, 'id_user', 'id_user');
    }
}