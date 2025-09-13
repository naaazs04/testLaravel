<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Nama tabel(optional, default = "mahasiswas" -> jamak) 
    protected $table = 'mahasiswa';

    // Kolom yang bisa diisi mass-assigment 
     protected $fillable = [
        'nama',
        'nim',
     ];
}
