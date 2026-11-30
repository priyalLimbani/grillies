<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SlabEvent extends Model
{
    protected $guarded=[];

    public function events(){
        return $this->belongsTo(Slab::class,'slab_id');
    }
}
