@extends('layouts.app')
@push('kepala')
<style>
    .tanpa-scroll { scrollbar-width: none; }
    .tanpa-scroll::-webkit-scrollbar { display: none; }
</style>
@endpush

@section('isi')
@php
    $s = \App\Models\Setting::semua();
    $area = array_filter(array_map('trim', explode(',', $s['area_layanan'] ?? '')));
    $wa = preg_replace('/\D/', '', $s['nomor_whatsapp'] ?? '');
    $ikon = [
        '<path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        '<path d="M3 21V9l9-6 9 6v12"/><path d="M9 21v-7h6v7"/>',
        '<path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/>',
        '<rect x="1" y="6" width="14" height="10" rx="1"/><path d="M15 9h4l3 3v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M8 19h6a4 4 0 0 0 0-8H10a4 4 0 0 1 0-8h6"/>',
    ];
    $svg = 'fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
@endphp

{{-- HERO --}}
<section class="hero text-white pb-24 sm:pb-28">
    <div class="max-w-6xl mx-auto px-5 pt-8 sm:pt-16 grid gap-5 lg:grid-cols-2 items-center">
        <div class="order-2 lg:order-1">
            <p class="inline-block text-[11px] sm:text-xs font-extrabold tracking-widest uppercase bg-jingga text-tua rounded-full px-4 py-1.5">Cepat &bull; Aman &bull; Terpercaya</p>
            <h1 class="judul-miring text-5xl sm:text-6xl lg:text-7xl mt-4 sm:mt-5">Pindahan &amp; kirim barang, <span class="text-jingga">beres.</span></h1>
            <p class="mt-4 sm:mt-5 text-base sm:text-lg text-white/85 max-w-lg">Angkut barang, pindahan kos, rumah, dan kantor, sampai pengiriman antarkota. Harga disepakati di awal, langsung dengan pemilik armada.</p>
            <div class="mt-7 flex flex-col min-[420px]:flex-row gap-3">
                <a href="{{ route('pesan') }}" class="bg-jingga text-tua font-extrabold text-center px-8 py-4 rounded-full hover:brightness-110">Minta Penawaran</a>
                <a href="#layanan" class="border-2 border-white/50 font-bold text-center px-8 py-[14px] rounded-full hover:bg-white/10">Lihat Layanan</a>
            </div>
        </div>
        <div class="order-1 lg:order-2 flex justify-center">
            <img src="{{ asset('images/logo.png') }}" width="520" height="520" alt="Logo Sembrani Ekspres: mobil boks dengan tulisan Cepat, Aman, Terpercaya" class="w-40 min-[400px]:w-48 sm:w-80 lg:w-[460px] h-auto drop-shadow-2xl">
        </div>
    </div>
</section>

{{-- JAMINAN SINGKAT --}}
<section class="max-w-5xl mx-auto px-5 -mt-16 sm:-mt-20 relative z-10">
    <ul class="bg-white rounded-2xl shadow-xl border border-navy/10 grid grid-cols-2 md:grid-cols-4 gap-px bg-navy/10 overflow-hidden">
        @foreach([
            ['Harga di awal', 'Disepakati sebelum jalan', '<path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
            ['Langsung pemilik', 'Tanpa perantara', '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
            ['Bisa dilacak', 'Pantau lewat kode resi', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
            ['Titik via peta', 'Jemput tepat sasaran', '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>'],
        ] as [$jdl, $ket, $p])
        <li class="bg-white p-4 sm:p-5 flex items-center gap-3">
            <span class="w-10 h-10 shrink-0 rounded-full bg-jingga/15 text-jingga flex items-center justify-center">
                <svg class="w-5 h-5" width="20" height="20" viewBox="0 0 24 24" {!! $svg !!}>{!! $p !!}</svg>
            </span>
            <span class="min-w-0">
                <span class="block font-extrabold text-sm text-navy leading-tight">{{ $jdl }}</span>
                <span class="block text-xs text-teks/65 leading-tight mt-0.5">{{ $ket }}</span>
            </span>
        </li>
        @endforeach
    </ul>
</section>

{{-- LAYANAN --}}
<section id="layanan" class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24 scroll-mt-20">
    <div class="text-center max-w-2xl mx-auto">
        <h2 class="judul-miring text-4xl sm:text-5xl text-navy">Layanan <span class="text-jingga">kami</span></h2>
        <p class="mt-3 text-sm sm:text-base text-teks/70">Pilih kebutuhan Anda. Harga dihitung sesuai jarak dan muatan, lalu bisa ditawar lewat WhatsApp.</p>
    </div>
    <div class="mt-8 grid grid-cols-3 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-4">
        @foreach($layanan as $l)
        <a href="{{ route('pesan', ['layanan' => $l->id]) }}" class="group bg-white rounded-xl border border-navy/10 p-3 sm:p-5 text-center shadow-sm hover:border-jingga hover:shadow-md">
            <span class="mx-auto w-11 h-11 sm:w-14 sm:h-14 rounded-xl bg-navy text-white group-hover:bg-jingga group-hover:text-tua flex items-center justify-center">
                <svg class="w-6 h-6 sm:w-7 sm:h-7" width="28" height="28" viewBox="0 0 24 24" {!! $svg !!}>{!! $ikon[$loop->index % count($ikon)] !!}</svg>
            </span>
            <span class="block mt-2.5 text-xs sm:text-sm font-extrabold text-navy leading-snug">{{ $l->nama }}</span>
            <span class="hidden sm:block mt-1 text-xs text-teks/65 leading-snug">{{ $l->deskripsi_singkat }}</span>
        </a>
        @endforeach
        <a href="{{ route('pesan', ['layanan' => 'lain']) }}" class="bg-langit rounded-xl border-2 border-dashed border-navy/30 p-3 sm:p-5 text-center hover:border-jingga">
            <span class="mx-auto w-11 h-11 sm:w-14 sm:h-14 rounded-xl border-2 border-navy/40 text-navy flex items-center justify-center">
                <svg class="w-6 h-6 sm:w-7 sm:h-7" width="28" height="28" viewBox="0 0 24 24" {!! $svg !!}><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <span class="block mt-2.5 text-xs sm:text-sm font-extrabold text-navy leading-snug">Layanan lainnya</span>
            <span class="hidden sm:block mt-1 text-xs text-teks/65 leading-snug">Tulis sendiri kebutuhan Anda</span>
        </a>
    </div>
    @if($layanan->isEmpty())<p class="mt-6 text-center text-teks/60">Layanan belum diisi.</p>@endif
</section>

{{-- KENAPA KAMI --}}
<section class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24">
    <h2 class="judul-miring text-4xl sm:text-5xl text-navy text-center">Kenapa pilih <span class="text-jingga">kami</span></h2>
    <div class="mt-8 grid grid-cols-3 lg:grid-cols-6 gap-x-3 gap-y-6">
        @foreach([
            ['Pemilik langsung', '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
            ['Penanganan hati-hati', '<path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/>'],
            ['Harga jelas di awal', '<path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
            ['Status bisa dipantau', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
            ['Jemput di titik peta', '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>'],
            ['Dalam & luar kota', '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M8 19h6a4 4 0 0 0 0-8H10a4 4 0 0 1 0-8h6"/>'],
        ] as [$jdl, $p])
        <div class="text-center">
            <span class="mx-auto w-12 h-12 rounded-full bg-jingga/15 text-jingga flex items-center justify-center">
                <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" {!! $svg !!}>{!! $p !!}</svg>
            </span>
            <p class="mt-2 text-xs sm:text-sm font-bold text-navy leading-snug">{{ $jdl }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- FORM CEPAT --}}
<section id="penawaran" class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24 scroll-mt-20">
    <div class="rounded-2xl overflow-hidden shadow-xl border border-navy/10 grid lg:grid-cols-5">
        <div class="lg:col-span-2 bg-navy text-white p-6 sm:p-8 flex flex-col">
            <h2 class="judul-miring text-4xl sm:text-5xl">Mau pindahan <span class="text-jingga">atau kirim barang?</span></h2>
            <p class="mt-3 text-sm text-white/80">Isi data singkat di sini. Lanjutannya (alamat lengkap dan titik peta) di form berikutnya.</p>
            <ul class="mt-5 space-y-2 text-sm font-semibold">
                @foreach(['Penawaran gratis, tanpa kewajiban', 'Tanpa biaya tersembunyi', 'Boleh ditawar lewat WhatsApp'] as $poin)
                <li class="flex items-start gap-2"><svg class="mt-0.5 shrink-0 text-jingga" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ $poin }}</li>
                @endforeach
            </ul>
            <img src="{{ asset('images/logo.png') }}" width="240" height="240" alt="" class="hidden lg:block w-56 h-auto mt-auto self-center pt-6">
        </div>

        <form action="{{ route('pesan') }}" method="get" class="lg:col-span-3 bg-white p-6 sm:p-8 grid gap-4 sm:grid-cols-2 content-start">
            @php $in = 'w-full border border-navy/25 rounded-lg px-3.5 py-2.5 bg-white'; $lb = 'block text-xs font-bold text-navy mb-1'; @endphp
            <div><label class="{{ $lb }}" for="q_nama">Nama</label><input id="q_nama" name="nama" autocomplete="name" class="{{ $in }}"></div>
            <div><label class="{{ $lb }}" for="q_telepon">Nomor WhatsApp</label><input id="q_telepon" name="telepon" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" class="{{ $in }}"></div>
            <div><label class="{{ $lb }}" for="q_dari">Kota jemput</label><input id="q_dari" name="dari" class="{{ $in }}"></div>
            <div><label class="{{ $lb }}" for="q_ke">Kota tujuan</label><input id="q_ke" name="ke" class="{{ $in }}"></div>
            <div>
                <label class="{{ $lb }}" for="q_layanan">Layanan</label>
                <select id="q_layanan" name="layanan" class="{{ $in }}">
                    <option value="">Pilih layanan</option>
                    @foreach($layanan as $l)<option value="{{ $l->id }}">{{ $l->nama }}</option>@endforeach
                    <option value="lain">Layanan lainnya</option>
                </select>
            </div>
            <div><label class="{{ $lb }}" for="q_tanggal">Tanggal jemput</label><input id="q_tanggal" type="date" name="tanggal" min="{{ date('Y-m-d') }}" class="{{ $in }}"></div>
            <div class="sm:col-span-2"><label class="{{ $lb }}" for="q_barang">Barang yang diangkut</label><textarea id="q_barang" name="barang" rows="2" placeholder="Contoh: kasur, lemari, 10 dus" class="{{ $in }}"></textarea></div>
            <button class="sm:col-span-2 bg-jingga text-tua font-extrabold px-6 py-3.5 rounded-full hover:brightness-110">Lanjut ke Form Lengkap &rarr;</button>
            <p class="sm:col-span-2 text-xs text-teks/60 text-center">Data Anda hanya dipakai untuk menghitung penawaran.</p>
        </form>
    </div>
</section>

{{-- AREA --}}
<section class="mt-12 sm:mt-24 bg-navy text-white">
    <div class="max-w-6xl mx-auto px-5 py-12 sm:py-14 grid gap-8 md:grid-cols-2 md:items-center">
        <div>
            <p class="text-sm font-extrabold tracking-widest uppercase text-jingga">Area layanan</p>
            <h2 class="judul-miring text-4xl sm:text-5xl mt-1">Kami menjemput di sini</h2>
            <p class="mt-3 text-sm text-white/75">{{ $s['catatan_area'] ?? '' }}</p>
        </div>
        <ul class="flex flex-wrap gap-2.5 md:justify-end">
            @foreach($area as $k)
            <li class="bg-white text-navy font-extrabold text-sm sm:text-base px-4 sm:px-5 py-2 rounded-full">{{ \Illuminate\Support\Str::title($k) }}</li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ARMADA --}}
@if($armada->count())
<section class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24">
    <h2 class="judul-miring text-4xl sm:text-5xl text-navy text-center">Armada <span class="text-jingga">kami</span></h2>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($armada as $a)
        <div class="bg-white rounded-xl border border-navy/10 p-5 shadow-sm flex items-center gap-4">
            <span class="w-12 h-12 shrink-0 rounded-xl bg-navy text-white flex items-center justify-center">
                <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" {!! $svg !!}><rect x="1" y="6" width="14" height="10" rx="1"/><path d="M15 9h4l3 3v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>
            </span>
            <div>
                <p class="font-extrabold text-navy">{{ $a->nama }}</p>
                <p class="text-sm text-teks/70">Hingga {{ number_format($a->kapasitas_kg, 0, ',', '.') }} kg{{ $a->dimensi ? ', bak ' . $a->dimensi : '' }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ALUR --}}
<section class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24">
    <h2 class="judul-miring text-4xl sm:text-5xl text-navy text-center">Cara <span class="text-jingga">kerjanya</span></h2>
    <div class="relative mt-10">
        <div class="hidden md:block absolute top-5 left-[10%] right-[10%] border-t-2 border-dashed border-navy/25" aria-hidden="true"></div>
        <ol class="relative grid gap-5 md:grid-cols-5">
            @foreach([
                ['Isi formulir', 'Tulis barang, alamat, dan titik peta.'],
                ['Terima penawaran', 'Kami hitung harga, kirim lewat WhatsApp.'],
                ['Sepakati harga', 'Boleh bernegosiasi sampai cocok.'],
                ['Penjemputan', 'Armada datang dan mengangkut barang.'],
                ['Barang tiba', 'Pantau tahapnya dengan kode resi.'],
            ] as [$jdl, $isi])
            <li class="flex md:flex-col items-start md:items-center gap-4 md:gap-3 md:text-center">
                <span class="w-10 h-10 shrink-0 rounded-full bg-navy text-white font-extrabold flex items-center justify-center ring-4 ring-white">{{ $loop->iteration }}</span>
                <span>
                    <span class="block font-extrabold text-navy">{{ $jdl }}</span>
                    <span class="block text-sm text-teks/70 mt-0.5">{{ $isi }}</span>
                </span>
            </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- FOTO PENGIRIMAN --}}
<section id="galeri" class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24 scroll-mt-20">
    <h2 class="judul-miring text-4xl sm:text-5xl text-navy text-center">Foto <span class="text-jingga">pengiriman</span></h2>
    <p class="mt-3 text-center text-sm sm:text-base text-teks/70">Pekerjaan yang sudah kami kerjakan. Ketuk foto untuk memperbesar.</p>

    @if($galeri->count())
    <div class="mt-6 -mx-5 px-5 sm:mx-0 sm:px-0 flex gap-2 overflow-x-auto sm:overflow-visible sm:flex-wrap sm:justify-center snap-x tanpa-scroll" role="group" aria-label="Pilih kategori foto">
        <button data-filter="semua" class="filter-galeri snap-start shrink-0 whitespace-nowrap bg-navy text-white font-bold text-sm px-5 py-2 rounded-full" aria-pressed="true">Semua</button>
        @foreach($kategori as $k)
        <button data-filter="{{ $k->slug }}" class="filter-galeri snap-start shrink-0 whitespace-nowrap bg-white text-navy border border-navy/25 font-bold text-sm px-5 py-2 rounded-full" aria-pressed="false">{{ $k->nama }}</button>
        @endforeach
    </div>

    <div class="mt-8 columns-2 md:columns-3 gap-3 sm:gap-4">
        @foreach($galeri as $g)
        <figure class="item-galeri mb-3 sm:mb-4 break-inside-avoid bg-white rounded-xl overflow-hidden border border-navy/10 shadow-sm" data-kategori="{{ $g->kategori->slug ?? 'lainnya' }}">
            <button type="button" class="buka-foto block w-full text-left" data-src="{{ $g->url_foto }}" data-judul="{{ $g->judul }}" aria-label="Perbesar foto: {{ $g->judul }}">
                <img src="{{ $g->url_foto }}" alt="{{ $g->judul }}" loading="lazy" class="w-full h-auto">
            </button>
            <figcaption class="p-3 sm:p-4">
                @if($g->kategori)<span class="block text-[11px] leading-snug font-extrabold uppercase tracking-wide text-jingga">{{ $g->kategori->nama }}</span>@endif
                <p class="mt-0.5 font-bold text-sm sm:text-base leading-snug">{{ $g->judul }}</p>
                @if($g->keterangan)<p class="text-xs sm:text-sm text-teks/65">{{ $g->keterangan }}</p>@endif
            </figcaption>
        </figure>
        @endforeach
    </div>
    @else
    <p class="mt-8 rounded-xl bg-langit p-6 text-center text-sm text-teks/70">Foto pengiriman akan segera ditambahkan.</p>
    @endif
</section>

@if($galeri->count())
<dialog id="dlgFoto" class="w-[min(96vw,900px)] max-h-[94vh] m-auto rounded-2xl p-0 overflow-hidden backdrop:bg-black/80">
    <div class="relative bg-black">
        <img id="fotoBesar" src="" alt="" class="w-full max-h-[80vh] object-contain">
        <button type="button" id="tutupFoto" class="absolute top-2 right-2 w-10 h-10 rounded-full bg-white text-black text-2xl leading-none font-bold" aria-label="Tutup foto">&times;</button>
    </div>
    <p id="judulFoto" class="p-3 sm:p-4 text-sm font-bold text-navy"></p>
</dialog>
@endif

{{-- TESTIMONI --}}
<section id="testimoni" class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24 scroll-mt-20">
    <h2 class="judul-miring text-4xl sm:text-5xl text-navy text-center">Kata pelanggan <span class="text-jingga">kami</span></h2>
    @if($testimoni->count())
    <div class="mt-8 grid gap-4 sm:gap-5 md:grid-cols-3">
        @foreach($testimoni as $t)
        <figure class="bg-langit rounded-2xl overflow-hidden flex flex-col">
            @if($t->url_foto)<img src="{{ $t->url_foto }}" alt="Foto dari {{ $t->nama }}" loading="lazy" class="w-full aspect-[4/3] object-cover">@endif
            <div class="p-5 sm:p-6 flex-1 flex flex-col">
                @if($t->kategori)<span class="self-start text-xs font-extrabold uppercase tracking-wide bg-navy text-white rounded-full px-3 py-1">{{ $t->kategori->nama }}</span>@endif
                <p class="mt-3 text-jingga font-bold tracking-widest" aria-label="{{ $t->rating }} dari 5 bintang">{{ str_repeat('★', $t->rating) }}<span class="text-navy/20">{{ str_repeat('★', 5 - $t->rating) }}</span></p>
                <blockquote class="mt-2 flex-1 text-sm sm:text-base">{{ $t->isi }}</blockquote>
                <figcaption class="mt-4 text-sm font-extrabold text-navy">{{ $t->nama }}@if($t->kota) <span class="font-normal text-teks/60">&middot; {{ $t->kota }}</span>@endif</figcaption>
            </div>
        </figure>
        @endforeach
    </div>
    @else
    <div class="mt-8 rounded-xl bg-langit p-6 text-center text-sm text-teks/70">
        <p>Belum ada ulasan.</p>
        <p class="mt-1">Setelah pesanan selesai, pelanggan bisa menulis ulasan lewat halaman <a href="{{ route('lacak') }}" class="font-bold text-navy underline">Lacak Resi</a>.</p>
    </div>
    @endif
</section>

{{-- CTA --}}
<section class="max-w-6xl mx-auto px-5 pt-12 sm:pt-24">
    <div class="bg-jingga text-tua rounded-3xl px-6 py-10 sm:px-12 sm:py-12 grid gap-8 md:grid-cols-2 md:items-center">
        <div class="text-center md:text-left">
            <h2 class="judul-miring text-4xl sm:text-5xl">Siap kirim barang Anda?</h2>
            <p class="mt-3 font-semibold">Isi formulir, penawaran harga kami kirim lewat WhatsApp.</p>
        </div>
        <div class="grid gap-3 w-full md:max-w-md md:justify-self-end {{ $wa ? 'sm:grid-cols-2' : '' }}">
            <a href="{{ route('pesan') }}" class="bg-tua text-white font-extrabold text-center px-6 py-4 rounded-full hover:bg-navy">Pesan Sekarang</a>
            @if($wa)<a href="https://wa.me/{{ $wa }}" class="border-2 border-tua font-extrabold text-center px-6 py-[14px] rounded-full hover:bg-tua hover:text-white">Tanya Dulu</a>@endif
        </div>
    </div>
</section>
@endsection

@push('skrip')
<script>
    document.querySelectorAll('.filter-galeri').forEach(tb => tb.addEventListener('click', () => {
        const f = tb.dataset.filter;
        tb.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        document.querySelectorAll('.filter-galeri').forEach(x => {
            const aktif = x === tb;
            x.setAttribute('aria-pressed', aktif);
            x.classList.toggle('bg-navy', aktif); x.classList.toggle('text-white', aktif);
            x.classList.toggle('bg-white', !aktif); x.classList.toggle('text-navy', !aktif); x.classList.toggle('border', !aktif);
        });
        document.querySelectorAll('.item-galeri').forEach(el => {
            el.classList.toggle('hidden', f !== 'semua' && el.dataset.kategori !== f);
        });
    }));

    // Perbesar foto galeri
    const dlgFoto = document.getElementById('dlgFoto');
    if (dlgFoto) {
        document.querySelectorAll('.buka-foto').forEach(b => b.addEventListener('click', () => {
            const img = document.getElementById('fotoBesar');
            img.src = b.dataset.src; img.alt = b.dataset.judul;
            document.getElementById('judulFoto').textContent = b.dataset.judul;
            dlgFoto.showModal();
        }));
        document.getElementById('tutupFoto').addEventListener('click', () => dlgFoto.close());
        dlgFoto.addEventListener('click', e => { if (e.target === dlgFoto) dlgFoto.close(); });
    }
</script>
@endpush