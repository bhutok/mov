<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryMovieSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'The Shawshank Redemption' => ['Drama', 'Crime'],
            'The Godfather' => ['Crime', 'Drama'],
            'The Dark Knight' => ['Action', 'Crime', 'Drama'],
            'Pulp Fiction' => ['Crime', 'Drama', 'Thriller'],
            'Forrest Gump' => ['Drama', 'Romance'],
            'Inception' => ['Action', 'Science Fiction', 'Thriller'],
            'Fight Club' => ['Drama', 'Thriller'],
            'The Matrix' => ['Action', 'Science Fiction'],
            'Interstellar' => ['Adventure', 'Drama', 'Science Fiction'],
            'Gladiator' => ['Action', 'Adventure', 'Drama'],
            'The Lord of the Rings: The Fellowship of the Ring' => ['Adventure', 'Fantasy'],
            'Avengers: Endgame' => ['Action', 'Adventure', 'Science Fiction'],
            'Parasite' => ['Drama', 'Thriller'],
            'Whiplash' => ['Drama', 'Musical'],
            'Django Unchained' => ['Drama', 'Western'],
            'The Prestige' => ['Drama', 'Mystery', 'Thriller'],
            'The Social Network' => ['Drama'],
            'Mad Max: Fury Road' => ['Action', 'Adventure'],
            'La La Land' => ['Comedy', 'Drama', 'Musical', 'Romance'],
            'The Grand Budapest Hotel' => ['Adventure', 'Comedy', 'Drama'],
        ];

        foreach ($genres as $title => $names) {
            $movieId = DB::table('movies')->where('title', $title)->value('id');
            if (!$movieId) continue;
            foreach ($names as $name) {
                $categoryId = DB::table('categories')->where('name', $name)->value('id');
                if ($categoryId) {
                    DB::table('category_movie')->updateOrInsert(
                        ['movie_id' => $movieId, 'category_id' => $categoryId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }
    }
}
