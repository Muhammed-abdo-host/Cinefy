<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $movies = [
        [
            'genre' => 'Drama',
            'title' => 'The Shawshank Redemption',
            'slug' => 'the-shawshank-redemption',
            'description' => 'Two imprisoned men build a lasting friendship.',
            'release_year' => 1994,
            'duration' => 142,
            'poster' => 'posters/the-shawshank-redemption.webp',
            'director' => 'Frank Darabont',
        ],
        [
            'genre' => 'Sci-Fi',
            'title' => 'Inception',
            'slug' => 'inception',
            'description' => 'A skilled thief enters people’s dreams to steal secrets.',
            'release_year' => 2010,
            'duration' => 148,
            'poster' => 'posters/inception.webp',
            'director' => 'Christopher Nolan',
        ],
        [
            'genre' => 'Thriller',
            'title' => 'Parasite',
            'slug' => 'parasite',
            'description' => 'Two families become entangled across a sharp class divide.',
            'release_year' => 2019,
            'duration' => 132,
            'poster' => 'posters/parasite.webp',
            'director' => 'Bong Joon-ho',
        ],
        [
            'genre' => 'Animation',
            'title' => 'Spirited Away',
            'slug' => 'spirited-away',
            'description' => 'A young girl enters a mysterious world of spirits.',
            'release_year' => 2001,
            'duration' => 125,
            'poster' => 'posters/spirited-away.webp',
            'director' => 'Hayao Miyazaki',
        ],
    ];
      foreach ($movies as $movieData) {
        $genre = Genre::where('name', $movieData['genre'])->firstOrFail();
        unset($movieData['genre']);

        $genre->movies()->updateOrCreate(
            ['slug' => $movieData['slug']],
            $movieData
        );
    }
    }
}
