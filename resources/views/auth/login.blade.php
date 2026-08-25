@extends('layout')

@section('judul', 'Masuk — KantinKu')

@section('konten')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 16px;">
    <div style="width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <img src="{{ asset('images/logo-sekolah.webp') }}" alt="Logo SMK Airlangga Balikpapan" style="height: 76px; width: auto; border-radius: 14px; box-shadow: 0 4px 14px rgba(139,92,246,.14);">
            <h1 style="font-weight: 800; font-size: 1.6rem; margin-top: 10px;">KantinKu</h1>
            <p style="color: var(--abu); font-size: .9rem; margin-top: 4px;">SMK Airlangga Balikpapan</p>
        </div>

        <div class="kartu" style="padding: 24px;">
            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <label class="label-form" for="username">Username</label>
                <input id="username" name="username" type="text" class="input" value="{{ old('username') }}" autofocus autocomplete="username">
                @error('username')<div class="error-text">{{ $message }}</div>@enderror

                <label class="label-form" for="password">Password</label>
                <input id="password" name="password" type="password" class="input" autocomplete="current-password">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror

                <label style="display: flex; align-items: center; gap: 8px; margin-top: 14px; font-size: .88rem; color: var(--abu);">
                    <input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-oranye btn-block" style="margin-top: 20px; padding: 12px;">Masuk</button>
            </form>

            <p style="text-align: center; margin-top: 16px; font-size: .88rem; color: var(--abu);">
                Belum punya akun siswa?
                <a href="{{ route('register') }}" style="color: var(--oranye-tua); font-weight: 700;">Daftar</a>
            </p>
        </div>
    </div>
</div>
@endsection
