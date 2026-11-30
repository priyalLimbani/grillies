<?php
namespace App;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
    use Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
       'name', 'employee_id','email', 'password', 'restaurant_id', 'role', 'phone'
    ];
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
     public function address()
    {
      return $this->hasMany(Address::class, 'user_id', 'id');
    }
    public function location() {
       return $this->locations->first();
    }
    public function locations()
    {
      return $this->belongsToMany(RestaurantLocation::class, 'user_restaurant_location');
    }
    public function getKeyLocations()
    {
      $keyed = $this->locations->keyBy('id');
      $keyed = collect(array_keys($keyed->toArray()));
      
      return $keyed;
    }
    public function schedules()
    {
      return $this->hasMany('App\Schedule');
    }
    public function scheduleLogs()
    {
      return $this->hasMany('App\ScheduleLog');
    }
    public function employeeDetail(){
      return $this->belongsTo(Employee::class,'employee_id');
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
}
