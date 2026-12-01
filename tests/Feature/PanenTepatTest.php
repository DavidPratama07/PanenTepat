<?php

namespace Tests\Feature;

use App\Models\Disease;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\User;
use App\Models\Vegetable;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanenTepatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Jalankan seeder lengkap
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test autentikasi login pengguna demo petani.
     */
    public function test_petani_can_login_with_demo_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'petani@panentepat.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    /**
     * Test registrasi pengguna baru dengan peran pakar.
     */
    public function test_new_user_can_register_as_pakar(): void
    {
        $response = $this->post('/register', [
            'name' => 'Prof. Agrikultur',
            'email' => 'prof@panentepat.test',
            'role' => 'pakar',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'prof@panentepat.test',
            'role' => 'pakar',
        ]);
    }

    /**
     * Test akses halaman ensiklopedia dan detail penyakit.
     */
    public function test_authenticated_user_can_view_encyclopedia_and_detail(): void
    {
        $user = User::where('role', 'petani')->first();
        $disease = Disease::first();

        $indexResponse = $this->actingAs($user)->get('/encyclopedia');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee($disease->name);

        $showResponse = $this->actingAs($user)->get('/encyclopedia/' . $disease->id);
        $showResponse->assertStatus(200);
        $showResponse->assertSee($disease->name);
        $showResponse->assertSee('Gejala Visual');
    }

    /**
     * Test petani dapat membuat topik diskusi di forum dan berkomentar.
     */
    public function test_farmer_can_create_forum_topic_and_comment(): void
    {
        $petani = User::where('role', 'petani')->first();
        $vegetable = Vegetable::first();

        // Buat postingan forum baru
        $postResponse = $this->actingAs($petani)->post('/forum', [
            'vegetable_id' => $vegetable->id,
            'title' => 'Pertanyaan mengenai pembibitan cabai di musim hujan',
            'content' => 'Bagaimana cara mencegah persemaian cabai rebah batang (damping off) saat curah hujan tinggi?',
        ]);

        $this->assertDatabaseHas('forum_posts', [
            'title' => 'Pertanyaan mengenai pembibitan cabai di musim hujan',
        ]);

        $newPost = ForumPost::where('title', 'Pertanyaan mengenai pembibitan cabai di musim hujan')->first();
        $postResponse->assertRedirect('/forum/' . $newPost->id);

        // Tambahkan komentar balasan
        $commentResponse = $this->actingAs($petani)->post('/forum/' . $newPost->id . '/comments', [
            'comment' => 'Tambahan informasi: bibit menggunakan media arang sekam dan tanah perbandingan 1:1.',
        ]);

        $commentResponse->assertRedirect('/forum/' . $newPost->id);
        $this->assertDatabaseHas('forum_comments', [
            'post_id' => $newPost->id,
            'comment' => 'Tambahan informasi: bibit menggunakan media arang sekam dan tanah perbandingan 1:1.',
        ]);
    }

    /**
     * Test hanya pakar (atau admin) yang dapat memverifikasi solusi, sedangkan petani biasa ditolak 403.
     */
    public function test_only_expert_can_verify_forum_solution(): void
    {
        $petani = User::where('role', 'petani')->first();
        $pakar = User::where('role', 'pakar')->first();
        $comment = ForumComment::first();

        // Petani mencoba verifikasi -> harus 403 Forbidden
        $unauthorizedResponse = $this->actingAs($petani)->patch('/forum/comments/' . $comment->id . '/verify');
        $unauthorizedResponse->assertStatus(403);

        // Pakar melakukan verifikasi -> harus sukses
        $authorizedResponse = $this->actingAs($pakar)->patch('/forum/comments/' . $comment->id . '/verify');
        $authorizedResponse->assertRedirect();
    }
}
