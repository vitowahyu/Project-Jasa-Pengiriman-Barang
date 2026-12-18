<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'kategori_id', 'judul', 'keterangan', 'foto',
        'nama_pelanggan', 'kota', 'rating', 'ulasan', 'tampil',
    ];

    protected $casts = ['tampil' => 'boolean', 'rating' => 'integer'];

    public function kategori()
    {
        return $this->belongsTo(KategoriGaleri::class, 'kategori_id');
    }

    public function scopeTampil($query)
    {
        return $query->where('tampil', true);
    }


    public function getUrlFotoAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        $path = ltrim($this->foto, '/');

        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/' . $path);
    }
}