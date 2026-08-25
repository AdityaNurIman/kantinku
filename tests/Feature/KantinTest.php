<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KantinTest extends TestCase
{
    use RefreshDatabase;

    protected function seedData(): void
    {
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_utama_mengarah_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_bisa_login_sebagai_siswa(): void
    {
        $this->seedData();

        $this->post('/login', ['username' => 'budi', 'password' => 'budi123'])
            ->assertRedirect(route('siswa.menu'));
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->seedData();

        $this->post('/login', ['username' => 'budi', 'password' => 'salah'])
            ->assertSessionHasErrors('username');
    }

    public function test_siswa_bisa_melihat_menu(): void
    {
        $this->seedData();
        $budi = User::where('username', 'budi')->first();

        $response = $this->actingAs($budi)->get(route('siswa.menu'));

        $response->assertOk()->assertSee('Nasi Goreng Spesial');
    }

    public function test_penjual_tidak_bisa_akses_halaman_siswa(): void
    {
        $this->seedData();
        $kantin = User::where('username', 'kantin')->first();

        $this->actingAs($kantin)->get(route('siswa.menu'))->assertForbidden();
    }

    public function test_alamat_lengkap_pesan_sampai_selesai(): void
    {
        $this->seedData();
        $budi = User::where('username', 'budi')->first();
        $menu = Menu::first();

        $this->actingAs($budi)
            ->post(route('siswa.keranjang.tambah', $menu))
            ->assertRedirect();

        $this->followingRedirects()
            ->post(route('siswa.bayar.proses'))
            ->assertOk()
            ->assertSee('Kode');

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('order_items', ['menu_id' => $menu->id, 'qty' => 1]);
        $this->assertEmpty(session('cart'));

        $order = Order::first();
        $this->assertSame($menu->kantin_id, $order->kantin_id);

        $kantin = User::where('username', 'kantin')->first();
        $this->actingAs($kantin)
            ->post(route('penjual.pesanan.status', $order), ['status' => 'siap'])
            ->assertRedirect();
        $this->post(route('penjual.pesanan.status', $order), ['status' => 'selesai'])
            ->assertRedirect();

        $this->assertSame('selesai', $order->fresh()->status);
    }

    public function test_keranjang_tidak_bisa_campur_menu_dari_kantin_berbeda(): void
    {
        $this->seedData();
        $budi = User::where('username', 'budi')->first();

        $menuKantin1 = Menu::where('kantin_id', 1)->first();
        $menuKantin2 = Menu::where('kantin_id', 2)->first();

        $this->actingAs($budi)
            ->get(route('siswa.menu'))
            ->assertOk();

        $this->post(route('siswa.keranjang.tambah', $menuKantin1))->assertRedirect();

        $this->followingRedirects()
            ->post(route('siswa.keranjang.tambah', $menuKantin2))
            ->assertOk()
            ->assertSee('Kosongkan keranjang dulu');

        $cart = session('cart');
        $this->assertSame([$menuKantin1->id => 1], $cart);
    }

    public function test_penjual_hanya_melihat_pesanan_kantinnya(): void
    {
        $this->seedData();
        $budi = User::where('username', 'budi')->first();

        $menuKantin1 = Menu::where('kantin_id', 1)->first();
        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menuKantin1));
        $this->post(route('siswa.bayar.proses'));

        $penjual2 = User::where('username', 'kantin2')->first();
        $order = Order::first();

        $this->actingAs($penjual2)
            ->get(route('penjual.pesanan'))
            ->assertOk()
            ->assertDontSee("KODE {$order->kode_ambil}");

        $this->actingAs($penjual2)
            ->post(route('penjual.pesanan.status', $order), ['status' => 'siap'])
            ->assertForbidden();
    }

    public function test_siswa_bisa_berpindah_kantin(): void
    {
        $this->seedData();
        $budi = User::where('username', 'budi')->first();

        $this->actingAs($budi)
            ->get(route('siswa.menu'))
            ->assertOk()
            ->assertSee('Nasi Goreng Spesial')
            ->assertSee('Pilih kantin');

        $this->get(route('siswa.menu', ['kantin' => 3]))
            ->assertOk()
            ->assertSee('Bakso Kuah');
    }
}
