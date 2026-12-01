<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FicheReport extends Model
{
    public const KINDS = [
        'erreur' => 'Erreur dans le code ou le texte',
        'obsolete' => 'Contenu obsolète (version, fonction dépréciée)',
        'peu_clair' => 'Explication peu claire',
        'autre' => 'Autre problème',
    ];

    public const SECTIONS = [
        'principe' => 'Le principe',
        'usages' => 'Quand l’utiliser',
        'code' => 'Code et variantes',
        'parametres' => 'Paramètres',
        'resultats' => 'Lire les résultats',
        'erreurs' => 'Erreurs fréquentes',
        'suite' => 'Et ensuite ?',
        'autre' => 'Autre partie',
    ];

    public const STATUSES = [
        'ouvert' => 'À traiter',
        'traite' => 'Corrigé',
        'rejete' => 'Sans suite',
    ];

    protected $fillable = [
        'fiche_id',
        'user_id',
        'kind',
        'section',
        'message',
        'status',
        'handled_by',
        'handled_at',
        'resolution_note',
    ];

    protected function casts(): array
    {
        return [
            'handled_at' => 'datetime',
        ];
    }

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->where('status', 'ouvert');
    }

    public function getKindLabelAttribute(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }

    public function getSectionLabelAttribute(): string
    {
        return self::SECTIONS[$this->section] ?? $this->section;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
