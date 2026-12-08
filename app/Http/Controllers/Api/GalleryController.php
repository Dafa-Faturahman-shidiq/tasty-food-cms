<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Models\Gallery;
use App\Http\Resources\GalleryResource;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $galleries = Gallery::latest()
                        ->when($request->boolean('featured'), fn ($q) => $q->where('is_featured', true))
                        ->paginate(12);

        return GalleryResource::collection($galleries)->additional([
            'success' => true,
            'message' => 'Berhasil Mengambil Data Gallery'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        $gallery = Gallery::create([
            'title' => $request->title,
            'image' => 'storage/' . $path,
            'is_featured' => $request->boolean('is_featured')
        ]);

        return (new GalleryResource($gallery))
            ->additional([
                'success' => true,
                'message' => 'Berhasil Menambahkan Photo Untuk Gallery'
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Gallery $gallery)
    {
        return (new GalleryResource($gallery))->additional([
            'success' => true,
            'message' => 'Berhasil mengambil data galeri.',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imagePath = $gallery->image;

        if ($request->hasFile('image')) {
            if (str_starts_with($gallery->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $gallery->image));
            }
            $imagePath = 'storage/' . $request->file('image')->store('gallery', 'public');
        }

        $gallery->update([
            'title' => $request->title,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured')
        ]);

        return (new GalleryResource($gallery))
            ->additional([
                'success' => true,
                'message' => 'Berhasil Mengubah Photo Untuk Gallery'
            ])
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        // hapus gambar dari storage
        if (str_starts_with($gallery->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $gallery->image));
        }

        // hapus data galeri
        $gallery->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Menghapus Data Gallery'
        ]);
    }
}
