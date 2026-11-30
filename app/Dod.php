<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Dod extends Model
{
    //
    protected $guarded=[];
    public function itemName()
    {
      return $this->belongsTo(Item::class, 'itemid', 'id');
    }
    
}
