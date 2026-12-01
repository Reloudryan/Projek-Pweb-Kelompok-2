<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    protected $table = 'paket_wisatas';

    protected $fillable = [
        'nama_paket',
        'lokasi',
        'deskripsi',
        'fasilitas',
        'harga',
        'durasi_hari',
        'kuota',
        'gambar',
        'status',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
