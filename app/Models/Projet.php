<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projet extends Model
{
    public const PROBLEM_TYPES = [
        'regression' => 'Régression',
        'classification' => 'Classification',
        'segmentation' => 'Segmentation',
        'prevision' => 'Prévision',
        'statistique' => 'Analyse statistique',
    ];

    public const LEVELS = [
        'debutant' => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance' => 'Avancé',
    ];

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'context',
        'objective',
        'dataset',
        'problem_type',
        'level',
        'duration_minutes',
        'skills',
        'conclusion',
        'next_steps',
        'tested_versions',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'next_steps' => 'array',
            'tested_versions' => 'array',
        ];
    }

    public function etapes(): HasMany
    {
        return $this->hasMany(ProjetEtape::class)->orderBy('position');
    }

    public function getProblemTypeLabelAttribute(): string
    {
        return self::PROBLEM_TYPES[$this->problem_type] ?? $this->problem_type;
    }

    public function getLevelLabelAttribute(): string
    {
        return self::LEVELS[$this->level] ?? $this->level;
    }

    /**
     * Script complet d'un langage, toutes étapes enchaînées, prêt à être exécuté.
     */
    public function fullScript(string $language): string
    {
        $comment = '#';
        $blocks = $this->etapes->map(function (ProjetEtape $etape) use ($language, $comment): string {
            $code = $language === 'r' ? $etape->r_code : $etape->python_code;

            return $comment.' ==== Étape '.$etape->position.' : '.$etape->title." ====\n".$code;
        });

        $header = $comment.' Data Forum : projet « '.$this->title.' »'."\n"
            .$comment.' Jeu de données : '.$this->dataset.' (à placer dans le même dossier que ce script)'."\n\n";

        return $header.$blocks->implode("\n\n")."\n";
    }
}
