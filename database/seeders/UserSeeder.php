<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $budi = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            ['name' => 'Budi Santoso']
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@example.com'],
            ['name' => 'Sari Wulandari']
        );


        $budi->media()->syncWithoutDetaching(
            Media::whereIn('title', ['Attack on Titan', 'One Piece'])->pluck('id')->all()
        );

        $sari->media()->syncWithoutDetaching(
            Media::whereIn('title', ['Goblin', 'One Piece', 'Re:Zero'])->pluck('id')->all()
        );
    }
}
