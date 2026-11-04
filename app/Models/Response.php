<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = ['assessment_id', 'user_id', 'question_code', 'value'];
}
