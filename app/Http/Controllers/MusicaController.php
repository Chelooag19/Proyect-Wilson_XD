<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cancion;
use Illuminate\Support\Facades\Auth;

class MusicaController extends Controller
{

    public function lares()
    {
        $canciones = Cancion::all();
        $user = Auth::user();
        $misCancionesIds = $user->canciones->pluck('id')->toArray();
        $porcentajeDisco = min(($user->canciones()->count() / 3) * 100, 100);
        return view('lares', compact('canciones', 'misCancionesIds', 'porcentajeDisco'));
    }


    public function descargar($id)
    {
        $user = Auth::user();


        if ($user->canciones()->count() >= 3) {
            return view('pantalla-azul');
        }
        $user->canciones()->syncWithoutDetaching([$id]);
        return back();
    }


    public function biblioteca()
    {
        $user = Auth::user();
        $canciones = $user->canciones;
        $porcentajeDisco = min(($canciones->count() / 3) * 100, 100);
        return view('musica', compact('canciones', 'porcentajeDisco'));
    }

    public function eliminar($id)
    {
        $user = Auth::user();
        $user->canciones()->detach($id);

        return back();
    }
}
