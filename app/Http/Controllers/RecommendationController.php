<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use App\Services\ResultsService;
use App\Services\ScoringService;
use Inertia\Inertia;

class RecommendationController extends Controller
{
    public function __construct(
        private AssessmentService $assessments,
        private ResultsService $results,
        private ScoringService $scoring,
    ) {
    }

    public function __invoke()
    {
        $umkm = $this->ownUmkm();
        if (! $umkm) {
            return $this->withoutUmkm();
        }

        $scored = $this->assessments->latestScored($umkm);

        // Faktor paling lemah lebih dulu: itu yang perlu dikerjakan lebih awal.
        $factors = $scored ? collect($this->results->factors($scored))->sortBy('score')->values()->all() : [];
        $percent = $scored ? $this->scoring->percent($scored->total_score) : 0;

        return Inertia::render('Recommendations/Index', [
            'hasResult' => (bool) $scored,
            'provisional' => $scored && ! $scored->isFinished(),
            'percent' => $percent,
            'status' => $scored ? $this->scoring->status($percent) : null,
            'factors' => $factors,
        ]);
    }
}
