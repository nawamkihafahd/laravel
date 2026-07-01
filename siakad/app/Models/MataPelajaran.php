<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Table('mata_pelajarans')]
class MataPelajaran extends Model
{
    //
    protected $primaryKey = 'id_matpel';
    protected $fillable = [
        'nama_matpel'
    ];

    protected $hidden = [

    ];

    public function ujians(){
        return $this->hasMany(Ujian::class, 'id_matpel', 'id_matpel');
    }


}
