<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\News;
use App\Http\Resources\NewsResource;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsList = News::latest()->paginate(10);

        return NewsResource::collection($newsList)->additional([
            'success' => true,
            'message' => 'Berhasil Mengambil Data Berita.'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('news', 'public');

        if ($request->boolean('is_featured')) {
            News::where('is_featured', true)->update(['is_featured' => false]);
        }

        // Simpan data berita
        $news = News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'content' => $request->content,
            'image'   => 'storage/' . $path,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return (new NewsResource($news))
            ->additional([
                'success' => true,
                'message' => 'Berhasil Menambahkan data Berita'
            ])
        ->response()
        ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        return (new NewsResource($news))->additional([
            'success' => true,
            'message' => "Berhasil Menampilkan Berita."
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);   

        $imagePath = $news->image;

        if ($request->hasFile('image')) {
            if (str_starts_with($news->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $news->image));
            }
            $imagePath = 'storage/' . $request->file('image')->store('news', 'public');
        }

        if ($request->boolean('is_featured')) {
            News::where('id', '!=', $news->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $slug = $news->slug;

        if ($request->title !== $news->title) {
            $slug = Str::slug($request->title) . '-' . Str::random(5);
        }

        // update data berita
        $news->update([
            'title' => $request->title,
            'image' => $imagePath,
            'slug' => $slug,
            'content' => $request->content,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        // Lempar balik 
        return (new NewsResource($news))->additional([
            'success' => true,
            'message' => 'Berhasil Mengubah Data Berita'
        ])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // hapus gambar dari storage
        if (str_starts_with($news->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $news->image));
        }

        // hapus data berita
        $news->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Menghapus Data Berita'
        ]);
    }
}
