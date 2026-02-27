<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'images',
        'category_id',
        'user_id',
        'is_published',
        'is_featured',
        'views',
    ];

    protected $casts = [
        'images' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * L'article appartient à une catégorie (ex: Actualités, Communiqués)
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * L'article est écrit par un utilisateur (Admin/Staff)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper pour récupérer l'image principale
     */
    public function getFeaturedImageAttribute(): string
    {
        return ($this->images && count($this->images) > 0)
            ? asset('storage/' . $this->images[0])
            : asset('https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=2070&auto=format&fit=crop');
    }
}
