@extends('layout')

@section('judul', 'Pesanan Saya — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Pesanan Saya 🧾</h1>

    @if ($orders->isEmpty())
        <div class="kartu" style="text-align: center; padding: 44px; color: var(--abu);">
            <div style="font-size: 2.4rem;">📭</div>
            <p style="margin-top: 10px;">Belum ada pesanan. Ayo pesan sesuatu!</p>
            <a href="{{ route('siswa.menu') }}" class="btn btn-oranye" style="margin-top: 16px;">Lihat Menu</a>
        </div>
    @else
        @foreach ($orders as $order)
            <div class="kartu" style="margin-bottom: 14px;">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span style="background: linear-gradient(135deg, rgba(249,115,22,.16), rgba(236,72,153,.16)); color: var(--oranye-tua); box-shadow: inset 0 0 0 1.5px rgba(249,115,22,.3); border-radius: 999px; padding: 4px 14px; font-weight: 800; letter-spacing: .12em;">KODE {{ $order->kode_ambil }}</span>
                    <span class="badge {{ status_badge($order->status) }}">{{ \App\Models\Order::statusLabel($order->status) }}</span>
                    <span class="badge {{ $order->metode_bayar === 'saldo' ? 'badge-hijau' : 'badge-biru' }}">{{ $order->metode_bayar === 'saldo' ? '💰 Saldo' : 'QRIS' }}</span>
                    @if ($order->jadwal_ambil)
                        <span class="badge badge-kuning">🕒 {{ $order->jadwal_ambil }}</span>
                    @endif
                    <div class="spacer"></div>
                    <span style="color: var(--abu); font-size: .84rem;">{{ $order->created_at->translatedFormat('d M Y • H:i') }}</span>
                </div>

                <div style="margin-top: 10px;">
                    @foreach ($order->items as $item)
                        <div style="display: flex; gap: 10px; padding: 3px 0; font-size: .92rem; align-items: center;">
                            <strong>{{ $item->qty }}×</strong>
                            <span style="flex: 1;">{{ $item->nama }}</span>
                            <span style="color: var(--abu);">{{ rupiah($item->subtotal) }}</span>
                        </div>
                        @if ($order->status === 'selesai')
                            <div style="display: flex; align-items: center; gap: 4px; padding: 0 0 4px 26px;">
                                @php $ratingSaya = $ratings->get("{$order->id}-{$item->menu_id}"); @endphp
                                @if ($ratingSaya)
                                    <span style="font-size: .8rem; color: var(--abu);">Penilaianmu:</span>
                                    <span style="color: var(--kuning); font-size: 1rem;">{{ str_repeat('★', $ratingSaya->bintang) }}{{ str_repeat('☆', 5 - $ratingSaya->bintang) }}</span>
                                @else
                                    <span style="font-size: .8rem; color: var(--abu);">Beri nilai:</span>
                                    <form method="POST" action="{{ route('siswa.pesanan.rating', $order) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->menu_id }}">
                                        @foreach ([1, 2, 3, 4, 5] as $b)
                                            <button type="submit" name="bintang" value="{{ $b }}" class="bintang-btn" title="{{ $b }} bintang">★</button>
                                        @endforeach
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>

                <hr style="border: none; border-top: 1px solid var(--garis); margin: 12px 0;">
                <div style="display: flex; justify-content: flex-end; gap: 10px; align-items: baseline; flex-wrap: wrap;">
                    <form method="POST" action="{{ route('siswa.pesanan.ulang', $order) }}">
                        @csrf
                        <button class="btn btn-abu btn-sm">🔁 Pesan lagi</button>
                    </form>
                    <span style="color: var(--abu); font-size: .85rem;">Total:</span>
                    <strong style="color: var(--oranye-tua); font-size: 1.05rem;">{{ rupiah($order->total) }}</strong>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
