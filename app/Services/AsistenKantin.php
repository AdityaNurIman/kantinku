<?php

namespace App\Services;

use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AsistenKantin
{
    public function jawab(string $pertanyaan, $user): string
    {
        $tanya = strtolower(trim($pertanyaan));

        return $this->cobaLokal($tanya, $user)
            ?? $this->tanyaGemini($pertanyaan);
    }

    private function cobaLokal(string $tanya, $user): ?string
    {
        if (preg_match('/^(hai|halo|hallo|hei|hi|pagi|siang|sore|malam|assalamualaikum|test)\b/', $tanya)) {
            return $this->sapaan();
        }

        $kantin = Str::contains($tanya, [
            'kantin', 'kanti', 'menu', 'makan', 'minum', 'makanan', 'minuman', 'snack',
            'pesanan', 'pesan', 'order', 'bayar', 'qris', 'saldo', 'kode', 'ambil',
            'istirahat', 'lapar', 'kenyang', 'top up', 'topup',
        ]);

        if (Str::contains($tanya, ['saldo', 'dompet', 'isi uang'])) {
            return $this->jawabanSaldo($user);
        }

        if (Str::contains($tanya, ['pesanan', 'kode ambil', 'kodeku']) || (Str::contains($tanya, 'status') && $kantin)) {
            return $this->jawabanPesanan($user);
        }

        if (Str::contains($tanya, ['istirahat', 'jam berapa', 'jam buka', 'jam ambil']) || (Str::contains($tanya, 'jam') && $kantin)) {
            return $this->jawabanJam();
        }

        if (Str::contains($tanya, ['bantuan', 'help', 'top up', 'topup', 'isi saldo'])
            || Str::contains($tanya, ['cara pesan', 'cara bayar', 'cara order', 'cara top up'])
            || ((Str::contains($tanya, ['cara', 'bagaimana', 'gimana'])) && $kantin)) {
            return $this->caraPakai();
        }

        if (Str::contains($tanya, ['lapar', 'mau makan apa', 'bingung mau makan', 'saran makan', 'makanan enak'])
            || (Str::contains($tanya, ['rekomendasi', 'saran']) && $kantin)) {
            return $this->rekomendasi();
        }

        if (Str::contains($tanya, ['terlaris', 'best seller']) || (Str::contains($tanya, ['populer', 'favorit']) && $kantin)) {
            return $this->terlaris();
        }

        if (Str::contains($tanya, ['daftar menu', 'menu apa', 'menu kantin', 'makanan', 'minuman'])
            || ((Str::contains($tanya, ['menu', 'harga'])) && $kantin)) {
            return $this->cariMenu($tanya) ?? $this->daftarMenu();
        }

        if ($hasil = $this->cariMenu($tanya)) {
            return $hasil;
        }

        return null;
    }

    private function sapaan(): string
    {
        return "Halo! Aku Kanti 🤖 asisten kantin SMK Airlangga.\n\nAku bisa bantu:\n🍜 Lihat menu & harga — tanya \"menu apa aja\"\n⭐ Rekomendasi — tanya \"rekomendasi dong\"\n💰 Cek saldo — tanya \"saldo aku\"\n🧾 Status pesanan — tanya \"pesanan saya\"\n🕒 Jam istirahat & cara pesan\n\nAda yang mau ditanya?";
    }

    private function jawabanJam(): string
    {
        return "🕒 Jadwal istirahat sekolah:\n• Istirahat 1 — pukul 10:10\n• Istirahat 2 — pukul 12:00\n\nSaat checkout kamu bisa pilih mau diambil jam berapa, atau pilih \"Secepatnya\".";
    }

    private function jawabanSaldo($user): string
    {
        if (! $user->isSiswa()) {
            return 'Fitur saldo hanya untuk siswa. 😊';
        }

        return '💰 Saldo kamu saat ini: **'.rupiah($user->saldo)."**.\n\nKalau mau isi ulang, minta tolong admin kantin untuk top-up, lalu saldo bisa dipakai bayar saat checkout.";
    }

    private function jawabanPesanan($user): string
    {
        $orders = $user->orders()->latest()->take(3)->get();

        if ($orders->isEmpty()) {
            return 'Kamu belum punya pesanan. Yuk lihat menu dulu — tanya aku "menu apa aja"! 😄';
        }

        $baris = $orders->map(fn (Order $o) => "• Kode **{$o->kode_ambil}** — ".Order::statusLabel($o->status).' — '.rupiah($o->total).($o->jadwal_ambil ? " (ambil {$o->jadwal_ambil})" : ''))->implode("\n");

        return "🧾 Pesanan terakhirmu:\n{$baris}\n\nTunjukkan kode pengambilan ke penjual kantin ya!";
    }

    private function caraPakai(): string
    {
        return "📖 Cara pesan di KantinKu:\n1. Buka halaman **Menu**, pilih kantin & menu favoritmu\n2. Tekan **+ Tambah**, lalu buka **Keranjang**\n3. Tekan **Bayar** — pilih jadwal ambil & metode bayar (QRIS simulasi atau saldo)\n4. Tunjukkan **kode pengambilan** ke penjual saat makanan jadi\n\n💡 Saldo bisa diisi lewat admin kantin.";
    }

    private function daftarMenu(): string
    {
        $kantins = Kantin::with(['menus' => fn ($q) => $q->where('tersedia', true)->orderBy('nama')->limit(5)])
            ->orderBy('id')->get();

        $bagian = $kantins->map(function (Kantin $k) {
            $menu = $k->menus->map(fn (Menu $m) => "• {$m->emoji} {$m->nama} — ".rupiah($m->harga))->implode("\n");

            return "🏪 **{$k->nama}**\n{$menu}";
        })->implode("\n\n");

        return "🍽️ Menu yang tersedia:\n\n{$bagian}\n\nTanya nama menu spesifik untuk info lengkap, misal: \"harga nasi goreng\"";
    }

    private function rekomendasi(): string
    {
        $menus = Menu::where('tersedia', true)
            ->withAvg('ratings', 'bintang')
            ->orderByDesc('ratings_avg_bintang')
            ->limit(3)
            ->get();

        if ($menus->isEmpty()) {
            return 'Belum ada menu yang bisa direkomendasikan. Coba lagi nanti ya! 😊';
        }

        $baris = $menus->map(fn (Menu $m) => "• {$m->emoji} **{$m->nama}** — ".rupiah($m->harga).($m->ratings_avg_bintang ? ' (★ '.number_format($m->ratings_avg_bintang, 1).')' : ''))->implode("\n");

        return "⭐ Ini rekomendasi terbaikku:\n{$baris}\n\nDijamin bikin nagih! 😋";
    }

    private function terlaris(): string
    {
        $terlaris = Order::whereNot('status', 'dibatalkan')
            ->with('items')
            ->get()
            ->flatMap(fn (Order $o) => $o->items)
            ->groupBy('nama')
            ->map(fn ($g) => $g->sum('qty'))
            ->sortDesc()
            ->take(3);

        if ($terlaris->isEmpty()) {
            return 'Belum ada penjualan, jadi belum ada juara. Kamu bisa jadi pembeli pertamanya! 🏆';
        }

        $baris = $terlaris->map(fn ($qty, $nama) => "• {$nama} — {$qty}x terjual")->implode("\n");

        return "🏆 Menu terlaris sejauh ini:\n{$baris}";
    }

    private function cariMenu(string $tanya): ?string
    {
        $stopwords = ['harga', 'berapa', 'menu', 'ada', 'apakah', 'kantin', 'yang', 'apa', 'itu', 'di', 'dan', 'mau', 'beli', 'tersedia', 'masih', 'gak', 'nggak'];
        $kata = collect(preg_split('/[^a-z0-9]+/', $tanya, -1, PREG_SPLIT_NO_EMPTY))
            ->reject(fn ($w) => in_array($w, $stopwords, true) || Str::length($w) < 3);

        if ($kata->isEmpty()) {
            return null;
        }

        $menus = Menu::where('tersedia', true)
            ->where(fn ($q) => $kata->each(fn ($w) => $q->orWhere('nama', 'like', "%{$w}%")))
            ->withAvg('ratings', 'bintang')
            ->limit(20)
            ->get();

        if ($menus->isEmpty()) {
            return null;
        }

        $menu = $menus->sortByDesc(fn (Menu $m) => $kata->reduce(
            fn ($skor, $w) => $skor + (str_contains(strtolower($m->nama), $w) ? 1 : 0),
            0
        ))->first();

        $stok = $menu->stok === null ? 'tersedia' : "sisa {$menu->stok} porsi";

        return "{$menu->emoji} **{$menu->nama}** di {$menu->kantin->nama}:\n• Harga: **".rupiah($menu->harga)."**\n• Kategori: {$menu->kategori}\n• Status: {$stok}".($menu->ratings_avg_bintang ? "\n• Rating: ★ ".number_format($menu->ratings_avg_bintang, 1, ',', '.') : '')."\n\nYuk pesan sebelum kehabisan! 😋";
    }

    private function tanyaGemini(string $pertanyaan): string
    {
        $key = config('services.gemini.key');

        if (! $key) {
            return "Hmm, aku belum paham pertanyaan itu 🤔\n\nAku paling jago soal kantin — coba tanya **menu**, **harga**, **saldo**, **status pesanan**, atau **cara pesan**.\n\n(Petunjuk admin: isi GEMINI_API_KEY di file .env agar aku bisa menjawab pertanyaan bebas.)";
        }

        try {
            $respon = Http::timeout(20)
                ->post('https://generativelanguage.googleapis.com/v1beta/models/'.config('services.gemini.model').":generateContent?key={$key}", [
                    'system_instruction' => ['parts' => [['text' => $this->persona()]]],
                    'contents' => [['role' => 'user', 'parts' => [['text' => $pertanyaan]]]],
                    'generationConfig' => ['temperature' => 0.6, 'maxOutputTokens' => 800],
                ]);

            if ($respon->failed()) {
                return 'Waduh, koneksiku ke server AI lagi bermasalah 😅 Coba lagi sebentar ya!';
            }

            $teks = collect($respon->json('candidates.0.content.parts') ?? [])
                ->pluck('text')
                ->implode('');

            return trim($teks) !== '' ? trim($teks) : 'Aku bingung juga nih 😅 Coba tanya dengan kalimat lain ya!';
        } catch (Throwable) {
            return 'Aku tidak bisa menghubungi server AI sekarang 😔 Cek koneksi internet, atau tanya soal kantin saja — itu spesialitasku!';
        }
    }

    private function persona(): string
    {
        $menuRingkas = Menu::where('tersedia', true)->with('kantin')->orderBy('nama')->limit(15)
            ->get()
            ->map(fn (Menu $m) => "{$m->nama} (".rupiah($m->harga).", {$m->kantin->nama})")
            ->implode('; ');

        return 'Kamu adalah Kanti, asisten AI kantin sekolah SMK Airlangga Balikpapan dalam aplikasi KantinKu. '
            .'Jawab SELALU dalam bahasa Indonesia yang singkat, ramah, dan membantu (maksimal 4 kalimat). '
            .'Aplikasi ini dipakai siswa memesan makanan kantin, bayar via QRIS simulasi atau saldo, lalu mengambil pesanan dengan kode 4 digit. '
            .'Jam istirahat: 10:10 dan 12:00. Saldo diisi melalui admin. '
            ."Menu yang tersedia saat ini: {$menuRingkas}. "
            .'Jika ditanya di luar topik kantin/sekolah, jawab singkat lalu arahkan kembali ke topik kantin.';
    }
}
