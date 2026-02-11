<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    public function camp() 
    {
        return $this->belongsTo(Camp::class);
    }
}
