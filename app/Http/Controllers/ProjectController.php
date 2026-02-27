<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Project;
use App\Models\Activity;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Liste des projets pour l'administration.
     */
    public function index()
    {
        // 1. On récupère les projets avec le compte des activités pour un aperçu rapide
        // 2. On pré-charge les bailleurs (funders) pour éviter le problème de performance N+1
        // 3. On trie par date de création (latest) et on segmente par 10
        $projects = Project::withCount('activities')
            ->with('funders')
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Garde les paramètres d'URL (utile lors des tris/filtres)

        // Retourne la vue avec les données paginées
        return view('projects.index', compact('projects'));
    }

    public function adminIndex()
{
    // Récupération des projets avec le compte des activités
    $projects = Project::withCount('activities')
        ->latest()
        ->paginate(15);

    // Statistiques basées sur tes nouveaux statuts
    $stats = [
        'total_budget' => Project::sum('budget'),
        'active'       => Project::where('status', 'active')->count(),
        'completed'    => Project::where('status', 'completed')->count(),
        'on_hold'      => Project::where('status', 'on_hold')->count(),
        'planned'      => Project::where('status', 'planned')->count(),
    ];

    return view('admin.projects.index', compact('projects', 'stats'));
}

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $partners = Partner::where('is_active', true)->orderBy('name')->get();
        return view('admin.projects.create', compact('partners'));
    }

    /**
     * Enregistrement du projet et de ses bailleurs.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code' => 'required|unique:projects,project_code',
            'name'         => 'required|string|max:255',
            'status'       => 'required|string',
            'budget'       => 'nullable|numeric',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date',
            'partners'     => 'nullable|array', // On reçoit un tableau d'IDs
            'partners.*'   => 'exists:partners,id',
        ]);

        // 1. Création du projet
        $validated['slug'] = Str::slug($request->name);
        $project = Project::create($validated);

        // 2. Attachement des partenaires (Table pivot)
        if ($request->has('partners')) {
            $project->funders()->attach($request->partners);
        }

        return redirect()->route('admin.projects.index')
                        ->with('success', 'Le projet a été créé avec succès.');
    }
    /**
     * Formulaire d'édition.
     */
    public function edit(Project $project)
    {
        $partners = Partner::where('is_active', true)->orderBy('name')->get();

        // IDs des bailleurs déjà liés pour pré-cocher les checkbox/select
        $selectedPartners = $project->funders->pluck('id')->toArray();

        return view('admin.projects.edit', compact('project', 'partners', 'selectedPartners'));
    }

    /**
     * Mise à jour du projet.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'project_code' => 'required|unique:projects,project_code,' . $project->id,
            'name'         => 'required|string|max:255',
            'status'       => 'required|string',
            'budget'       => 'nullable|numeric',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date',
            'partners'     => 'nullable|array',
            'partners.*'   => 'exists:partners,id',
        ]);

        // Générer un nouveau slug si le nom a changé
        if ($project->name !== $request->name) {
            $validated['slug'] = Str::slug($request->name);
        }

        // 1. Mise à jour des données de base
        $project->update($validated);

        // 2. Synchronisation des partenaires (Table pivot)
        // sync() va supprimer les anciens liens et mettre uniquement ceux cochés
        $project->funders()->sync($request->partners ?? []);

        return redirect()->route('admin.projects.index')
                        ->with('success', 'Le projet a été mis à jour avec succès.');
    }

    /**
     * Suppression (Soft Delete).
     */
    public function destroy(Project $project)
    {
        // On vérifie s'il y a des activités liées avant de supprimer (optionnel)
        if ($project->activities()->count() > 0) {
            return back()->with('error', "Impossible de supprimer ce projet car il contient des activités liées.");
        }

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', "Le projet a été placé dans la corbeille.");
    }
}
