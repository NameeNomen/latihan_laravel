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
    ];
}

