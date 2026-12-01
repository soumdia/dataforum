<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FicheRevision extends Model
{
    protected $fillable = [
        'fiche_id',
        'reviewer_id',
        'reviewer_name',
        'decision',
        'reason',
        'content_snapshot',
        'checklist',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'content_snapshot' => 'array',
            'checklist' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function getDecisionLabelAttribute(): string
    {
        return match ($this->decision) {
            'valider' => 'Publication',
            'corrections' => 'Corrections demandées',
            'modifiee' => 'Contenu modifié',
            default => $this->decision,
        };
    }

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
