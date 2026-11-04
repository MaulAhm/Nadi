<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'code';
    protected $keyType = 'string';
    protected $fillable = ['code', 'factor_id', 'text', 'target_role', 'scale', 'option_set', 'position'];

    /** Pilihan jawaban: value mentah => label. */
    public function options(): array
    {
        return match ($this->option_set) {
            'yesno'   => [['value' => 1, 'label' => 'Tidak'], ['value' => 2, 'label' => 'Sedang proses'], ['value' => 3, 'label' => 'Ya']],
            'capital' => [['value' => 1, 'label' => 'Modal sendiri'], ['value' => 2, 'label' => 'Keluarga'], ['value' => 3, 'label' => 'Bank atau kredit']],
            default   => [
                ['value' => 1, 'label' => 'Sangat tidak setuju'],
                ['value' => 2, 'label' => 'Tidak setuju'],
                ['value' => 3, 'label' => 'Ragu-ragu'],
                ['value' => 4, 'label' => 'Setuju'],
                ['value' => 5, 'label' => 'Sangat setuju'],
            ],
        };
    }
}
