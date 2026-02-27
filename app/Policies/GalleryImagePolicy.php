<?php

namespace App\Policies;

use App\Models\GalleryImage;
use App\Models\User;

class GalleryImagePolicy
{
    public function viewAny(?User $user): bool
    {
        return true; 
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'editor']);
    }

    public function delete(User $user, GalleryImage $galleryImage): bool
    {
        return $user->isAdmin() || $user->id === $galleryImage->user_id;
    }
}
