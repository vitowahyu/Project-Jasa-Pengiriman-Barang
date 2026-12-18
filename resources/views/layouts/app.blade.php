@php
    $s = \App\Models\Setting::semua();
    $nama = $s['nama_bisnis'] ?? 'Sembrani Ekspres';
    $wa = preg_replace('/\D/', '', $s['nomor_whatsapp'] ?? '');
    $daftarLayanan = \App\Models\Service::where('aktif', true)->orderBy('urutan')->pluck('nama');
    $menu = [
        ['Beranda', route('beranda')],
        ['Layanan', route('beranda') . '#layanan'],
        ['Foto Pengiriman', route('beranda') . '#galeri'],
        ['Testimoni', route('beranda') . '#testimoni'],
        ['Lacak Resi', route('lacak')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', $nama . ' - Jasa Angkut & Pengiriman Barang')</title>
    <meta name="description" content="@yield('deskripsi', 'Jasa angkut barang, pindahan kos, rumah, dan kantor, serta pengiriman antarkota. Cepat, aman, terpercaya. Area Surabaya, Gresik, Sidoarjo.')">
    <link rel="icon" href="{{ asset('images/logo-kecil.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                display: ['"Barlow Condensed"', 'Impact', 'sans-serif']
            },
            colors: { navy: '#111113', tua: '#000000', jingga: '#FA4F01', langit: '#F4F4F5', teks: '#18181B' }
        } } }
    </script>
    <style>
        :focus-visible { outline: 3px solid #FA4F01; outline-offset: 2px; }
        html { -webkit-text-size-adjust: 100%; }
        @media (max-width: 639px) { html { font-size: 14.5px; } }
        @media (max-width: 359px) { html { font-size: 13.5px; } }
        input, select, textarea { font-size: 16px; }
        .judul-miring { font-family: "Barlow Condensed", Impact, sans-serif; font-style: italic; font-weight: 800; text-transform: uppercase; letter-spacing: .01em; line-height: .95; }
        .hero { background: radial-gradient(circle at 80% 30%, #2b2b30 0%, #111113 45%, #000000 100%); clip-path: polygon(0 0, 100% 0, 100% 93%, 0 100%); }
        .garis-jalan { height: 5px; background: repeating-linear-gradient(90deg, #FA4F01 0 34px, transparent 34px 56px); }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } * { transition: none !important; } }
    </style>
    @stack('kepala')
</head>
<body class="font-sans text-teks bg-white antialiased overflow-x-hidden">

<a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-jingga focus:text-tua focus:p-3">Lewati ke konten</a>

<header class="sticky top-0 z-40 bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-5 h-16 sm:h-[68px] flex items-center justify-between gap-2">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
            <img src="{{ asset('images/logo-kecil.jpg') }}" width="48" height="48" alt="Logo {{ $nama }}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full shrink-0">
            <span class="judul-miring text-lg sm:text-2xl text-navy truncate">{{ $nama }}</span>
        </a>
        <nav class="hidden lg:flex items-center gap-8 text-sm font-bold text-navy" aria-label="Menu utama">
            @foreach($menu as [$label, $url])
            <a href="{{ $url }}" class="hover:text-jingga">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('pesan') }}" class="bg-jingga text-tua font-extrabold text-xs sm:text-sm px-4 sm:px-5 py-2.5 rounded-full hover:brightness-110">Pesan<span class="hidden sm:inline">&nbsp;Sekarang</span></a>
            <button id="tombolMenu" class="lg:hidden p-2 rounded-md border border-navy/25 text-navy" aria-label="Buka menu" aria-expanded="false" aria-controls="menuHp">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="menuHp" class="hidden lg:hidden border-t border-navy/10 px-5 py-2 text-sm font-bold text-navy bg-white" aria-label="Menu seluler">
        @foreach($menu as [$label, $url])
        <a href="{{ $url }}" class="block py-3 border-b border-navy/10 last:border-0">{{ $label }}</a>
        @endforeach
    </nav>
</header>

<main id="isi">@yield('isi')</main>

<footer class="bg-tua text-white/75 mt-12 sm:mt-24">
    <div class="max-w-6xl mx-auto px-5 py-8 md:py-12 grid gap-x-6 gap-y-6 md:gap-y-8 grid-cols-2 md:grid-cols-4 text-xs md:text-sm">
        <div class="col-span-2 md:col-span-1 flex md:block items-center gap-4">
            <img src="{{ asset('images/logo.png') }}" width="120" height="120" alt="" class="w-16 md:w-28 h-auto shrink-0">
            <p class="md:mt-3 max-w-xs">{{ $s['slogan'] ?? '' }}</p>
        </div>
        <div>
            <p class="font-bold text-white text-sm">Layanan</p>
            <ul class="mt-2 md:mt-3 space-y-1.5 md:space-y-2">
                @foreach($daftarLayanan as $nl)<li>{{ $nl }}</li>@endforeach
            </ul>
        </div>
        <div>
            <p class="font-bold text-white text-sm">Menu</p>
            <ul class="mt-2 md:mt-3 space-y-1.5 md:space-y-2">
                @foreach($menu as [$label, $url])<li><a href="{{ $url }}" class="hover:text-jingga">{{ $label }}</a></li>@endforeach
                <li><a href="{{ route('pesan') }}" class="hover:text-jingga">Form Pemesanan</a></li>
            </ul>
        </div>
        <div class="col-span-2 md:col-span-1 border-t border-white/10 pt-5 md:border-0 md:pt-0">
            <p class="font-bold text-white text-sm">Hubungi kami</p>
            <p class="mt-2 md:mt-3">{{ $s['alamat'] ?? '' }}</p>
            <p class="mt-1">{{ $s['jam_operasional'] ?? '' }}</p>
            @if($wa)
            <a href="https://wa.me/{{ $wa }}" class="mt-3 md:mt-4 inline-block bg-jingga text-tua font-extrabold px-5 py-2 md:py-2.5 rounded-full">Chat WhatsApp</a>
            @endif
        </div>
    </div>
    <p class="text-center text-[11px] md:text-xs text-white/50 pb-20 md:pb-8">&copy; {{ date('Y') }} {{ $nama }}. Seluruh hak cipta dilindungi.</p>
</footer>

{{-- Bilah bawah khusus HP --}}
@hasSection('tanpa_bar')
@else
<div class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-navy/15 p-2.5 flex gap-2">
    @if($wa)
    <a href="https://wa.me/{{ $wa }}" aria-label="Chat WhatsApp" class="w-12 h-12 shrink-0 rounded-full border-2 border-navy text-navy flex items-center justify-center">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.7-5.2A8.5 8.5 0 1 1 21 12z"/></svg>
    </a>
    @endif
    <a href="{{ route('pesan') }}" class="flex-1 bg-jingga text-tua font-extrabold text-center rounded-full py-3">Pesan Sekarang</a>
</div>
@endif

{{-- Tombol WhatsApp melayang khusus desktop --}}
@if($wa)
<a id="fabWa" href="https://wa.me/{{ $wa }}" aria-label="Chat WhatsApp" class="hidden md:flex fixed bottom-5 right-5 z-40 bg-jingga text-tua rounded-full shadow-lg w-14 h-14 items-center justify-center hover:brightness-110 transition-opacity duration-200 opacity-0 pointer-events-none">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.7-5.2A8.5 8.5 0 1 1 21 12z"/></svg>
</a>
@endif

<script>
    const tombol = document.getElementById('tombolMenu'), menuHp = document.getElementById('menuHp');
    tombol.addEventListener('click', () => {
        const buka = menuHp.classList.toggle('hidden') === false;
        tombol.setAttribute('aria-expanded', buka);
    });

    const fab = document.getElementById('fabWa');
    if (fab) {
        const aturFab = () => {
            const tampil = window.scrollY > 400;
            fab.classList.toggle('opacity-0', !tampil);
            fab.classList.toggle('pointer-events-none', !tampil);
        };
        window.addEventListener('scroll', aturFab, { passive: true });
        aturFab();
    }
</script>
@stack('skrip')
</body>
</html>