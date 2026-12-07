<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maped extends Model
{
    protected $table = 'Mapel_diampu';
    protected $primaryKey = 'id_ampu';
    public $timestamps = false;
    protected $fillable = [
        'id_ampu',
        'id_guru',
        'id_kelas',
        'id_mapel',
    ];
    
}