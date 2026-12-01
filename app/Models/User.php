<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'organization',
        'motivation',
        'account_status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'theme',
        'preferred_language',
        'explanation_level',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->account_status === 'valide'
            && $this->hasVerifiedEmail()
            && $this->hasRole('admin');
    }

    public function parcoursProgressions(): HasMany
    {
        return $this->hasMany(ParcoursProgression::class);
    }

    /**
     * Domaines de compétence d’un membre du comité.
     */
    public function committeeDomains(): BelongsToMany
    {
        return $this->belongsToMany(Taxonomy::class, 'committee_domains');
    }

    public function favoriteFiches(): BelongsToMany
    {
        return $this->belongsToMany(Fiche::class, 'favorite_fiches')->withTimestamps();
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }
}
