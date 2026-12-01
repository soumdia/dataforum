<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class GlossaryTerm extends Model
{
    protected $fillable = [
        'term',
        'slug',
        'definition',
        'synonyms',
    ];

    protected function casts(): array
    {
        return [
            'synonyms' => 'array',
        ];
    }

    public function fiches(): BelongsToMany
    {
        return $this->belongsToMany(Fiche::class, 'fiche_glossary_term')
            ->orderBy('fiches.title');
    }
}
