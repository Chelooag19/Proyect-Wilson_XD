<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{

    public function showLogin(Request $request)
    {

        $usuarios = User::all();

        $usuarioSeleccionado = null;
        if ($request->has('user_id')) {
            $usuarioSeleccionado = User::find($request->user_id);
        }

        return view('auth.login', compact('usuarios', 'usuarioSeleccionado'));
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);


        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('os.inicio');
        }


        return back()->withErrors([
            'name' => 'El usuario o la contraseña son incorrectos.',
        ]);
    }


    public function showRegister()
    {
        return view('auth.register');
    }


    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required|unique:users',
            'password' => 'required|min:4'
        ]);


        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(str_replace(' ', '', $request->name)) . '@wilson.xd',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->route('os.inicio');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
