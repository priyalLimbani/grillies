<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Offer extends Model
{
    protected $guarded=[];
    public function validItemList()
    {
      return $this->hasOne(OfferItemLink::class, 'offer_id', 'id');
    }
    public function dodItem()
    {
      return $this->hasOne(Dod::class, 'offer_id', 'id');
    }

//offer is active or not
    public static function isofferactive($offerid){
      $isactive=Offer::where('id', '=', $offerid)->value('active');
      if($isactive==1) {
        return 'true';
      }else{
        return 'false';
      }
    }

//function for updating value of active column in offer tabel
    public static function offerstatus($offerid, $usetype)
    {
        if($usetype=='autodestroy'){
          return Offer::find($offerid)->update(['active' => '0']);
        }
    }

}
