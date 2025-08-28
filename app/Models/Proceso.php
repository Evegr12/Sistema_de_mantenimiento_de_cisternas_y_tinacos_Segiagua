<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    use HasFactory;
    protected $table = 'procesos';
    protected $fillable = [
        'report_id', 'asignado_a', 'estado', 'tipo', 'user_id', 'organismo', 'placa_pipa',
        'metros_manguera', 'fecha_hora_asignacion', 'fecha_hora_finalizacion',
        'completado_por', 'completado', 'actividades', 'observaciones'
    ];

     protected static function booted()
    {
        static::updated(function ($proceso) {
            if ($proceso->isDirty('estado') && $proceso->estado === 'completado') {
                $proceso->reporte->actualizarEstatus();
            }
        });
        
        static::saved(function ($proceso) {
            if ($proceso->reporte) {
                $proceso->reporte->actualizarEstatus();
            }
        });

        static::deleted(function ($proceso) {
            if ($proceso->reporte) {
                $proceso->reporte->actualizarEstatus();
            }
        });
    }

    public function reporte()
    {
        return $this->belongsTo(Reporte::class, 'report_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }
}
