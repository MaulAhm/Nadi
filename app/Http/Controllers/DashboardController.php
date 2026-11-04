<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Question;
use App\Models\Response;
use App\Models\Umkm;
use App\Services\AssessmentService;
use App\Services\ResultsService;
use App\Services\ScoringService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        private AssessmentService $assessments,
        private ResultsService $results,
        private ScoringService $scoring,
    ) {
    }

    public function __invoke()
    {
        $user = auth()->user();

        return Inertia::render('Dashboard', [
            ...($user->isAdmin() ? $this->globalView() : $this->umkmView($user->umkm)),
            'stats' => [
                'umkm' => Umkm::count(),
                'respondents' => Response::distinct('user_id')->count('user_id'),
                'factors' => count(config('nadi.factors')),
            ],
            'ranking' => config('nadi.show_ranking') ? $this->ranking() : null,
            'industry' => $this->distribution('industry', config('nadi.industries')),
            'age' => $this->distribution('age_bracket', config('nadi.ages')),
        ]);
    }

    private function umkmView(?Umkm $umkm): array
    {
        $base = ['scope' => 'umkm', 'umkm' => $umkm?->name, 'hasResult' => false];

        if (! $umkm) {
            return $base;
        }

        $current = $this->assessments->current($umkm);
        $scored = $this->assessments->latestScored($umkm);
        $progress = $this->assessments->progress($umkm, $current);

        if (! $scored) {
            return [...$base, 'progress' => $progress];
        }

        $factors = $this->results->factors($scored);
        $percent = $this->scoring->percent($scored->total_score);

        return [
            ...$base,
            'hasResult' => true,
            'provisional' => ! $scored->isFinished(),
            'progress' => $progress,
            'percent' => $percent,
            'status' => $this->scoring->status($percent),
            'factors' => array_values($factors),
            'weakest' => $this->results->weakest($factors),
        ];
    }

    /** Rata-rata seluruh asesmen yang sudah selesai. */
    private function globalView(): array
    {
        $avg = Assessment::where('status', 'selesai')->selectRaw(
            'AVG(total_score) as total, AVG(score_f1) as f1, AVG(score_f2) as f2, AVG(score_f3) as f3, AVG(score_f4) as f4, AVG(score_f5) as f5, AVG(score_f6) as f6'
        )->first();

        if (! $avg || $avg->total === null) {
            return ['scope' => 'global', 'umkm' => null, 'hasResult' => false];
        }

        $fake = new Assessment();
        for ($i = 1; $i <= 6; $i++) {
            $fake->{"score_f{$i}"} = $avg->{"f{$i}"};
        }
        $fake->total_score = $avg->total;

        $factors = $this->results->factors($fake);
        $percent = $this->scoring->percent((float) $avg->total);

        return [
            'scope' => 'global',
            'umkm' => null,
            'hasResult' => true,
            'provisional' => false,
            'percent' => $percent,
            'status' => $this->scoring->status($percent),
            'factors' => array_values($factors),
            'weakest' => $this->results->weakest($factors),
        ];
    }

    private function ranking(): array
    {
        $rows = fn (string $dir) => DB::table('assessments')
            ->join('umkm', 'umkm.id', '=', 'assessments.umkm_id')
            ->where('assessments.status', 'selesai')
            ->groupBy('umkm.id', 'umkm.name')
            ->selectRaw('umkm.name as name, AVG(assessments.total_score) as score')
            ->orderBy('score', $dir)
            ->limit(3)
            ->get()
            ->map(fn ($r) => ['name' => $r->name, 'percent' => $this->scoring->percent((float) $r->score)])
            ->all();

        return ['top' => $rows('desc'), 'bottom' => $rows('asc')];
    }

    private function distribution(string $column, array $labels): array
    {
        $counts = Umkm::selectRaw("{$column} as k, COUNT(*) as n")->groupBy($column)->pluck('n', 'k');

        return collect($labels)
            ->map(fn ($label, $key) => ['label' => $label, 'count' => (int) ($counts[$key] ?? 0)])
            ->values()
            ->all();
    }
}
