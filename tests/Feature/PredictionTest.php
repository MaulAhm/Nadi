<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PredictionTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'http://n8n.test/webhook/predict';

    private function payload(array $override = []): array
    {
        return array_merge([
            'id_umkm' => 'UMKM001',
            'sumber_daya' => 3, 'kepemimpinan' => 4, 'lingkungan_kerja' => 3,
            'nilai_organisasi' => 5, 'stabilitas' => 2, 'kinerja' => 1,
        ], $override);
    }

    private function owner(): User
    {
        return User::create(['username' => 'pemilik', 'password' => 'rahasia123', 'role' => 'owner']);
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['nadi.n8n.predict_url' => self::URL, 'nadi.n8n.secret' => 'rahasia-uji']);
    }

    public function test_forwards_validated_input_to_n8n_with_secret(): void
    {
        Http::fake([self::URL => Http::response(['success' => true, 'data' => ['total_skor' => 18, 'status' => 'CUKUP_SEHAT']], 200)]);

        $this->actingAs($this->owner())->postJson('/prediksi', $this->payload())
            ->assertOk()
            ->assertJsonPath('data.total_skor', 18);

        Http::assertSent(fn ($r) => $r->url() === self::URL
            && $r->hasHeader('X-Nadi-Secret', 'rahasia-uji')
            && $r['sumber_daya'] === 3
            && $r['id_umkm'] === 'UMKM001');
    }

    public function test_invalid_input_never_reaches_n8n(): void
    {
        Http::fake();

        $this->actingAs($this->owner())->postJson('/prediksi', $this->payload(['kinerja' => 6, 'id_umkm' => '001']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['kinerja', 'id_umkm']);

        Http::assertNothingSent();
    }

    public function test_n8n_validation_rejection_becomes_422(): void
    {
        Http::fake([self::URL => Http::response(['success' => false, 'errors' => ['kinerja harus bilangan bulat antara 1-5']], 400)]);

        $this->actingAs($this->owner())->postJson('/prediksi', $this->payload())
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_n8n_server_error_becomes_502_without_leaking_details(): void
    {
        Http::fake([self::URL => Http::response('stack trace rahasia', 500)]);

        $this->actingAs($this->owner())->postJson('/prediksi', $this->payload())
            ->assertStatus(502)
            ->assertJsonMissing(['stack trace rahasia']);
    }

    public function test_missing_url_config_gives_503(): void
    {
        config(['nadi.n8n.predict_url' => null]);

        $this->actingAs($this->owner())->postJson('/prediksi', $this->payload())->assertStatus(503);
    }

    public function test_employee_cannot_use_prediction(): void
    {
        $employee = User::create(['username' => 'karyawan', 'password' => 'rahasia123', 'role' => 'employee']);

        $this->actingAs($employee)->postJson('/prediksi', $this->payload())->assertRedirect('/asesmen');
    }
}
