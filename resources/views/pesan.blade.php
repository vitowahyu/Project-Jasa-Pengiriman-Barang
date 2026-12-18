@extends('layouts.app')
@section('judul', 'Form Pemesanan - Sembrani Ekspres')
@section('tanpa_bar', '1')
 
@push('kepala')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
@endpush
 
@section('isi')
@php
    $in = 'w-full border border-navy/25 rounded-lg px-3.5 py-2.5 sm:px-4 sm:py-3 bg-white';
    $lb = 'block text-sm font-bold text-navy mb-1.5';
    $wa = preg_replace('/\D/', '', \App\Models\Setting::ambil('nomor_whatsapp', ''));
    $pilih = old('layanan_pilihan', $dipilih);
@endphp
 
<section class="hero text-white pb-20">
    <div class="max-w-6xl mx-auto px-5 pt-10">
        <p class="text-sm font-extrabold tracking-widest uppercase text-jingga">Pemesanan</p>
        <h1 class="judul-miring text-4xl sm:text-5xl mt-1">Form pemesanan</h1>
        <p class="mt-2 text-white/80 max-w-xl">Tanpa isi harga. Setelah dikirim, kami hitung dan kirim penawaran lewat WhatsApp.</p>
    </div>
</section>
 
<div class="max-w-6xl mx-auto px-5 -mt-8 grid gap-8 lg:grid-cols-3 items-start">
    <form method="post" action="{{ route('pesan.simpan') }}" class="lg:col-span-2 grid gap-6">
        @csrf
 
        @if($errors->any())
        <div class="border-l-4 border-red-600 bg-red-50 p-4 text-sm rounded-r-lg" role="alert">
            <p class="font-bold">Ada isian yang perlu diperbaiki:</p>
            <ul class="list-disc ml-5 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif
 
        {{-- 1. LAYANAN --}}
        <fieldset class="bg-white rounded-2xl border border-navy/10 shadow-sm p-4 sm:p-6">
            <legend class="sr-only">Pilih layanan</legend>
            <h2 class="font-extrabold text-base sm:text-lg text-navy"><span class="text-jingga">1.</span> Pilih layanan</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach($layanan as $l)
                <label class="cursor-pointer">
                    <input type="radio" name="layanan_pilihan" value="{{ $l->id }}" class="peer sr-only" @checked($pilih == $l->id) required>
                    <span class="block h-full rounded-xl border-2 border-navy/15 p-3 sm:p-4 peer-checked:border-jingga peer-checked:bg-jingga/10 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-jingga">
                        <span class="block font-extrabold text-navy">{{ $l->nama }}</span>
                        <span class="block text-xs text-teks/65 mt-0.5">{{ $l->deskripsi_singkat }}</span>
                    </span>
                </label>
                @endforeach
                <label class="cursor-pointer sm:col-span-2">
                    <input type="radio" name="layanan_pilihan" value="lain" id="radioLain" class="peer sr-only" @checked($pilih === 'lain') required>
                    <span class="block rounded-xl border-2 border-dashed border-navy/30 p-4 peer-checked:border-solid peer-checked:border-jingga peer-checked:bg-jingga/10 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-jingga">
                        <span class="block font-extrabold text-navy">Layanan lainnya</span>
                        <span class="block text-xs text-teks/65 mt-0.5">Kebutuhan Anda tidak ada di daftar? Tulis sendiri di bawah.</span>
                    </span>
                </label>
            </div>
            <div id="kotakLain" class="mt-4 {{ $pilih === 'lain' ? '' : 'hidden' }}">
                <label class="{{ $lb }}" for="layanan_lain">Layanan yang Anda butuhkan</label>
                <input id="layanan_lain" name="layanan_lain" value="{{ old('layanan_lain') }}" class="{{ $in }}" placeholder="Contoh: angkut kandang ayam, antar mesin cuci, carter harian">
            </div>
        </fieldset>
 
        {{-- 2. DATA --}}
        <fieldset class="bg-white rounded-2xl border border-navy/10 shadow-sm p-4 sm:p-6">
            <legend class="sr-only">Data pemesan</legend>
            <h2 class="font-extrabold text-base sm:text-lg text-navy"><span class="text-jingga">2.</span> Data Anda</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <div><label class="{{ $lb }}" for="nama_pelanggan">Nama</label><input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', request('nama')) }}" autocomplete="name" class="{{ $in }}" required></div>
                <div><label class="{{ $lb }}" for="telepon_pelanggan">Nomor WhatsApp</label><input id="telepon_pelanggan" name="telepon_pelanggan" value="{{ old('telepon_pelanggan', request('telepon')) }}" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" class="{{ $in }}" required></div>
            </div>
        </fieldset>
 
        {{-- 3. LOKASI --}}
        <fieldset class="bg-white rounded-2xl border border-navy/10 shadow-sm p-4 sm:p-6">
            <legend class="sr-only">Lokasi jemput dan tujuan</legend>
            <h2 class="font-extrabold text-base sm:text-lg text-navy"><span class="text-jingga">3.</span> Lokasi jemput dan tujuan</h2>
            <p class="text-sm text-teks/65 mt-1">Titik di peta membantu kami menemukan lokasi dengan tepat. Boleh dikosongkan.</p>
            <div class="mt-4 grid gap-5 md:grid-cols-2">
                @foreach(['jemput' => ['Titik jemput', 'bg-langit'], 'tujuan' => ['Tujuan', 'bg-langit border-l-4 border-jingga']] as $k => [$judul, $kelas])
                <div class="rounded-xl {{ $kelas }} p-4 grid gap-4 content-start">
                    <p class="text-xs font-extrabold uppercase tracking-wide text-navy">{{ $judul }}</p>
                    <div><label class="{{ $lb }}" for="alamat_{{ $k }}">Alamat lengkap</label><textarea id="alamat_{{ $k }}" name="alamat_{{ $k }}" rows="2" class="{{ $in }}" required>{{ old('alamat_' . $k) }}</textarea></div>
                    <div><label class="{{ $lb }}" for="kota_{{ $k }}">Kota</label><input id="kota_{{ $k }}" name="kota_{{ $k }}" value="{{ old('kota_' . $k, request($k === 'jemput' ? 'dari' : 'ke')) }}" class="{{ $in }}" required></div>
                    <input type="hidden" name="lat_{{ $k }}" id="lat_{{ $k }}" value="{{ old('lat_' . $k) }}">
                    <input type="hidden" name="lng_{{ $k }}" id="lng_{{ $k }}" value="{{ old('lng_' . $k) }}">
                    <div>
                        <button type="button" data-peta="{{ $k }}" class="tombol-peta w-full flex items-center justify-center gap-2 border-2 border-navy text-navy font-bold rounded-lg px-4 py-2.5 hover:bg-navy hover:text-white">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                            Pilih titik di peta
                        </button>
                        <p id="info_{{ $k }}" class="text-xs mt-2 text-teks/70" aria-live="polite">Belum ada titik dipilih.</p>
                    </div>
                </div>
                @endforeach
            </div>
        </fieldset>
 
        {{-- 4. BARANG --}}
        <fieldset class="bg-white rounded-2xl border border-navy/10 shadow-sm p-4 sm:p-6">
            <legend class="sr-only">Barang dan jadwal</legend>
            <h2 class="font-extrabold text-base sm:text-lg text-navy"><span class="text-jingga">4.</span> Barang dan jadwal</h2>
            <div class="mt-4 grid gap-5">
                <div><label class="{{ $lb }}" for="deskripsi_barang">Barang yang diangkut</label><textarea id="deskripsi_barang" name="deskripsi_barang" rows="3" class="{{ $in }}" placeholder="Contoh: kasur, lemari 2 pintu, 10 dus buku" required>{{ old('deskripsi_barang', request('barang')) }}</textarea></div>
                <div class="grid gap-5 sm:grid-cols-3">
                    <div><label class="{{ $lb }}" for="berat_kg">Perkiraan berat (kg), opsional</label><input id="berat_kg" type="number" min="0" step="any" name="berat_kg" value="{{ old('berat_kg') }}" inputmode="decimal" class="{{ $in }}"></div>
                    <div><label class="{{ $lb }}" for="tanggal_jemput">Tanggal jemput</label><input id="tanggal_jemput" type="date" name="tanggal_jemput" value="{{ old('tanggal_jemput', request('tanggal')) }}" min="{{ date('Y-m-d') }}" class="{{ $in }}" required></div>
                    <div><label class="{{ $lb }}" for="jam_jemput">Jam, opsional</label><input id="jam_jemput" type="time" name="jam_jemput" value="{{ old('jam_jemput') }}" class="{{ $in }}"></div>
                </div>
            </div>
        </fieldset>
 
        <button class="bg-jingga text-tua font-extrabold text-lg px-8 py-4 rounded-full hover:brightness-110">Kirim pesanan</button>
    </form>
 
    <aside class="lg:sticky lg:top-24 grid gap-5">
        <div class="bg-navy text-white rounded-2xl p-6">
            <h2 class="judul-miring text-3xl">Bagaimana harganya?</h2>
            <ol class="mt-4 space-y-3 text-sm">
                <li class="flex gap-3"><span class="text-jingga font-extrabold">1</span><span>Anda kirim formulir ini, tanpa angka harga.</span></li>
                <li class="flex gap-3"><span class="text-jingga font-extrabold">2</span><span>Kami hitung sesuai jarak dan muatan, lalu kirim penawaran.</span></li>
                <li class="flex gap-3"><span class="text-jingga font-extrabold">3</span><span>Boleh ditawar. Harga final berlaku setelah Anda setuju.</span></li>
            </ol>
        </div>
        @if($wa)
        <div class="bg-white rounded-2xl border border-navy/10 p-6">
            <p class="font-extrabold text-navy">Masih ragu?</p>
            <p class="text-sm text-teks/70 mt-1">Tanyakan dulu sebelum memesan.</p>
            <a href="https://wa.me/{{ $wa }}" class="mt-4 inline-block border-2 border-navy text-navy font-bold px-5 py-2.5 rounded-full hover:bg-navy hover:text-white">Chat WhatsApp</a>
        </div>
        @endif
    </aside>
</div>
 
{{-- MODAL PETA --}}
<dialog id="dlgPeta" class="w-[min(94vw,720px)] max-h-[92vh] overflow-y-auto rounded-2xl p-0 m-auto backdrop:bg-tua/70">
    <div class="p-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 id="judulPeta" class="font-extrabold text-lg text-navy">Pilih titik</h2>
                <p class="text-sm text-teks/70">Ketuk atau klik peta untuk menaruh pin. Geser pin jika kurang tepat.</p>
            </div>
            <button type="button" id="tutupPeta" class="text-2xl leading-none px-2" aria-label="Tutup peta">&times;</button>
        </div>
        <div class="mt-4 flex gap-2">
            <label class="sr-only" for="cariAlamat">Cari alamat atau tempat</label>
            <input id="cariAlamat" type="search" placeholder="Cari alamat atau nama tempat" class="flex-1 min-w-0 border border-navy/25 rounded-full px-4 py-2.5">
            <button type="button" id="tombolCari" class="bg-navy text-white font-bold px-5 rounded-full hover:bg-tua">Cari</button>
        </div>
        <div id="petaBox" class="mt-3 h-64 sm:h-80 rounded-lg border border-navy/20"></div>
        <p id="infoPin" class="mt-2 text-sm text-teks/80" aria-live="polite">Belum ada pin.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" id="lokasiSaya" class="border-2 border-navy text-navy font-bold px-4 py-2 rounded-full hover:bg-navy hover:text-white">Gunakan lokasi saya</button>
            <button type="button" id="hapusTitik" class="border-2 border-navy/30 font-bold px-4 py-2 rounded-full">Hapus titik</button>
            <button type="button" id="pakaiTitik" class="w-full sm:w-auto sm:ml-auto bg-jingga text-tua font-extrabold px-6 py-3 rounded-full disabled:opacity-40" disabled>Pakai titik ini</button>
        </div>
        <p class="mt-3 text-xs text-teks/55">Peta dan pencarian alamat oleh OpenStreetMap. Titik yang dipilih bisa dibuka di Google Maps.</p>
    </div>
</dialog>
@endsection
 
@push('skrip')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
    // Tampilkan kolom "layanan lain"
    const kotakLain = document.getElementById('kotakLain'), isiLain = document.getElementById('layanan_lain');
    function aturLain() {
        const lain = document.getElementById('radioLain').checked;
        kotakLain.classList.toggle('hidden', !lain);
        isiLain.required = lain;
    }
    document.querySelectorAll('input[name=layanan_pilihan]').forEach(r => r.addEventListener('change', aturLain));
    aturLain();
 
    // Peta
    const dlg = document.getElementById('dlgPeta'), infoPin = document.getElementById('infoPin'), pakai = document.getElementById('pakaiTitik');
    let peta = null, pin = null, target = null, calon = null, tunda = null;
    const judul = { jemput: 'Pilih titik jemput', tujuan: 'Pilih titik tujuan' };
    const URL_ALAMAT = "{{ route('alamat') }}", URL_CARI = "{{ route('cari.alamat') }}";
 
    function linkGmaps(lat, lng) { return 'https://www.google.com/maps?q=' + lat + ',' + lng; }
    function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
 
    // Koordinat -> alamat (diminta lewat server Laravel)
    async function cariAlamat(lat, lng) {
        const r = await fetch(URL_ALAMAT + '?lat=' + lat + '&lng=' + lng, { headers: { 'Accept': 'application/json' } });
        if (!r.ok) throw new Error('HTTP ' + r.status);
        const d = await r.json();
        if (d.galat) throw new Error(d.galat);
        return { teks: d.teks || '', kota: d.kota || '' };
    }
 
    function taruh(lat, lng) {
        const saatIni = { lat: +lat, lng: +lng, teks: '', kota: '', janji: null };
        calon = saatIni;
        if (!pin) {
            pin = L.marker([lat, lng], { draggable: true }).addTo(peta);
            pin.on('dragend', () => { const p = pin.getLatLng(); taruh(p.lat, p.lng); });
        } else { pin.setLatLng([lat, lng]); }
        pakai.disabled = false;
        infoPin.textContent = 'Mencari alamat untuk titik ini...';
        clearTimeout(tunda);
        saatIni.janji = new Promise(selesai => {
            tunda = setTimeout(async () => {
                try {
                    const h = await cariAlamat(saatIni.lat, saatIni.lng);
                    saatIni.teks = h.teks; saatIni.kota = h.kota;
                    if (calon === saatIni) infoPin.textContent = h.teks ? 'Alamat: ' + h.teks : 'Alamat tidak ditemukan, titik tetap bisa dipakai.';
                } catch (e) {
                    if (calon === saatIni) infoPin.textContent = 'Alamat otomatis gagal (' + e.message + '). Titik tetap bisa dipakai, isi alamat manual.';
                }
                selesai();
            }, 450);
        });
    }
 
    function tampilInfo(k) {
        const lat = document.getElementById('lat_' + k).value, lng = document.getElementById('lng_' + k).value, el = document.getElementById('info_' + k);
        const teks = el.dataset.teks || '';
        if (lat && lng) {
            el.innerHTML = (teks ? '<span class="block">Titik di peta: ' + esc(teks) + '</span>' : 'Titik dipilih. ')
                + '<a class="underline font-bold text-navy" target="_blank" rel="noopener" href="' + linkGmaps(lat, lng) + '">Lihat di Google Maps</a>';
        } else { el.textContent = 'Belum ada titik dipilih.'; }
    }
 
    document.querySelectorAll('.tombol-peta').forEach(b => b.addEventListener('click', () => {
        target = b.dataset.peta;
        document.getElementById('judulPeta').textContent = judul[target];
        dlg.showModal();
        setTimeout(() => {
            if (!peta) {
                peta = L.map('petaBox').setView([-7.2575, 112.7521], 12);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);
                peta.on('click', e => taruh(e.latlng.lat, e.latlng.lng));
            }
            peta.invalidateSize();
            if (pin) { peta.removeLayer(pin); pin = null; }
            calon = null; pakai.disabled = true; infoPin.textContent = 'Belum ada pin.';
            document.getElementById('cariAlamat').value = '';
            const lat = document.getElementById('lat_' + target).value, lng = document.getElementById('lng_' + target).value;
            if (lat && lng) { taruh(lat, lng); peta.setView([lat, lng], 16); }
        }, 60);
    }));
 
    // Pakai titik: simpan koordinat, isi alamat dan kota otomatis
    document.getElementById('pakaiTitik').addEventListener('click', async () => {
        if (!calon) return;
        const dipilih = calon;
        pakai.disabled = true; pakai.textContent = 'Memuat alamat...';
        await dipilih.janji;
        pakai.textContent = 'Pakai titik ini';
        document.getElementById('lat_' + target).value = dipilih.lat.toFixed(7);
        document.getElementById('lng_' + target).value = dipilih.lng.toFixed(7);
        const alamat = document.getElementById('alamat_' + target), kota = document.getElementById('kota_' + target);
        if (dipilih.teks && !alamat.value.trim()) alamat.value = dipilih.teks;
        if (dipilih.kota && !kota.value.trim()) kota.value = dipilih.kota;
        document.getElementById('info_' + target).dataset.teks = dipilih.teks;
        tampilInfo(target); dlg.close();
    });
    document.getElementById('hapusTitik').addEventListener('click', () => {
        document.getElementById('lat_' + target).value = ''; document.getElementById('lng_' + target).value = '';
        document.getElementById('info_' + target).dataset.teks = '';
        tampilInfo(target); dlg.close();
    });
    document.getElementById('tutupPeta').addEventListener('click', () => dlg.close());
 
    // Cari alamat / nama tempat
    async function cariTempat() {
        const q = document.getElementById('cariAlamat').value.trim();
        if (!q) return;
        infoPin.textContent = 'Mencari...';
        try {
            const r = await fetch(URL_CARI + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
            const d = await r.json();
            if (d.galat) throw new Error(d.galat);
            if (d.kosong) { infoPin.textContent = 'Tempat tidak ditemukan. Coba kata kunci lain atau ketuk peta langsung.'; return; }
            peta.setView([d.lat, d.lng], 17);
            taruh(d.lat, d.lng);
        } catch (e) { infoPin.textContent = 'Pencarian gagal (' + e.message + ').'; }
    }
    document.getElementById('tombolCari').addEventListener('click', cariTempat);
    document.getElementById('cariAlamat').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); cariTempat(); } });
 
    document.getElementById('lokasiSaya').addEventListener('click', () => {
        if (!navigator.geolocation) { infoPin.textContent = 'Peramban tidak mendukung lokasi.'; return; }
        infoPin.textContent = 'Mencari lokasi Anda...';
        navigator.geolocation.getCurrentPosition(
            p => { peta.setView([p.coords.latitude, p.coords.longitude], 17); taruh(p.coords.latitude, p.coords.longitude); },
            () => { infoPin.textContent = 'Lokasi tidak bisa diambil. Izinkan akses lokasi, atau cari alamat / ketuk peta secara manual.'; }
        );
    });
 
    ['jemput', 'tujuan'].forEach(tampilInfo);
</script>
@endpush