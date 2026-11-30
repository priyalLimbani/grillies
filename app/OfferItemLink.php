<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class OfferItemLink extends Model
{
    //
    protected $guarded=[];
    public function offerItemName()
    {
      return $this->belongsTo(Item::class, 'valid_on_item_id', 'id');
    }
}
