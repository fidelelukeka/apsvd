<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Gère une requête entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        // On vérifie si l'utilisateur est connecté ET si sa méthode isAdmin() renvoie true
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        // Si l'utilisateur est connecté mais pas admin, on peut personnaliser le message
        if ($user) {
            return redirect('/dashboard')->with('error', 'Désolé, cette zone est réservée aux administrateurs.');
        }

        // Sinon (non connecté), redirection vers la page de connexion
        return redirect()->route('login');
    }
}