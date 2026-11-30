<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class VendorItem extends Model
{
  protected $fillable = ['vendor_id', 'name', 'unit', 'avg_price'];
  public function vendor()
  {
    return $this->belongsTo(Vendor::class, 'vendor_id');
  }
}