<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class Employee extends Model
{
  protected $fillable = ['first_name', 'last_name', 'phone', 'email', 'restaurant_id', 'employee_id','position','hours','per_hour_amount','lumpsum_amount','lumpsum_time'];
  public function restaurants()
  {
    // return $this->belongsToMany(RestaurantLocation::class)->withPivot('hourly_rate');
    return $this->belongsToMany(RestaurantLocation::class)->withPivot('hourly_rate');
  }
  public function getFullNameAttribute()
  {
    return $this->first_name . ' ' . $this->last_name;
  }
  public function schedules()
  {
    return $this->hasMany('App\Schedule');
  }
  public function getKeyLocations()
  {
    $keyed = $this->restaurants->keyBy('id');
    $keyed = $keyed->map(function($item, $key) {
      return $item->pivot->hourly_rate;
    });
    
    return $keyed;
  }
  public function hasPivot()
  {
    return $this->restaurants->count();
  }
  public function firstRestaurant()
  {
    return $this->restaurants->first();
  }
  public function getfirstPivot()
  {
    return $this->firstRestaurant()->pivot;
  }
  public function setupPhone()
  {
    $phone = str_replace('+', '', $this->phone);
    $phone = str_replace(' ', '', $phone);
    $phone = str_replace('-', '', $phone);
    $phone = str_replace('(', '', $phone);
    $phone = str_replace(')', '', $phone);
    return $phone;
  }

  public function userdetail(){
    return $this->belongsTo(User::class,'id','employee_id')->withDefault();
  }
  public function leaveExist($date){
    
    return EmployeeLeave::where('employee_id',$this->id)->where('date',$date)->exists();
  }
  public function getfile($doc_number){
    $exists=EmployeeDocument::where("employee_id",$this->id)->where('doc_number',$doc_number)->exists();
    if($exists){
      $doc_detail=EmployeeDocument::where("employee_id",$this->id)->where('doc_number',$doc_number)->first();
      return [$doc_detail->name,$doc_detail->path];
    }
    else{
      return [null,null];
    }
  }
  
}
