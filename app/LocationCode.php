<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class LocationCode extends Model
{
    //
    public function restaurant()
    {
		return $this->belongsTo(RestaurantLocation::class, 'restaurant_id');
	}
}
