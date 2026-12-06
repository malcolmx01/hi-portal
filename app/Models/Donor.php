<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{

    protected $guarded = [''];
    
    public function scopeIsActive($query)
    {
        return $query->where('isactive', 1);
    }

}
