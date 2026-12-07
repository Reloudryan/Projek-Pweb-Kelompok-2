<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    use HasFactory;

    protected $table = 'destinations';

    protected $fillable = [
        'nama_destinasi',
        'deskripsi',
        'lokasi',
        'harga_tiket',
        'kuota_default',
        'gambar',
    ];
}
