<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = 'armada';

    protected $fillable = [
        'nama', 'jenis', 'plat_nomor', 'kapasitas_kg', 'dimensi',
        'harga_dasar', 'harga_per_km', 'foto', 'status',
    ];

    public function pesanan()
    {
        return $this->hasMany(Booking::class, 'armada_id');
    }
}
