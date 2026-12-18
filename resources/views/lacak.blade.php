@extends('layouts.app')
@section('judul', 'Lacak Resi - Sembrani Ekspres')
@push('kepala')
<style>
    .bintang { display: inline-flex; flex-direction: row-reverse; }
    .bintang input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .bintang label { font-size: 2.25rem; line-height: 1; color: #d4d4d8; cursor: pointer; padding: 0 .1rem; }
    .bintang input:checked ~ label, .bintang label:hover, .bintang label:hover ~ label { color: #FA4F01; }
    .bintang input:focus-visible + label { outline: 3px solid #FA4F01; outline-offset: 2px; border-radius: .25rem; }
</style>
@endpush

@section('isi')
@php
    $tahap = ['menunggu' => 'Diterima', 'penawaran' => 'Penawaran', 'dikonfirmasi' => 'Disepakati', 'menjemput' => 'Menjemput', 'dalam_perjalanan' => 'Perjalanan', 'selesai' => 'Selesai'];
    $urut = array_keys($tahap);
    $wa = preg_replace('/\D/', '', \App\Models\Setting::ambil('nomor_whatsapp', ''));
@endphp

<section class="hero text-white pb-24">
    <div class="max-w-6xl mx-auto px-5 pt-10">
        <p class="text-sm font-extrabold tracking-widest uppercase text-jingga">Pelacakan</p>
        <h1 class="judul-miring text-5xl mt-1">Lacak resi</h1>
        <form method="get" class="mt-5 flex gap-2 max-w-xl">
            <label class="sr-only" for="kode">Kode resi</label>
            <input id="kode" name="kode" value="{{ $kode }}" placeholder="SE-20261101-0001" class="flex-1 min-w-0 rounded-full px-5 py-3 text-teks uppercase">
            <button class="bg-jingga text-tua font-extrabold px-7 rounded-full hover:brightness-110">Lacak</button>
        </form>
    </div>
</section>

<div class="relative z-10 max-w-6xl mx-auto px-5 -mt-10">
@if($kode !== '' && !$pesanan)
    <p class="border-l-4 border-red-600 bg-red-50 p-4 text-sm rounded-r-lg" role="alert">Kode <b>{{ $kode }}</b> tidak ditemukan. Periksa kembali penulisannya.</p>
@elseif(!$pesanan)
    <p class="bg-white rounded-xl border border-navy/10 p-5 text-teks/70">Masukkan kode resi di atas untuk melihat status pesanan Anda.</p>
@else
    @php
        $batal = $pesanan->status === 'dibatalkan';
        $idx = array_search($pesanan->status, $urut);
        $tampilHarga = in_array($pesanan->status, ['dikonfirmasi', 'menjemput', 'dalam_perjalanan', 'selesai']) && $pesanan->harga_akhir;
    @endphp

    <div class="bg-white rounded-2xl shadow-xl border border-navy/10 p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-teks/60">Nomor resi</p>
                <p class="text-2xl sm:text-3xl font-extrabold tracking-wide text-navy break-all">{{ $pesanan->kode_resi }}</p>
                <p class="mt-2 text-sm">{{ $pesanan->kota_jemput }} <span class="text-jingga font-extrabold">&rarr;</span> {{ $pesanan->kota_tujuan }} &middot; {{ $pesanan->tanggal_jemput->format('d-m-Y') }}</p>
            </div>
            <span class="font-extrabold px-5 py-2 rounded-full {{ $batal ? 'bg-red-100 text-red-800' : 'bg-jingga text-tua' }}">{{ $pesanan->label_status }}</span>
        </div>

        @if(!$batal)
        <ol class="mt-8 grid grid-cols-3 sm:grid-cols-6 gap-3" aria-label="Tahap pesanan">
            @foreach($tahap as $kunci => $label)
            @php $lewat = $idx !== false && $loop->index <= $idx; @endphp
            <li>
                <div class="h-2 rounded-full {{ $lewat ? 'bg-jingga' : 'bg-navy/15' }}"></div>
                <p class="mt-2 text-xs font-bold {{ $lewat ? 'text-navy' : 'text-teks/45' }}">{{ $label }}</p>
            </li>
            @endforeach
        </ol>
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3 items-start">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-navy/10 p-6 sm:p-8">
            <h2 class="judul-miring text-3xl text-navy">Riwayat</h2>
            <ol class="mt-6 border-l-2 border-navy/15 ml-2 space-y-6">
                @foreach($pesanan->pelacakan as $p)
                <li class="pl-6 relative">
                    <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full {{ $loop->first ? 'bg-jingga' : 'bg-navy/30' }}"></span>
                    <p class="font-extrabold text-navy">{{ \App\Models\Booking::STATUS[$p->status] ?? $p->status }}</p>
                    @if($p->catatan)<p class="text-sm text-teks/75">{{ $p->catatan }}</p>@endif
                    @if($p->lokasi)<p class="text-sm text-teks/75">Lokasi: {{ $p->lokasi }}</p>@endif
                    <p class="text-xs text-teks/50 mt-0.5">{{ $p->created_at->format('d-m-Y H:i') }}</p>
                </li>
                @endforeach
            </ol>
        </div>

        <aside class="grid gap-5">
            <div class="bg-white rounded-2xl border border-navy/10 p-6 text-sm">
                <h2 class="font-extrabold text-lg text-navy">Ringkasan</h2>
                <dl class="mt-3 space-y-3">
                    <div><dt class="text-teks/60">Layanan</dt><dd class="font-bold">{{ $pesanan->nama_layanan }}</dd></div>
                    <div>
                        <dt class="text-teks/60">Harga</dt>
                        <dd class="font-bold">{{ $tampilHarga ? 'Rp ' . number_format($pesanan->harga_akhir, 0, ',', '.') : 'Menunggu kesepakatan lewat WhatsApp' }}</dd>
                    </div>
                </dl>
            </div>
            @if($wa)
            <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, saya ingin menanyakan pesanan ' . $pesanan->kode_resi) }}" class="bg-navy text-white text-center font-bold px-5 py-3.5 rounded-full hover:bg-tua">Tanya via WhatsApp</a>
            @endif
        </aside>
    </div>
    {{-- ULASAN --}}
    @if($pesanan->status === 'selesai')
    @php $ulasan = $pesanan->testimoni; @endphp
    <section id="ulasan" class="mt-6 bg-white rounded-2xl border border-navy/10 p-5 sm:p-8 scroll-mt-24">
        <h2 class="judul-miring text-3xl text-navy">Bagaimana <span class="text-jingga">pengalaman Anda?</span></h2>

        @if(session('ulasan_ok') || $ulasan)
            <div class="mt-4 rounded-xl bg-langit p-4 text-sm" role="status">
                @if($ulasan && $ulasan->disetujui)
                    <p class="font-extrabold text-navy">Ulasan Anda sudah tampil di website. Terima kasih!</p>
                @else
                    <p class="font-extrabold text-navy">Terima kasih, ulasan Anda sudah kami terima.</p>
                    <p class="mt-1 text-teks/75">Ulasan akan tampil di website setelah kami periksa.</p>
                @endif
                @if($ulasan)
                <p class="mt-3 text-jingga font-bold tracking-widest" aria-label="{{ $ulasan->rating }} dari 5 bintang">{{ str_repeat('★', $ulasan->rating) }}<span class="text-navy/20">{{ str_repeat('★', 5 - $ulasan->rating) }}</span></p>
                <p class="mt-1">“{{ $ulasan->isi }}”</p>
                @endif
            </div>
        @else
            <p class="mt-2 text-sm text-teks/70">Pesanan Anda sudah selesai. Ceritakan pengalaman Anda untuk membantu pelanggan lain.</p>

            @if($errors->any())
            <div class="mt-4 border-l-4 border-red-600 bg-red-50 p-4 text-sm rounded-r-lg" role="alert">
                <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="post" action="{{ route('ulasan.simpan', $pesanan->kode_resi) }}" class="mt-5 grid gap-5 max-w-xl">
                @csrf
                <fieldset>
                    <legend class="text-sm font-bold text-navy mb-1">Penilaian</legend>
                    <div class="bintang">
                        @for($n = 5; $n >= 1; $n--)
                        <input type="radio" name="rating" id="bintang{{ $n }}" value="{{ $n }}" @checked(old('rating') == $n) required>
                        <label for="bintang{{ $n }}" title="{{ $n }} bintang"><span class="sr-only">{{ $n }} bintang</span>★</label>
                        @endfor
                    </div>
                </fieldset>
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5" for="u_isi">Ulasan Anda</label>
                    <textarea id="u_isi" name="isi" rows="4" maxlength="500" required class="w-full border border-navy/25 rounded-lg px-3.5 py-2.5 bg-white" placeholder="Contoh: sopirnya ramah, barang sampai dengan aman.">{{ old('isi') }}</textarea>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-bold text-navy mb-1.5" for="u_nama">Nama yang ditampilkan</label>
                        <input id="u_nama" name="nama" value="{{ old('nama', \Illuminate\Support\Str::of($pesanan->nama_pelanggan)->explode(' ')->first()) }}" maxlength="100" required class="w-full border border-navy/25 rounded-lg px-3.5 py-2.5 bg-white">
                        <p class="mt-1 text-xs text-teks/60">Boleh nama depan atau inisial.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-navy mb-1.5" for="u_kota">Kota (opsional)</label>
                        <input id="u_kota" name="kota" value="{{ old('kota', $pesanan->kota_jemput) }}" maxlength="100" class="w-full border border-navy/25 rounded-lg px-3.5 py-2.5 bg-white">
                    </div>
                </div>
                <div class="hidden" aria-hidden="true"><label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <button class="justify-self-start bg-jingga text-tua font-extrabold px-8 py-3 rounded-full hover:brightness-110">Kirim ulasan</button>
            </form>
        @endif
    </section>
    @endif
@endif
</div>
@endsection