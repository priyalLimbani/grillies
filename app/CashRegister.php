<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class CashRegister extends Model
{
  protected $fillable = ['restaurant_id', 'date', 'status', 'b_100', 'b_50', 'b_20', 'b_10', 'b_5', 'b_2', 'b_1',
    'b_025', 'b_010', 'b_005', 'total', 'till', 'cash_web', 'cash_instore', 'cash_expense', 'cash_providers',
    'difference', 'done_by'];
}
