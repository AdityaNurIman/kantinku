<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'KantinKu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --oranye: #f97316;
            --oranye-tua: #ea580c;
            --hijau: #10b981;
            --merah: #e11d48;
            --kuning: #f59e0b;
            --biru: #3b82f6;
            --ungu: #8b5cf6;
            --pink: #ec4899;
            --abu: #6d6a78;
            --garis: rgba(255, 255, 255, .72);
            --bg: linear-gradient(135deg #000);
            --kartu: rgba(255, 255, 255, .55);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { overflow-x: hidden; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #ede9fe 0%, #fce7f3 42%, #ffedd5 100%) fixed;
            color: #2b2733;
            min-height: 100vh;
        }

        /* ===== Blob latar beranimasi ===== */
        .blob {
            position: fixed;
            z-index: -1;
            border-radius: 50%;
            filter: blur(75px);
            opacity: .5;
            pointer-events: none;
        }
        .blob-a { width: 420px; height: 420px; background: #c4b5fd; top: -120px; left: -100px; animation: mengambang 19s ease-in-out infinite alternate; }
        .blob-b { width: 380px; height: 380px; background: #f9a8d4; bottom: -140px; right: -90px; animation: mengambang 23s ease-in-out infinite alternate-reverse; }
        .blob-c { width: 300px; height: 300px; background: #fed7aa; top: 38%; left: 56%; animation: mengambang 26s ease-in-out infinite alternate; }
        @keyframes mengambang {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(46px, -34px) scale(1.14); }
        }

        /* ===== Kaca ===== */
        .kaca {
            background: rgba(255, 255, 255, .55);
            -webkit-backdrop-filter: blur(18px) saturate(165%);
            backdrop-filter: blur(18px) saturate(165%);
            border: 1px solid rgba(255, 255, 255, .72);
        }

        .grad-text {
            background: linear-gradient(120deg, #f97316, #ec4899 55%, #8b5cf6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* ===== Navbar atas ===== */
        .navbar {
            background: rgba(255, 255, 255, .62);
            -webkit-backdrop-filter: blur(18px) saturate(165%);
            backdrop-filter: blur(18px) saturate(165%);
            border-bottom: 1px solid rgba(255, 255, 255, .72);
            padding: 0 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            height: 62px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 8px 30px rgba(139, 92, 246, .09);
        }
        .nav-scroll {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .nav-scroll::-webkit-scrollbar { display: none; }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .logo img { height: 36px; width: auto; border-radius: 9px; box-shadow: 0 3px 10px rgba(139,92,246,.22); }
        .logo b { font-size: 1.28rem; font-weight: 800; letter-spacing: -.02em; }
        .logo small {
            display: block;
            font-size: .64rem;
            font-weight: 600;
            color: var(--abu);
            line-height: 1.15;
        }
        .nav-link {
            color: var(--abu);
            text-decoration: none;
            font-weight: 700;
            font-size: .9rem;
            padding: 8px 14px;
            border-radius: 999px;
            transition: all .18s ease;
            flex-shrink: 0;
        }
        .nav-link:hover { background: rgba(255, 255, 255, .75); color: var(--ungu); transform: translateY(-1px); }
        .nav-link.aktif {
            background: linear-gradient(135deg, rgba(249, 115, 22, .16), rgba(236, 72, 153, .16));
            color: var(--oranye-tua);
            box-shadow: inset 0 0 0 1.5px rgba(249, 115, 22, .35);
        }
        .nav-badge {
            background: linear-gradient(135deg, var(--oranye), var(--pink));
            color: #fff;
            border-radius: 999px;
            font-size: .7rem;
            padding: 1px 7px;
            margin-left: 4px;
            font-weight: 800;
            box-shadow: 0 3px 9px rgba(236, 72, 153, .4);
        }
        .spacer { flex: 1; }
        .user-info { font-size: .84rem; color: var(--abu); font-weight: 700; white-space: nowrap; flex-shrink: 0; }
        .btn-keluar { flex-shrink: 0; }
        form.inline { display: inline; }

        /* ===== Tombol ===== */
        .btn {
            display: inline-block;
            border: none;
            cursor: pointer;
            font-weight: 800;
            font-family: inherit;
            font-size: .9rem;
            border-radius: 13px;
            padding: 10px 17px;
            text-decoration: none;
            text-align: center;
            transition: transform .16s ease, box-shadow .16s ease, filter .16s ease;
        }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.04); }
        .btn:active { transform: scale(.96); }
        .btn-oranye {
            background: linear-gradient(135deg, var(--oranye), var(--pink));
            color: #fff;
            box-shadow: 0 8px 20px rgba(240, 82, 104, .38);
        }
        .btn-hijau {
            background: linear-gradient(135deg, #34d399, #059669);
            color: #fff;
            box-shadow: 0 8px 20px rgba(16, 185, 129, .35);
        }
        .btn-biru {
            background: linear-gradient(135deg, #60a5fa, #6366f1);
            color: #fff;
            box-shadow: 0 8px 20px rgba(99, 102, 241, .35);
        }
        .btn-abu {
            background: rgba(255, 255, 255, .72);
            color: #443f52;
            border: 1px solid rgba(139, 92, 246, .16);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
        }
        .btn-merah { background: rgba(255, 228, 230, .92); color: var(--merah); }
        .btn-sm { padding: 7px 13px; font-size: .8rem; border-radius: 10px; }
        .btn-block { display: block; width: 100%; }

        .container { max-width: 1000px; margin: 0 auto; padding: 24px 16px 64px; }

        /* ===== Flash message ===== */
        .flash {
            max-width: 1000px;
            margin: 14px auto -8px;
            padding: 12px 17px;
            border-radius: 14px;
            font-size: .9rem;
            font-weight: 700;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .flash-tutup {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 800;
            font-family: inherit;
            color: inherit;
            opacity: .55;
            padding: 0 2px;
            line-height: 1;
            transition: opacity .15s, transform .15s;
            flex-shrink: 0;
        }
        .flash-tutup:hover { opacity: 1; transform: scale(1.2); }
        .flash-sukses { background: rgba(209, 250, 229, .8); color: #065f46; border-color: rgba(16, 185, 129, .3); }
        .flash-error { background: rgba(255, 228, 230, .85); color: #9f1239; border-color: rgba(225, 29, 72, .28); }

        /* ===== Kartu kaca ===== */
        .kartu {
            background: var(--kartu);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            backdrop-filter: blur(18px) saturate(160%);
            border: 1px solid var(--garis);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 34px rgba(139, 92, 246, .09);
        }
        .judul-halaman { font-size: 1.45rem; font-weight: 800; margin-bottom: 14px; letter-spacing: -.02em; }

        /* ===== Chip filter ===== */
        .chip {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .8);
            background: rgba(255, 255, 255, .5);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            color: var(--abu);
            font-weight: 700;
            font-size: .85rem;
            text-decoration: none;
            margin-right: 8px;
            margin-bottom: 6px;
            transition: all .18s ease;
        }
        .chip:hover { border-color: rgba(139, 92, 246, .5); color: var(--ungu); transform: translateY(-1px); }
        .chip.aktif {
            background: linear-gradient(135deg, var(--oranye), var(--pink));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 16px rgba(240, 82, 104, .35);
        }

        /* ===== Badge status ===== */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 800;
        }
        .badge-kuning { background: rgba(254, 243, 199, .92); color: #92400e; }
        .badge-biru { background: rgba(219, 234, 254, .92); color: #1e40af; }
        .badge-hijau { background: rgba(209, 250, 229, .92); color: #166534; }
        .badge-merah { background: rgba(255, 228, 230, .92); color: #9f1239; }

        /* ===== Form ===== */
        .label-form { display: block; font-weight: 700; font-size: .85rem; margin: 14px 0 6px; color: #4c4758; }
        .input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid rgba(139, 92, 246, .18);
            border-radius: 12px;
            font-size: .95rem;
            font-family: inherit;
            outline: none;
            background: rgba(255, 255, 255, .66);
            transition: border-color .16s, box-shadow .16s;
            color: inherit;
        }
        .input:focus {
            border-color: var(--oranye);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, .16);
        }
        ::placeholder { color: #a8a4b3; }
        .error-text { color: var(--merah); font-size: .82rem; margin-top: 5px; font-weight: 700; }

        /* ===== Grid menu ===== */
        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 14px;
        }
        .kartu-menu {
            background: var(--kartu);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            backdrop-filter: blur(16px) saturate(160%);
            border: 1px solid var(--garis);
            border-radius: 20px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 6px;
            box-shadow: 0 8px 26px rgba(139, 92, 246, .09);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .kartu-menu:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 38px rgba(139, 92, 246, .18);
        }
        .emoji-besar {
            font-size: 2.5rem;
            line-height: 1;
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(249, 115, 22, .16), rgba(236, 72, 153, .16));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .65);
        }
        .nama-menu { font-weight: 800; font-size: .95rem; }
        .harga-menu {
            color: var(--oranye-tua);
            font-weight: 800;
            background: rgba(255, 237, 213, .85);
            padding: 2px 11px;
            border-radius: 999px;
        }
        .kategori-menu {
            font-size: .72rem;
            color: var(--abu);
            text-transform: uppercase;
            letter-spacing: .07em;
            font-weight: 700;
        }

        /* ===== Keranjang ===== */
        .baris-keranjang {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1.5px dashed rgba(139, 92, 246, .18);
        }
        .baris-keranjang:last-of-type { border-bottom: none; }
        .info-keranjang { flex: 1; min-width: 0; }
        .aksi-keranjang { display: flex; align-items: center; gap: 8px; }
        .subtotal-keranjang { min-width: 90px; text-align: right; }
        @media (max-width: 560px) {
            .baris-keranjang { flex-wrap: wrap; gap: 8px; }
            .info-keranjang { flex: 1 1 calc(100% - 56px); }
            .aksi-keranjang {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 6px 10px;
                padding-top: 4px;
                border-top: 1px dashed rgba(139, 92, 246, .18);
            }
            .subtotal-keranjang { margin-left: auto; min-width: 0; }
        }
        .qty-btn {
            width: 32px; height: 32px;
            border-radius: 11px;
            border: 1.5px solid rgba(139, 92, 246, .22);
            background: rgba(255, 255, 255, .7);
            font-weight: 800;
            cursor: pointer;
            font-size: 1rem;
            font-family: inherit;
            color: #443f52;
            transition: all .15s ease;
        }
        .qty-btn:hover {
            border-color: var(--oranye);
            color: var(--oranye-tua);
            transform: scale(1.1);
        }
        .qty-btn:active { transform: scale(.92); }

        /* ===== Tabel ===== */
        .tabel { width: 100%; border-collapse: collapse; }
        .tabel th {
            text-align: left;
            font-size: .74rem;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--abu);
            padding: 9px 10px;
            border-bottom: 1.5px solid rgba(139, 92, 246, .2);
        }
        .tabel td {
            padding: 12px 10px;
            border-bottom: 1px solid rgba(139, 92, 246, .1);
            font-size: .92rem;
            vertical-align: middle;
        }
        .tabel tr:last-child td { border-bottom: none; }

        /* ===== Statistik admin ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }
        .stat-kartu {
            background: var(--kartu);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            backdrop-filter: blur(16px) saturate(160%);
            border: 1px solid var(--garis);
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 8px 26px rgba(139, 92, 246, .09);
            transition: transform .2s ease;
        }
        .stat-kartu:hover { transform: translateY(-3px); }
        .stat-nilai { font-size: 1.5rem; font-weight: 800; margin-top: 8px; letter-spacing: -.02em; }
        .stat-label { color: var(--abu); font-size: .83rem; font-weight: 700; }
        .stat-icon {
            font-size: 1.35rem;
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(139, 92, 246, .16), rgba(236, 72, 153, .16));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .6);
        }
        .progres-bg { background: rgba(139, 92, 246, .14); border-radius: 999px; height: 9px; overflow: hidden; }
        .progres-isi {
            background: linear-gradient(90deg, var(--oranye), var(--pink));
            height: 100%;
            border-radius: 999px;
        }
        .kode-besar {
            font-size: 2.6rem;
            letter-spacing: .32em;
            font-weight: 800;
            text-indent: .32em;
            background: linear-gradient(120deg, #f97316, #ec4899);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* ===== Fitur: foto, stok, rating, saldo ===== */
        .bingkai-foto {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(249, 115, 22, .12), rgba(236, 72, 153, .12));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .6);
            display: grid;
            place-items: center;
        }
        .foto-menu {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .foto-kosong {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--abu);
            font-size: .76rem;
            font-weight: 700;
            padding: 6px;
        }
        .foto-kecil {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .foto-kecil-kosong {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(249, 115, 22, .14), rgba(236, 72, 153, .14));
            font-size: 1.1rem;
        }
        .stok-menu {
            font-size: .72rem;
            font-weight: 800;
            color: var(--biru);
            background: rgba(219, 234, 254, .9);
            padding: 2px 10px;
            border-radius: 999px;
        }
        .stok-menu.habis { color: var(--merah); background: rgba(255, 228, 230, .9); }
        .rating-menu { font-size: .8rem; font-weight: 800; color: var(--kuning); }
        .bintang-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.15rem;
            color: #d4d0dd;
            padding: 2px 1px;
            transition: transform .12s, color .12s;
        }
        .bintang-btn:hover { color: var(--kuning); transform: scale(1.25); }
        .saldo-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(209, 250, 229, .85);
            color: #065f46;
            border: 1px solid rgba(16, 185, 129, .3);
            font-weight: 800;
            font-size: .8rem;
            padding: 5px 12px;
            border-radius: 999px;
        }

        /* ===== Bottom nav (khusus siswa di HP) ===== */
        .bottom-nav {
            position: fixed;
            left: 50%;
            transform: translateX(-50%);
            bottom: calc(12px + env(safe-area-inset-bottom));
            z-index: 60;
            display: none;
            gap: 2px;
            padding: 7px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .78);
            -webkit-backdrop-filter: blur(20px) saturate(175%);
            backdrop-filter: blur(20px) saturate(175%);
            border: 1px solid rgba(255, 255, 255, .8);
            box-shadow: 0 14px 40px rgba(139, 92, 246, .25);
        }
        .bn-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            font-size: .66rem;
            font-weight: 700;
            color: var(--abu);
            text-decoration: none;
            padding: 6px 18px;
            border-radius: 999px;
            position: relative;
            transition: all .18s ease;
        }
        .bn-item .bn-icon { font-size: 1.3rem; line-height: 1; }
        .bn-item.aktif {
            background: linear-gradient(135deg, rgba(249, 115, 22, .17), rgba(236, 72, 153, .17));
            color: var(--oranye-tua);
            box-shadow: inset 0 0 0 1.5px rgba(249, 115, 22, .32);
        }
        .bn-badge {
            position: absolute;
            top: 0;
            right: 8px;
            background: linear-gradient(135deg, var(--oranye), var(--pink));
            color: #fff;
            border-radius: 999px;
            font-size: .6rem;
            font-weight: 800;
            min-width: 17px;
            height: 17px;
            display: grid;
            place-items: center;
            padding: 0 4px;
            box-shadow: 0 3px 8px rgba(236, 72, 153, .45);
        }

        /* ===== Tombol melayang Kanti AI ===== */
        .fab-ai {
            position: fixed;
            right: 18px;
            bottom: calc(18px + env(safe-area-inset-bottom));
            z-index: 55;
            width: 58px;
            height: 58px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            font-size: 1.6rem;
            text-decoration: none;
            background: linear-gradient(135deg, var(--oranye), var(--pink));
            box-shadow: 0 12px 28px rgba(240, 82, 104, .45);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .fab-ai:hover {
            transform: translateY(-3px) scale(1.06);
            box-shadow: 0 16px 34px rgba(240, 82, 104, .55);
        }
        .fab-ai:active { transform: scale(.94); }

        @media (max-width: 768px) {
            .nav-scroll {
                gap: 8px;
                -webkit-mask-image: linear-gradient(90deg, #000 93%, transparent 100%);
                mask-image: linear-gradient(90deg, #000 93%, transparent 100%);
            }
            .logo small { display: none; }
            .saldo-chip { display: none; }
            body.role-siswa .fab-ai { bottom: calc(88px + env(safe-area-inset-bottom)); }
            body.role-siswa:has(.cart-bar) .fab-ai { bottom: calc(166px + env(safe-area-inset-bottom)); }
            .nav-link { padding: 7px 11px; font-size: .85rem; }
            .grid-menu { grid-template-columns: repeat(2, 1fr); }
            body.role-siswa .nav-siswa { display: none; }
            body.role-siswa .bottom-nav { display: flex; }
            body.role-siswa .container { padding-bottom: 118px; }
            body.role-siswa .cart-bar { bottom: calc(88px + env(safe-area-inset-bottom)) !important; }
            .user-info { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .blob { animation: none; }
            * { transition: none !important; }
        }
    </style>
</head>
<body class="{{ auth()->check() && auth()->user()->isSiswa() ? 'role-siswa' : '' }}">
    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>
    <div class="blob blob-c"></div>

    @auth
        @php $cartQty = array_sum(session('cart', [])); @endphp
        <nav class="navbar">
            <div class="nav-scroll">
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('images/logo-sekolah.webp') }}" alt="Logo SMK Airlangga Balikpapan">
                    <span>
                        <b class="grad-text">KantinKu</b>
                        <small>SMK Airlangga Balikpapan</small>
                    </span>
                </a>
            @if (auth()->user()->isSiswa())
                <a href="{{ route('siswa.menu') }}" class="nav-link nav-siswa {{ request()->routeIs('siswa.menu') ? 'aktif' : '' }}">Menu</a>
                <a href="{{ route('siswa.keranjang') }}" class="nav-link nav-siswa {{ request()->routeIs('siswa.keranjang*') || request()->routeIs('siswa.bayar') ? 'aktif' : '' }}">Keranjang @if ($cartQty > 0)<span class="nav-badge">{{ $cartQty }}</span>@endif</a>
                <a href="{{ route('siswa.pesanan') }}" class="nav-link nav-siswa {{ request()->routeIs('siswa.pesanan*') ? 'aktif' : '' }}">Pesanan</a>
            @elseif (auth()->user()->isPenjual())
                <a href="{{ route('penjual.pesanan') }}" class="nav-link {{ request()->routeIs('penjual.pesanan') ? 'aktif' : '' }}">Pesanan</a>
                <a href="{{ route('penjual.menu') }}" class="nav-link {{ request()->routeIs('penjual.menu') ? 'aktif' : '' }}">Kelola Menu</a>
            @elseif (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">Ringkasan</a>
                <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan*') ? 'aktif' : '' }}">Laporan</a>
                <a href="{{ route('admin.pengguna') }}" class="nav-link {{ request()->routeIs('admin.pengguna*') ? 'aktif' : '' }}">Pengguna</a>
                <a href="{{ route('admin.kantin') }}" class="nav-link {{ request()->routeIs('admin.kantin*') ? 'aktif' : '' }}">Kantin</a>
                @endif
                <div class="spacer"></div>
            </div>
            @if (auth()->user()->isSiswa())
                <span class="saldo-chip">💰 {{ rupiah(auth()->user()->saldo) }}</span>
            @endif
            <a href="{{ route('profil') }}" class="nav-link {{ request()->routeIs('profil') ? 'aktif' : '' }}">Profil</a>
            <span class="user-info">{{ auth()->user()->nama }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline btn-keluar">
                @csrf
                <button type="submit" class="btn btn-abu btn-sm">Keluar</button>
            </form>
        </nav>

        @if (auth()->user()->isSiswa())
            <nav class="bottom-nav">
                <a href="{{ route('siswa.menu') }}" class="bn-item {{ request()->routeIs('siswa.menu') ? 'aktif' : '' }}">
                    <span class="bn-icon">🍜</span><span>Menu</span>
                </a>
                <a href="{{ route('siswa.keranjang') }}" class="bn-item {{ request()->routeIs('siswa.keranjang*') || request()->routeIs('siswa.bayar') ? 'aktif' : '' }}">
                    <span class="bn-icon">🛒</span><span>Keranjang</span>
                    @if ($cartQty > 0)<span class="bn-badge">{{ $cartQty }}</span>@endif
                </a>
                <a href="{{ route('siswa.pesanan') }}" class="bn-item {{ request()->routeIs('siswa.pesanan*') ? 'aktif' : '' }}">
                    <span class="bn-icon">🧾</span><span>Pesanan</span>
                </a>
            </nav>
        @endif

        @if (! request()->routeIs('chat'))
            <a href="{{ route('chat') }}" class="fab-ai" title="Tanya Kanti AI" aria-label="Tanya Kanti AI">🤖</a>
        @endif
    @endauth

    @if (session('sukses'))
        <div class="flash flash-sukses">
            <span>{{ session('sukses') }}</span>
            <button type="button" class="flash-tutup" onclick="this.parentElement.remove()" title="Tutup">✕</button>
        </div>
    @endif
    @if (session('error'))
        <div class="flash flash-error">
            <span>{{ session('error') }}</span>
            <button type="button" class="flash-tutup" onclick="this.parentElement.remove()" title="Tutup">✕</button>
        </div>
    @endif

    @yield('konten')

    <script>
        // AJAX untuk keranjang (tambah/kurangi/hapus) — tanpa reload halaman.
        document.addEventListener('submit', async function (e) {
            const form = e.target;
            const action = form.getAttribute('action') || '';
            if (action.indexOf('/keranjang/') === -1) return;

            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const original = btn ? btn.innerHTML : '';
            if (btn) { btn.disabled = true; btn.innerHTML = '<span style="opacity:.6">…</span>'; }

            try {
                const r = await fetch(action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new URLSearchParams(new FormData(form)),
                });
                const d = await r.json().catch(() => ({}));
                if (!d.ok) {
                    alert(d.msg || 'Gagal memproses keranjang.');
                    if (btn) { btn.disabled = false; btn.innerHTML = original; }
                    return;
                }
                applyCart(d, form, btn, original);
            } catch (err) {
                location.reload();
            }
        });

        function applyCart(d, form, btn, original) {
            document.querySelectorAll('a.nav-link, a.bn-item').forEach(function (a) {
                if (a.textContent.indexOf('Keranjang') !== -1) {
                    let badge = a.querySelector('.nav-badge, .bn-badge');
                    if (d.cartCount > 0) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.className = a.classList.contains('bn-item') ? 'bn-badge' : 'nav-badge';
                            a.appendChild(badge);
                        }
                        badge.textContent = d.cartCount;
                    } else if (badge) {
                        badge.remove();
                    }
                }
            });

            const q = document.getElementById('cart-bar-qty');
            const t = document.getElementById('cart-bar-total');
            const bar = document.getElementById('cart-bar');
            if (q) q.textContent = d.cartCount + ' item';
            if (t) t.textContent = d.total;
            if (bar) bar.style.display = d.cartCount > 0 ? 'flex' : 'none';

            const tot = document.getElementById('cart-total');
            if (tot) tot.textContent = d.total;

            const row = form.closest('.baris-keranjang');
            if (row) {
                if (d.qty < 1) {
                    row.remove();
                    if (d.empty) location.reload();
                    return;
                }
                const qtyEl = row.querySelector('.qty-keranjang');
                const subEl = row.querySelector('.subtotal-keranjang');
                if (qtyEl) qtyEl.textContent = d.qty;
                if (subEl) subEl.textContent = d.subtotal;
                if (btn) { btn.disabled = false; btn.innerHTML = original; }
                return;
            }

            if (btn) {
                if (d.qty > 0) {
                    btn.className = 'btn btn-abu btn-sm btn-block';
                    btn.innerHTML = 'Di keranjang: ' + d.qty + '× — tambah lagi';
                } else {
                    btn.disabled = false;
                    btn.innerHTML = original;
                }
            }
        }
    </script>
</body>
</html>
