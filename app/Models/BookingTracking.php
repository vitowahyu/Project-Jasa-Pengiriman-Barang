<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTracking extends Model
{
    protected $table = 'pelacakan_pesanan';

    protected $fillable = ['pesanan_id', 'status', 'catatan', 'lokasi'];

    public function pesanan()
    {
        return $this->belongsTo(Booking::class, 'pesanan_id');
    }
}
