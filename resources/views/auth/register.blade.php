@extends('layout')

@section('judul', '— KantinKu')

@section('konten')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 16px;">
    <div style="width: 100%; max-width: 420px;">
        <div style="text-align: center; margin-bottom: 22px;">
            <img src="{{ asset('images/logo-sekolah.webp') }}" alt="Logo SMK Airlangga Balikpapan" style="height: 76px; width: auto; border-radius: 14px; box-shadow: 0 4px 14px rgba(139,92,246,.14);">
            <h1 style="font-weight: 800; font-size: 1.35rem; margin-top: 10px;">Daftar Akun Siswa</h1>
        </div>

        <div class="kartu" style="padding: 24px;">
            <form method="POST" action="{{ route('register.proses') }}">
                @csrf
                <label class="label-form" for="nama">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" class="input" value="{{ old('nama') }}" autofocus>
                @error('nama')<div class="error-text">{{ $message }}</div>@enderror

                <label class="label-form" for="kelas">Kelas</label>
                <input id="kelas" name="kelas" type="text" class="input" placeholder="cth: XII IPA 1" value="{{ old('kelas') }}">
                @error('kelas')<div class="error-text">{{ $message }}</div>@enderror

                <label class="label-form" for="username">Username</label>
                <input id="username" name="username" type="text" class="input" value="{{ old('username') }}">
                @error('username')<div class="error-text">{{ $message }}</div>@enderror

                <label class="label-form" for="password">Password (min. 6 karakter)</label>
                <input id="password" name="password" type="password" class="input">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror

                <button type="submit" class="btn btn-oranye btn-block" style="margin-top: 20px; padding: 12px;">Daftar</button>
            </form>

            <p style="text-align: center; margin-top: 16px; font-size: .88rem; color: var(--abu);">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color: var(--oranye-tua); font-weight: 700;">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
