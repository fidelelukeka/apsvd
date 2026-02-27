<?php
namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class GalleryImageController extends Controller
{
    use AuthorizesRequests;

    public function index() {
        $images = GalleryImage::with('user')->latest()->paginate(20);
        return view('admin.gallery.index', compact('images'));
    }

    public function store(Request $request) {
        $this->authorize('create', GalleryImage::class);
        $request->validate(['photo' => 'required|image']);

        $path = $request->file('photo')->store('gallery/uploads', 'public');
        GalleryImage::create([
            'file_path' => $path,
            'title' => $request->title ?? $request->file('photo')->getClientOriginalName(),
            'user_id' => Auth::id(),
            'mime_type' => $request->file('photo')->getClientMimeType()
        ]);

        return back()->with('success', 'Image ajoutée à la galerie.');
    }

    public function destroy(GalleryImage $galleryImage) {
        $this->authorize('delete', $galleryImage);
        // Supprimer le fichier physique si nécessaire (optionnel avec SoftDeletes)
        // Storage::disk('public')->delete($galleryImage->file_path);
        $galleryImage->delete();
        return back()->with('success', 'Image supprimée.');
    }
}
