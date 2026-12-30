<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private const GEMINI = 'generativelanguage.googleapis.com/*';

    private const ANTHROPIC = 'https://api.anthropic.com/v1/messages';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'nadi.chatbot.provider' => 'gemini',
            'nadi.chatbot.gemini.api_key' => 'kunci-gemini-uji',
            'nadi.chatbot.anthropic.api_key' => 'kunci-claude-uji',
        ]);
    }

    private function fakeGemini(string $text = 'Buka menu Asesmen.'): void
    {
        Http::fake([self::GEMINI => Http::response([
            'candidates' => [['content' => ['role' => 'model', 'parts' => [['text' => $text]]], 'finishReason' => 'STOP']],
        ], 200)]);
    }

    private function user(string $role = 'owner'): User
    {
        return User::create(['username' => $role.'-uji', 'password' => 'rahasia123', 'role' => $role]);
    }

    public function test_guest_cannot_use_the_assistant(): void
    {
        Http::fake();

        $this->postJson('/chat', ['message' => 'halo'])->assertStatus(401);

        Http::assertNothingSent();
    }

    public function test_gemini_reply_comes_back_and_key_stays_in_header(): void
    {
        $this->fakeGemini();

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'Bagaimana mengisi asesmen?'])
            ->assertOk()
            ->assertExactJson(['reply' => 'Buka menu Asesmen.']);

        Http::assertSent(fn ($r) => str_contains($r->url(), 'models/gemini-3.5-flash-lite:generateContent')
            && ! str_contains($r->url(), 'kunci-gemini-uji')
            && $r->hasHeader('x-goog-api-key', 'kunci-gemini-uji')
            && str_contains($r['systemInstruction']['parts'][0]['text'], 'PANDUAN NADI')
            && str_contains($r['systemInstruction']['parts'][0]['text'], 'berperan sebagai pemilik usaha')
            && $r['contents'][0]['role'] === 'user'
            && $r['contents'][0]['parts'][0]['text'] === 'Bagaimana mengisi asesmen?');
    }

    public function test_gemini_history_uses_model_role(): void
    {
        $this->fakeGemini();

        $this->actingAs($this->user())->postJson('/chat', [
            'message' => 'lanjutkan',
            'history' => [
                ['role' => 'user', 'content' => 'pertanyaan 1'],
                ['role' => 'assistant', 'content' => 'jawaban 1'],
            ],
        ])->assertOk();

        Http::assertSent(fn ($r) => array_column($r['contents'], 'role') === ['user', 'model', 'user']);
    }

    public function test_claude_provider_still_works(): void
    {
        config(['nadi.chatbot.provider' => 'anthropic']);
        Http::fake([self::ANTHROPIC => Http::response(['content' => [['type' => 'text', 'text' => 'Jawaban Claude.']], 'stop_reason' => 'end_turn'], 200)]);

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])
            ->assertOk()
            ->assertExactJson(['reply' => 'Jawaban Claude.']);

        Http::assertSent(fn ($r) => $r->url() === self::ANTHROPIC
            && $r->hasHeader('x-api-key', 'kunci-claude-uji')
            && str_contains($r['system'], 'PANDUAN NADI'));
    }

    public function test_employee_gets_employee_context(): void
    {
        $this->fakeGemini();

        $this->actingAs($this->user('employee'))->postJson('/chat', ['message' => 'Apa yang saya lakukan?'])->assertOk();

        Http::assertSent(fn ($r) => str_contains($r['systemInstruction']['parts'][0]['text'], 'berperan sebagai karyawan'));
    }

    public function test_history_from_browser_is_normalized(): void
    {
        $this->fakeGemini();

        $this->actingAs($this->user())->postJson('/chat', [
            'message' => 'lanjutkan',
            'history' => [
                ['role' => 'assistant', 'content' => 'sisa dari potongan riwayat'],
                ['role' => 'user', 'content' => 'pertanyaan 1'],
                ['role' => 'assistant', 'content' => 'jawaban 1'],
            ],
        ])->assertOk();

        Http::assertSent(function ($r) {
            return array_column($r['contents'], 'role') === ['user', 'model', 'user']
                && $r['contents'][2]['parts'][0]['text'] === 'lanjutkan';
        });
    }

    public function test_empty_and_overlong_messages_are_rejected_before_calling_the_api(): void
    {
        Http::fake();
        $user = $this->user();

        $this->actingAs($user)->postJson('/chat', ['message' => ''])->assertStatus(422);
        $this->actingAs($user)->postJson('/chat', ['message' => str_repeat('a', 501)])->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_assistant_is_off_without_a_key(): void
    {
        config(['nadi.chatbot.gemini.api_key' => null]);
        Http::fake();

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])->assertStatus(503);

        Http::assertNothingSent();
    }

    public function test_assistant_is_off_with_unknown_provider(): void
    {
        config(['nadi.chatbot.provider' => 'lainnya']);
        Http::fake();

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])->assertStatus(503);

        Http::assertNothingSent();
    }

    public function test_provider_error_does_not_leak_details(): void
    {
        Http::fake([self::GEMINI => Http::response(['error' => ['status' => 'INTERNAL', 'message' => 'rahasia internal']], 500)]);

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])
            ->assertStatus(502)
            ->assertJsonMissing(['rahasia internal']);
    }

    public function test_invalid_key_is_reported_generically(): void
    {
        Http::fake([self::GEMINI => Http::response(['error' => ['status' => 'INVALID_ARGUMENT', 'message' => 'API key not valid']], 400)]);

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])
            ->assertStatus(502)
            ->assertJsonMissing(['API key not valid']);
    }

    public function test_rate_limit_from_provider_maps_to_429(): void
    {
        Http::fake([self::GEMINI => Http::response(['error' => ['status' => 'RESOURCE_EXHAUSTED']], 429)]);

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])->assertStatus(429);
    }

    public function test_empty_answer_from_model_is_an_error(): void
    {
        Http::fake([self::GEMINI => Http::response(['candidates' => [['content' => ['role' => 'model'], 'finishReason' => 'MAX_TOKENS']]], 200)]);

        $this->actingAs($this->user())->postJson('/chat', ['message' => 'halo'])->assertStatus(502);
    }
}
