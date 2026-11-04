<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $fillable = [
        'umkm_id', 'status', 'owner_done',
        'score_f1', 'score_f2', 'score_f3', 'score_f4', 'score_f5', 'score_f6',
        'total_score', 'band', 'started_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'owner_done' => 'boolean',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'total_score' => 'float',
            'score_f1' => 'float', 'score_f2' => 'float', 'score_f3' => 'float',
            'score_f4' => 'float', 'score_f5' => 'float', 'score_f6' => 'float',
        ];
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    public function isFinished(): bool
    {
        return $this->status === 'selesai';
    }

    /** @return array<int, float|null> factor id => skor 1-5 */
    public function factorScores(): array
    {
        $out = [];
        for ($i = 1; $i <= 6; $i++) {
            $out[$i] = $this->{"score_f{$i}"};
        }
        return $out;
    }
}
