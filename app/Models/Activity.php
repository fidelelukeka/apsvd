<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'images', // Champ JSON pour les 5 images
        'category_id',
        'event_date',
        'location',
        'user_id',
        'is_published',
        'is_featured',
        'views',
        'likes',
        'dislikes',
        'comments_count',
        'shares',
        'project_id', // Ajout du champ project_id pour la relation avec Project
    ];

    /**
     * Cast des attributs.
     * Très important pour transformer automatiquement le JSON de la base de données en tableau PHP.
     */
    protected $casts = [
        'images' => 'array',
        'event_date' => 'datetime',
        'is_published' => 'boolean',
        'views' => 'integer',
        'likes' => 'integer',
        'dislikes' => 'integer',
        'comments_count' => 'integer',
        'shares' => 'integer',
    ];

    /**
     * Relation avec la catégorie (Chaque activité appartient à une catégorie)
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation avec l'utilisateur (Auteur de la publication)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Assure-toi que ces deux relations existent dans Activity.php
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Dans Activity.php, ajoute 'project_id' dans $fillable et cette relation :
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Helper pour obtenir la première image du carousel comme miniature
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->images && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }

        return asset('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=2070&auto=format&fit=crop'); // Image par défaut si vide
    }
    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function likes() {
        return $this->hasMany(ActivityLike::class);
    }

    public function isLikedBy($user) {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
