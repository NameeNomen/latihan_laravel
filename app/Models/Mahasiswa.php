<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    //nama tabel(opsional, default = mahasiswa -> jamak)
    protected $table ='mahasiswa';
    //kolom yang bisa diisi mass-asigment
    protected $fillable =[
        'nama',
        'nim',
        //menambahkan kelas id
        'kelas_id',
        // id user di add
        'user_id'
    ];

    
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

