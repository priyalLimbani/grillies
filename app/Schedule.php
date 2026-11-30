<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Schedule extends Model
{
    use SoftDeletes;
    
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'schedules';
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
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'hourly_rate'   => 'float',
    ];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'start_date', 
        'end_date'
    ];
    public function employee()
    {
        return $this->belongsTo('App\Employee');
    }
    public function location()
    {
        return $this->belongsTo('App\RestaurantLocation', 'restaurant_location_id');
    }
    public function template()
    {
        return $this->belongsTo('App\ScheduleTemplates');
    }
    public function user()
    {
        return $this->belongsTo('App\User');
    }
    public function logs()
    {
        return $this->hasMany('App\ScheduleLog');
    }
    public function getSchedule()
    {
        return [
            $this->type_day => [
                $this->start_date->format('G') => [
                    'id' => $this->id,
                    'user' => $this->user,
                    'location' => $this->location->shortname,
                    'start_date' => $this->start_date->toDateTimeString(),
                    'end_date' => $this->end_date->toDateTimeString(),
                    'status' => $this->status,
                    'note' => $this->note,
                    'user_edit' => $this->getLogEdit(),
                    'user_approv' => $this->getLogApproved()
                ]
            ]
        ];
    }
    public function getLogEdit()
    {
        $data = $this->logs()->with('user')->where('type', 'edit')->latest('id')->first();
        return $data ? $data->user : null;
    }
    public function getLogApproved()
    {
        $data = $this->logs()->with('user')->where('type', 'approved')->latest('id')->first();
        return $data ? $data->user : null;
    }
    public function getHorus()
    {
        if ($this->status == 'active')
            return $this->end_date->diffInSeconds($this->start_date) * 1000;
        else
            return 0;
    }
    public function getPaid()
    {
        if ($this->getHorus() > 0)
            return $this->hourly_rate * (($this->getHorus() / (60*1000)) / 60 );
        else 
            return 0;
    }
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    public function scopeNotActive($query)
    {
        return $query->where('status', '!=','active');
    }
}
