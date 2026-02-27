<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // <--- Import important

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'website_url',
        'sort_order',
        'is_active',
    ];

    /**
     * Relation : Un partenaire (bailleur) peut financer plusieurs projets
     */
    public function projects(): BelongsToMany
    {
        // On précise la table pivot 'partner_project' pour être cohérent avec le modèle Project
        return $this->belongsToMany(Project::class, 'partner_project')
                    ->withTimestamps();
    }

    /**
     * Helper pour l'URL du logo
     */
    public function getLogoUrlAttribute(): string
    {
        return asset('storage/' . $this->logo);
    }
}
