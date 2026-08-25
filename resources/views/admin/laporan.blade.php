@extends('layout')

@section('judul', 'Laporan Penjualan — KantinKu')

@section('konten')
<div class="container">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <h1 class="judul-halaman" style="margin-bottom: 0;">Laporan Penjualan 📈</h1>
        <div class="spacer"></div>
        <a href="{{ route('admin.laporan', array_merge(request()->query(), ['export' => 1])) }}" class="btn btn-hijau btn-sm">⬇️ Ekspor CSV</a>
    </div>

    <form method="GET" action="{{ route('admin.laporan') }}" class="kartu" style="display: flex; gap: 12px; align-items: end; flex-wrap: wrap; margin-top: 14px;">
        <div>
            <label class="label-form" style="margin-top: 0;">Dari tanggal</label>
            <input type="date" name="dari" class="input" value="{{ $dari->toDateString() }}">
        </div>
        <div>
            <label class="label-form" style="margin-top: 0;">Sampai tanggal</label>
            <input type="date" name="sampai" class="input" value="{{ $sampai->toDateString() }}">
        </div>
        <button type="submit" class="btn btn-oranye">Terapkan</button>
    </form>

    <div class="stat-grid" style="margin-top: 18px;">
        <div class="stat-kartu">
            <div class="stat-icon">💰</div>
            <div class="stat-nilai">{{ rupiah($total) }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">🧾</div>
            <div class="stat-nilai">{{ $jumlah }}</div>
            <div class="stat-label">Jumlah Pesanan</div>
        </div>
        <div class="stat-kartu">
            <div class="stat-icon">📊</div>
            <div class="stat-nilai">{{ rupiah($rata) }}</div>
            <div class="stat-label">Rata-rata per Pesanan</div>
        </div>
    </div>

    <h2 style="font-size: 1.1rem; font-weight: 800; margin: 6px 0 12px;">Per Kantin 🏪</h2>
    <div class="kartu" style="padding: 6px 10px; margin-bottom: 22px;">
        <table class="tabel">
            <thead>
                <tr><th>Kantin</th><th>Pesanan</th><th>Pendapatan</th></tr>
            </thead>
            <tbody>
                @forelse ($perKantin as $k)
                    <tr>
                        <td style="font-weight: 700;">🏪 {{ $k->nama }}</td>
                        <td>{{ $k->pesanan }}</td>
                        <td><strong>{{ rupiah($k->pendapatan ?? 0) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align: center; color: var(--abu); padding: 20px;">Belum ada kantin</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 12px;">Menu Terlaris 🏆</h2>
    @if ($terlaris->isEmpty())
        <div class="kartu" style="text-align: center; padding: 30px; color: var(--abu); margin-bottom: 22px;">Belum ada penjualan pada periode ini</div>
    @else
        <div style="margin-bottom: 22px;">
            @foreach ($terlaris as $nama => $qty)
                <div class="kartu" style="margin-bottom: 8px; display: flex; align-items: center; gap: 14px; padding: 12px 16px;">
                    <span style="flex: 2; font-weight: 600;">{{ $nama }}</span>
                    <div class="progres-bg" style="flex: 3;">
                        <div class="progres-isi" style="width: {{ round($qty / $maxQty * 100) }}%;"></div>
                    </div>
                    <strong style="width: 44px; text-align: right;">{{ $qty }}×</strong>
                </div>
            @endforeach
        </div>
    @endif

    <h2 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 12px;">Transaksi Terakhir (maks. 50) 🧾</h2>
    <div class="kartu" style="padding: 6px 10px;">
        <table class="tabel">
            <thead>
                <tr><th>Kode</th><th>Waktu</th><th>Kantin</th><th>Siswa</th><th>Metode</th><th style="text-align: right;">Total</th></tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $t)
                    <tr>
                        <td><strong>{{ $t->kode_ambil }}</strong></td>
                        <td style="white-space: nowrap;">{{ $t->created_at->format('d/m H:i') }}</td>
                        <td>{{ $t->kantin?->nama ?? '-' }}</td>
                        <td>{{ $t->siswa_nama }} <small style="color: var(--abu);">{{ $t->siswa_kelas }}</small></td>
                        <td><span class="badge {{ $t->metode_bayar === 'saldo' ? 'badge-hijau' : 'badge-biru' }}">{{ strtoupper($t->metode_bayar) }}</span></td>
                        <td style="text-align: right;"><strong>{{ rupiah($t->total) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align: center; color: var(--abu); padding: 20px;">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
