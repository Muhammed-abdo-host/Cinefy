<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         foreach (['Drama', 'Sci-Fi', 'Thriller', 'Animation'] as $name) {
        Genre::firstOrCreate(['name' => $name]);
    }

    }
}
