<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ScheduleTemplate extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'schedule_templates';
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'start_at', 
        'end_at'
    ];
    public function schedules()
    {
        return $this->hasMany('App\Schedule', 'template_id');
    }
    public function location()
    {
        return $this->belongsTo('App\RestaurantLocation', 'restaurant_location_id');
    }
    public function getRangeDate()
    {
        return $this->start_at->format('d M').' - '.$this->end_at->format('d M, Y');
    }
}
