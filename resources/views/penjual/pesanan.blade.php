@extends('layout')

@section('judul', 'Pesanan Masuk — KantinKu')

@section('konten')
<div class="container">
    <h1 class="judul-halaman">Pesanan Masuk 📥 <span style="font-size: .85rem; font-weight: 600; color: var(--abu);">({{ auth()->user()->kantin?->nama ?? 'belum ditugaskan' }})</span></h1>

    <p style="color: var(--abu); font-size: .9rem; margin-bottom: 12px;">
        🔔 <strong id="badge-aktif">{{ $aktif }}</strong> pesanan menunggu diproses/diambil
        <span style="opacity: .7;">(halaman diperbarui otomatis)</span>
    </p>

    <div style="margin-bottom: 16px;">
        <a href="{{ route('penjual.pesanan') }}" class="chip {{ ! $filter ? 'aktif' : '' }}">Semua</a>
        @foreach (['menunggu' => 'Menunggu Kasir', 'diproses' => 'Diproses', 'siap' => 'Siap Diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $s => $label)
            <a href="{{ route('penjual.pesanan', ['status' => $s]) }}" class="chip {{ $filter === $s ? 'aktif' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <div class="kartu" style="text-align: center; padding: 40px; color: var(--abu);">Tidak ada pesanan di sini</div>
    @endif

    @foreach ($orders as $order)
        <div class="kartu" style="margin-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="background: linear-gradient(135deg, rgba(249,115,22,.16), rgba(236,72,153,.16)); color: var(--oranye-tua); box-shadow: inset 0 0 0 1.5px rgba(249,115,22,.3); border-radius: 999px; padding: 4px 14px; font-weight: 800; letter-spacing: .12em;">KODE {{ $order->kode_ambil }}</span>
                <span class="badge {{ status_badge($order->status) }}">{{ \App\Models\Order::statusLabel($order->status) }}</span>
                <span class="badge {{ $order->metode_bayar === 'saldo' ? 'badge-hijau' : ($order->metode_bayar === 'cash' ? 'badge-kuning' : 'badge-biru') }}">{{ metodeLabel($order->metode_bayar) }}</span>
                @if ($order->jadwal_ambil)
                    <span class="badge badge-kuning">🕒 {{ $order->jadwal_ambil }}</span>
                @endif
                <div class="spacer"></div>
                <span style="color: var(--abu); font-size: .84rem;">{{ $order->created_at->translatedFormat('d M Y • H:i') }}</span>
            </div>

            <div style="font-weight: 700; margin-top: 10px;">{{ $order->siswa_nama }} • {{ $order->siswa_kelas }}</div>

            <div style="margin-top: 6px;">
                @foreach ($order->items as $item)
                    <div style="display: flex; gap: 10px; padding: 3px 0; font-size: .92rem;">
                        <strong>{{ $item->qty }}×</strong>
                        <span style="flex: 1;">{{ $item->nama }}</span>
                        <span style="color: var(--abu);">{{ rupiah($item->subtotal) }}</span>
                    </div>
                @endforeach
            </div>

            <hr style="border: none; border-top: 1px solid var(--garis); margin: 12px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                <strong style="color: var(--oranye-tua);">{{ rupiah($order->total) }}</strong>
                <div style="display: flex; gap: 8px;">
                    @if ($order->status === 'menunggu')
                        <form method="POST" action="{{ route('penjual.pesanan.status', $order) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->kode_ambil }}?')" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="dibatalkan">
                            <button class="btn btn-merah btn-sm">Batalkan</button>
                        </form>
                        <form method="POST" action="{{ route('penjual.pesanan.status', $order) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="diproses">
                            <button class="btn btn-hijau btn-sm">💵 Konfirmasi Bayar</button>
                        </form>
                    @elseif ($order->status === 'diproses')
                        <form method="POST" action="{{ route('penjual.pesanan.status', $order) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->kode_ambil }}?')" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="dibatalkan">
                            <button class="btn btn-merah btn-sm">Batalkan</button>
                        </form>
                        <form method="POST" action="{{ route('penjual.pesanan.status', $order) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="siap">
                            <button class="btn btn-biru btn-sm">Siap ✅</button>
                        </form>
                    @elseif ($order->status === 'siap')
                        <form method="POST" action="{{ route('penjual.pesanan.status', $order) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="selesai">
                            <button class="btn btn-hijau btn-sm">Sudah Diambil</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
    (function () {
        let terbaru = @js((int) $orders->max('id'));
        const urlCek = @js(route('penjual.pesanan.cek'));

        setInterval(async () => {
            try {
                const r = await fetch(urlCek, { headers: { 'Accept': 'application/json' } });
                if (! r.ok) return;
                const d = await r.json();

                const badge = document.getElementById('badge-aktif');
                if (badge) badge.textContent = d.aktif;

                if (d.terbaru > terbaru) location.reload();
            } catch (e) {}
        }, 10000);
    })();
</script>
@endsection
