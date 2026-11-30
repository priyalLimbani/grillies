<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class VendorRestaurant extends Model
{
  protected $fillable = ['restaurant_id', 'vendor_id'];
  public function restaurant()
  {
    return $this->belongsTo(RestaurantLocation::class, 'restaurant_id');
  }
  public function vendor()
  {
    return $this->belongsTo(Vendor::class, 'vendor_id');
  }
}
