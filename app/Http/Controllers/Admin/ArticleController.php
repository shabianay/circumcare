<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('sort_order')->orderByDesc('published_at')->get();
        return view('admin.articles', compact('articles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'icon'         => 'nullable|string|max:10',
            'category'     => 'required|string|max:50',
            'title'        => 'required|string|max:200',
            'description'  => 'required|string',
            'published_at' => 'required|date',
            'read_minutes' => 'required|integer|min:1',
            'sort_order'   => 'nullable|integer|min:0',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'icon'         => $request->icon ?: '📄',
            'category'     => $request->category,
            'title'        => $request->title,
            'description'  => $request->description,
            'published_at' => $request->published_at,
            'read_minutes' => $request->read_minutes,
            'sort_order'   => $request->sort_order ?? 0,
            'is_active'    => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->uploadAndConvertToWebp($request->file('thumbnail'));
        }

        Article::create($data);

        return back()->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'icon'         => 'nullable|string|max:10',
            'category'     => 'required|string|max:50',
            'title'        => 'required|string|max:200',
            'description'  => 'required|string',
            'content'      => 'nullable|string',
            'published_at' => 'required|date',
            'read_minutes' => 'required|integer|min:1',
            'sort_order'   => 'nullable|integer|min:0',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $slug = $article->title !== $request->title
            ? Article::generateUniqueSlug($request->title, $article->id)
            : $article->slug;

        $data = [
            'icon'         => $request->icon ?: '📄',
            'category'     => $request->category,
            'title'        => $request->title,
            'slug'         => $slug,
            'description'  => $request->description,
            'content'      => $request->content,
            'published_at' => $request->published_at,
            'read_minutes' => $request->read_minutes,
            'sort_order'   => $request->sort_order ?? 0,
            'is_active'    => $request->boolean('is_active'),
        ];

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $this->uploadAndConvertToWebp($request->file('thumbnail'));
        }

        $article->update($data);

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function toggleStatus(Article $article)
    {
        $article->update(['is_active' => !$article->is_active]);
        $status = $article->is_active ? 'ditampilkan' : 'disembunyikan';
        return back()->with('success', "Artikel berhasil {$status}.");
    }

    public function destroy(Article $article)
    {
        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function uploadAndConvertToWebp($file): string
    {
        $path = 'articles';

        $image = match ($file->extension()) {
            'webp'   => @imagecreatefromwebp($file->getRealPath()),
            'png'    => @imagecreatefrompng($file->getRealPath()),
            'gif'    => @imagecreatefromgif($file->getRealPath()),
            default  => @imagecreatefromjpeg($file->getRealPath()),
        };

        if (!$image) {
            throw new \Exception('Gagal membaca file gambar.');
        }

        // Resize gambar jika terlalu besar (Max width: 1200px, maintain aspect ratio)
        $width = imagesx($image);
        $height = imagesy($image);
        $maxWidth = 1200;

        if ($width > $maxWidth) {
            $ratio = $maxWidth / $width;
            $newWidth = $maxWidth;
            $newHeight = (int)($height * $ratio);
            
            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG/WebP
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
            
            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resizedImage;
        }

        $filename = uniqid('article_') . '.webp';
        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename;

        imagewebp($image, $tempPath, 80);
        imagedestroy($image);

        Storage::disk('public')->put($path . '/' . $filename, file_get_contents($tempPath));

        @unlink($tempPath);

        return $path . '/' . $filename;
    }
}
