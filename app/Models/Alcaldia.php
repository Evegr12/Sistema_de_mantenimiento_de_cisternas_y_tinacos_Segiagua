<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alcaldia extends Model
{
    //
    public function colonias()
    {
        return $this->hasMany(Colonia::class, 'alcaldia_id');
    }

    public function reportes()
    {
        return $this->hasMany(Reporte::class, 'alcaldia_id');
    }


}
