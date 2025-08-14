<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reporte;

class GenerarFolioReportes extends Command
{
    // Nombre del comando
    protected $signature = 'reportes:generar-folios';

    // Descripción
    protected $description = 'Genera folios para todos los reportes que no los tengan';

    public function handle()
    {
        $reportes = Reporte::all();
        $this->info("Total reportes: " . $reportes->count());

        foreach ($reportes as $reporte) {
            if (!$reporte->folio) {
                // Puedes usar la misma lógica que tu store
                $numero = str_pad($reporte->id, 4, '0', STR_PAD_LEFT);
                $reporte->folio = 'SEGIAGUA-' . $reporte->created_at->format('Ymd') . '-' . $numero;
                $reporte->save();

                $this->info("Folio generado para reporte ID {$reporte->id}: {$reporte->folio}");
            }
        }

        $this->info("¡Folios generados correctamente!");
        return 0;
    }
}
