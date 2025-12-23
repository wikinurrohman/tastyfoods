<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'image', 'tanggal']; // Sesuaikan dengan kolom tabel Anda
    protected $table = 'galeris'; // Pastikan nama tabel sesuai
}