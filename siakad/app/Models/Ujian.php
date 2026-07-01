<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Table('ujians')]
class Ujian extends Model
{
    //
    protected $primaryKey = 'id_ujian';
    protected $fillable = [
        'id_ujian',
        'nama_ujian',
        'id_matpel',
        'tanggal',
        'nilai_lulus'
    ];

    protected $hidden = [

    ];

    public function pesertas(){
        return $this->hasMany(Peserta::class, 'id_ujian', 'id_ujian');
    }

    public function mataPelajaran(){
        return $this->belongsTo(MataPelajaran::class, 'id_matpel', 'id_matpel');
    }
}
