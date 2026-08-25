@extends('layout')

@section('judul', 'Tanya Kanti — KantinKu')

@section('konten')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container" style="max-width: 620px;">
    <div class="kartu kartu-chat" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; height: calc(100vh - 150px); min-height: 420px;">
        <div style="display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-bottom: 1px solid rgba(139,92,246,.14);">
            <span style="display: grid; place-items: center; width: 42px; height: 42px; border-radius: 999px; background: linear-gradient(135deg, var(--oranye), var(--pink)); font-size: 1.3rem; box-shadow: 0 6px 16px rgba(240,82,104,.35);">🤖</span>
            <div>
                <div style="font-weight: 800;">Kanti</div>
                <div style="font-size: .76rem; color: var(--hijau); font-weight: 700;">● Online — asisten kantin</div>
            </div>
        </div>

        <div id="obrolan" style="flex: 1; overflow-y: auto; padding: 18px; display: flex; flex-direction: column; gap: 10px; background: rgba(255,255,255,.25);">
            <div class="gelembung bot">Halo{{ auth()->user()->isSiswa() ? ' ' . e(auth()->user()->nama) : '' }}! Aku <strong>Kanti</strong> 🤖<br>Tanya soal kantin dong — menu, harga, saldo, atau cara pesan? 😊</div>
        </div>

        <div class="baris-saran">
            <button type="button" class="panah-saran" id="saranKiri" title="Geser kiri">◀</button>
            <div class="saran-scroll" id="saranScroll">
                <button type="button" class="chip saran">🍜 Menu apa aja?</button>
                <button type="button" class="chip saran">⭐ Rekomendasi makanan</button>
                <button type="button" class="chip saran">💰 Saldo aku</button>
                <button type="button" class="chip saran">🧾 Pesanan saya</button>
                <button type="button" class="chip saran">📖 Cara pesannya?</button>
                <button type="button" class="chip saran">🕒 Jam istirahat</button>
                <button type="button" class="chip saran">🏆 Menu terlaris</button>
            </div>
            <button type="button" class="panah-saran" id="saranKanan" title="Geser kanan">▶</button>
        </div>

        <form id="formChat" style="display: flex; gap: 8px; padding: 12px 14px 14px;">
            <input id="inputChat" class="input" placeholder="Tulis pertanyaanmu…" autocomplete="off" maxlength="300" required>
            <button type="submit" class="btn btn-oranye" id="tombolKirim" style="padding: 10px 16px;">➤</button>
        </form>
    </div>

    <p style="text-align: center; font-size: .74rem; color: var(--abu); margin-top: 8px;">
        Kanti bisa keliru — cek kembali info penting seperti kode pengambilan.
    </p>
</div>

<style>
    .gelembung {
        max-width: 82%;
        padding: 10px 14px;
        border-radius: 18px;
        font-size: .92rem;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
        animation: munculGelembung .22s ease;
    }
    .gelembung.bot {
        align-self: flex-start;
        background: rgba(255, 255, 255, .85);
        border: 1px solid rgba(139, 92, 246, .16);
        border-bottom-left-radius: 6px;
        box-shadow: 0 4px 14px rgba(139, 92, 246, .08);
    }
    .gelembung.user {
        align-self: flex-end;
        background: linear-gradient(135deg, var(--oranye), var(--pink));
        color: #fff;
        border-bottom-right-radius: 6px;
        box-shadow: 0 6px 16px rgba(240, 82, 104, .3);
    }
    .gelembung.bot strong { color: var(--oranye-tua); }
    .gelembung.mengetik { display: flex; gap: 5px; padding: 14px; }
    .gelembung.mengetik span {
        width: 7px; height: 7px; border-radius: 999px;
        background: var(--ungu);
        opacity: .4;
        animation: denyut 1.1s infinite;
    }
    .gelembung.mengetik span:nth-child(2) { animation-delay: .18s; }
    .gelembung.mengetik span:nth-child(3) { animation-delay: .36s; }

    .baris-saran {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px 4px;
        border-top: 1px solid rgba(139, 92, 246, .14);
    }
    .saran-scroll {
        display: flex;
        gap: 6px;
        flex: 1;
        overflow-x: auto;
        scrollbar-width: none;
        scroll-behavior: smooth;
        padding: 4px 2px;
    }
    .saran-scroll::-webkit-scrollbar { display: none; }
    .chip.saran { margin: 0; white-space: nowrap; flex-shrink: 0; }
    .panah-saran {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        border-radius: 999px;
        border: 1px solid rgba(139, 92, 246, .22);
        background: rgba(255, 255, 255, .7);
        color: var(--ungu);
        font-size: .68rem;
        font-family: inherit;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all .15s ease;
    }
    .panah-saran:hover { background: #fff; transform: scale(1.12); }
    .panah-saran:active { transform: scale(.9); }
    @keyframes denyut { 0%, 100% { opacity: .25; transform: translateY(0); } 50% { opacity: 1; transform: translateY(-4px); } }
    @keyframes munculGelembung { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .gelembung { animation: none; } }
    @media (max-width: 768px) {
        .kartu-chat { height: calc(100vh - 252px) !important; }
        body:not(.role-siswa) .kartu-chat { height: calc(100vh - 190px) !important; }
    }
</style>

<script>
    (function () {
        const obrolan = document.getElementById('obrolan');
        const form = document.getElementById('formChat');
        const input = document.getElementById('inputChat');
        const tombol = document.getElementById('tombolKirim');
        const token = document.querySelector('meta[name=csrf-token]').content;

        const gulirBawah = () => { obrolan.scrollTop = obrolan.scrollHeight; };

        const gelembung = (teks, kelas) => {
            const el = document.createElement('div');
            el.className = 'gelembung ' + kelas;
            el.innerHTML = teks;
            obrolan.appendChild(el);
            gulirBawah();
            return el;
        };

        const amankan = (t) => {
            const d = document.createElement('div');
            d.textContent = t;
            return d.innerHTML
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>');
        };

        const kirim = async (teks) => {
            const tanya = (teks ?? input.value).trim();
            if (! tanya || tombol.disabled) return;

            gelembung(amankan(tanya), 'user');
            input.value = '';
            tombol.disabled = true;
            const mengetik = gelembung('<span></span><span></span><span></span>', 'bot mengetik');

            try {
                const r = await fetch('{{ route("chat.kirim") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ pertanyaan: tanya }),
                });
                const d = await r.json();
                mengetik.remove();
                gelembung(amankan(d.jawab ?? 'Maaf, terjadi kesalahan.'), 'bot');
            } catch (e) {
                mengetik.remove();
                gelembung('Koneksi bermasalah 😅 Coba kirim ulang ya!', 'bot');
            } finally {
                tombol.disabled = false;
                input.focus();
                gulirBawah();
            }
        };

        form.addEventListener('submit', (e) => { e.preventDefault(); kirim(); });

        const saranScroll = document.getElementById('saranScroll');
        document.getElementById('saranKiri').addEventListener('click', () => saranScroll.scrollBy({ left: -170, behavior: 'smooth' }));
        document.getElementById('saranKanan').addEventListener('click', () => saranScroll.scrollBy({ left: 170, behavior: 'smooth' }));

        document.querySelectorAll('.saran').forEach((b) => {
            b.addEventListener('click', () => kirim(b.textContent.replace(/^[^\w]+ /, '')));
        });
        input.focus();
    })();
</script>
@endsection
