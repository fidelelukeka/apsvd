<?php

namespace App\Http\Controllers; // Correction du namespace ici

use App\Models\User;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Activity;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            // Statistiques globales
            'countActivities' => Activity::count(),
            'countArticles'   => Article::count(),
            'countProjects'   => Project::count(),
            'countUsers'      => User::count(),
            'countPartners'   => Partner::count(),
            'countComments'   => Comment::count(),

            // Petit bonus : Statistiques spécifiques pour ton interface
            'activeProjects'  => Project::where('status', 'active')->count(),
            'recentArticles'  => Article::latest()->take(5)->get(),
        ]);
    }
}
