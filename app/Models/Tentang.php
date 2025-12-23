<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $fillable = ['tanggal', 'judul', 'text_bold', 'text', 'image1', 'image2'];
}