<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcours extends Model
{
    protected $fillable = [
        'slug',
        'problem_type',
        'title',
        'summary',
        'models',
        'metrics',
    ];

    protected function casts(): array
    {
        return [
            'models' => 'array',
            'metrics' => 'array',
        ];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ParcoursEtape::class)->orderBy('position');
    }

    public function progressions(): HasMany
    {
        return $this->hasMany(ParcoursProgression::class);
    }
}
