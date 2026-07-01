<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


#[Table('siswas')]
class Siswa extends Model
{
    //
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nis',
        'nama',
        'alamat'
    ];

    protected $hidden = [

    ];

    public function pesertas(){
        return $this->hasMany(Peserta::class, 'peserta', 'nis');
    }
}
