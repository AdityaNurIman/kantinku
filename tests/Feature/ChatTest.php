<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    protected function seedData(): void
    {
        $this->seed(DatabaseSeeder::class);
    }

    private function siswa(): User
    {
        return User::where('username', 'budi')->firstOrFail();
    }

    public function test_halaman_chat_tampil(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->get(route('chat'))
            ->assertOk()
            ->assertSee('Kanti');
    }

    public function test_sapaan_dijawab_lokal(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'halo'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'Kanti'));
    }

    public function test_bisa_tanya_daftar_menu(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'menu apa aja yang ada?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'Air Mineral Botol') && str_contains($jawab, 'Rp 3.000'));
    }

    public function test_bisa_tanya_harga_menu_spesifik(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'harga nasi kuning berapa?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'Nasi Kuning') && str_contains($jawab, 'Rp 10.000'));
    }

    public function test_bisa_tanya_saldo(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'saldo aku berapa?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'Rp 50.000'));
    }

    public function test_bisa_tanya_status_pesanan(): void
    {
        $this->seedData();
        $budi = $this->siswa();
        $menu = Menu::first();

        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));
        $this->post(route('siswa.bayar.proses'));

        $order = Order::firstOrFail();

        $this->actingAs($budi)
            ->post(route('chat.kirim'), ['pertanyaan' => 'pesanan saya gimana?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, $order->kode_ambil));
    }

    public function test_pertanyaan_aneh_dijawab_mana_tanpa_api_key(): void
    {
        $this->seedData();
        config(['services.gemini.key' => null]);

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'jelaskan teori relativitas einstein'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'belum paham'));
    }

    public function test_pertanyaan_random_diteruskan_ke_gemini_bukan_jawaban_lokal(): void
    {
        $this->seedData();
        config(['services.gemini.key' => null]);

        foreach (['kapan indonesia merdeka?', 'siapa presiden pertama indonesia?', 'rekomendasi film dong'] as $tanya) {
            $this->actingAs($this->siswa())
                ->post(route('chat.kirim'), ['pertanyaan' => $tanya])
                ->assertOk()
                ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'belum paham')
                    && ! str_contains($jawab, 'Istirahat')
                    && ! str_contains($jawab, 'Cara pesan')
                    && ! str_contains($jawab, 'Nasi Goreng'));
        }
    }

    public function test_pertanyaan_kantin_tetap_dijawab_lokal(): void
    {
        $this->seedData();

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'cara pesan makanan gimana?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, 'Cara pesan di KantinKu'));

        $this->actingAs($this->siswa())
            ->post(route('chat.kirim'), ['pertanyaan' => 'jam istirahat kapan?'])
            ->assertOk()
            ->assertJsonPath('jawab', fn ($jawab) => str_contains($jawab, '10:10'));
    }

    public function test_tamu_tidak_bisa_akses_chat(): void
    {
        $this->seedData();

        $this->get(route('chat'))->assertRedirect('/login');
    }
}
