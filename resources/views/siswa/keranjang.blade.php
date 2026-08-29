@extends('layout')

@section('judul', 'Keranjang — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Keranjang 🛒</h1>

    @if ($kosong)
        <div class="kartu" style="text-align: center; padding: 44px; color: var(--abu);">
            <div style="font-size: 2.4rem;">🍽️</div>
            <p style="margin-top: 10px;">Keranjangmu masih kosong</p>
            <a href="{{ route('siswa.menu') }}" class="btn btn-oranye" style="margin-top: 16px;">Lihat Menu</a>
        </div>
    @else
        <div class="kartu">
            <p style="font-weight: 700; color: var(--oranye-tua); margin-bottom: 6px;">🏪 Pesanan dari {{ $kantin->nama }}</p>
            @foreach ($lines as $line)
                <div class="baris-keranjang">
                    @if ($line['menu']->foto)
                        <img src="{{ asset('storage/'.$line['menu']->foto) }}" alt="{{ $line['menu']->nama }}" class="foto-kecil">
                    @else
                        <span class="foto-kecil-kosong">🍽️</span>
                    @endif
                    <div class="info-keranjang">
                        <div style="font-weight: 700;">{{ $line['menu']->nama }}</div>
                        <div style="font-size: .84rem; color: var(--abu);">{{ rupiah($line['menu']->harga) }} / porsi</div>
                    </div>
                    <div class="aksi-keranjang">
                        <form method="POST" action="{{ route('siswa.keranjang.kurangi', $line['menu']) }}" class="inline">
                            @csrf
                            <button class="qty-btn" title="Kurangi">−</button>
                        </form>
                        <strong class="qty-keranjang" style="min-width: 26px; text-align: center;">{{ $line['qty'] }}</strong>
                        <form method="POST" action="{{ route('siswa.keranjang.tambah', $line['menu']) }}" class="inline">
                            @csrf
                            <button class="qty-btn" title="Tambah">+</button>
                        </form>
                        <strong class="subtotal-keranjang">{{ rupiah($line['subtotal']) }}</strong>
                        <form method="POST" action="{{ route('siswa.keranjang.hapus', $line['menu']) }}" class="inline">
                            @csrf
                            <button class="btn btn-merah btn-sm" title="Hapus item">✕</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px;">
                <form method="POST" action="{{ route('siswa.keranjang.kosongkan') }}">
                    @csrf
                    <button class="btn btn-merah btn-sm">Kosongkan</button>
                </form>
                <div style="text-align: right;">
                    <div style="color: var(--abu); font-size: .85rem;">Total</div>
                    <div id="cart-total" style="font-size: 1.5rem; font-weight: 900; color: var(--oranye-tua);">{{ rupiah($total) }}</div>
                </div>
            </div>
        </div>

        <a href="{{ route('siswa.bayar') }}" class="btn btn-hijau btn-block" style="margin-top: 16px; padding: 14px; font-size: 1rem;">
            Bayar →
        </a>
    @endif
</div>
@endsection
