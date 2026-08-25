@extends('layout')

@section('judul', 'Menu — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Halo, {{ auth()->user()->nama }} 👋</h1>

    <div style="font-weight: 700; font-size: .88rem; color: var(--abu); margin-bottom: 8px;">Pilih kantin:</div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        @foreach ($kantins as $k)
            <a href="{{ route('siswa.menu', ['kantin' => $k->id]) }}" class="chip {{ $kantinAktif->id === $k->id ? 'aktif' : '' }}" style="{{ $kantinAktif->id === $k->id ? '' : 'display: inline-flex; align-items: center; gap: 6px;' }}">
                {{ $kantinAktif->id === $k->id ? '🏪' : '' }}{{ $k->nama }}
            </a>
        @endforeach
    </div>

    <h2 style="font-size: 1.1rem; font-weight: 800; margin-top: 18px;">Menu {{ $kantinAktif->nama }}</h2>

    <form method="GET" action="{{ route('siswa.menu') }}" style="display: flex; gap: 8px; margin-top: 10px; max-width: 420px;">
        <input type="hidden" name="kantin" value="{{ $kantinAktif->id }}">
        @if ($kategoriAktif)<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
        <input name="c" class="input" placeholder="🔍 Cari menu…" value="{{ $cari }}">
        @if ($cari !== '')
            <a href="{{ route('siswa.menu', ['kantin' => $kantinAktif->id]) }}" class="btn btn-abu">✕</a>
        @else
            <button type="submit" class="btn btn-oranye">Cari</button>
        @endif
    </form>

    <div style="margin-top: 10px;">
        <a href="{{ route('siswa.menu', ['kantin' => $kantinAktif->id]) }}" class="chip {{ ! $kategoriAktif ? 'aktif' : '' }}">Semua</a>
        @foreach ($kategoriList as $k)
            <a href="{{ route('siswa.menu', ['kantin' => $kantinAktif->id, 'kategori' => $k]) }}" class="chip {{ $kategoriAktif === $k ? 'aktif' : '' }}">{{ $k }}</a>
        @endforeach
    </div>

    @if ($menus->isEmpty())
        <div class="kartu" style="text-align: center; padding: 40px; color: var(--abu); margin-top: 14px;">
            😔 @if ($cari !== '') Tidak ada menu yang cocok dengan "{{ $cari }}" @else Belum ada menu di {{ $kantinAktif->nama }} pada kategori ini @endif
        </div>
    @else
        <div class="grid-menu">
            @foreach ($menus as $menu)
                <div class="kartu-menu">
                    @if ($menu->foto)
                        <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama }}" class="foto-menu">
                    @else
                        <div class="emoji-besar">{{ $menu->emoji }}</div>
                    @endif
                    <div class="nama-menu">{{ $menu->nama }}</div>
                    <div class="harga-menu">{{ rupiah($menu->harga) }}</div>
                    <div class="kategori-menu">{{ $menu->kategori }}</div>
                    @if ($menu->ratings_avg_bintang !== null)
                        <div class="rating-menu">★ {{ number_format($menu->ratings_avg_bintang, 1, ',', '.') }}</div>
                    @endif
                    @if ($menu->stok !== null)
                        <div class="stok-menu {{ $menu->stok < 1 ? 'habis' : '' }}">Sisa {{ $menu->stok }} porsi</div>
                    @endif
                    @if ($menu->stok !== null && $menu->stok < 1)
                        <button type="button" class="btn btn-abu btn-sm btn-block" style="margin-top: 6px; opacity: .6; cursor: not-allowed;" disabled>Stok habis</button>
                    @elseif (($cart[$menu->id] ?? 0) > 0)
                        <form method="POST" action="{{ route('siswa.keranjang.tambah', $menu) }}" style="width: 100%; margin-top: 6px;">
                            @csrf
                            <button type="submit" class="btn btn-abu btn-sm btn-block">Di keranjang: {{ $cart[$menu->id] }}× — tambah lagi</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('siswa.keranjang.tambah', $menu) }}" style="width: 100%; margin-top: 6px;">
                            @csrf
                            <button type="submit" class="btn btn-oranye btn-sm btn-block">+ Tambah</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if ($cartQty > 0)
        <div class="kartu cart-bar" style="position: fixed; bottom: 16px; left: 50%; transform: translateX(-50%); width: min(560px, calc(100% - 32px)); display: flex; align-items: center; gap: 14px; box-shadow: 0 8px 24px rgba(0,0,0,.12);">
            <span style="font-weight: 700;">🛒 {{ $cartQty }} item</span>
            <span style="font-weight: 800; color: var(--oranye-tua);">{{ rupiah($cartTotal) }}</span>
            <div class="spacer"></div>
            <a href="{{ route('siswa.keranjang') }}" class="btn btn-hijau">Lihat Keranjang</a>
        </div>
    @endif
</div>
@endsection
