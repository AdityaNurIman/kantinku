@extends('layout')

@section('judul', 'Kuitansi — KantinKu')

@section('konten')
<div class="container" style="max-width: 420px;">
    <div class="kartu" style="padding: 26px 22px;">
        <div style="text-align: center;">
            <div style="font-size: 1.6rem; font-weight: 900; letter-spacing: .02em;">KantinKu</div>
            <div style="font-size: .78rem; color: var(--abu);">{{ $order->kantin->nama }}</div>
            <span class="badge badge-hijau" style="margin-top: 8px;">
                {{ $order->status === 'menunggu' ? 'Pesanan Dibuat' : 'Pembayaran Berhasil' }}
            </span>
        </div>

        <hr style="border: none; border-top: 1.5px dashed var(--garis); margin: 16px 0;">

        <div style="display: flex; justify-content: space-between; font-size: .84rem; color: var(--abu);">
            <span>Kode Ambil</span>
            <strong style="color: var(--oranye-tua); letter-spacing: .12em; font-size: 1rem;">{{ $order->kode_ambil }}</strong>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: .84rem; color: var(--abu); margin-top: 6px;">
            <span>Tanggal</span>
            <span>{{ $order->created_at->translatedFormat('d M Y • H:i') }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: .84rem; color: var(--abu); margin-top: 6px;">
            <span>Pemesan</span>
            <span>{{ $order->siswa_nama }} • {{ $order->siswa_kelas }}</span>
        </div>

        <hr style="border: none; border-top: 1.5px dashed var(--garis); margin: 16px 0;">

        @foreach ($order->items as $item)
            <div style="display: flex; gap: 8px; font-size: .9rem; padding: 4px 0;">
                <span style="color: var(--abu); min-width: 30px;">{{ $item->qty }}×</span>
                <span style="flex: 1;">{{ $item->nama }}</span>
                <span>{{ rupiah($item->subtotal) }}</span>
            </div>
        @endforeach

        <hr style="border: none; border-top: 1.5px dashed var(--garis); margin: 16px 0;">

        <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 1.05rem;">
            <span>Total</span>
            <span style="color: var(--oranye-tua);">{{ rupiah($order->total) }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: .84rem; color: var(--abu); margin-top: 6px;">
            <span>Metode Bayar</span>
            <span>{{ metodeLabel($order->metode_bayar) }}</span>
        </div>
        @if ($order->jadwal_ambil)
            <div style="display: flex; justify-content: space-between; font-size: .84rem; color: var(--abu); margin-top: 6px;">
                <span>Jadwal Ambil</span>
                <span>{{ $order->jadwal_ambil }}</span>
            </div>
        @endif

        @if ($order->metode_bayar === 'cash')
            <div style="margin-top: 14px; padding: 10px 12px; border: 1.5px dashed rgba(249, 115, 22, .5); border-radius: 12px; background: rgba(255, 237, 213, .6); font-size: .82rem;">
                💵 Pesanan ini dibayar <strong>cash di kasir</strong>. Tunjukkan kode ambil ke penjual, lalu bayar <strong>{{ rupiah($order->total) }}</strong> saat mengambil.
            </div>
        @endif

        <div style="margin-top: 18px; display: flex; gap: 8px;">
            <a href="{{ route('siswa.menu') }}" class="btn btn-abu btn-sm" style="flex: 1;">Kembali ke Menu</a>
            <a href="{{ route('siswa.pesanan') }}" class="btn btn-oranye btn-sm" style="flex: 1;">Lihat Pesanan</a>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-hijau btn-block" style="margin-top: 8px;">🖨️ Cetak Kuitansi</button>
    </div>
</div>
@endsection
