<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Soumission extends Model
{
    public const STATUS_PENDING = 'en_attente';

    public const STATUS_CORRECTIONS = 'a_corriger';

    public const STATUS_PUBLISHED = 'publiee';

    public const STATUS_REJECTED = 'refusee';

    protected $table = 'soumissions';

    protected $fillable = [
        'author_id',
        'target_fiche_id',
        'domain_taxonomy_id',
        'published_fiche_id',
        'reviewed_by',
        'type',
        'title',
        'content',
        'status',
        'privacy_confirmed_at',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'privacy_confirmed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Taxonomy::class, 'domain_taxonomy_id');
    }

    public function targetFiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class, 'target_fiche_id');
    }

    public function publishedFiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class, 'published_fiche_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(SoumissionCommentaire::class, 'soumission_id')->orderBy('created_at');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'En attente',
            self::STATUS_CORRECTIONS => 'Corrections demandées',
            self::STATUS_PUBLISHED => 'Publiée',
            self::STATUS_REJECTED => 'Refusée',
            default => 'Inconnu',
        };
    }
}
