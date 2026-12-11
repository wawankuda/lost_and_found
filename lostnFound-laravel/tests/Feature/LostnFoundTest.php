<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LostnFoundTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('LostnFound');
        $this->get('/katalog')->assertStatus(200)->assertSee('Dompet Kulit Hitam');
        $this->get('/katalog?keyword=Tumbler')->assertStatus(200)->assertSee('Botol Minum Tumbler')->assertDontSee('Dompet Kulit Hitam');
        $this->get('/katalog?type=Hilang&category=Elektronik')->assertStatus(200)->assertSee('Headphone Wireless');
        $this->get('/detail/1')->assertStatus(200)->assertSee('Dompet Kulit Hitam');
        $this->get('/detail?id=2')->assertStatus(200)->assertSee('Botol Minum Tumbler');
        $this->get('/tentang')->assertStatus(200)->assertSee('Mengenal LostnFound');
    }

    public function test_auth_and_dashboard_flow(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $user = User::where('identity', '1304220001')->firstOrFail();

        $this->post('/login', [
            'identity' => '1304220001',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Halo, Farel!');

        $this->actingAs($user)
            ->get('/riwayat')
            ->assertStatus(200)
            ->assertSee('Riwayat Laporan');

        $this->actingAs($user)
            ->post('/laporan', [
                'type' => 'Hilang',
                'name' => 'Kacamata Minus',
                'category' => 'Aksesoris',
                'reported_date' => '2026-12-11',
                'location' => 'Aula Kampus',
                'description' => 'Kacamata frame hitam tertinggal di kursi baris depan.',
            ])
            ->assertRedirect('/dashboard');

        $newItem = Item::where('name', 'Kacamata Minus')->firstOrFail();
        $this->assertEquals('Aktif', $newItem->status);

        $this->actingAs($user)
            ->patch("/laporan/{$newItem->id}/selesai")
            ->assertRedirect();

        $this->assertEquals('Selesai', $newItem->fresh()->status);

        $this->actingAs($user)
            ->put('/profil', [
                'name' => 'Farel Update',
                'identity' => '1304220001',
                'phone' => '081299998888',
            ])
            ->assertRedirect('/profil');

        $this->assertEquals('Farel Update', $user->fresh()->name);
    }

    public function test_register_creates_user_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'identity' => '1304260099',
            'phone' => '081200001111',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'identity' => '1304260099',
            'name' => 'Mahasiswa Baru',
        ]);
    }
}
