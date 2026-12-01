<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test tamu yang belum login dialihkan ke halaman login.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    /**
     * Test halaman login dapat diakses dengan sukses.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('PanenTepat');
    }

    /**
     * Test pengguna terautentikasi dapat mengakses dasbor.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::first() ?? User::create([
            'name' => 'Petani Uji',
            'email' => 'test@panentepat.test',
            'password' => bcrypt('password'),
            'role' => 'petani',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dasbor Lahan');
    }
}
