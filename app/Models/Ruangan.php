<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    // Nama tabel(optional, default = "ruangans" -> jamak)
    protected $table ='ruangan';

    // Kolom yang bisa diisi mass-assigment
    protected $fillable = [
        'ruangan',
        'kapasitas',
    ];
}
