<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable =[
        'NamaKelas'
    
    ];
    public function mahasiswa(){
        return $this->hasMany(Mahasiswa::class);
    }
}
