<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reporte;

class ActualizarEstatusReportes extends Command
{
    protected $signature = 'reportes:actualizar-estatus';

    protected $description = 'Actualizar estatus de todos los reportes según sus procesos';

    public function handle()
    {
        $reportes = Reporte::with('procesos')->get();

        foreach ($reportes as $reporte) {
            $serviciosRequeridos = [];
            if ($reporte->extraccion) $serviciosRequeridos[] = 'vaciado';
            if ($reporte->lavado) $serviciosRequeridos[] = 'lavado';
            if ($reporte->llenado) $serviciosRequeridos[] = 'llenado';

            $procesosRequeridos = $reporte->procesos->whereIn('tipo', $serviciosRequeridos);

            if ($procesosRequeridos->isEmpty()) {
                $reporte->estatus = 'pendiente';
                $reporte->save();
                $this->info("Reporte {$reporte->id} actualizado a pendiente");
                continue;
            }

            $todosCompletados = $procesosRequeridos->every(fn($p) => $p->estado === 'completado');

            if ($todosCompletados) {
                $reporte->estatus = 'completado';
                $reporte->save();
                $this->info("Reporte {$reporte->id} actualizado a completado");
                continue;
            }

            $algunoPendiente = $procesosRequeridos->contains(fn($p) => $p->estado !== 'completado');

            if ($algunoPendiente) {
                $reporte->estatus = 'en_proceso';
            } else {
                $reporte->estatus = 'incompleto';
            }

            $reporte->save();
            $this->info("Reporte {$reporte->id} actualizado a {$reporte->estatus}");
        }

        $this->info('Proceso de actualización completado.');

        return 0;
    }
}
