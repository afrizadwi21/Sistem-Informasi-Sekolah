<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'Pengguna';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_guru',
        'id_siswa',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    /**
     * Get the name based on the role.
     */
    public function getNameAttribute()
    {
        if ($this->role === 'Admin') {
            return $this->username;
        } elseif ($this->role === 'Guru' && $this->guru) {
            return $this->guru->nama;
        } elseif ($this->role === 'Siswa' && $this->siswa) {
            return $this->siswa->nama;
        }
        return $this->username;
    }
}
