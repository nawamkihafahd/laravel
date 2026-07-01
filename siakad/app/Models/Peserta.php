<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Peserta extends Pivot
{
    protected $table = 'pesertas';
    protected $fillable = [
        'id_ujian',
        'peserta',
        'nilai'
    ];

    protected $hidden = [

    ];

    public function ujian(){
        return $this->belongsTo(Ujian::class, 'id_ujian', 'id_ujian');
    }
    public function siswa(){
        return $this->belongsTo(Siswa::class, 'peserta', 'nis');
    }
}
