<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Activity;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Project; // Ajout du modèle Project

class ActivityController extends Controller
{
    /**
     * Affiche la liste des activités (Frontend)
     */
    public function index(Request $request)
    {
        // On charge aussi la relation 'project'
        $query = Activity::with(['author', 'category', 'project'])
            ->where('is_published', true)
            ->latest();

        // Filtrage par catégorie
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // NOUVEAU : Filtrage par projet si présent dans l'URL (?project=code)
        if ($request->has('project')) {
            $query->whereHas('project', function($q) use ($request) {
                $q->where('project_code', $request->project);
            });
        }

        $activities = $query->paginate(9);
        $categories = Category::has('activities')->get();

        // Optionnel : Récupérer les projets actifs pour un filtre dans la vue
        $projects = Project::whereHas('activities')->get();

        return view('activities.index', compact('activities', 'categories', 'projects'));
    }

    /**
     * Affiche une activité spécifique
     */
    public function show($slug)
    {
        // On charge 'project' et les 'funders' (bailleurs) du projet
        $activity = Activity::with(['author', 'category', 'comments.user', 'project.funders'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $activity->increment('views');

        // Navigation : Précédente
        $previousActivity = Activity::where('is_published', true)
            ->where('id', '<', $activity->id)
            ->orderBy('id', 'desc')
                ->first();

        // Navigation : Suivante
        $nextActivity = Activity::where('is_published', true)
            ->where('id', '>', $activity->id)
            ->orderBy('id', 'asc')
            ->first();

        // Activités similaires (même catégorie ou même projet)
        $relatedActivities = Activity::where('is_published', true)
            ->where('id', '!=', $activity->id)
            ->where(function($q) use ($activity) {
                $q->where('category_id', $activity->category_id)
                ->orWhere('project_id', $activity->project_id)
                ->orWhere('location', $activity->location);
            })
            /* 1. On garde la priorité par pertinence */
            ->orderByRaw("CASE
                WHEN category_id = ? AND location = ? THEN 1
                WHEN category_id = ? THEN 2
                WHEN location = ? THEN 3
                ELSE 4 END",
                [$activity->category_id, $activity->location, $activity->category_id, $activity->location]
            )
            /* 2. On prend un pool plus large (ex: 10 activités pertinentes) */
            ->take(20)
            ->get()
            /* 3. On mélange ce pool et on ne garde que les 3 finales */
            ->shuffle()
            ->take(6);

        return view('activities.show', compact(
            'activity',
            'previousActivity',
            'nextActivity',
            'relatedActivities'
        ));
    }

    /**
     * Enregistrer un commentaire
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:3',
        ]);

        Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'activity_id' => $id,
        ]);

        return back()->with('success', 'Votre commentaire a été publié.');
    }

    /**
     * Liker/Disliker une activité
     */
    public function toggleLike(Activity $activity)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Vous devez être connecté pour aimer cette activité.');
        }

        $like = $activity->likes()->where('user_id', Auth::id())->first();

        if ($like) {
            $like->delete();
        } else {
            $activity->likes()->create(['user_id' => Auth::id()]);
        }

        return back();
    }

    /**
     * Formulaire de création (Admin)
     */
    public function create()
    {
        $categories = Category::all();
        $projects = Project::orderBy('name')->get();

        return view('admin.activities.create', compact('categories', 'projects'));
    }

    /**
     * Enregistrement (Admin)
     */
    public function store(Request $request)
    {
        dd([
            'Toutes les données' => $request->all(),
            'Fichiers présents' => $request->allFiles(),
            'Est-ce que images existe ?' => $request->hasFile('images'),
            'Configuration PHP upload_max' => ini_get('upload_max_filesize'),
            'Configuration PHP post_max' => ini_get('post_max_size'),
        ]);

        // 1. Validation stricte
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'event_date'  => 'required|date',
            'location'    => 'nullable|string|max:255',
            'project_id'  => 'nullable|exists:projects,id',
            'category_id' => 'required|exists:categories,id',
            'is_published'=> 'boolean',
            'is_featured' => 'boolean',
            'images'      => 'required|array|max:5', // Minimum une image requise, max 5
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048' // Max 2Mo par image
        ]);

        // 2. Traitement des images
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Stockage dans 'public/activities' avec un nom unique
                $path = $image->store('activities', 'public');
                $imagePaths[] = $path;
            }
        }

        // 3. Création de l'activité
        Activity::create([
            'title'        => $validated['title'],
            'slug'         => Str::slug($validated['title']), // Génération du slug pour les URLs
            'description'  => $validated['description'],
            'event_date'   => $validated['event_date'],
            'location'     => $validated['location'],
            'project_id'   => $validated['project_id'],
            'category_id'  => $validated['category_id'],
            'is_published' => $request->boolean('is_published'),
            'is_featured'  => $request->boolean('is_featured'),
            'images'       => $imagePaths, // Laravel convertira le tableau en JSON automatiquement
        ]);

        // 4. Redirection avec feedback
        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'L\'activité a été créée avec succès et les images ont été téléchargées.');
    }

    /**
     * Formulaire de modification (Admin)
     */
    public function edit(Activity $activity)
    {
        $categories = Category::all();
        $projects = Project::orderBy('name')->get();

        return view('admin.activities.edit', compact('activity', 'categories', 'projects'));
    }

    /**
     * Mise à jour (Admin)
     */

    public function update(Request $request, Activity $activity)
    {
        // 1. Validation rigoureuse
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'project_id'  => 'nullable|exists:projects,id',
            'category_id' => 'required|exists:categories,id',
            'event_date'  => 'required|date',
            'location'    => 'nullable|string|max:255',
            'description' => 'required|string',
            'is_published'=> 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048', // Validation de chaque image
        ]);

        // 2. Préparation des données
        $data = $validated;
        $data['is_published'] = $request->has('is_published');
        $data['is_featured'] = $request->has('is_featured');

        // Mise à jour du slug si le titre a changé
        if ($activity->title !== $request->title) {
            $data['slug'] = Str::slug($request->title) . '-' . time();
        }

        // 3. Gestion de la Galerie Photo
        if ($request->hasFile('images')) {
            // Supprimer les anciennes images physiquement du disque
            if ($activity->images) {
                foreach ($activity->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            // Stocker les nouvelles images
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('activities', 'public');
                $imagePaths[] = $path;
            }
            $data['images'] = $imagePaths; // On enregistre le tableau (casté en JSON par Eloquent)
        }

        // 4. Sauvegarde
        $activity->update($data);

        return redirect()->route('admin.activities.index')
                        ->with('success', 'Rapport d\'activité mis à jour avec succès.');
    }

    /**
     * Suppression (Admin)
     */
    public function destroy(Activity $activity)
    {
        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'L\'activité a été supprimée.');
    }

    /**
     * INDEX ADMIN : Liste complète pour la gestion (Backend)
     */
    public function adminIndex()
    {
        // On récupère tout, même les non publiés, avec pagination
        $activities = Activity::with(['author', 'category', 'project'])
            ->latest()
            ->paginate(15);

        return view('admin.activities.index', compact('activities'));
    }
}
