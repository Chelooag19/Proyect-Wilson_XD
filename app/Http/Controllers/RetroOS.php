<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Cancion
{
    public $titulo;
    public $artista;
    public $fecha_creacion;

    public function __construct($titulo, $artista, $fecha_creacion)
    {
        $this->titulo = $titulo;
        $this->artista = $artista;
        $this->fecha_creacion = $fecha_creacion;
    }
}

class Juego
{
    public $titulo;

    public function __construct($titulo)
    {
        $this->titulo = $titulo;
    }
}

class RetroOS extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function musica(Request $request)
    {
        $todasLasCanciones = [
            new Cancion("The Nigths", "Avicii", "2014-12-01 00:00"),
            new Cancion("Bohemian Rhapsody", "Queen", "1975-10-31 00:00"),
            new Cancion("Levitating", "Dua Lipa", "2020-03-27 00:00"),
            new Cancion("Blinding Lights", "The Weeknd", "2019-11-29 00:00"),
            new Cancion("Shape of You", "Ed Sheeran", "2017-01-06 00:00"),
        ];

        $filtro = $request->query('buscar');
        $cancionesFiltradas = $todasLasCanciones;


        if (!empty($filtro)) {
            $cancionesFiltradas = array_filter($todasLasCanciones, function ($cancion) use ($filtro) {
                return str_contains(strtolower($cancion->titulo), strtolower($filtro));
            });
        }

        return view('musica', [
            'canciones' => $cancionesFiltradas,
            'filtro' => $filtro
        ]);
    }

    public function juegos()
    {
        $juegos = [
            new Juego("CAR PARKING"),
            new Juego("MARIO KART"),
            new Juego("CARIOCA"),
            new Juego("MINECRAFT"),
            new Juego("FORTNITE")
        ];

        return view('juegos', [
            'juegos' => $juegos
        ]);
    }
}
