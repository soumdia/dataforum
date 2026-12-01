<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoumissionCommentaire extends Model
{
    protected $table = 'soumission_commentaires';

    protected $fillable = [
        'soumission_id',
        'user_id',
        'decision',
        'body',
    ];

    public function soumission(): BelongsTo
    {
        return $this->belongsTo(Soumission::class, 'soumission_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
