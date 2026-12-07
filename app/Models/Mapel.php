<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Mapel extends Authenticatable
{

    protected $table = 'Mata_Pelajaran';
    protected $primaryKey = 'id_mapel';
    public $timestamps = false;
    protected $fillable = [
        'id_mapel',
        'nama_mapel',
        'kategori'
       
    ];

}