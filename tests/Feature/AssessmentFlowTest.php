<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Umkm;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    private function business(): array
    {
        $owner = User::create(['username' => 'pemilik', 'password' => 'rahasia123', 'role' => 'owner', 'age' => 35, 'gender' => 1]);
        $umkm = Umkm::create(['name' => 'Warung Uji', 'industry' => 1, 'age_bracket' => 2, 'owner_id' => $owner->id]);
        $owner->update(['umkm_id' => $umkm->id]);
        $employee = User::create(['username' => 'karyawan', 'password' => 'rahasia123', 'role' => 'employee', 'age' => 24, 'gender' => 2, 'umkm_id' => $umkm->id]);

        return [$owner, $employee, $umkm];
    }

    /** Jawaban nilai tertinggi untuk semua pertanyaan milik peran pengguna. */
    private function maxAnswers(User $user): array
    {
        return Question::whereIn('target_role', [$user->role, 'both'])
            ->get()
            ->mapWithKeys(fn ($q) => [$q->code => $q->scale])
            ->all();
    }

    public function test_assessment_finishes_when_everyone_has_answered(): void
    {
        [$owner, $employee, $umkm] = $this->business();

        $this->actingAs($owner)->post('/asesmen', ['answers' => $this->maxAnswers($owner)])->assertRedirect('/asesmen');
        $this->assertSame('berjalan', $umkm->assessments()->first()->status);

        $this->actingAs($employee)->post('/asesmen', ['answers' => $this->maxAnswers($employee)])->assertRedirect('/asesmen');

        $assessment = $umkm->assessments()->first();
        $this->assertSame('selesai', $assessment->status);
        $this->assertEquals(5.0, $assessment->total_score);
        $this->assertSame('baik', $assessment->band);
    }

    public function test_incomplete_answers_are_rejected(): void
    {
        [$owner] = $this->business();
        $answers = $this->maxAnswers($owner);
        unset($answers['OH1']);

        $this->actingAs($owner)->post('/asesmen', ['answers' => $answers])->assertSessionHasErrors('answers.OH1');
        $this->assertDatabaseCount('responses', 0);
    }

    public function test_value_outside_question_scale_is_rejected(): void
    {
        [$owner] = $this->business();
        $answers = $this->maxAnswers($owner);
        $answers['OH1'] = 5;   // OH1 hanya skala 1-3

        $this->actingAs($owner)->post('/asesmen', ['answers' => $answers])->assertSessionHasErrors('answers.OH1');
    }

    public function test_cannot_submit_twice(): void
    {
        [$owner] = $this->business();
        $answers = $this->maxAnswers($owner);

        $this->actingAs($owner)->post('/asesmen', ['answers' => $answers]);
        $this->actingAs($owner)->post('/asesmen', ['answers' => $answers])->assertSessionHas('error');

        $this->assertDatabaseCount('responses', count($answers));
    }

    public function test_adding_an_employee_reopens_a_finished_assessment(): void
    {
        [$owner, $employee, $umkm] = $this->business();
        $this->actingAs($owner)->post('/asesmen', ['answers' => $this->maxAnswers($owner)]);
        $this->actingAs($employee)->post('/asesmen', ['answers' => $this->maxAnswers($employee)]);
        $this->assertSame('selesai', $umkm->assessments()->first()->status);

        $this->actingAs($owner)->post('/tim', [
            'username' => 'karyawan2', 'gender' => 1, 'age' => 30, 'password' => 'rahasia123',
        ])->assertRedirect('/tim');

        $this->assertSame('berjalan', $umkm->assessments()->first()->status);
    }

    public function test_employee_cannot_open_owner_pages(): void
    {
        [, $employee] = $this->business();

        $this->actingAs($employee)->get('/ringkasan')->assertRedirect('/asesmen');
        $this->actingAs($employee)->get('/tim')->assertRedirect('/asesmen');
    }

    public function test_login_uses_username(): void
    {
        $this->business();

        $this->post('/masuk', ['username' => 'pemilik', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertAuthenticated();
    }
}
