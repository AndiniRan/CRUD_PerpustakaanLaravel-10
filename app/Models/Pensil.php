<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pensil extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pensil',
        'merk',
        'jenis',
        'jumlah',
        'gambar'
    ];
}
