<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ArticleApiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return response()->json(Article::with(['author', 'image'])->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('gallery/articles', 'public');
        $galleryImage = GalleryImage::create([
            'file_path' => $path,
            'user_id' => Auth::id(),
            'mime_type' => $request->file('image')->getClientMimeType(),
            'title' => "API Upload: " . $request->title
        ]);

        $article = Article::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'content' => $request->content,
            'user_id' => Auth::id(),
            'gallery_image_id' => $galleryImage->id,
            'is_published' => $request->boolean('is_published', true)
        ]);

        return response()->json(['message' => 'Article créé', 'data' => $article->load('image')], 201);
    }

    public function show(Article $article)
    {
        return response()->json($article->load(['author', 'image']));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $article->update($request->only(['title', 'content', 'is_published']));

        return response()->json(['message' => 'Article mis à jour', 'data' => $article]);
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $article->delete();
        return response()->json(['message' => 'Article supprimé']);
    }
}
