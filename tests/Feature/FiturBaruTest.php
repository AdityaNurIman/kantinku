<?php

namespace Tests\Feature;

use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class FiturBaruTest extends TestCase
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

    private function admin(): User
    {
        return User::where('username', 'admin')->firstOrFail();
    }

    private function buatOrder(User $budi, string $metode = 'qris'): Order
    {
        $menu = Menu::first();
        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));
        $this->post(route('siswa.bayar.proses'), ['metode' => $metode]);

        return Order::firstOrFail();
    }

    public function test_topup_dan_bayar_pakai_saldo_dan_refund_saat_dibatalkan(): void
    {
        $this->seedData();
        $budi = $this->siswa();

        $this->actingAs($this->admin())
            ->post(route('admin.pengguna.saldo', $budi), ['jumlah' => 50000])
            ->assertRedirect();

        $this->assertSame(100000, $budi->fresh()->saldo);

        $order = $this->buatOrder($budi, 'saldo');

        $this->assertSame('saldo', $order->metode_bayar);
        $this->assertSame(100000 - $order->total, $budi->fresh()->saldo);
        $this->assertDatabaseHas('saldo_transactions', ['user_id' => $budi->id, 'jenis' => 'potong']);

        $penjual = User::where('username', 'kantin')->first();
        $this->actingAs($penjual)
            ->post(route('penjual.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertRedirect();

        $this->assertSame(100000, $budi->fresh()->saldo);
        $this->assertDatabaseHas('saldo_transactions', ['user_id' => $budi->id, 'jenis' => 'refund']);
        $this->assertSame('dibatalkan', $order->fresh()->status);
    }

    public function test_bayar_saldo_ditolak_jika_tidak_cukup(): void
    {
        $this->seedData();
        $budi = $this->siswa();
        $budi->update(['saldo' => 0]);
        $menu = Menu::first();

        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));
        $this->followingRedirects()
            ->post(route('siswa.bayar.proses'), ['metode' => 'saldo'])
            ->assertOk()
            ->assertSee('tidak cukup');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_stok_berkurang_dan_habis_ditolak_dan_kembali_saat_batal(): void
    {
        $this->seedData();
        $budi = $this->siswa();
        $penjual = User::where('username', 'kantin')->first();
        $menu = Menu::first();

        $this->actingAs($penjual)
            ->put(route('penjual.menu.update', $menu), [
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'kategori' => $menu->kategori,
                'stok' => 2,
            ])
            ->assertRedirect();

        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));
        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));

        $this->actingAs($budi)
            ->post(route('siswa.keranjang.tambah', $menu))
            ->assertRedirect()
            ->assertSessionHas('error', "Stok {$menu->nama} tinggal 2 porsi");

        $this->post(route('siswa.bayar.proses'));
        $this->assertSame(0, $menu->fresh()->stok);

        $order = Order::firstOrFail();
        $this->actingAs($penjual)
            ->post(route('penjual.pesanan.status', $order), ['status' => 'dibatalkan']);

        $this->assertSame(2, $menu->fresh()->stok);
    }

    public function test_preorder_dengan_jadwal_ambil(): void
    {
        $this->seedData();
        $budi = $this->siswa();
        $menu = Menu::first();

        $this->actingAs($budi)->post(route('siswa.keranjang.tambah', $menu));
        $this->post(route('siswa.bayar.proses'), ['metode' => 'qris', 'jadwal_ambil' => '12:00']);

        $this->assertSame('12:00', Order::firstOrFail()->jadwal_ambil);
    }

    public function test_command_auto_cancel_membatalkan_pesanan_lama(): void
    {
        $this->seedData();
        $order = $this->buatOrder($this->siswa());

        $this->travel(5)->hours();
        Artisan::call('orders:auto-cancel');

        $this->assertSame('dibatalkan', $order->fresh()->status);
    }

    public function test_laporan_dan_ekspor_csv(): void
    {
        $this->seedData();
        $this->buatOrder($this->siswa());

        $this->actingAs($this->admin())
            ->get(route('admin.laporan'))
            ->assertOk()
            ->assertSee('Laporan Penjualan');

        $respon = $this->actingAs($this->admin())
            ->get(route('admin.laporan', ['export' => 1]));

        $respon->assertOk();
        $this->assertStringContainsString('text/csv', $respon->headers->get('Content-Type'));
        $this->assertStringContainsString(Order::firstOrFail()->kode_ambil, $respon->streamedContent());
    }

    public function test_admin_bisa_kelola_kantin(): void
    {
        $this->seedData();

        $this->actingAs($this->admin())->post(route('admin.kantin.simpan'), ['nama' => 'Kantin 4']);
        $kantin = Kantin::where('nama', 'Kantin 4')->firstOrFail();

        $this->actingAs($this->admin())->put(route('admin.kantin.update', $kantin), ['nama' => 'Kantin Jelajah']);
        $this->assertSame('Kantin Jelajah', $kantin->fresh()->nama);

        $this->actingAs($this->admin())->delete(route('admin.kantin.hapus', $kantin));
        $this->assertDatabaseMissing('kantins', ['nama' => 'Kantin Jelajah']);
    }

    public function test_admin_edit_pengguna_dan_reset_password(): void
    {
        $this->seedData();
        $budi = $this->siswa();

        $this->actingAs($this->admin())
            ->put(route('admin.pengguna.update', $budi), [
                'nama' => 'Budi Santoso Jr',
                'username' => 'budi',
                'role' => 'siswa',
                'kelas' => 'XII IPA 2',
                'password' => 'passwordbaru',
            ])
            ->assertRedirect();

        $this->assertSame('Budi Santoso Jr', $budi->fresh()->nama);
        $this->assertSame('XII IPA 2', $budi->fresh()->kelas);

        $this->post('/logout');
        $this->post('/login', ['username' => 'budi', 'password' => 'passwordbaru'])
            ->assertRedirect(route('siswa.menu'));
    }

    public function test_siswa_ganti_password_dari_profil(): void
    {
        $this->seedData();
        $budi = $this->siswa();

        $this->actingAs($budi)
            ->put(route('profil.update'), [
                'nama' => 'Budi Santoso',
                'password_saat_ini' => 'salah',
                'password' => 'rahasiabaru',
                'password_confirmation' => 'rahasiabaru',
            ])
            ->assertSessionHasErrors('password_saat_ini');

        $this->put(route('profil.update'), [
            'nama' => 'Budi Santoso',
            'password_saat_ini' => 'budi123',
            'password' => 'rahasiabaru',
            'password_confirmation' => 'rahasiabaru',
        ])
            ->assertRedirect();

        $this->post('/logout');
        $this->post('/login', ['username' => 'budi', 'password' => 'rahasiabaru'])
            ->assertRedirect(route('siswa.menu'));
    }

    public function test_pesan_ulang_dan_rating(): void
    {
        $this->seedData();
        $budi = $this->siswa();
        $order = $this->buatOrder($budi);
        $menu = Menu::first();

        $this->post('/logout');
        $this->actingAs($budi)
            ->post(route('siswa.pesanan.ulang', $order))
            ->assertRedirect(route('siswa.keranjang'));

        $this->assertSame([$menu->id => 1], session('cart'));

        $penjual = User::where('username', 'kantin')->first();
        $this->actingAs($penjual)->post(route('penjual.pesanan.status', $order), ['status' => 'siap']);
        $this->post(route('penjual.pesanan.status', $order), ['status' => 'selesai']);

        $this->actingAs($budi)
            ->post(route('siswa.pesanan.rating', $order), ['menu_id' => $menu->id, 'bintang' => 5])
            ->assertRedirect();

        $this->assertDatabaseHas('ratings', ['user_id' => $budi->id, 'menu_id' => $menu->id, 'bintang' => 5]);
    }

    public function test_endpoint_cek_pesanan_penjual(): void
    {
        $this->seedData();
        $this->buatOrder($this->siswa());

        $penjual = User::where('username', 'kantin')->first();
        $this->actingAs($penjual)
            ->get(route('penjual.pesanan.cek'))
            ->assertOk()
            ->assertJson(['aktif' => 1]);
    }
}
