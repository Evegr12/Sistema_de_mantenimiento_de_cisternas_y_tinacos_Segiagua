<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    'requiere_extraccion',
    'requiere_lavado',
    'requiere_llenado',
    'estatus',
    'descripcion',
    
];

    public function alcaldia()
    {
        return $this->belongsTo(Alcaldia::class, 'alcaldia_id');
    }

    public function colonia()
    {
        return $this->belongsTo(Colonia::class, 'colonia');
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
}
