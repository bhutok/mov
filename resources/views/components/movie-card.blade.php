@props(['movie'])
<a href="{{ route('movies.show', $movie->slug) }}" class="movie-card group relative block overflow-hidden rounded-lg bg-[#142A36] shadow-lg">
    <div class="aspect-[2/3] overflow-hidden">
        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
             onerror="this.src='https://placehold.co/400x600/171717/ffffff?text=No+Poster'">
    </div>
    <span class="absolute left-2 top-2 rounded-full bg-black/80 px-2.5 py-1 text-xs font-semibold text-amber-300">★ {{ number_format((float)($movie->ratings_avg_rating ?? $movie->average_rating), 1) }}</span>
    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black via-black/85 to-transparent p-3 pt-12">
        <h3 class="line-clamp-2 text-sm font-bold">{{ $movie->title }}</h3>
        <p class="mt-1 text-xs text-zinc-400">{{ optional($movie->release_date)->format('Y') }} @if($movie->duration) · {{ $movie->formatted_duration }} @endif</p>
    </div>
</a>
