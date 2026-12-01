<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Journal d’activité : qui a validé quel compte ou quel article, et quand.
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = [
        'compte.valide' => 'Compte validé',
        'compte.refuse' => 'Compte refusé',
        'compte.suspendu' => 'Compte suspendu',
        'compte.reactive' => 'Compte réactivé',
        'comite.nomme' => 'Nommé au comité',
        'comite.retire' => 'Retiré du comité',
        'comite.domaines' => 'Domaines du comité modifiés',
        'soumission.valider' => 'Contribution validée',
        'soumission.corrections' => 'Corrections demandées',
        'soumission.refuser' => 'Contribution refusée',
        'fiche.publier' => 'Fiche publiée',
        'fiche.corrections' => 'Corrections demandées sur une fiche',
        'fiche.modifier' => 'Fiche modifiée',
        'fiche.mise_en_avant' => 'Fiche mise en avant',
        'fiche.retrait_mise_en_avant' => 'Fiche retirée de la une',
        'signalement.traite' => 'Signalement corrigé',
        'signalement.rejete' => 'Signalement classé sans suite',
    ];

    protected $fillable = [
        'actor_id',
        'actor_name',
        'action',
        'subject_type',
        'subject_id',
        'subject_label',
        'description',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public static function record(string $action, ?Model $subject = null, ?string $label = null, ?string $description = null): self
    {
        $actor = auth()->user();

        return self::create([
            'actor_id' => $actor?->getKey(),
            'actor_name' => $actor?->name,
            'action' => $action,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'subject_label' => $label,
            'description' => $description,
        ]);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function getActionLabelAttribute(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }
}
