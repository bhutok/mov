<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Movie;
use App\Models\Rating;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $latestMovies = Movie::with('categories')->withAvg('ratings', 'rating')->latest()->take(8)->get();
        $popularMovies = Movie::with('categories')
            ->withAvg('ratings', 'rating')
            ->orderByDesc('ratings_avg_rating')
            ->take(8)->get();
        $heroMovie = $latestMovies->first() ?? Movie::first();

        return view('home', compact('latestMovies', 'popularMovies', 'heroMovie'));
    }

    public function all(Request $request)
    {
        $movies = Movie::with('categories')->withAvg('ratings', 'rating')
            ->orderByDesc('release_date')->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('components.movie-card-list', ['movies' => $movies])->render(),
                'next_page' => $movies->nextPageUrl(),
            ]);
        }

        return view('movies.index', compact('movies'));
    }

    public function show(Request $request, Movie $movie)
    {
        $movie->load('categories');
        $quality = $request->query('quality') === '1080p' ? '1080p' : '720p';
        $streamingUrl = $movie->streamingUrl($quality);
        $sessionRating = Rating::where('movie_id', $movie->id)
            ->where('session_key', $request->session()->getId())->value('rating');

        $relatedMovies = Movie::with('categories')
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $movie->categories->pluck('id')))
            ->whereKeyNot($movie->id)->withAvg('ratings', 'rating')->take(8)->get();

        return view('movies.show', compact(
            'movie', 'quality', 'streamingUrl', 'sessionRating', 'relatedMovies'
        ));
    }

    public function search(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $movies = Movie::with('categories')
            ->when($keyword !== '', fn ($q) => $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%"))
            ->withAvg('ratings', 'rating')
            ->orderByDesc('release_date')->paginate(12)->withQueryString();

        return view('movies.search', compact('movies', 'keyword'));
    }

    public function rate(Request $request, Movie $movie)
    {
        $validated = $request->validate(['rating' => ['required', 'integer', 'min:1', 'max:5']]);

        Rating::updateOrCreate(
            ['movie_id' => $movie->id, 'session_key' => $request->session()->getId()],
            ['rating' => $validated['rating']]
        );

        return back()->with('rating_success', 'Terima kasih! Rating kamu tersimpan.');
    }
}
