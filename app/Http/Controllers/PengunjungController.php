<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\News;
use App\Models\Gallery;
use App\Models\Contact;
use App\Models\Menu;

class PengunjungController extends Controller
{
    // PENGUNJUNG : HOME
    public function showHome()
    {
        // Menu
        $menus = Menu::where('is_featured', true)->latest()->take(4)->get();

        // Berita (kartu besar + 4 kartu kecil)
        [$featuredNews, $otherNews] = $this->getNewsSections(4);

        // Galeri
        $gallerys = Gallery::latest()->take(6)->get();

        return view('frontend.home', compact('featuredNews', 'otherNews', 'gallerys', 'menus'));
    }

    // PENGUNJUNG : ABOUT
    public function showAbout()
    {
        return view('frontend.about');
    }

    // PENGUNJUNG : NEWS
    public function showNews()
    {
        // Tanpa batas: semua berita lainnya ditampilkan
        [$featuredNews, $otherNews] = $this->getNewsSections();
    
        return view('frontend.news.index', compact('featuredNews', 'otherNews'));
    }

    // PENGUNJUNG : GALLERY
    public function showGallery()
    {
        $featuredGalleries = Gallery::where('is_featured', true)
                                ->latest()
                                ->get();
        
        $gallerys = Gallery::latest()->get();

        return view('frontend.gallery', compact('featuredGalleries', 'gallerys'));
    }

    // PENGUNJUNG : MENU
    public function showMenu()
    {
        $menus = Menu::latest()->get();
        return view('frontend.menus', compact('menus'));
    }

    // PENGUNJUNG : CONTACT
    public function showContact()
    {
        return view('frontend.contact');
    }

    // PENGUNJUNG : DETAIL NEWS
    public function showNewsDetail($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();

        return view('frontend.news.show', compact('news'));
    }

    // CONTACT FORM
    public function storeContact(Request $request)
    {
        $validatedData = $request->validate([
            'subject' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validatedData);

        return redirect()->back()->with('success', 'Pesan Anda telah dikirim. Terima kasih!');
    }

    /**
    * Satu aturan untuk Home dan halaman Berita:
    * - kartu besar = berita utama, atau berita terbaru kalau tidak ada yang utama
    * - berita lainnya = semua kecuali kartu besar
    */
    private function getNewsSections(?int $limit = null): array
    {
        $featuredNews = News::where('is_featured', true)->latest()->first()
            ?? News::latest()->first();

        $otherNews = News::when($featuredNews, fn ($q) => $q->where('id', '!=', $featuredNews->id))
            ->latest()
            ->when($limit, fn ($q) => $q->take($limit))
            ->get();

        return [$featuredNews, $otherNews];
    }
}
