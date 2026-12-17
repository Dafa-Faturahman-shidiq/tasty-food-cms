@extends('layouts.admin')

@section('title', 'Dashboard - Tasty Food Admin')
@section('header', 'Dashboard Admin')

@section('content')
    {{-- Bagian 1: 3 Kartu Statistik Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    
        {{-- Kartu 1: Total Berita --}}
        <div class="bg-white p-6 rounded-sm shadow-sm border border-neutral-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-neutral-400">Total Berita</p>
                <h3 class="text-3xl font-extrabold text-black mt-2">{{ $totalNews }}</h3>
            </div>
            <div class="w-12 h-12 rounded-sm bg-neutral-100 text-black flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                    <path d="M18 14h-8"/>
                    <path d="M15 18h-5"/>
                    <path d="M10 6h8v4h-8V6Z"/>
                </svg>
            </div>
        </div>
    
        {{-- Kartu 2: Total Galeri --}}
        <div class="bg-white p-6 rounded-sm shadow-sm border border-neutral-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-neutral-400">Total Foto Galeri</p>
                <h3 class="text-3xl font-extrabold text-black mt-2">{{ $totalGalleries }}</h3>
            </div>
            <div class="w-12 h-12 rounded-sm bg-neutral-100 text-black flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                    <circle cx="9" cy="9" r="2"/>
                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                </svg>
            </div>
        </div>
    
        {{-- Kartu 3: Pesan Belum Dibaca --}}
        <div class="bg-white p-6 rounded-sm shadow-sm border border-neutral-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-neutral-400">Pesan Belum Dibaca</p>
                <h3 class="text-3xl font-extrabold text-black mt-2">{{ $unreadContacts }}</h3>
            </div>
            <div class="w-12 h-12 rounded-sm bg-black text-white flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
            </div>
        </div>
    
        {{-- Kartu 4: Total Menu --}}
        <div class="bg-white p-6 rounded-sm shadow-sm border border-neutral-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-neutral-400">Total Menu</p>
                <h3 class="text-3xl font-extrabold text-black mt-2">{{ $totalMenus }}</h3>
            </div>
            <div class="w-12 h-12 rounded-sm bg-black text-white flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
                    <path d="M7 2v20"/>
                    <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                </svg>
            </div>
        </div>
    
    </div>

    {{-- Bagian 2: Aktivitas Publikasi Terbaru & Pesan Masuk --}}
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Kolom Kiri: Aktivitas Berita Terbaru --}}
        <div class="bg-white rounded-sm shadow-sm border border-neutral-100 flex flex-col">
            <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-black">Aktivitas Berita Terbaru</h4>
                <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-900 transition">
                    Lihat Semua →
                </a>
            </div>

            <div class="divide-y divide-neutral-100 flex-1">
                @forelse ($latestNews as $news)
                    <div class="p-4 px-6 flex items-center justify-between gap-4 hover:bg-neutral-50/70 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" 
                                    class="w-12 h-10 object-cover rounded-sm border border-neutral-200 shrink-0">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-neutral-900 truncate">{{ $news->title }}</p>
                                <p class="text-[11px] text-neutral-400 mt-0.5">
                                    Dipublikasikan {{ $news->created_at?->diffForHumans() ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin.news.edit', $news->id) }}" 
                            class="px-2.5 py-1 text-[11px] font-semibold rounded-sm border border-neutral-300 text-neutral-700 hover:bg-black hover:text-white hover:border-black transition shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-neutral-400">
                        Belum ada aktivitas berita.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Pesan Masuk Terbaru --}}
        <div class="bg-white rounded-sm shadow-sm border border-neutral-100 flex flex-col">
            <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-black">Pesan Masuk Terbaru</h4>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-900 transition">
                    Lihat Semua →
                </a>
            </div>

            <div class="divide-y divide-neutral-100 flex-1">
                @forelse ($latestContacts as $msg)
                    <a href="{{ route('admin.messages.show', $msg->id) }}" 
                        class="p-4 px-6 flex items-start justify-between gap-4 hover:bg-neutral-50 transition ">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm {{ !$msg->is_read ? 'font-extrabold text-black' : 'font-semibold text-neutral-700' }} truncate">
                                    {{ $msg->name }}
                                </p>
                                @if (!$msg->is_read)
                                    <span class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider rounded-sm bg-black text-white shrink-0">
                                        Baru
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-neutral-500 truncate mt-0.5">{{ $msg->subject }}</p>
                        </div>

                        <span class="text-[11px] text-neutral-400 whitespace-nowrap shrink-0">
                            {{ $msg->created_at?->diffForHumans() ?? '-' }}
                        </span>
                    </a>
                @empty
                    <div class="p-8 text-center text-xs text-neutral-400">
                        Belum ada pesan masuk.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection