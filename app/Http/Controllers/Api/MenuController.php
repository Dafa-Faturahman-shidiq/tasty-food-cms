<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\MenuResource;
use App\Models\Menu;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::latest()->paginate(8);
    
        return MenuResource::collection($menus)->additional([
            'success' => true,
            'message' => 'Berhasil mengambil data menu.',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $isFeatured = $request->boolean('is_featured');

        // Cek kuota menu unggulan (maksimal 4)
        if ($isFeatured && Menu::where('is_featured', true)->count() >= 4) {
            throw ValidationException::withMessages([
                'is_featured' => ['Menu utama sudah penuh (maksimal 4). Nonaktifkan salah satu menu utama terlebih dahulu.'],
            ]);
        }

        // Upload gambar, simpan path dengan prefix 'storage/'
        $path = $request->file('image')->store('menus', 'public');

        // Simpan hasil create ke variabel supaya bisa dibungkus Resource
        $menu = Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => 'storage/' . $path,
            'is_featured' => $isFeatured,
        ]);

        return (new MenuResource($menu))
            ->additional([
                'success' => true,
                'message' => 'Berhasil menambahkan data menu.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        return (new MenuResource($menu))->additional([
            'success' => true,
            'message' => 'Berhasil mengambil data menu.',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        // validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $isFeatured = $request->boolean('is_featured');

        // Cek Apakah Menu yang aktif lebih dari 4
        if ($isFeatured && Menu::where('is_featured', true)->where('id', '!=', $menu->id)->count() >= 4) {
            throw ValidationException::withMessages([
                'is_featured' => 'Menu utama sudah penuh (maksimal 4). Nonaktifkan salah satu menu utama terlebih dahulu.'
            ]);
        }

        $imagePath = $menu->image;

        if ($request->hasFile('image')) {
            if (str_starts_with($menu->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $menu->image));
            }
            $imagePath = 'storage/' . $request->file('image')->store('menus', 'public');
        }

        $menu->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured')
        ]);

        // Lempar balik 
        return (new MenuResource($menu))->additional([
            'success' => true,
            'message' => 'Berhasil Mengubah Data'
        ])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        if (str_starts_with($menu->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $menu->image));
        }

        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Menghapus Data'
        ]);
    }
}
