<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir la liste des utilisateurs.
     * Seul l'Admin peut voir la liste complète (Audit/Gestion).
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut voir un profil spécifique.
     */
    public function view(User $user, User $model): bool
    {
        // Un admin peut tout voir, un utilisateur ne voit que son propre profil
        return $user->isAdmin() || $user->id === $model->id;
    }

    /**
     * Déterminer si l'utilisateur peut créer d'autres utilisateurs.
     * (Le SuperAdmin crée les éditeurs ou autres admins).
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut modifier un autre utilisateur.
     */
    public function update(User $user, User $model): bool
    {
        // Seul l'admin peut modifier les autres, ou l'utilisateur lui-même (nom/email)
        return $user->isAdmin() || $user->id === $model->id;
    }

    /**
     * Déterminer si l'utilisateur peut changer le RÔLE d'un utilisateur.
     * Action critique réservée au SuperAdmin.
     */
    public function updateRole(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Déterminer si l'utilisateur peut supprimer (Soft Delete) un compte.
     */
    public function delete(User $user, User $model): bool
    {
        // Empêcher de se supprimer soi-même par erreur
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Déterminer si l'utilisateur peut voir les logs d'audit.
     */
    public function viewAudit(User $user): bool
    {
        return $user->isAdmin();
    }
}
