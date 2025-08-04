<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ColoniasSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/colonias.csv');
        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0); // Usa la primera fila como encabezados

        $registros = $csv->getRecords();

        // Obtenemos un mapa de nombre => id de alcaldías
        $alcaldias = DB::table('alcaldias')->pluck('id', 'nombre')->mapWithKeys(function ($id, $nombre) {
            return [strtolower(trim($nombre)) => $id];
        });

        foreach ($registros as $fila) {
            $nombreColonia = trim($fila['colonia']);
            $nombreAlcaldia = strtolower(trim($fila['alcaldia']));
            $codigoPostal = trim($fila['codigo_postal']);

            $alcaldiaId = $alcaldias[$nombreAlcaldia] ?? null;

            if ($alcaldiaId && $nombreColonia && $codigoPostal) {
                DB::table('colonias')->updateOrInsert(
                    [
                        'nombre' => $nombreColonia,
                        'alcaldia_id' => $alcaldiaId,
                    ],
                    [
                        'codigo_postal' => $codigoPostal,
                    ]
                );
            }
        }
    }
}
