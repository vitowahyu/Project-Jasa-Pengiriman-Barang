<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'pesanan';

    public const STATUS = [
        'menunggu'         => 'Menunggu Penawaran',
        'penawaran'        => 'Penawaran Harga Dikirim',
        'dikonfirmasi'     => 'Harga Disepakati',
        'menjemput'        => 'Menjemput Barang',
        'dalam_perjalanan' => 'Dalam Perjalanan',
        'selesai'          => 'Selesai',
        'dibatalkan'       => 'Dibatalkan',
    ];

    protected $fillable = [
        'kode_resi', 'layanan_id', 'layanan_lain', 'armada_id',
        'nama_pelanggan', 'telepon_pelanggan', 'email_pelanggan',
        'alamat_jemput', 'kota_jemput', 'lat_jemput', 'lng_jemput',
        'alamat_tujuan', 'kota_tujuan', 'lat_tujuan', 'lng_tujuan',
        'jarak_km', 'deskripsi_barang', 'berat_kg',
        'tanggal_jemput', 'jam_jemput',
        'estimasi_harga', 'harga_akhir', 'status_bayar', 'status', 'catatan',
    ];

    protected $casts = ['tanggal_jemput' => 'date'];

    protected static function booted(): void
    {
        static::creating(function (Booking $p) {
            if (empty($p->kode_resi)) {
                $p->kode_resi = self::buatKodeResi();
            }
        });

        static::created(function (Booking $p) {
            $p->pelacakan()->create(['status' => 'menunggu', 'catatan' => 'Pesanan diterima']);
        });
    }

    public static function buatKodeResi(): string
    {
        $awalan = 'SE-' . now()->format('Ymd') . '-';
        do {
            $kode = $awalan . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('kode_resi', $kode)->exists());

        return $kode;
    }

    public function getNamaLayananAttribute(): string
    {
        return $this->layanan->nama ?? ('Lainnya: ' . $this->layanan_lain);
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function layanan()   { return $this->belongsTo(Service::class, 'layanan_id'); }
    public function armada()    { return $this->belongsTo(Vehicle::class, 'armada_id'); }
    public function pelacakan() { return $this->hasMany(BookingTracking::class, 'pesanan_id')->latest('id'); }
    public function testimoni() { return $this->hasOne(Testimonial::class, 'pesanan_id'); }
}
