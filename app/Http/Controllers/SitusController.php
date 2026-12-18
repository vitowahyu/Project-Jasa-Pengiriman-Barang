<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Galeri;
use App\Models\KategoriGaleri;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SitusController extends Controller
{
    public function beranda()
    {
        return view('beranda', [
            'layanan'   => Service::where('aktif', true)->orderBy('urutan')->get(),
            'kategori'  => KategoriGaleri::orderBy('urutan')->get(),
            'galeri'    => Galeri::tampil()->with('kategori')->latest()->take(24)->get(),
            'testimoni' => Testimonial::disetujui()->with('kategori')->latest()->take(6)->get(),
            'armada'    => Vehicle::orderBy('id')->get(),
        ]);
    }

    public function pesan(Request $request)
    {
        return view('pesan', [
            'layanan' => Service::where('aktif', true)->orderBy('urutan')->get(),
            'dipilih' => $request->query('layanan'),
        ]);
    }

    public function simpanPesanan(Request $request)
    {
        $data = $request->validate([
            'layanan_pilihan'   => 'required|string',
            'layanan_lain'      => 'nullable|string|max:255|required_if:layanan_pilihan,lain',
            'nama_pelanggan'    => 'required|string|max:255',
            'telepon_pelanggan' => 'required|string|max:20',
            'alamat_jemput'     => 'required|string',
            'kota_jemput'       => 'required|string|max:100',
            'lat_jemput'        => 'nullable|numeric|between:-90,90',
            'lng_jemput'        => 'nullable|numeric|between:-180,180',
            'alamat_tujuan'     => 'required|string',
            'kota_tujuan'       => 'required|string|max:100',
            'lat_tujuan'        => 'nullable|numeric|between:-90,90',
            'lng_tujuan'        => 'nullable|numeric|between:-180,180',
            'deskripsi_barang'  => 'required|string',
            'berat_kg'          => 'nullable|numeric|min:0',
            'tanggal_jemput'    => 'required|date|after_or_equal:today',
            'jam_jemput'        => 'nullable|date_format:H:i',
        ]);

        if ($data['layanan_pilihan'] === 'lain') {
            $data['layanan_id'] = null;
        } else {
            abort_unless(Service::whereKey($data['layanan_pilihan'])->exists(), 422);
            $data['layanan_id'] = (int) $data['layanan_pilihan'];
            $data['layanan_lain'] = null;
        }
        unset($data['layanan_pilihan']);

        $pesanan = Booking::create($data);
        $pesanan->load('layanan');

        $peta = fn ($lat, $lng) => ($lat && $lng) ? "\nTitik peta: https://www.google.com/maps?q={$lat},{$lng}" : '';

        $pesan = "Halo Sembrani Ekspres, saya ingin memesan.\n"
            . "Kode resi: {$pesanan->kode_resi}\n"
            . "Layanan: {$pesanan->nama_layanan}\n"
            . "Nama: {$pesanan->nama_pelanggan}\n"
            . "Jemput: {$pesanan->alamat_jemput}, {$pesanan->kota_jemput}" . $peta($pesanan->lat_jemput, $pesanan->lng_jemput) . "\n"
            . "Tujuan: {$pesanan->alamat_tujuan}, {$pesanan->kota_tujuan}" . $peta($pesanan->lat_tujuan, $pesanan->lng_tujuan) . "\n"
            . "Barang: {$pesanan->deskripsi_barang}\n"
            . "Tanggal: " . $pesanan->tanggal_jemput->format('d-m-Y') . "\n"
            . "Mohon info penawaran harganya.";

        $wa = preg_replace('/\D/', '', Setting::ambil('nomor_whatsapp', ''));

        return view('sukses', [
            'pesanan' => $pesanan,
            'linkWa'  => "https://wa.me/{$wa}?text=" . rawurlencode($pesan),
        ]);
    }

    public function lacak(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode')));
        $pesanan = $kode !== ''
            ? Booking::with(['layanan', 'pelacakan'])->where('kode_resi', $kode)->first()
            : null;

        return view('lacak', ['kode' => $kode, 'pesanan' => $pesanan]);
    }

    // Customer menulis ulasan setelah pesanan selesai (tampil setelah disetujui admin)
    public function simpanUlasan(Request $request, string $kode)
    {
        $pesanan = Booking::where('kode_resi', strtoupper($kode))->firstOrFail();
        $kembali = route('lacak', ['kode' => $pesanan->kode_resi]) . '#ulasan';

        // Kolom jebakan untuk bot: manusia tidak akan mengisinya
        if ($request->filled('website')) {
            return redirect($kembali)->with('ulasan_ok', true);
        }

        if ($pesanan->status !== 'selesai') {
            return redirect($kembali)->withErrors(['ulasan' => 'Ulasan baru bisa ditulis setelah pesanan selesai.']);
        }

        if ($pesanan->testimoni()->exists()) {
            return redirect($kembali)->withErrors(['ulasan' => 'Anda sudah mengirim ulasan untuk pesanan ini.']);
        }

        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'kota'   => 'nullable|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'isi'    => 'required|string|min:10|max:500',
        ], [
            'rating.required' => 'Pilih jumlah bintang.',
            'isi.required'    => 'Tulis ulasan Anda.',
            'isi.min'         => 'Ulasan minimal 10 karakter.',
            'isi.max'         => 'Ulasan maksimal 500 karakter.',
        ]);

        Testimonial::create([
            'pesanan_id' => $pesanan->id,
            'nama'       => $data['nama'],
            'kota'       => $data['kota'] ?? null,
            'rating'     => $data['rating'],
            'isi'        => $data['isi'],
            'disetujui'  => false,
        ]);

        return redirect($kembali)->with('ulasan_ok', true);
    }

    // Koordinat -> alamat (lewat server agar tidak diblokir browser)
    public function alamat(Request $request)
    {
        $v = $request->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);
        $lat = round((float) $v['lat'], 5);
        $lng = round((float) $v['lng'], 5);

        try {
            $hasil = Cache::remember("alamat:{$lat}:{$lng}", 86400, function () use ($lat, $lng) {
                $r = $this->nominatim('reverse', ['lat' => $lat, 'lon' => $lng, 'addressdetails' => 1]);
                $a = $r['address'] ?? [];
                return [
                    'teks' => $r['display_name'] ?? '',
                    'kota' => $a['city'] ?? $a['town'] ?? $a['municipality'] ?? $a['county'] ?? $a['regency'] ?? $a['state_district'] ?? $a['village'] ?? '',
                ];
            });
            return response()->json($hasil);
        } catch (\Throwable $e) {
            return response()->json(['teks' => '', 'kota' => '', 'galat' => config('app.debug') ? $e->getMessage() : 'gagal'], 200);
        }
    }

    // Nama tempat / alamat -> koordinat
    public function cariAlamat(Request $request)
    {
        $q = trim((string) $request->query('q'));
        abort_if($q === '', 422);

        try {
            $hasil = $this->nominatim('search', ['q' => $q, 'limit' => 1, 'countrycodes' => 'id']);
            $t = $hasil[0] ?? null;
            return response()->json($t ? ['lat' => (float) $t['lat'], 'lng' => (float) $t['lon']] : ['kosong' => true]);
        } catch (\Throwable $e) {
            return response()->json(['galat' => config('app.debug') ? $e->getMessage() : 'gagal']);
        }
    }

    private function nominatim(string $jalur, array $param): array
    {
        $res = Http::timeout(10)
            ->withHeaders(['User-Agent' => 'SembraniEkspres/1.0 (website jasa angkut)', 'Accept-Language' => 'id'])
            ->get('https://nominatim.openstreetmap.org/' . $jalur, $param + ['format' => 'jsonv2']);

        $res->throw();
        return $res->json() ?? [];
    }
}