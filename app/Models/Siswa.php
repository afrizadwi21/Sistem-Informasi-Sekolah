<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{

    protected $table = 'Siswa';
    protected $primaryKey = 'id_siswa';
    public $timestamps = false;
    protected $fillable = [
        'id_siswa',
        'nis',
        'nama',
        'jenis_kelamin',
        'alamat',
        'foto'
      
    ];
}