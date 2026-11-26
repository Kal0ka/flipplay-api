<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {

        $data = [
            ['Attack on Titan',      'Aksi',        2013, 'Anime',       9.0, 87,   'WIT Studio'],
            ['Demon Slayer',         'Petualangan', 2019, 'Anime',       8.7, 44,   'Ufotable'],
            ['Crash Landing on You', 'Romantis',    2019, 'Drama',       8.7, 16,   'Korea Selatan'],
            ['Goblin',               'Fantasi',     2016, 'Drama',       8.6, 16,   'Korea Selatan'],
            ['One Piece',            'Petualangan', 1997, 'Manga',       9.2, 1100, 'Eiichiro Oda'],
            ['Vagabond',             'Aksi',        1998, 'Manga',       9.1, 327,  'Takehiko Inoue'],
            ['Sword Art Online',     'Fantasi',     2009, 'Light Novel', 7.9, 27,   'Reki Kawahara'],
            ['Re:Zero',              'Isekai',      2012, 'Light Novel', 8.4, 36,   'Tappei Nagatsuki'],
        ];

        foreach ($data as [$title, $genre, $year, $category, $rating, $total, $creator]) {
            Media::updateOrCreate(
                ['title' => $title],
                compact('genre', 'year', 'category', 'rating', 'total', 'creator')
            );
        }
    }
}
