@extends('layout')

@section('judul', 'Kelola Menu — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Kelola Menu 🧾 <span style="font-size: .85rem; font-weight: 600; color: var(--abu);">({{ $kantin?->nama ?? 'belum ditugaskan' }})</span></h1>

    @if ($errors->any())
        <div class="flash flash-error" style="margin: 0 0 12px;">{{ $errors->first() }}</div>
    @endif

    <table class="tabel kartu" style="padding: 6px 10px;">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Tersedia</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>
                        @if ($menu->foto)
                            <img src="{{ asset('storage/'.$menu->foto) }}" alt="" style="width: 34px; height: 34px; object-fit: cover; border-radius: 10px; margin-right: 8px; vertical-align: middle;">
                        @else
                            <span style="font-size: 1.4rem; margin-right: 8px;">{{ $menu->emoji }}</span>
                        @endif
                        <span style="{{ $menu->tersedia ? '' : 'text-decoration: line-through;' }}">{{ $menu->nama }}</span>
                    </td>
                    <td>{{ rupiah($menu->harga) }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td>
                        <span class="stok-menu {{ $menu->stok === 0 ? 'habis' : '' }}">{{ $menu->stokLabel() }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('penjual.menu.toggle', $menu) }}">
                            @csrf
                            <button class="qty-btn" title="Ubah ketersediaan">{{ $menu->tersedia ? '✓' : '✕' }}</button>
                        </form>
                    </td>
                    <td style="text-align: right;">
                        <details style="position: relative;">
                            <summary class="btn btn-abu btn-sm" style="list-style: none; cursor: pointer; display: inline-block;">Edit</summary>
                            <form method="POST" action="{{ route('penjual.menu.update', $menu) }}" enctype="multipart/form-data" style="position: absolute; right: 0; z-index: 20; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(18px); backdrop-filter: blur(18px); border: 1px solid rgba(139,92,246,.2); border-radius: 16px; padding: 14px; width: 260px; box-shadow: 0 16px 40px rgba(139,92,246,.22); text-align: left;">
                                @csrf
                                @method('PUT')
                                <label class="label-form" style="margin-top: 0;">Nama menu</label>
                                <input name="nama" class="input" value="{{ $menu->nama }}" required>
                                <label class="label-form">Harga (Rp)</label>
                                <input name="harga" type="number" min="1" class="input" value="{{ $menu->harga }}" required>
                                <label class="label-form">Kategori</label>
                                <select name="kategori" class="input">
                                    @foreach (['Makanan', 'Minuman', 'Snack'] as $k)
                                        <option value="{{ $k }}" {{ $menu->kategori === $k ? 'selected' : '' }}>{{ $k }}</option>
                                    @endforeach
                                </select>
                                <label class="label-form">Stok porsi (kosong = tak terbatas)</label>
                                <input name="stok" type="number" min="0" max="9999" class="input" value="{{ $menu->stok }}" placeholder="∞">
                                <label class="label-form">Emoji ikon</label>
                                <input name="emoji" class="input" maxlength="2" style="text-align: center; font-size: 1.3rem;" value="{{ $menu->emoji }}">
                                <label class="label-form">Ganti foto (opsional)</label>
                                <input name="foto" type="file" accept="image/*" class="input" style="padding: 7px;">
                                <div style="display: flex; gap: 8px; margin-top: 14px;">
                                    <button type="submit" class="btn btn-oranye btn-sm" style="flex: 1;">Simpan</button>
                                    <button type="button" class="btn btn-abu btn-sm" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                                </div>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('penjual.menu.hapus', $menu) }}" class="inline" onsubmit="return confirm('Hapus menu &quot;{{ $menu->nama }}&quot; secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-merah btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: var(--abu); padding: 30px;">Belum ada menu</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="kartu" style="margin-top: 20px;">
        <h3 style="font-weight: 800; margin-bottom: 4px;">➕ Menu Baru</h3>
        <form method="POST" action="{{ route('penjual.menu.simpan') }}" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; align-items: end;">
                <div>
                    <label class="label-form">Nama menu</label>
                    <input name="nama" class="input" required placeholder="cth: Nasi Kuning">
                </div>
                <div>
                    <label class="label-form">Harga (Rp)</label>
                    <input name="harga" type="number" min="1" class="input" required placeholder="10000">
                </div>
                <div>
                    <label class="label-form">Kategori</label>
                    <select name="kategori" class="input">
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k }}">{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-form">Stok (kosong = ∞)</label>
                    <input name="stok" type="number" min="0" max="9999" class="input" placeholder="∞">
                </div>
                <div>
                    <label class="label-form">Emoji ikon</label>
                    <input name="emoji" class="input" maxlength="2" style="text-align: center;" placeholder="🍽️">
                </div>
                <div>
                    <label class="label-form">Foto (opsional)</label>
                    <input name="foto" type="file" accept="image/*" class="input" style="padding: 7px;">
                </div>
                <button type="submit" class="btn btn-hijau">Tambah Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection
