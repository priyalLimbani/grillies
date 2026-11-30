<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ErrorPaymentDetail extends Model
{
    //
    protected $guarded = [];
    public function successtransaction()
    {
    	return $this->hasOne(ErrorPaymentTransaction::class, 'id', 'error_payment_transaction_id');
    }
    public function transactions()
    {
    	return $this->hasMany(ErrorPaymentTransaction::class, 'error_payment_detail_id', 'id');
    }

}
