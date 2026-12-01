<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ParcoursProgression extends Model
{
    protected $fillable = [
        'user_id',
        'parcours_id',
        'answers',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function parcours(): BelongsTo
    {
        return $this->belongsTo(Parcours::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function completedSteps(): BelongsToMany
    {
        return $this->belongsToMany(ParcoursEtape::class, 'parcours_progression_etape')
            ->withPivot('completed_at')
            ->withTimestamps();
    }
}
