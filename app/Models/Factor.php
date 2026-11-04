<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factor extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['id', 'name', 'description'];
}
