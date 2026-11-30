@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
@if($heroMovie)
<section class="relative isolate min-h-[520px] overflow-hidden md:min-h-[620px]">
    <div class="absolute inset-0 -z-20">
        <img src="{{ $heroMovie->poster }}" alt="" class="h-full w-full object-cover object-center opacity-40 blur-[1px]">
    </div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black via-black/80 to-black/10"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink via-transparent to-black/20"></div>
    <div class="mx-auto flex min-h-[520px] max-w-[1500px] items-center px-6 py-16 md:min-h-[620px] lg:px-12">
        <div class="max-w-2xl">
            <p class="mb-4 text-sm font-bold uppercase tracking-[.35em] text-[#1ABC9C]">Pilihan Codeflix</p>
            <h1 class="text-4xl font-black leading-tight md:text-6xl">{{ $heroMovie->title }}</h1>
            <div class="mt-4 flex flex-wrap gap-3 text-sm text-zinc-300">
                <span>{{ optional($heroMovie->release_date)->format('Y') }}</span><span>•</span>
                <span>{{ $heroMovie->formatted_duration }}</span><span>•</span>
                <span>★ {{ number_format($heroMovie->average_rating, 1) }}/5</span>
            </div>
            <p class="mt-5 line-clamp-2 max-w-xl text-sm leading-7 text-zinc-300 md:text-base">{{ $heroMovie->description }}</p>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('movies.show', $heroMovie->slug) }}" class="rounded-md bg-white px-6 py-3 font-bold text-black transition hover:bg-zinc-200">▶ Play</a>
                <a href="{{ route('movies.show', $heroMovie->slug) }}" class="rounded-md bg-zinc-600/70 px-6 py-3 font-bold text-white transition hover:bg-zinc-600">ⓘ Info</a>
            </div>
        </div>
    </div>
</section>
@endif

<section class="mx-auto max-w-[1500px] px-5 pb-10 pt-2 lg:px-10">
    <div class="mb-5 flex items-end justify-between">
        <h2 class="text-xl font-bold md:text-2xl">Film Terbaru</h2>
        <a href="{{ route('movies.index') }}" class="text-sm text-zinc-400 hover:text-white">Lihat semua →</a>
    </div>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-8">
        @foreach($latestMovies as $movie)<x-movie-card :movie="$movie" />@endforeach
    </div>
</section>
<section class="mx-auto max-w-[1500px] px-5 pb-16 lg:px-10">
    <h2 class="mb-5 text-xl font-bold md:text-2xl">Film Terpopuler</h2>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-8">
        @foreach($popularMovies as $movie)<x-movie-card :movie="$movie" />@endforeach
    </div>
</section>
@endsection
