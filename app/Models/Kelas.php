<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Kelas extends Authenticatable
{

    protected $table = 'Kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = false;
    protected $fillable = [
        'id_kelas',
        'jurusan',
        'kelas',
      
    ];
}