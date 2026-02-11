<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Week extends Model
{
    public function camps() 
    {
        return $this->hasMany(Camp::class);
    }
}
