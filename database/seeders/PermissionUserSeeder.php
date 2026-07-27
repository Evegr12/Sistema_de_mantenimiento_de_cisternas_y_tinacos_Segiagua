<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Permission;

class PermissionUserSeeder extends Seeder
{
    public function run()
    {
        // Crear algunos permisos
        $ver = Permission::create(['name' => 'ver', 'guard_name' => 'web']);
        $editar = Permission::create(['name' => 'editar', 'guard_name' => 'web']);
        $eliminar = Permission::create(['name' => 'eliminar', 'guard_name' => 'web']);

        // Asignar permisos a los usuarios existentes
        $usuarios = User::all();
        foreach ($usuarios as $usuario) {
            $usuario->permissions()->sync([$ver->id, $editar->id]);
        }
    }
}
