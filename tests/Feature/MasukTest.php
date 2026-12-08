<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasukTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('barang.csv'))->assertRedirect(route('login'));
    }

    public function test_tombol_demo_hanya_muncul_saat_diaktifkan(): void
    {
        config(['app.demo_login' => false]);
        $this->get(route('login'))->assertOk()->assertDontSee('Masuk Cepat');

        config(['app.demo_login' => true]);
        $this->get(route('login'))->assertOk()->assertSee('Masuk Cepat');
    }

    public function test_bisa_masuk_dan_keluar(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_percobaan_salah_dibatasi(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $_) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
