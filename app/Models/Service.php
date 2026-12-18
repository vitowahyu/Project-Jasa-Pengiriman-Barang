<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama', 'slug', 'deskripsi_singkat', 'deskripsi', 'ikon', 'gambar',
        'harga_mulai', 'catatan_harga', 'aktif', 'urutan',
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function pesanan()
    {
        return $this->hasMany(Booking::class, 'layanan_id');
    }
}
