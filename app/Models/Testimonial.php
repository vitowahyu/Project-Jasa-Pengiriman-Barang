<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimoni';

    protected $fillable = ['pesanan_id', 'kategori_id', 'nama', 'kota', 'rating', 'isi', 'foto', 'disetujui'];

    protected $casts = ['disetujui' => 'boolean'];

    public function pesanan()
    {
        return $this->belongsTo(Booking::class, 'pesanan_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriGaleri::class, 'kategori_id');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('disetujui', true);
    }

    public function getUrlFotoAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . ltrim($this->foto, '/')) : null;
    }
}
