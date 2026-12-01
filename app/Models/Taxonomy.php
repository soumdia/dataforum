<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Taxonomy extends Model
{
    protected $table = 'taxonomies';

    protected $fillable = ['type', 'name', 'slug'];

    public function fiches(): BelongsToMany
    {
        return $this->belongsToMany(Fiche::class, 'fiche_taxonomy');
    }
}
