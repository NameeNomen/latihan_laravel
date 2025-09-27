<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dosen extends Model
{
     protected $table ='dosen';
    //kolom yang bisa diisi mass-asigment
    protected $fillable =[
        'nama',
        'nid',
        'MataKuliah'
    ];//
}
