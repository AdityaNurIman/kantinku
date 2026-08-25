@extends('layout')

@section('judul', 'Profil — KantinKu')

@section('konten')
<div class="container" style="max-width: 460px;">
    <h1 class="judul-halaman">Profil Saya 👤</h1>

    <div class="kartu">
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 8px;">
            <span style="display: inline-flex; width: 54px; height: 54px; border-radius: 999px; background: linear-gradient(135deg, rgba(249,115,22,.2), rgba(236,72,153,.2)); align-items: center; justify-content: center; font-weight: 800; font-size: 1.4rem; color: var(--oranye-tua);">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>
            <div>
                <div style="font-weight: 800;">{{ $user->nama }}</div>
                <div style="font-size: .84rem; color: var(--abu);"><code>{{ '@'.$user->username }}</code> • {{ ucfirst($user->role) }}</div>
                @if ($user->isSiswa())
                    <div style="margin-top: 4px;"><span class="saldo-chip">💰 Saldo {{ rupiah($user->saldo) }}</span></div>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="flash flash-error" style="margin: 10px 0 0; max-width: none;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <label class="label-form" for="nama">Nama lengkap</label>
            <input id="nama" name="nama" class="input" value="{{ old('nama', $user->nama) }}" required>

            @if ($user->isSiswa())
                <label class="label-form" for="kelas">Kelas</label>
                <input id="kelas" name="kelas" class="input" value="{{ old('kelas', $user->kelas) }}" placeholder="cth: XII IPA 1">
            @endif

            <hr style="border: none; border-top: 1.5px dashed rgba(139,92,246,.2); margin: 20px 0 4px;">
            <h3 style="font-weight: 800; font-size: .95rem;">🔒 Ganti password (opsional)</h3>

            <label class="label-form" for="password_saat_ini">Password saat ini</label>
            <input id="password_saat_ini" name="password_saat_ini" type="password" class="input" autocomplete="current-password">

            <label class="label-form" for="password">Password baru (min. 6 karakter)</label>
            <input id="password" name="password" type="password" class="input" autocomplete="new-password">

            <label class="label-form" for="password_confirmation">Ulangi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password">

            <button type="submit" class="btn btn-oranye btn-block" style="margin-top: 20px;">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
