<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'Guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;
    protected $fillable = [
        'id_guru',
        'nip',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'foto'
    ];

    public function pengguna()
    {
        return $this->hasOne(Pengguna::class, 'id_guru');
    }
}
