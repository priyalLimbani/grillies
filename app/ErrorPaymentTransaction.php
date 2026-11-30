<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ErrorPaymentTransaction extends Model
{
    protected $guarded=[];
    public function user()
    {
    	return $this->belongsTo(ErrorPaymentDetail::class, 'error_payment_detail_id', 'id');
    }
}
