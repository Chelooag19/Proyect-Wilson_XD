<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cantidadCanciones = $user->canciones()->count();
        $porcentajeDisco = ($cantidadCanciones / 3) * 100;
        if ($porcentajeDisco > 100) $porcentajeDisco = 100;

        return view('panel', compact('user', 'porcentajeDisco'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if ($request->has('wallpaper')) {
            $user->wallpaper = $request->wallpaper;
        }

        if ($request->has('avatar')) {
            $user->avatar = $request->avatar;
        }

        $user->save();

        return back();
    }
}
