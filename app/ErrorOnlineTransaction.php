<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ErrorOnlineTransaction extends Model
{
    //
    protected $guarded = [];
    public function transaction()
    {
    	return $this->hasOne(Transaction::class,"order_id", "order_id");
    }
    public function orderdetail()
    {
      return $this->hasOne(OrderSummary::class, 'id', 'order_id');
    }
    // public function cash_collection_schedule()
    // {
    //   return $this->belongsTo(ErrorPaymentDetail::class, 'user_id', 'user_id');
    // }

}
