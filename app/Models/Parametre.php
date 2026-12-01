<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parametre extends Model
{
    protected $table = 'parametres';

    protected $fillable = [
        'variante_id',
        'name',
        'role',
        'effect_if_increased',
        'starting_value',
        'position',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variante::class, 'variante_id');
    }
}
