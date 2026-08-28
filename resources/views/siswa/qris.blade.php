@extends('layout')

@section('judul', 'Pembayaran — KantinKu')

@section('konten')
<div class="container" style="max-width: 460px;">
    <h1 class="judul-halaman" style="text-align: center;">Pembayaran</h1>

    <div class="kartu" style="text-align: center;">
        <div style="color: var(--abu); font-weight: 600;">Total Tagihan — {{ $kantin->nama }}</div>
        <div style="font-size: 2.2rem; font-weight: 900; color: var(--oranye-tua); margin: 4px 0 14px;">{{ rupiah($total) }}</div>

        <form method="POST" action="{{ route('siswa.bayar.proses') }}">
            @csrf

            <div style="text-align: left;">
                <label class="label-form" for="jadwal">🕒 Jadwal pengambilan</label>
                <select name="jadwal_ambil" id="jadwal" class="input">
                    <option value="">Secepatnya</option>
                    @foreach (['10:10' => 'Istirahat 1 • 10:10', '12:00' => 'Istirahat 2 • 12:00'] as $jam => $label)
                        <option value="{{ $jam }}">{{ $label }}</option>
                    @endforeach
                </select>

                <label class="label-form">💳 Metode pembayaran</label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1.5px solid rgba(139,92,246,.2); border-radius: 12px; background: rgba(255,255,255,.6); cursor: pointer;">
                    <input type="radio" name="metode" value="qris" checked>
                    <span style="font-weight: 700;">Scan QRIS</span>
                    <span style="margin-left: auto; font-size: .78rem; color: var(--abu);">e-wallet / m-banking</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1.5px solid rgba(139,92,246,.2); border-radius: 12px; background: rgba(255,255,255,.6); cursor: pointer; margin-top: 8px; {{ $saldo < $total ? 'opacity: .55;' : '' }}">
                    <input type="radio" name="metode" value="saldo" {{ $saldo < $total ? 'disabled' : '' }}>
                    <span style="font-weight: 700;">💰 Saldo KantinKu</span>
                    <span style="margin-left: auto; font-size: .78rem; color: var(--abu);">{{ rupiah($saldo) }}</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1.5px solid rgba(139,92,246,.2); border-radius: 12px; background: rgba(255,255,255,.6); cursor: pointer; margin-top: 8px;">
                    <input type="radio" name="metode" value="cash">
                    <span style="font-weight: 700;">💵 Bayar Cash</span>
                    <span style="margin-left: auto; font-size: .78rem; color: var(--abu);">bayar di kasir</span>
                </label>
                @if ($saldo < $total)
                    <div class="error-text">Saldo kurang {{ rupiah($total - $saldo) }} — minta top-up ke admin</div>
                @endif
            </div>

            <div id="area-qris">
                <div style="margin: 18px auto 6px; padding: 16px; border: 2px solid rgba(139,92,246,.22); border-radius: 22px; display: inline-block; background: #fff; box-shadow: 0 12px 32px rgba(139,92,246,.16);">
                    {!! qr_svg('QRIS-SIMULASI|KANTINKU|' . strtoupper(str_replace(' ', '', $kantin->nama)) . '|TOTAL:' . $total . '|WAKTU:' . now()->toIso8601String()) !!}
                </div>
                <p style="font-size: .8rem; color: var(--abu);">Simulasi QRIS — bukan QR resmi.</p>
            </div>

            <div id="area-cash" style="display: none; margin: 18px 0 6px; padding: 16px; border: 2px dashed rgba(249,115,22,.4); border-radius: 18px; background: rgba(255, 237, 213, .6);">
                <div style="font-size: 2rem;">💵</div>
                <p style="font-weight: 700; margin-top: 4px;">Bayar di kasir kantin</p>
                <p style="font-size: .84rem; color: var(--abu);">Tunjukkan <strong>kode pengambilan</strong> ke penjual, lalu bayar <strong>{{ rupiah($total) }}</strong> saat mengambil pesanan.</p>
            </div>

            <button type="submit" class="btn btn-hijau btn-block" style="padding: 13px; font-size: .95rem; margin-top: 12px;">
                ✅ Bayar Sekarang
            </button>
        </form>
        <a href="{{ route('siswa.keranjang') }}" class="btn btn-abu btn-sm" style="margin-top: 10px;">Batalkan Pembayaran</a>
    </div>
</div>

<script>
    (() => {
        const radios = document.querySelectorAll('input[name="metode"]');
        const areaQris = document.getElementById('area-qris');
        const areaCash = document.getElementById('area-cash');

        const sinkron = () => {
            const nilai = document.querySelector('input[name="metode"]:checked')?.value;
            areaQris.style.display = nilai === 'cash' ? 'none' : '';
            areaCash.style.display = nilai === 'cash' ? '' : 'none';
        };

        radios.forEach((r) => r.addEventListener('change', sinkron));
        sinkron();
    })();
</script>
@endsection
