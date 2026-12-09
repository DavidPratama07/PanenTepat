<?php

namespace Tests\Feature;

use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Models\User;
use App\Services\PlantChatAiService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AiChatAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_authenticated_user_can_access_ai_chat_and_send_messages(): void
    {
        $user = User::where('role', 'petani')->first();

        $mock = Mockery::mock(PlantChatAiService::class);
        $mock->shouldReceive('reply')
            ->once()
            ->andReturn('Gunakan pestisida nabati ekstrak bawang putih untuk kutu daun pada cabai.');
        $this->app->instance(PlantChatAiService::class, $mock);

        $pageResponse = $this->actingAs($user)->get('/chat');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('Sahabat Tani');

        $sendResponse = $this->actingAs($user)->post('/chat/send', [
            'message' => 'Cara atasi kutu daun pada cabai?',
        ]);

        $session = AiChatSession::where('user_id', $user->id)->first();
        $this->assertNotNull($session);
        $sendResponse->assertRedirect('/chat?session=' . $session->id);

        $this->assertDatabaseHas('ai_chat_messages', [
            'session_id' => $session->id,
            'role' => 'user',
            'content' => 'Cara atasi kutu daun pada cabai?',
        ]);
        $this->assertDatabaseHas('ai_chat_messages', [
            'session_id' => $session->id,
            'role' => 'assistant',
            'content' => 'Gunakan pestisida nabati ekstrak bawang putih untuk kutu daun pada cabai.',
        ]);
    }

    public function test_new_chat_starts_fresh_session_and_preserves_history(): void
    {
        $user = User::where('role', 'petani')->first();

        $firstSession = AiChatSession::create([
            'user_id' => $user->id,
            'title' => 'Sesi Lama Tomat',
        ]);
        AiChatMessage::create([
            'session_id' => $firstSession->id,
            'role' => 'user',
            'content' => 'Kenapa daun tomat menguning?',
        ]);

        // Klik New Chat -> tampilan chat kosong (tidak menampilkan pesan sesi lama)
        $newChatPage = $this->actingAs($user)->get('/chat?new=1');
        $newChatPage->assertStatus(200);
        $newChatPage->assertSee('Mulai Konsultasi dengan Sahabat Tani');
        $newChatPage->assertDontSee('Kenapa daun tomat menguning?');

        $mock = Mockery::mock(PlantChatAiService::class);
        $mock->shouldReceive('reply')->once()->andReturn('Berikan pupuk kompos matang pada bayam.');
        $this->app->instance(PlantChatAiService::class, $mock);

        $this->actingAs($user)->post('/chat/send', [
            'message' => 'Pupuk terbaik untuk bayam?',
        ]);

        $this->assertEquals(2, AiChatSession::where('user_id', $user->id)->count());
    }

    public function test_user_can_delete_single_session_and_clear_all_history(): void
    {
        $user = User::where('role', 'petani')->first();

        $s1 = AiChatSession::create(['user_id' => $user->id, 'title' => 'Sesi 1']);
        $s2 = AiChatSession::create(['user_id' => $user->id, 'title' => 'Sesi 2']);

        $deleteOne = $this->actingAs($user)->delete('/chat/' . $s1->id);
        $deleteOne->assertRedirect('/chat?new=1');
        $this->assertDatabaseMissing('ai_chat_sessions', ['id' => $s1->id]);
        $this->assertDatabaseHas('ai_chat_sessions', ['id' => $s2->id]);

        $clearAll = $this->actingAs($user)->delete('/chat');
        $clearAll->assertRedirect('/chat?new=1');
        $this->assertEquals(0, AiChatSession::where('user_id', $user->id)->count());
    }

    public function test_user_cannot_access_or_delete_another_users_chat_session(): void
    {
        $petani = User::where('role', 'petani')->first();
        $pakar = User::where('role', 'pakar')->first();

        $pakarSession = AiChatSession::create([
            'user_id' => $pakar->id,
            'title' => 'Catatan Rahasia Pakar',
        ]);

        $this->actingAs($petani)->get('/chat?session=' . $pakarSession->id)->assertStatus(403);
        $this->actingAs($petani)->post('/chat/send', [
            'session_id' => $pakarSession->id,
            'message' => 'Menyusup ke sesi orang lain',
        ])->assertStatus(403);
        $this->actingAs($petani)->delete('/chat/' . $pakarSession->id)->assertStatus(403);

        $this->assertDatabaseHas('ai_chat_sessions', ['id' => $pakarSession->id]);
    }

    public function test_security_headers_and_login_rate_limiting_are_enforced(): void
    {
        $response = $this->get('/login');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'petani@panentepat.test',
                'password' => 'wrong-password',
            ]);
        }

        $throttled = $this->post('/login', [
            'email' => 'petani@panentepat.test',
            'password' => 'wrong-password',
        ]);
        $throttled->assertStatus(429);
    }
}
