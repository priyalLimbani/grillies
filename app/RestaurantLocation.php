<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class RestaurantLocation extends Model
{
  use SoftDeletes;
  protected $fillable = ['shortname', 'fullname', 'email', 'phone','ctip'];
  //
  public function openClose()
  {
    return $this->hasOne(OpenClose::class, 'restaurant_id');
  }
  public function pinCodes()
  {
    return $this->hasMany(LocationCode::class, 'restaurant_id');
  }
  public function employes()
  {
    return $this->belongsToMany(Employee::class)->where('notanemployee',0)->where('disabled','0')->withPivot('hourly_rate');
  }
  public function users()
  {
    return $this->belongsToMany(User::class, 'user_restaurant_location');
  }
  public function schedules()
  {
    return $this->hasMany('App\Schedule');
  }
  public function scheduleTemplates()
  {
    return $this->hasMany('App\ScheduleTemplate');
  }
  protected $dates = ['deleted_at'];
  
}
