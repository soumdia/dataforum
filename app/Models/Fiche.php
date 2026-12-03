<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Scout\Searchable;

class Fiche extends Model
{
    use Searchable;

    protected $table = 'fiches';

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'principle',
        'when_to_use',
        'when_to_avoid',
        'result_reading',
        'report_sentence',
        'common_errors',
        'level',
        'status',
        'reviewed_at',
        'featured_at',
        'program_part',
        'visualization',
        'code_executed',
    ];

    protected function casts(): array
    {
        return [
            'when_to_use' => 'array',
            'when_to_avoid' => 'array',
            'common_errors' => 'array',
            'reviewed_at' => 'datetime',
            'featured_at' => 'datetime',
            'code_executed' => 'boolean',
        ];
    }

    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'debutant' => 'Débutant',
            'intermediaire' => 'Intermédiaire',
            'avance' => 'Avancé',
            default => ucfirst($this->level),
        };
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'publie');
    }

    public function shouldBeSearchable(): bool
    {
        return $this->status === 'publie';
    }

    public function toSearchableArray(): array
    {
        $taxonomies = $this->taxonomies;
        $variants = $this->variants;

        return [
            'title' => $this->title,
            'summary' => $this->summary,
            'principle' => $this->principle,
            'when_to_use' => implode(' ', $this->when_to_use ?? []),
            'when_to_avoid' => implode(' ', $this->when_to_avoid ?? []),
            'result_reading' => $this->result_reading,
            'report_sentence' => $this->report_sentence,
            'common_errors' => implode(' ', $this->common_errors ?? []),
            'program_part' => $this->program_part,
            'languages' => $variants->pluck('language')->unique()->values()->all(),
            'libraries' => $variants->flatMap(fn (Variante $variant): array => $variant->libraries ?? [])
                ->unique()
                ->values()
                ->all(),
            'language_libraries' => $variants->flatMap(fn (Variante $variant): array => collect($variant->libraries ?? [])
                ->map(fn (string $library): string => "{$variant->language}|{$library}")
                ->all())
                ->unique()
                ->values()
                ->all(),
            'steps' => $taxonomies->where('type', 'etape')->pluck('slug')->values()->all(),
            'objectives' => $taxonomies->where('type', 'objectif')->pluck('slug')->values()->all(),
            'taxonomy_terms' => $taxonomies->pluck('name')->values()->all(),
            'level' => $this->level,
            'verified' => $this->reviewed_at !== null && (bool) ($this->code_executed ?? true),
            'reviewed_at' => $this->reviewed_at?->timestamp,
        ];
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class, 'fiche_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_fiches');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(Variante::class, 'fiche_id')->orderBy('position');
    }

    public function taxonomies(): BelongsToMany
    {
        return $this->belongsToMany(Taxonomy::class, 'fiche_taxonomy');
    }

    public function glossaryTerms(): BelongsToMany
    {
        return $this->belongsToMany(GlossaryTerm::class, 'fiche_glossary_term')
            ->orderBy('term');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(FicheRevision::class)->latest('reviewed_at');
    }

    public function latestRevision(): HasOne
    {
        return $this->hasOne(FicheRevision::class)->latestOfMany('reviewed_at');
    }

    public function previousFiches(): BelongsToMany
    {
        return $this->linkedFiches('precedente');
    }

    public function nextFiches(): BelongsToMany
    {
        return $this->linkedFiches('suivante');
    }

    public function alternativeFiches(): BelongsToMany
    {
        return $this->linkedFiches('alternative');
    }

    private function linkedFiches(string $type): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'liens_fiches', 'fiche_id', 'related_fiche_id')
            ->wherePivot('type', $type)
            ->withPivot('position')
            ->orderByPivot('position');
    }
}
