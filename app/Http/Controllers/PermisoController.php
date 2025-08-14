<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function index()
    {
        $usuarios = User::with('permissions')->get();
        $permisos = Permission::all();

        return view('permisos.permisos', compact('usuarios', 'permisos'));
    }

    // Mostrar formulario para asignar permisos a usuario
    public function edit(User $user)
    {
        $permisos = Permission::all();
        return view('permisos.editar-permisos', compact('user', 'permisos'));
    }

    // Actualizar permisos asignados a usuario
    public function update(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'array'
        ]);
        $user->permissions()->sync($request->input('permissions', []));
        return redirect()->route('admin.permisos')->with('success', 'Permisos actualizados');
    }
    
}
