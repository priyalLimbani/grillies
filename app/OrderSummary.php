<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class OrderSummary extends Model
{
    //
    protected $guarded=[];
    protected $attributes = [
      'name' => '0',
      'phone_no'=> '0'
    ];

    public function transaction()
    {
    	return $this->hasOne(Transaction::class,"order_id", "id");
    }
    public function address()
    {
      return $this->hasOne(Address::class, 'id', 'address_id');
    }
    public function restaurant()
    {
      return $this->belongsTo(RestaurantLocation::class, 'restaurant_id');
    }
}
