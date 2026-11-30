<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Vendor extends Model
{
  use SoftDeletes;
  protected $fillable = ['name', 'phone', 'email', 'address'];
  public function restaurants()
  {
    return $this->hasMany(VendorRestaurant::class, 'vendor_id');
  }
  public function items()
  {
    return $this->hasMany(VendorItem::class, 'vendor_id');
  }
  public function expenses()
  {
    return $this->hasMany(Expense::class, 'vendor_id');
  }
  protected $dates = ['deleted_at'];
}
