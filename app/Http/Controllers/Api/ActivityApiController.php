<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ActivityApiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return response()->json(Activity::with(['author', 'image'])->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Activity::class);

        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'nullable|string'
        ]);

        $activity = Activity::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'slug' => \Illuminate\Support\Str::slug($request->title)
        ]));

        return response()->json($activity, 201);
    }

    public function show(Activity $activity)
    {
        return response()->json($activity->load(['author', 'image']));
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);
        $activity->delete();
        return response()->json(['message' => 'Activité supprimée']);
    }
}
