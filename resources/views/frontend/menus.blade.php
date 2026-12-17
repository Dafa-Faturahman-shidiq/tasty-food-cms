@extends('layouts.app')

@section('title', 'Menu - Tasty Food')

@section('content')
    <section style="background-image: url('{{ asset('asset/abt.jpg') }}');" class="bg-cover bg-center relative">
        <div class="absolute inset-0 bg-black/60"></div>
        <div class="tasty-container pt-36 pb-20 lg:pt-44 lg:pb-28 relative z-10">
            <h1 class="text-white text-3xl lg:text-5xl font-extrabold uppercase">Menu Kami</h1>
        </div>
    </section>

    <div class="bg-tasty-gray section-space">
        <div class="tasty-container">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-24 pt-20">
                @forelse ($menus as $menu)
                    <div class="bg-white rounded-2xl text-center shadow-2xl px-6 pb-8">
                        <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}"
                             class="w-36 h-36 object-cover rounded-full mx-auto -mt-20 hover:animate-spin hover:[animation-duration:20s] hover:scale-105 transition duration-300">
                        <h3 class="font-extrabold text-base uppercase mt-5 mb-3 tracking-wide">{{ $menu->name }}</h3>
                        <p class="text-xs text-neutral-500 leading-relaxed">{{ $menu->description }}</p>
                    </div>
                @empty
                    <p class="col-span-full text-center text-sm text-neutral-500 py-8">
                        Belum ada menu yang ditambahkan.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
@endsection