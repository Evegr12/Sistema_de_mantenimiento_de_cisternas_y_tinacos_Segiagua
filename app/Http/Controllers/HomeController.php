<?php

namespace App\Http\Controllers;
use App\Models\Reporte;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role === 'capturista') {
            // Solo traer los reportes creados por este usuario
            $ultimosReportes = Reporte::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

            return view('auth.home-capturista', compact('ultimosReportes'));
        }

        if ($user->role === 'admin') {
            return view('home-admin');
        }
            
    }
}
