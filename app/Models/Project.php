<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_code',
        'name',
        'slug',
        'description',
        'start_date',
        'end_date',
        'status', // ex: En cours, Terminé, En attente
        'budget',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Relation : Un projet contient plusieurs activités
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * Relation : Un projet peut avoir plusieurs bailleurs (Partners)
     * On utilise une table pivot 'partner_project'
     */
    public function funders(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class, 'partner_project')
                    ->withTimestamps();
    }

    /**
     * Helper pour calculer la durée restante ou totale
     */
    public function getDurationAttribute(): string
    {
        if ($this->start_date && $this->end_date) {
            return $this->start_date->format('d/m/Y') . ' au ' . $this->end_date->format('d/m/Y');
        }
        return "Durée non définie";
    }
}
