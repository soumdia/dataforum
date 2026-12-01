<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParcoursEtape extends Model
{
    protected $table = 'parcours_etapes';

    protected $fillable = [
        'fiche_id',
        'position',
        'title',
        'description',
    ];

    public function parcours(): BelongsTo
    {
        return $this->belongsTo(Parcours::class);
    }

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class);
    }
}
