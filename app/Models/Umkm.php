<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Umkm extends Model
{
    protected $table = 'umkm';
    protected $fillable = ['name', 'industry', 'age_bracket', 'owner_id'];

    public function members(): HasMany
    {
        return $this->hasMany(User::class, 'umkm_id');
    }

    public function employees(): HasMany
    {
        return $this->members()->where('role', 'employee');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function latestFinished(): HasOne
    {
        return $this->hasOne(Assessment::class)->where('status', 'selesai')->latestOfMany();
    }
}
