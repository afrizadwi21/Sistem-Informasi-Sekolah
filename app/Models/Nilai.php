<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Nilai extends Authenticatable
{

    protected $table = 'Nilai';
    protected $primaryKey = 'id_nilai';
    public $timestamps = false;
    protected $fillable = [
        'id_nilai',
        'id_siswa',
        'id_mapel',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'id_mapel');
    }
}