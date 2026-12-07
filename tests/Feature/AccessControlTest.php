<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login_for_every_internal_area(): void
    {
        foreach (['/kasir', '/dapur', '/dapur/ayam-matang', '/owner', '/owner/laporan', '/owner/pegawai'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_role_matrix(): void
    {
        $matrix = [
            'kasir' => ['/kasir' => 200, '/dapur' => 403, '/owner' => 403],
            'dapur' => ['/kasir' => 403, '/dapur' => 200, '/owner' => 403],
            'owner' => ['/kasir' => 403, '/dapur' => 403, '/owner' => 200],
        ];

        foreach ($matrix as $role => $urls) {
            $user = User::factory()->{$role}()->create();

            foreach ($urls as $url => $status) {
                $this->actingAs($user)->get($url)->assertStatus($status);
            }
        }
    }

    public function test_deep_urls_are_also_protected(): void
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)->get('/dapur/riwayat')->assertForbidden();
        $this->actingAs($kasir)->post('/dapur/ayam-matang/tambah', ['jumlah' => 5])->assertForbidden();
        $this->actingAs($kasir)->get('/owner/transaksi')->assertForbidden();
        $this->actingAs($kasir)->post('/owner/pegawai', [])->assertForbidden();

        $dapur = User::factory()->dapur()->create();
        $this->actingAs($dapur)->get('/kasir')->assertForbidden();
        $this->actingAs($dapur)->post('/kasir/1/konfirmasi-pembayaran')->assertForbidden();
    }

    public function test_login_by_username_and_email_redirects_by_role(): void
    {
        $owner = User::factory()->owner()->create(['username' => 'bos', 'email' => 'bos@x.test', 'password' => 'rahasia123']);

        $this->post('/login', ['login' => 'bos', 'password' => 'rahasia123'])->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', ['login' => 'BOS@x.test', 'password' => 'rahasia123'])->assertRedirect(route('owner.dashboard'));
    }

    public function test_wrong_password_shows_error_and_stays_guest(): void
    {
        User::factory()->kasir()->create(['username' => 'kasir1', 'password' => 'benar12345']);

        $this->from('/login')->post('/login', ['login' => 'kasir1', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_inactive_account_cannot_login(): void
    {
        User::factory()->kasir()->inactive()->create(['username' => 'off', 'password' => 'benar12345']);

        $this->post('/login', ['login' => 'off', 'password' => 'benar12345'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_account_deactivated_mid_session_is_logged_out(): void
    {
        $user = User::factory()->kasir()->create();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/kasir')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        User::factory()->kasir()->create(['username' => 'k', 'password' => 'benar12345']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'k', 'password' => 'salah']);
        }

        $this->post('/login', ['login' => 'k', 'password' => 'benar12345'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'teks-biasa']);

        $this->assertNotSame('teks-biasa', $user->getRawOriginal('password'));
    }
}
