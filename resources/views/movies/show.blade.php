@extends('layouts.app')
@section('title', $movie->title)
@section('content')
<section class="mx-auto max-w-[1300px] px-5 py-8 lg:px-10">
    <a href="{{ route('home') }}" class="text-sm text-zinc-400 hover:text-white">← Kembali ke beranda</a>
    <div class="mt-6 grid gap-8 md:grid-cols-[230px_1fr]">
        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="mx-auto aspect-[2/3] w-56 rounded-xl object-cover shadow-2xl md:w-full">
        <div>
            <h1 class="text-3xl font-black md:text-5xl">{{ $movie->title }}</h1>
            <div class="mt-4 flex flex-wrap gap-3 text-sm text-zinc-400">
                <span>{{ optional($movie->release_date)->format('d M Y') }}</span><span>•</span><span>{{ $movie->formatted_duration }}</span><span>•</span><span class="text-amber-300">★ {{ number_format($movie->average_rating, 1) }}/5</span>
            </div>
            <p class="mt-6 max-w-3xl leading-7 text-zinc-300">{{ $movie->description }}</p>
            <div class="mt-5 flex flex-wrap gap-2">@foreach($movie->categories as $category)<a href="{{ route('categories.show', $category->slug) }}" class="rounded-full border border-white/15 px-3 py-1 text-xs text-zinc-300 hover:bg-white/10">{{ $category->name }}</a>@endforeach</div>
            <dl class="mt-7 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-zinc-500">Sutradara</dt><dd class="mt-1">{{ $movie->director }}</dd></div>
                <div><dt class="text-zinc-500">Penulis</dt><dd class="mt-1">{{ $movie->writers }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-zinc-500">Pemain</dt><dd class="mt-1">{{ $movie->stars }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="mt-12">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><h2 class="text-xl font-bold">Tonton Film</h2>
            <div class="flex gap-2">
                <a href="{{ route('movies.show', ['movie' => $movie->slug, 'quality' => '720p']) }}" class="rounded-md px-4 py-2 text-sm {{ $quality === '720p' ? 'bg-[#1ABC9C]' : 'bg-white/10 hover:bg-white/20' }}">720p</a>
                <a href="{{ route('movies.show', ['movie' => $movie->slug, 'quality' => '1080p']) }}" class="rounded-md px-4 py-2 text-sm {{ $quality === '1080p' ? 'bg-[#1ABC9C]' : 'bg-white/10 hover:bg-white/20' }}">1080p</a>
            </div>
        </div>
        <div class="aspect-video overflow-hidden rounded-xl bg-black shadow-2xl">
            @if($streamingUrl)
            <iframe class="h-full w-full" src="{{ $streamingUrl }}" title="{{ $movie->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            @else
            <div class="flex h-full items-center justify-center text-zinc-500">Video belum tersedia.</div>
            @endif
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-[#142A36] p-4">
            <span class="text-sm text-zinc-300">Berikan rating untuk film ini</span>
            <form method="POST" action="{{ route('movies.rate', $movie->slug) }}" class="flex items-center gap-2">
                @csrf
                <div class="rating-stars flex flex-row-reverse">
                    @for($star = 5; $star >= 1; $star--)
                    <label class="cursor-pointer px-0.5 text-2xl text-zinc-600 transition hover:text-amber-300 has-[:checked]:text-amber-300" title="{{ $star }} bintang">
                        <input class="peer sr-only" type="radio" name="rating" value="{{ $star }}" {{ (int)$sessionRating === $star ? 'checked' : '' }} onchange="this.form.submit()">
                        ★
                    </label>
                    @endfor
                </div>
                <span class="text-xs text-zinc-500">{{ $sessionRating ? "Rating kamu: {$sessionRating}/5" : 'Pilih bintang' }}</span>
            </form>
        </div>
        @if(session('rating_success'))<p class="mt-3 text-sm text-emerald-400">{{ session('rating_success') }}</p>@endif
        @error('rating')<p class="mt-3 text-sm text-red-400">{{ $message }}</p>@enderror
    </div>
</section>

@if($relatedMovies->count())
<section class="mx-auto max-w-[1500px] px-5 pb-16 lg:px-10">
    <h2 class="mb-5 text-xl font-bold">Film Serupa</h2>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-8">@foreach($relatedMovies as $related)<x-movie-card :movie="$related" />@endforeach</div>
</section>
@endif
@endsection
