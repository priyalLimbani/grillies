<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model
{
  protected $fillable = ['restaurant_id', 'vendor_id', 'status', 'invoice', 'total_estimated', 'amount', 'shipping_date',
    'type', 'payment_status', 'payment_type', 'cheque_nro', 'cheque_status', 'cheque_date', 'notes'];
  public function vendor()
  {
    return $this->belongsTo(Vendor::class, 'vendor_id');
  }
  public function details()
  {
    return $this->hasMany(ExpenseDetail::class, 'expense_id');
  }
}
