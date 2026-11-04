<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use App\Services\ResultsService;
use App\Services\ScoringService;
use Inertia\Inertia;

class FactorController extends Controller
{
    public function __construct(
        private AssessmentService $assessments,
        private ResultsService $results,
        private ScoringService $scoring,
    ) {
    }

    public function index()
    {
        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $scored = $this->assessments->latestScored($umkm);

        return Inertia::render('Factors/Index', [
            'hasResult' => (bool) $scored,
            'provisional' => $scored && ! $scored->isFinished(),
            'percent' => $scored ? $this->scoring->percent($scored->total_score) : 0,
            'factors' => $scored ? array_values($this->results->factors($scored)) : [],
        ]);
    }

    public function show(int $factor)
    {
        abort_unless(isset(config('nadi.factors')[$factor]), 404);

        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $scored = $this->assessments->latestScored($umkm);
        if (! $scored) {
            return redirect()->route('factors.index')->with('error', 'Belum ada hasil asesmen untuk usaha Anda.');
        }

        return Inertia::render('Factors/Show', [
            'factor' => $this->results->factors($scored)[$factor],
            'items' => $this->results->factorDetail($scored, $factor),
            'provisional' => ! $scored->isFinished(),
        ]);
    }
}
