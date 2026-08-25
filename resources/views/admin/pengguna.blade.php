@extends('layout')

@section('judul', 'Kelola Pengguna — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Kelola Pengguna 👥</h1>

    <table class="tabel kartu" style="padding: 6px 10px; margin-bottom: 22px;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Peran</th>
                <th>Saldo</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>
                        <span style="display: inline-flex; width: 30px; height: 30px; border-radius: 999px; background: linear-gradient(135deg, rgba(249,115,22,.2), rgba(236,72,153,.2)); align-items: center; justify-content: center; font-weight: 800; color: var(--oranye-tua); margin-right: 8px;">{{ strtoupper(substr($u->nama, 0, 1)) }}</span>
                        {{ $u->nama }}@if ($u->id === auth()->id()) <em style="color: var(--abu); font-size: .8rem;">(kamu)</em>@endif
                        @if ($u->role === 'siswa') <div style="font-size: .8rem; color: var(--abu); margin-left: 38px;">{{ $u->kelas }}</div>@endif
                    </td>
                    <td><code>{{ '@'.$u->username }}</code></td>
                    <td>
                        <span class="badge {{ ['siswa' => 'badge-biru', 'penjual' => 'badge-hijau', 'admin' => 'badge-kuning'][$u->role] }}">{{ ucfirst($u->role) }}</span>
                        @if ($u->kantin)
                            <span style="font-size: .78rem; color: var(--abu); margin-left: 4px;">🏪 {{ $u->kantin->nama }}</span>
                        @endif
                    </td>
                    <td style="white-space: nowrap;">
                        @if ($u->role === 'siswa')
                            <strong>{{ rupiah($u->saldo) }}</strong>
                        @else
                            <span style="color: var(--abu);">—</span>
                        @endif
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        @if ($u->role === 'siswa')
                            <details style="position: relative; display: inline-block; text-align: left;">
                                <summary class="btn btn-hijau btn-sm" style="list-style: none; cursor: pointer;">💰 Top-up</summary>
                                <form method="POST" action="{{ route('admin.pengguna.saldo', $u) }}" style="position: absolute; right: 0; z-index: 20; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(18px); backdrop-filter: blur(18px); border: 1px solid rgba(139,92,246,.2); border-radius: 16px; padding: 14px; width: 240px; box-shadow: 0 16px 40px rgba(139,92,246,.22);">
                                    @csrf
                                    <label class="label-form" style="margin-top: 0;">Saldo {{ $u->nama }}: <strong>{{ rupiah($u->saldo) }}</strong></label>
                                    <input name="jumlah" type="number" min="1000" step="1000" class="input" placeholder="cth: 20000" required>
                                    <div style="display: flex; gap: 8px; margin-top: 12px;">
                                        <button type="submit" class="btn btn-hijau btn-sm" style="flex: 1;">Top-up</button>
                                        <button type="button" class="btn btn-abu btn-sm" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                                    </div>
                                </form>
                            </details>
                        @endif
                        <details style="position: relative; display: inline-block; text-align: left;">
                            <summary class="btn btn-abu btn-sm" style="list-style: none; cursor: pointer;">Edit</summary>
                            <form method="POST" action="{{ route('admin.pengguna.update', $u) }}" style="position: absolute; right: 0; z-index: 20; background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(18px); backdrop-filter: blur(18px); border: 1px solid rgba(139,92,246,.2); border-radius: 16px; padding: 14px; width: 260px; box-shadow: 0 16px 40px rgba(139,92,246,.22);">
                                @csrf
                                @method('PUT')
                                <label class="label-form" style="margin-top: 0;">Nama</label>
                                <input name="nama" class="input" value="{{ $u->nama }}" required>
                                <label class="label-form">Username</label>
                                <input name="username" class="input" value="{{ $u->username }}" required>
                                <label class="label-form">Peran</label>
                                <select name="role" class="input" {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                    @foreach (['siswa' => 'Siswa', 'penjual' => 'Penjual Kantin', 'admin' => 'Admin'] as $r => $label)
                                        <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($u->id === auth()->id())
                                    <input type="hidden" name="role" value="admin">
                                @endif
                                <label class="label-form">Kelas (khusus siswa)</label>
                                <input name="kelas" class="input" value="{{ $u->kelas }}" placeholder="cth: X RPL 2">
                                <label class="label-form">Kantin (khusus penjual)</label>
                                <select name="kantin_id" class="input">
                                    <option value="">—</option>
                                    @foreach ($kantins as $k)
                                        <option value="{{ $k->id }}" {{ $u->kantin_id === $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                                <label class="label-form">Password baru (opsional)</label>
                                <input name="password" type="password" class="input" minlength="6" placeholder="biarkan kosong = tidak diubah">
                                <div style="display: flex; gap: 8px; margin-top: 14px;">
                                    <button type="submit" class="btn btn-oranye btn-sm" style="flex: 1;">Simpan</button>
                                    <button type="button" class="btn btn-abu btn-sm" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
                                </div>
                            </form>
                        </details>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.pengguna.hapus', $u) }}" onsubmit="return confirm('Hapus pengguna &quot;{{ $u->nama }}&quot;?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-merah btn-sm">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; padding: 26px; color: var(--abu);">Belum ada pengguna</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="kartu">
        <h3 style="font-weight: 800; margin-bottom: 4px;">➕ Tambah Pengguna</h3>
        @if ($errors->any())
            <div class="flash flash-error" style="margin: 10px 0 0; max-width: none;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.pengguna.simpan') }}">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; align-items: end;">
                <div>
                    <label class="label-form">Nama</label>
                    <input name="nama" class="input" required>
                </div>
                <div>
                    <label class="label-form">Peran</label>
                    <select name="role" class="input">
                        <option value="siswa">Siswa</option>
                        <option value="penjual">Penjual Kantin</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="label-form">Kantin (khusus penjual)</label>
                    <select name="kantin_id" class="input">
                        <option value="">—</option>
                        @foreach ($kantins as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-form">Kelas (khusus siswa)</label>
                    <input name="kelas" class="input" placeholder="cth: X RPL 2">
                </div>
                <div>
                    <label class="label-form">Username</label>
                    <input name="username" class="input" required>
                </div>
                <div>
                    <label class="label-form">Password</label>
                    <input name="password" type="password" class="input" required minlength="6">
                </div>
                <button type="submit" class="btn btn-hijau">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
