@if ($cari !== '')
    <div style="font-size: .84rem; font-weight: 700; color: var(--abu); margin-top: 14px;">
        🔎 Ditemukan {{ $menus->count() }} menu untuk "{{ $cari }}"
    </div>
@endif

@if ($menus->isEmpty())
    <div class="kartu" style="text-align: center; padding: 40px; color: var(--abu); margin-top: 14px;">
        😔 @if ($cari !== '') Tidak ada menu yang cocok dengan "{{ $cari }}" @else Belum ada menu di {{ $kantinAktif->nama }} pada kategori ini @endif
    </div>
@else
    <div class="grid-menu">
        @foreach ($menus as $menu)
            <div class="kartu-menu">
                <div class="bingkai-foto">
                    @if ($menu->foto)
                        <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama }}" class="foto-menu">
                    @else
                        <div class="foto-kosong">Belum ada foto</div>
                    @endif
                </div>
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
