<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Variante extends Model
{
    protected $table = 'variantes';

    protected $fillable = [
        'fiche_id',
        'slug',
        'language',
        'libraries',
        'code',
        'sample_output',
        'target_versions',
        'tested_versions',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'libraries' => 'array',
            'target_versions' => 'array',
            'tested_versions' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(static function (self $variante): void {
            $fiche = $variante->fiche;

            if ($fiche?->shouldBeSearchable()) {
                $fiche->searchable();
            }
        });

        static::deleted(static function (self $variante): void {
            $fiche = $variante->fiche;

            if ($fiche?->shouldBeSearchable()) {
                $fiche->searchable();
            }
        });
    }

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class, 'fiche_id');
    }

    public function explanations(): HasMany
    {
        return $this->hasMany(ExplicationBloc::class, 'variante_id')->orderBy('position');
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(Parametre::class, 'variante_id')->orderBy('position');
    }
}
