<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Reporte extends Model
{
    use HasFactory;

    protected $fillable = [
    'nombre_solicitante',
    'num_cel',
    'nombre_1ercontacto',
    'num_cel_1ercontacto',
    'nombre_2docontacto',
    'num_cel_2docontacto',
    'tipo_lugar',
    'alcaldia_id',
    'colonia',
    'codigo_postal',
    'calle',
    'num_ext',
    'num_int',
    'num_tinacos',
    'capacidad_tinacos',
    'num_cisternas',
    'capacidad_cisternas',
    'extraccion',
    'lavado',
    'llenado',
    'estatus',
    'descripcion',
    
];

    public function alcaldia()
    {
        return $this->belongsTo(Alcaldia::class, 'alcaldia_id');

    }

    public function colonia()
    {
        return $this->belongsTo(Colonia::class, 'colonia', 'id');
    }

     public function generarFolio()
    {
        if (!$this->folio) {
            $numero = str_pad($this->id, 4, '0', STR_PAD_LEFT);
            $this->folio = 'SEGIAGUA-' . $this->created_at->format('Ymd') . '-' . $numero;
            $this->save();
        }
    }

    // Un reporte tiene muchos procesos
    public function procesos()
    {
        return $this->hasMany(Proceso::class, 'report_id');
    }

    // Capturista
    public function capturista()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Usuario que lo completó
    public function completadoPor()
    {
        return $this->belongsTo(User::class, 'completado_por');
    }

    public function actualizarEstatus()
    {
        $serviciosRequeridos = [];
        if ($this->extraccion) $serviciosRequeridos[] = 'vaciado';
        if ($this->lavado) $serviciosRequeridos[] = 'lavado';
        if ($this->llenado) $serviciosRequeridos[] = 'llenado';

        // Obtener procesos requeridos directamente de BD para tener datos actualizados
        $procesosRequeridos = $this->procesos()
            ->whereIn('tipo', $serviciosRequeridos)
            ->get();

        Log::info('Estados procesos requeridos:', $procesosRequeridos->pluck('estado', 'tipo')->toArray());

        if ($procesosRequeridos->isEmpty()) {
            $this->estatus = 'pendiente';
            $this->save();
            return;
        }

        $todosCompletados = $procesosRequeridos->every(fn($p) => strtolower($p->estado) === 'completado');
        if ($todosCompletados) {
            $this->estatus = 'completado';
            $this->save();
            return;
        }

        $algunoEnProceso = $procesosRequeridos->contains(fn($p) => strtolower($p->estado) === 'en_proceso');
        if ($algunoEnProceso) {
            $this->estatus = 'en_proceso';
            $this->save();
            return;
        }

        $algunoPendiente = $procesosRequeridos->contains(fn($p) => strtolower($p->estado) === 'pendiente');
        if ($algunoPendiente) {
            $this->estatus = 'pendiente';
            $this->save();
            return;
        }

        $this->estatus = 'incompleto';
        $this->save();
    }

    // En Reporte.php (modelo)
    public function scopeActivos($query)
    {
        return $query->where('estatus', '!=', 'eliminado');
    }



}
