<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExplicationBloc extends Model
{
    protected $table = 'explications_blocs';

    protected $fillable = [
        'variante_id',
        'title',
        'explanation',
        'line_start',
        'line_end',
        'position',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variante::class, 'variante_id');
    }
}
