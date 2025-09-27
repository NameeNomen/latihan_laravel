<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ruangan extends Model
{
    protected $table ='dosen';
    protected $fillable =[
        'NamaRuangan',
        'kapasitas',
    ];//
}
