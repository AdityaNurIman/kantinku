@extends('layout')

@section('judul', 'Ringkasan Kantin — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Ringkasan Kantin 📊</h1>

    <div class="stat-grid">
        <div class="stat-kartu">
            <div class="stat-icon">💰</div>
            <div class="stat-nilai">{{ rupiah($totalPendapatan) }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">🧾</div>
            <div class="stat-nilai">{{ $pesananHariIni }}</div>
            <div class="stat-label">Pesanan Hari Ini</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">⏳</div>
            <div class="stat-nilai">{{ $pesananAktif }}</div>
            <div class="stat-label">Pesanan Aktif</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">👥</div>
            <div class="stat-nilai">{{ $jumlahPengguna }}</div>
            <div class="stat-label">Pengguna Terdaftar</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">🍽️</div>
            <div class="stat-nilai">{{ $jumlahMenu }}</div>
            <div class="stat-label">Menu Tersimpan</div>
        </div>
    </div>

    <h2 style="font-size: 1.15rem; font-weight: 800; margin: 6px 0 12px;">Kondisi per Kantin 🏪</h2>
    <div class="kartu" style="padding: 6px 10px; margin-bottom: 22px;">
        <table class="tabel">
            <thead>
                <tr><th>Kantin</th><th>Pendapatan</th><th>Pesanan Aktif</th><th>Jumlah Menu</th></tr>
            </thead>
            <tbody>
                @foreach ($kantins as $k)
                    <tr>
                        <td style="font-weight: 700;">🏪 {{ $k->nama }}</td>
                        <td>{{ rupiah($k->pendapatan ?? 0) }}</td>
                        <td>{{ $k->pesanan_aktif }}</td>
                        <td>{{ $k->menus_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 12px;">Menu Terlaris 🏆</h2>

    @if ($terlaris->isEmpty())
        <div class="kartu" style="text-align: center; padding: 34px; color: var(--abu);">Belum ada penjualan</div>
    @else
        @foreach ($terlaris as $i => $m)
            <div class="kartu" style="margin-bottom: 8px; display: flex; align-items: center; gap: 14px; padding: 14px;">
                <span style="font-size: 1.3rem; width: 36px;">{{ ['🥇', '🥈', '🥉'][min($i, 2)] ?? ($i + 1) . '.' }}</span>
                <span style="flex: 2; font-weight: 600;">{{ $m['nama'] }}</span>
                <div class="progres-bg" style="flex: 3;">
                    <div class="progres-isi" style="width: {{ round($m['qty'] / $maxQty * 100) }}%;"></div>
                </div>
                <strong style="width: 44px; text-align: right;">{{ $m['qty'] }}×</strong>
            </div>
        @endforeach
    @endif
</div>
@endsection
