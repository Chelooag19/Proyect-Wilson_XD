<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cancion;

class CancionSeeder extends Seeder
{
    public function run(): void
    {
        $canciones = [
            ['titulo' => 'Bohemian Rhapsody', 'artista' => 'Queen'],
            ['titulo' => 'Blinding Lights', 'artista' => 'The Weeknd'],
            ['titulo' => 'Shape of You', 'artista' => 'Ed Sheeran'],
            ['titulo' => 'Levitating', 'artista' => 'Dua Lipa'],
            ['titulo' => 'Smells Like Teen Spirit', 'artista' => 'Nirvana'],
            ['titulo' => 'Billie Jean', 'artista' => 'Michael Jackson'],
            ['titulo' => 'Rolling in the Deep', 'artista' => 'Adele'],
            ['titulo' => 'Hotel California', 'artista' => 'Eagles'],
            ['titulo' => 'As It Was', 'artista' => 'Harry Styles'],
            ['titulo' => 'Sweet Child O\' Mine', 'artista' => 'Guns N\' Roses'],
        ];

        foreach ($canciones as $cancion) {
            Cancion::create($cancion);
        }
    }
}
