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

    // Dipakai di view: $paket->gambar_url
    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }

    // Opsional: PaketWisata::aktif()->get()
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
