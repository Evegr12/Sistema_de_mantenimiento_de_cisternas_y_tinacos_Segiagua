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

    public function login(LoginRequest $request){
        $credentials = $request->getCredentials();

        if(!Auth::validate($credentials)){
            return redirect()->to('/login')->withErrors('Usuario y/o contraseña es incorrecto');
        }
        $user = Auth::getProvider()->retrieveByCredentials($credentials);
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
