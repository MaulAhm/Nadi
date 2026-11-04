<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Question;
use App\Models\Recommendation;
use Illuminate\Support\Facades\DB;

/** Menyusun data hasil (per faktor, rekomendasi, subindikator) untuk halaman dan PDF. */
class ResultsService
{
    public function __construct(private ScoringService $scoring)
    {
    }

    /**
     * Satu entri per faktor, urutan faktor 1-6.
     *
     * @return array<int, array<string, mixed>>
     */
    public function factors(Assessment $assessment): array
    {
        $recs = Recommendation::all()->keyBy(fn ($r) => $r->factor_id.'|'.$r->band);
        $out = [];

        foreach (config('nadi.factors') as $id => $meta) {
            $score = $assessment->{"score_f{$id}"};
            $band = $score === null ? null : $this->scoring->band((float) $score);
            $rec = $band ? $recs->get($id.'|'.$band) : null;

            $out[$id] = [
                'id' => $id,
                'name' => $meta['name'],
                'desc' => $meta['desc'],
                'score' => $score === null ? null : round((float) $score, 2),
                'percent' => $this->scoring->percent($score === null ? null : (float) $score),
                'band' => $band,
                'recommendation' => $rec ? [
                    'headline' => $rec->headline,
                    'insight' => $rec->insight,
                    'actions' => $rec->actions,
                ] : null,
            ];
        }

        return $out;
    }

    /** Faktor terlemah beserta rekomendasinya, atau null jika belum ada skor. */
    public function weakest(array $factors): ?array
    {
        $scores = array_map(fn ($f) => $f['score'], $factors);
        $id = $this->scoring->weakestFactor($scores);

        return $id ? $factors[$id] : null;
    }

    /** Rincian per pertanyaan untuk satu faktor. */
    public function factorDetail(Assessment $assessment, int $factorId): array
    {
        $questions = Question::where('factor_id', $factorId)->orderBy('position')->get();

        $averages = DB::table('responses')
            ->where('assessment_id', $assessment->id)
            ->whereIn('question_code', $questions->pluck('code'))
            ->groupBy('question_code')
            ->selectRaw('question_code, AVG(value) as avg_value, COUNT(*) as n')
            ->get()
            ->keyBy('question_code');

        $items = [];
        foreach ($questions as $q) {
            $row = $averages->get($q->code);
            if (! $row) {
                continue;
            }
            $score = round($this->scoring->toFivePoint((float) $row->avg_value, (int) $q->scale), 2);
            $items[] = [
                'code' => $q->code,
                'text' => $q->text,
                'score' => $score,
                'level' => $score >= 3.75 ? 'tinggi' : ($score >= 2.5 ? 'sedang' : 'rendah'),
                'respondents' => (int) $row->n,
            ];
        }

        return $items;
    }
}
