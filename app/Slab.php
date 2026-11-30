<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Slab extends Model
{
    protected $guarded=[];

    public function events(){
        return $this->hasMany(SlabEvent::class);
    }
}
