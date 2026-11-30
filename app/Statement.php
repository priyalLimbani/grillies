<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Statement extends Model
{
    protected $fillable = ['id', 'restaurant_id', 'date', 'o_wb',
    'o_total', 'c_wb', 'c_pos', 'c_total', 'f_db', 'f_dt', 'f_ex', 'f_ec', 'f_total',
    't_cit', 't_short', 't_actual','added_at'];
    protected $dates = ['added_at'];
    protected $appends = ['is_expired'];
    public function restaurant(){
      return $this->belongsTo(RestaurantLocation::class, 'restaurant_id');
    }

    public function getisExpiredAttribute(){
      $olddateshouldbe = date("Y-m-d H:i:s", strtotime('-24 hours'));
      if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
        return false;
      }
      if($olddateshouldbe>$this->added_at){
        return true;
      }
      else{
        return  false;
      }
    }
}
