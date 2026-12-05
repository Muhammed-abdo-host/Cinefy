<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegacyCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $sql = file_get_contents(
            database_path('seeders/data/seed_movies.sql')
        );

        $sql = preg_replace('/^\s*USE\s+[^;]+;\s*/i', '', $sql);
        $sql = str_replace(
            ['genreId', 'releaseYear'],
            ['genre_id', 'release_year'],
            $sql
        );

        $statements = preg_split(
            '/;\s*(?=INSERT INTO\b|$)/i',
            trim($sql)
        );

        foreach ($statements as $statement) {
            $statement = trim($statement, " \n\r\t;");

            if ($statement !== '') {
                DB::unprepared($statement);
            }
        }
    }
}
