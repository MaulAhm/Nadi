<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    public $timestamps = false;
    protected $fillable = ['factor_id', 'band', 'headline', 'insight', 'actions'];

    protected function casts(): array
    {
        return ['actions' => 'array'];
    }
}
