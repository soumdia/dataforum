<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FicheLink extends Model
{
    protected $table = 'liens_fiches';

    protected $fillable = ['fiche_id', 'related_fiche_id', 'type', 'position'];

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class, 'fiche_id');
    }

    public function relatedFiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class, 'related_fiche_id');
    }
}
