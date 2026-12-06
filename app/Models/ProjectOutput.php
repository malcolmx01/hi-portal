<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectOutput extends Model
{

    protected $guarded = [''];

    public function activities()
    {
        return $this->hasMany('App\Models\ProjectActivity','output_id');
    }
    

}
