<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Question;
use App\Models\Response;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AssessmentService
{
    public function __construct(private ScoringService $scoring)
    {
    }

    /** Asesmen terbaru milik UMKM (status apa pun). */
    public function current(Umkm $umkm): ?Assessment
    {
        return $umkm->assessments()->latest('id')->first();
    }

    /** Asesmen terbaru yang sudah punya skor (selesai, atau sementara setelah dibuka kembali). */
    public function latestScored(Umkm $umkm): ?Assessment
    {
        return $umkm->assessments()->whereNotNull('total_score')->latest('id')->first();
    }

    /** Pertanyaan yang harus dijawab oleh pengguna sesuai perannya. */
    public function questionsFor(User $user): Collection
    {
        return Question::whereIn('target_role', [$user->role, 'both'])
            ->orderBy('position')
            ->get();
    }

    public function hasSubmitted(User $user, ?Assessment $assessment): bool
    {
        return $assessment
            && Response::where('assessment_id', $assessment->id)->where('user_id', $user->id)->exists();
    }

    /** @return array{members:int, responded:int, employees_total:int, employees_done:int} */
    public function progress(Umkm $umkm, ?Assessment $assessment): array
    {
        $members = $umkm->members()->count();
        $employeesTotal = $umkm->employees()->count();

        if (! $assessment) {
            return ['members' => $members, 'responded' => 0, 'employees_total' => $employeesTotal, 'employees_done' => 0];
        }

        $respondedIds = Response::where('assessment_id', $assessment->id)->distinct()->pluck('user_id');
        $employeesDone = $umkm->employees()->whereIn('id', $respondedIds)->count();

        return [
            'members' => $members,
            'responded' => $respondedIds->count(),
            'employees_total' => $employeesTotal,
            'employees_done' => $employeesDone,
        ];
    }

    /**
     * Simpan jawaban satu pengguna. Pemanggil sudah memvalidasi $answers
     * (kode pertanyaan => nilai mentah) terhadap pertanyaan milik perannya.
     */
    public function submit(User $user, array $answers): Assessment
    {
        return DB::transaction(function () use ($user, $answers) {
            $umkm = $user->umkm;

            $assessment = $umkm->assessments()->where('status', 'berjalan')->first()
                ?? $umkm->assessments()->create(['status' => 'berjalan', 'started_at' => now()]);

            foreach ($answers as $code => $value) {
                Response::updateOrCreate(
                    ['assessment_id' => $assessment->id, 'user_id' => $user->id, 'question_code' => $code],
                    ['value' => (int) $value]
                );
            }

            if ($user->isOwner()) {
                $assessment->owner_done = true;
            }

            $this->recompute($assessment);

            $progress = $this->progress($umkm, $assessment);
            if ($progress['responded'] >= $progress['members']) {
                $assessment->status = 'selesai';
                $assessment->finished_at = now();
            }

            $assessment->save();

            return $assessment;
        });
    }

    /** Hitung ulang skor dari seluruh jawaban yang masuk. */
    public function recompute(Assessment $assessment): void
    {
        $rows = DB::table('responses')
            ->join('questions', 'questions.code', '=', 'responses.question_code')
            ->where('responses.assessment_id', $assessment->id)
            ->get(['questions.code', 'questions.factor_id', 'questions.scale', 'responses.value'])
            ->map(fn ($r) => ['code' => $r->code, 'factor_id' => $r->factor_id, 'scale' => $r->scale, 'value' => $r->value]);

        $result = $this->scoring->score($rows);

        foreach ($result['factors'] as $id => $score) {
            $assessment->{"score_f{$id}"} = $score;
        }
        $assessment->total_score = $result['total'];
        $assessment->band = $result['band'];
    }

    /** Buka kembali asesmen yang sudah selesai (dipanggil saat karyawan baru ditambahkan). */
    public function reopenIfFinished(Umkm $umkm): void
    {
        $latest = $this->current($umkm);

        if ($latest && $latest->isFinished()) {
            $latest->update(['status' => 'berjalan', 'finished_at' => null]);
        }
    }
}
