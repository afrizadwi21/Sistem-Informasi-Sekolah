<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Berita extends Authenticatable
{

    protected $table = 'Berita';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;
    protected $fillable = [
        'id_berita',
        'id_guru',
        'judul',
        'isi',
        'tanggal_post',
    ];
}