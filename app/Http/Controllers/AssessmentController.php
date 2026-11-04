<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use App\Services\ResultsService;
use App\Services\ScoringService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AssessmentController extends Controller
{
    public function __construct(
        private AssessmentService $assessments,
        private ResultsService $results,
        private ScoringService $scoring,
    ) {
    }

    public function show()
    {
        $user = auth()->user();
        $umkm = $user->umkm;

        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $current = $this->assessments->current($umkm);
        $progress = $this->assessments->progress($umkm, $current);
        $done = $this->assessments->hasSubmitted($user, $current) || ($current && $current->isFinished());

        $sections = [];
        if (! $done) {
            $factors = config('nadi.factors');
            $sections = $this->assessments->questionsFor($user)
                ->groupBy('factor_id')
                ->map(fn ($qs, $factorId) => [
                    'title' => $factors[$factorId]['name'],
                    'desc' => $factors[$factorId]['desc'],
                    'questions' => $qs->map(fn ($q) => [
                        'code' => $q->code,
                        'text' => $q->text,
                        'options' => $q->options(),
                    ])->values(),
                ])
                ->values();
        }

        return Inertia::render('Assessment/Show', [
            'done' => $done,
            'finished' => (bool) ($current && $current->isFinished()),
            'sections' => $sections,
            'progress' => $progress,
            'isOwner' => $user->isOwner(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user->umkm_id, 403, 'Anda belum terdaftar pada usaha mana pun.');

        $current = $this->assessments->current($user->umkm);
        if ($this->assessments->hasSubmitted($user, $current) || ($current && $current->isFinished())) {
            return redirect()->route('assessment.show')->with('error', 'Anda sudah mengisi asesmen ini.');
        }

        // Setiap pertanyaan untuk peran ini wajib dijawab, dengan nilai dalam skalanya.
        $questions = $this->assessments->questionsFor($user);
        $rules = ['answers' => ['required', 'array']];
        foreach ($questions as $q) {
            $rules["answers.{$q->code}"] = ['required', 'integer', 'between:1,'.$q->scale];
        }

        $data = $request->validate($rules, [
            'answers.required' => 'Jawaban belum diisi.',
            'answers.*.required' => 'Masih ada pertanyaan yang belum dijawab.',
            'answers.*.between' => 'Pilihan jawaban tidak valid.',
            'answers.*.integer' => 'Pilihan jawaban tidak valid.',
        ]);

        $this->assessments->submit($user, $data['answers']);

        return redirect()->route('assessment.show')->with('success', 'Jawaban Anda tersimpan. Terima kasih.');
    }

    /** Laporan PDF hasil terbaru untuk pemilik usaha. */
    public function report()
    {
        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $scored = $this->assessments->latestScored($umkm);
        if (! $scored) {
            return redirect()->route('dashboard')->with('error', 'Belum ada hasil asesmen untuk diunduh.');
        }

        $percent = $this->scoring->percent($scored->total_score);

        $pdf = Pdf::loadView('pdf.report', [
            'umkm' => $umkm,
            'assessment' => $scored,
            'percent' => $percent,
            'status' => $this->scoring->status($percent),
            'factors' => $this->results->factors($scored),
            'industry' => config('nadi.industries')[$umkm->industry] ?? '-',
            'age' => config('nadi.ages')[$umkm->age_bracket] ?? '-',
        ])->setPaper('a4');

        return $pdf->download('laporan-'.str($umkm->name)->slug().'.pdf');
    }
}
