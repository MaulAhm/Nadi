<?php

namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Mesin skor. Murni (tanpa akses database) supaya mudah diuji.
 *
 * Alur: nilai mentah per responden -> rata-rata per pertanyaan -> konversi
 * pertanyaan skala 3 ke skala 5 -> rata-rata per faktor -> rata-rata total.
 */
class ScoringService
{
    /** Skala 1-3 menjadi 1-5: ((raw - 1) / 2) * 4 + 1 */
    public function toFivePoint(float $raw, int $scale): float
    {
        return $scale === 3 ? (($raw - 1) / 2) * 4 + 1 : $raw;
    }

    /**
     * @param iterable<array{code:string,factor_id:int,scale:int,value:int|float}> $rows
     *        satu baris per jawaban per responden
     * @return array{factors: array<int, float|null>, total: float|null, band: string|null}
     */
    public function score(iterable $rows): array
    {
        $perQuestion = [];
        foreach ($rows as $r) {
            $perQuestion[$r['code']]['factor'] = (int) $r['factor_id'];
            $perQuestion[$r['code']]['scale'] = (int) $r['scale'];
            $perQuestion[$r['code']]['values'][] = (float) $r['value'];
        }

        $byFactor = array_fill_keys(array_keys(config('nadi.factors')), []);
        foreach ($perQuestion as $q) {
            $avg = array_sum($q['values']) / count($q['values']);
            $byFactor[$q['factor']][] = $this->toFivePoint($avg, $q['scale']);
        }

        // Faktor tanpa jawaban bernilai null, bukan 1, agar tidak menurunkan skor total.
        $factors = array_map(
            fn (array $v) => $v ? round(array_sum($v) / count($v), 2) : null,
            $byFactor
        );

        $present = array_filter($factors, fn ($v) => $v !== null);
        $total = $present ? round(array_sum($present) / count($present), 2) : null;

        return ['factors' => $factors, 'total' => $total, 'band' => $total === null ? null : $this->band($total)];
    }

    /** Kategori pada skala 1-5. */
    public function band(float $score): string
    {
        return match (true) {
            $score <= config('nadi.band_low_max') => 'kurang',
            $score <= config('nadi.band_mid_max') => 'cukup',
            default => 'baik',
        };
    }

    /** Skor 1-5 menjadi persen 0-100. */
    public function percent(?float $score): int
    {
        return (int) round(($score ?? 0) * 20);
    }

    /** Label status pada skala 0-100. */
    public function status(int $percent): string
    {
        return match (true) {
            $percent >= config('nadi.status_good_min') => 'baik',
            $percent >= config('nadi.status_fair_min') => 'cukup',
            default => 'kurang',
        };
    }

    /** id faktor dengan skor terendah (null jika belum ada skor). */
    public function weakestFactor(array $factorScores): ?int
    {
        $present = array_filter($factorScores, fn ($v) => $v !== null);
        if (! $present) {
            return null;
        }
        asort($present);
        return (int) array_key_first($present);
    }
}
