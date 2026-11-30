<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Item extends Model
{
    //
     public function hasBun($categoryid)
    {
      return ProductCategory::select('has_bun')->where('id', '=', $category)->get();
      if(ProductCategory::select('has_bun')->where('id', '=', $category)->get()==1){
      	$bundetail=App\Bread::all();
     }
     else{
      }
    }
    public function price()
    {
      return $this->hasOne(ItemSizePrice:: class);
    }
    public function itemsizeprice()
    {
      return $this->hasOne(ItemSizePrice::class, 'item_id', 'id');
    }
      public function categoryName()
      {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
      }
}
