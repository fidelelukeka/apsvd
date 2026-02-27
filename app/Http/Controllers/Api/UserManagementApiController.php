<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserManagementApiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', User::class);
        return response()->json(User::withTrashed()->paginate(15));
    }

    public function updateRole(Request $request, User $user)
    {
        $this->authorize('updateRole', User::class);
        $request->validate(['role' => 'required|in:admin,editor,user']);

        $user->update(['role' => $request->role]);
        return response()->json(['message' => 'Rôle mis à jour', 'user' => $user]);
    }

    public function disable(User $user)
    {
        $this->authorize('delete', $user);

        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Auto-désactivation interdite'], 403);
        }

        $user->delete();
        return response()->json(['message' => 'Utilisateur désactivé']);
    }
}
