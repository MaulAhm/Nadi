<?php

namespace App\Jobs;

use App\Models\Assessment;
use App\Services\ScoringService;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendAssessmentWebhook
{
    use Dispatchable;

    public function __construct(private int $assessmentId) {}

    public function handle(ScoringService $scoring): void
    {
        $url = config('nadi.webhook.url');
        $a = Assessment::with('umkm')->find($this->assessmentId);

        if (! $url || ! $a) {
            return;
        }

        $payload = [
            'event' => 'assessment.finished',
            'umkm' => $a->umkm->name,
            'industry' => config('nadi.industries')[$a->umkm->industry] ?? null,
            'score' => $scoring->percent($a->total_score),
            'band' => $a->band,
            'factors' => collect(config('nadi.factors'))->map(fn ($f, $id) => [
                'name' => $f['name'],
                'score' => $scoring->percent($a->{"score_f{$id}"}),
            ])->values(),
            'finished_at' => $a->finished_at?->toIso8601String(),
        ];

        try {
            Http::timeout(5)
                ->withHeaders(['X-Nadi-Secret' => config('nadi.webhook.secret')])
                ->post($url, $payload)
                ->throw();
        } catch (\Throwable $e) {
            // Gagal kirim tidak boleh mengganggu pengguna; cukup dicatat.
            Log::warning('Webhook n8n gagal: '.$e->getMessage());
        }
    }
}