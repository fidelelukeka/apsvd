<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role' // 'admin', 'editor', 'user'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * Vérifie si l'utilisateur est un administrateur.
     * Le SuperAdmin a tous les pouvoirs via les Gates.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si l'utilisateur est un éditeur.
     */
    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    // --- RELATIONS POUR L'AUDIT ET LE CONTENU ---

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function uploads()
    {
        return $this->hasMany(GalleryImage::class);
    }
}
