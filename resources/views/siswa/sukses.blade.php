@extends('layout')

@section('judul', 'Pembayaran Berhasil — KantinKu')

@section('konten')
<div class="container" style="max-width: 440px; text-align: center;">
    <div class="kartu" style="padding: 34px;">
        <div style="font-size: 3.6rem;">✅</div>
        <h1 style="font-weight: 800; margin-top: 8px;">Pembayaran Berhasil!</h1>
        <p style="color: var(--abu); margin-top: 6px;">{{ rupiah($order->total) }} telah dibayar via {{ $order->metode_bayar === 'saldo' ? 'saldo KantinKu' : 'QRIS' }}.</p>
        @if ($order->jadwal_ambil)
            <p style="margin-top: 8px;"><span class="badge badge-biru">🕒 Ambil pada {{ $order->jadwal_ambil }}</span></p>
        @endif

        <p style="margin-top: 22px; font-weight: 600;">Kode pengambilan kamu:</p>
        <div class="kode-besar">{{ $order->kode_ambil }}</div>
        <p style="color: var(--abu); font-size: .86rem;">Tunjukkan kode ini ke penjual kantin saat mengambil pesanan.</p>

        <a href="{{ route('siswa.pesanan') }}" class="btn btn-oranye btn-block" style="margin-top: 24px;">Lihat Pesanan Saya</a>
    </div>
</div>
@endsection
