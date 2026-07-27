<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colonia extends Model
{
    //
    public function alcaldia()
    {
        return $this->belongsTo(Alcaldia::class, 'alcaldia_id');
    }

}
