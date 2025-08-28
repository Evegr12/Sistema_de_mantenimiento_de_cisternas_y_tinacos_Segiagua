<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //
    public function show(){
        if(Auth::check()){//check valida si hay un usuario con una ruta autenticada
            return redirect('/home');//si está autenticado manda al home
        }
        return view('auth.login');//si no, muestra el login
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->getCredentials();

        // Verificar si las credenciales son correctas
        if (!Auth::validate($credentials)) {
            return redirect()->to('/login')->withErrors([
                'email' => 'Usuario y/o contraseña es incorrecto'
            ]);
        }

        // Obtener el usuario con esas credenciales
        $user = Auth::getProvider()->retrieveByCredentials($credentials);

        // Verificar si está desactivado
        if ($user->activate == 0) {
            return redirect()->back()->withErrors([
                'email' => 'Tu cuenta está desactivada, contacta al administrador.'
            ]);
        }

        // Iniciar sesión
        Auth::login($user);

        return $this->authenticated($request, $user);
    }


    public function authenticated(Request $request, $user){
        switch ($user->role) {
            case 'administrador':
                return redirect()->route('admin.home');
            case 'capturista':
                return redirect()->route('capturista.home');
            case 'extractor':
                return redirect()->route('extractor.home');
            case 'limpiador':
                return redirect()->route('limpiador.home');
            case 'llenador':
                return redirect()->route('llenador.home');
            default:
                return redirect('/home'); // o una página de error si prefieres
        }
    }
}
