<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class GalleryApiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return response()->json(GalleryImage::with('user')->latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $this->authorize('create', GalleryImage::class);
        $request->validate(['photo' => 'required|image']);

        $path = $request->file('photo')->store('gallery/api_uploads', 'public');
        $image = GalleryImage::create([
            'file_path' => $path,
            'title' => $request->title ?? $request->file('photo')->getClientOriginalName(),
            'user_id' => Auth::id(),
            'mime_type' => $request->file('photo')->getClientMimeType()
        ]);

        return response()->json($image, 201);
    }
}
