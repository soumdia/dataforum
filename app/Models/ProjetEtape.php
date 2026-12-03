<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetEtape extends Model
{
    protected $table = 'projet_etapes';

    protected $fillable = [
        'projet_id',
        'position',
        'title',
        'goal',
        'interpretation',
        'python_code',
        'python_output',
        'python_figure',
        'r_code',
        'r_output',
        'r_figure',
        'figure_alt',
        'fiche_slugs',
    ];

    protected function casts(): array
    {
        return ['fiche_slugs' => 'array'];
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }
}
