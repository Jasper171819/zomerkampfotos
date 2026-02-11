<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camp extends Model
{
    public function week() 
    {
        return $this->belongsTo(Week::class);
    }
    public function photos() 
    {
        return $this->hasMany(Photo::class);
    }
}
