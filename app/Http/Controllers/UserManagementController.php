<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    use AuthorizesRequests;

    /**
     * Liste tous les utilisateurs (y compris les désactivés/supprimés)
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);
        $users = User::withTrashed()->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Créer un utilisateur et envoyer l'email de confirmation/bienvenue
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role'  => 'required|in:admin,editor,user',
        ]);

        // On génère un mot de passe aléatoire provisoire
        $temporaryPassword = Str::random(12);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($temporaryPassword),
        ]);

        // Déclenche l'événement de Laravel pour envoyer l'email de vérification standard
        event(new Registered($user));

        // Optionnel : Envoyer un lien de réinitialisation pour qu'il choisisse son mot de passe
        $token = Password::createToken($user);
        // $user->sendWelcomeNotification($token); // Nécessite une notification personnalisée

        return back()->with('success', "Utilisateur créé. Un email de vérification a été envoyé à {$user->email}.");
    }

    /**
     * Modifier le rôle d'un utilisateur
     */
    public function updateRole(Request $request, User $user)
    {
        $this->authorize('updateRole', User::class);

        $request->validate(['role' => 'required|in:admin,editor,user']);

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        // Audit simple : vous pouvez créer un modèle AuditLog pour cela
        // AuditLog::log(auth()->user(), "Changement rôle de {$user->name}: {$oldRole} -> {$user->role}");

        return back()->with('success', "Le rôle de {$user->name} est désormais {$user->role}.");
    }

    /**
     * Désactiver un utilisateur (Soft Delete)
     * L'utilisateur ne pourra plus se connecter si vous vérifiez 'deleted_at' au login.
     */
    public function disable(User $user)
    {
        $this->authorize('delete', $user);

        if ($user->id === Auth::id()) {
            return back()->with('error', "Vous ne pouvez pas vous désactiver vous-même.");
        }

        $user->delete(); // Remplit la colonne softDeletes 'deleted_at'

        return back()->with('success', "Le compte de {$user->name} a été désactivé.");
    }

    /**
     * Réactiver un utilisateur (Restore)
     */
    public function restore($id)
    {
        $this->authorize('update', User::class);

        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return back()->with('success', "Le compte de {$user->name} a été réactivé.");
    }

    /**
     * Suppression définitive (Force Delete)
     */
    public function forceDestroy($id)
    {
        $this->authorize('delete', User::class);

        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();

        return back()->with('success', "L'utilisateur a été définitivement supprimé de la base de données.");
    }
}
