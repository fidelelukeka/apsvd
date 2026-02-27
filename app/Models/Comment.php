<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['content', 'user_id', 'activity_id'];

    // Relation vers l'activité
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    // Relation vers l'auteur du commentaire
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Automatisation du compteur
    protected static function booted()
    {
        static::created(function ($comment) {
            $comment->activity()->increment('comments_count');
        });

        static::deleted(function ($comment) {
            $comment->activity()->decrement('comments_count');
        });
    }
}
