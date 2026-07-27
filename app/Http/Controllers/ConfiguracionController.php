<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConfiguracionController extends Controller
{
     public function index()
    {
        $user = Auth::user(); // Si quieres mostrar datos del usuario en configuración
        return view('configuracion.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = \App\Models\User::find(Auth::id());

        $data = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('configuracion')->with('success', 'Contraseña actualizada correctamente.');
    }
}
