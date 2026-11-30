<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ExpenseDetail extends Model
{
  protected $fillable = ['expense_id', 'item_id', 'quantity', 'unit_value', 'total_value'];
  public function expense()
  {
    return $this->belongsTo(Expense::class, 'expense_id');
  }
  public function item()
  {
    return $this->belongsTo(VendorItem::class, 'item_id');
  }
}
