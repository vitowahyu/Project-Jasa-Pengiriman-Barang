@extends('layouts.app')
@section('judul', 'Pesanan diterima - Sembrani Ekspres')
@section('isi')
<div class="max-w-xl mx-auto px-5 pt-14">
    <div class="bg-white rounded-3xl border border-navy/10 shadow-xl border-t-8 border-t-jingga p-8 text-center">
        <p class="text-sm font-extrabold tracking-widest uppercase text-navy">Pesanan tercatat</p>
        <h1 class="judul-miring text-5xl text-navy mt-1">Terima kasih, {{ \Illuminate\Support\Str::of($pesanan->nama_pelanggan)->explode(' ')->first() }}!</h1>
        <p class="mt-3 text-teks/70">Simpan kode resi ini untuk melacak pesanan.</p>
        <p id="kodeResi" class="mt-4 inline-block bg-navy text-white px-6 py-3 rounded-xl text-2xl font-extrabold tracking-wider">{{ $pesanan->kode_resi }}</p>
        <div><button id="salin" type="button" class="mt-3 text-sm font-bold underline text-navy">Salin kode</button></div>

        <div class="mt-8 text-left bg-langit rounded-xl p-5 text-sm">
            <p class="font-extrabold text-navy">Langkah selanjutnya</p>
            <p class="mt-1">Kirim detail pesanan ke WhatsApp agar kami bisa menghitung dan mengirim penawaran harga.</p>
        </div>

        <a href="{{ $linkWa }}" class="mt-6 block bg-jingga text-tua font-extrabold px-6 py-4 rounded-full hover:brightness-110">Lanjut ke WhatsApp</a>
        <a href="{{ route('lacak', ['kode' => $pesanan->kode_resi]) }}" class="mt-4 block font-bold underline text-navy">Lihat status pesanan</a>
    </div>
</div>
@endsection

@push('skrip')
<script>
    document.getElementById('salin').addEventListener('click', function () {
        navigator.clipboard.writeText(document.getElementById('kodeResi').textContent.trim());
        this.textContent = 'Tersalin';
    });
</script>
@endpush
