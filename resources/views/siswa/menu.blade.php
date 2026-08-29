@extends('layout')

@section('judul', 'Menu — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Halo, {{ auth()->user()->nama }} 👋</h1>

    <div style="font-weight: 700; font-size: .88rem; color: var(--abu); margin-bottom: 8px;">Pilih kantin:</div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        @php $paramCari = $cari !== '' ? ['c' => $cari] : []; @endphp
        @foreach ($kantins as $k)
            <a href="{{ route('siswa.menu', array_merge(['kantin' => $k->id, 'kategori' => $kategoriAktif], $paramCari)) }}" class="chip {{ $kantinAktif->id === $k->id ? 'aktif' : '' }}" style="{{ $kantinAktif->id === $k->id ? '' : 'display: inline-flex; align-items: center; gap: 6px;' }}">
                {{ $kantinAktif->id === $k->id ? '🏪' : '' }}{{ $k->nama }}
            </a>
        @endforeach
    </div>

    <h2 style="font-size: 1.1rem; font-weight: 800; margin-top: 18px;">Menu {{ $kantinAktif->nama }}</h2>

    <form method="GET" action="{{ route('siswa.menu') }}" id="form-cari" style="display: flex; gap: 8px; margin-top: 10px; max-width: 420px;">
        <input type="hidden" name="kantin" value="{{ $kantinAktif->id }}">
        @if ($kategoriAktif)<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
        <input name="c" id="input-cari" class="input" placeholder="🔍 Cari menu…" value="{{ $cari }}" autocomplete="off">
        @if ($cari !== '')
            <a href="{{ route('siswa.menu', array_merge(['kantin' => $kantinAktif->id], $paramCari)) }}" id="tombol-hapus" class="btn btn-abu">✕</a>
            <button type="submit" id="tombol-cari" class="btn btn-oranye" style="display: none;">Cari</button>
        @else
            <button type="submit" id="tombol-cari" class="btn btn-oranye">Cari</button>
            <a href="#" id="tombol-hapus" class="btn btn-abu" style="display: none;">✕</a>
        @endif
    </form>

    <div style="margin-top: 10px;">
        <a href="{{ route('siswa.menu', array_merge(['kantin' => $kantinAktif->id], $paramCari)) }}" class="chip {{ ! $kategoriAktif ? 'aktif' : '' }}">Semua</a>
        @foreach ($kategoriList as $k)
            <a href="{{ route('siswa.menu', array_merge(['kantin' => $kantinAktif->id, 'kategori' => $k], $paramCari)) }}" class="chip {{ $kategoriAktif === $k ? 'aktif' : '' }}">{{ $k }}</a>
        @endforeach
    </div>

    <div id="hasil-cari" style="transition: opacity .15s ease;">
        @include('siswa.partials.daftar-menu')
    </div>

    <div id="cart-bar" class="kartu cart-bar" style="position: fixed; bottom: 16px; left: 50%; transform: translateX(-50%); width: min(560px, calc(100% - 32px)); display: flex; align-items: center; gap: 14px; box-shadow: 0 8px 24px rgba(0,0,0,.12); {{ $cartQty > 0 ? '' : 'display: none;' }}">
        <span id="cart-bar-qty" style="font-weight: 700;">🛒 {{ $cartQty }} item</span>
        <span id="cart-bar-total" style="font-weight: 800; color: var(--oranye-tua);">{{ rupiah($cartTotal) }}</span>
        <div class="spacer"></div>
        <a href="{{ route('siswa.keranjang') }}" class="btn btn-hijau">Lihat Keranjang</a>
    </div>

    <script>
        (() => {
            const input = document.getElementById('input-cari');
            if (! input) return;

            const hasil = document.getElementById('hasil-cari');
            const form = document.getElementById('form-cari');
            const tombolCari = document.getElementById('tombol-cari');
            const tombolHapus = document.getElementById('tombol-hapus');
            const urlCari = @json(route('siswa.menu.cari'));
            const kantinId = @json($kantinAktif->id);
            const kategoriAktif = @json($kategoriAktif);
            let tunggu = null;
            let permintaan = null;

            const segarkanTombol = () => {
                const adaIsi = input.value.trim() !== '';
                tombolCari.style.display = adaIsi ? 'none' : '';
                tombolHapus.style.display = adaIsi ? '' : 'none';
            };

            const muatHasil = () => {
                const kata = input.value.trim();
                const params = new URLSearchParams(window.location.search);
                params.set('kantin', kantinId);
                if (kategoriAktif) params.set('kategori', kategoriAktif); else params.delete('kategori');
                if (kata !== '') params.set('c', kata); else params.delete('c');

                if (permintaan) permintaan.abort();
                permintaan = new AbortController();
                hasil.style.opacity = '.45';

                fetch(`${urlCari}?${params}`, {
                        signal: permintaan.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    })
                    .then((r) => r.text())
                    .then((html) => {
                        hasil.innerHTML = html;
                        hasil.style.opacity = '';
                        history.replaceState(null, '', `${window.location.pathname}?${params}`);
                        segarkanTombol();
                    })
                    .catch((e) => {
                        if (e.name !== 'AbortError') hasil.style.opacity = '';
                    });
            };

            input.addEventListener('input', () => {
                clearTimeout(tunggu);
                tunggu = setTimeout(muatHasil, 250);
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(tunggu);
                muatHasil();
            });

            tombolHapus.addEventListener('click', (e) => {
                e.preventDefault();
                input.value = '';
                input.focus();
                clearTimeout(tunggu);
                muatHasil();
            });
        })();
    </script>
</div>
@endsection
