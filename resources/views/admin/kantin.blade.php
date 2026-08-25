@extends('layout')

@section('judul', 'Kelola Kantin — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Kelola Kantin 🏪</h1>

    <table class="tabel kartu" style="padding: 6px 10px; margin-bottom: 22px;">
        <thead>
            <tr>
                <th>Kantin</th>
                <th>Penjual</th>
                <th>Menu</th>
                <th>Pesanan Aktif</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kantins as $k)
                <tr>
                    <td style="font-weight: 700;">🏪 {{ $k->nama }}</td>
                    <td>{{ $k->penjual_count }}</td>
                    <td>{{ $k->menus_count }}</td>
                    <td>{{ $k->pesanan_aktif }}</td>
                    <td style="text-align: right; white-space: nowrap;">
                        <details style="position: relative; display: inline-block; text-align: left;">
                            <summary class="btn btn-abu btn-sm" style="list-style: none; cursor: pointer;">Edit</summary>
                            <form method="POST" action="{{ route('admin.kantin.update', $k) }}" style="position: absolute; right: 0; z-index: 20; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(18px); backdrop-filter: blur(18px); border: 1px solid rgba(139,92,246,.2); border-radius: 16px; padding: 14px; width: 240px; box-shadow: 0 16px 40px rgba(139,92,246,.22);">
                                @csrf
                                @method('PUT')
                                <label class="label-form" style="margin-top: 0;">Nama kantin</label>
                                <input name="nama" class="input" value="{{ $k->nama }}" required>
                                <div style="display: flex; gap: 8px; margin-top: 14px;">
                                    <button type="submit" class="btn btn-oranye btn-sm" style="flex: 1;">Simpan</button>
                                    <button type="button" class="btn btn-abu btn-sm" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                                </div>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('admin.kantin.hapus', $k) }}" class="inline" onsubmit="return confirm('Hapus kantin &quot;{{ $k->nama }}&quot;? Semua menunya juga akan terhapus!')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-merah btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; padding: 26px; color: var(--abu);">Belum ada kantin</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="kartu">
        <h3 style="font-weight: 800; margin-bottom: 4px;">➕ Kantin Baru</h3>
        @if ($errors->any())
            <div class="flash flash-error" style="margin: 10px 0 0; max-width: none;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.kantin.simpan') }}" style="display: flex; gap: 10px; align-items: end; max-width: 420px;">
            @csrf
            <div style="flex: 1;">
                <label class="label-form">Nama kantin</label>
                <input name="nama" class="input" required placeholder="cth: Kantin 4">
            </div>
            <button type="submit" class="btn btn-hijau">Tambah</button>
        </form>
    </div>
</div>
@endsection
