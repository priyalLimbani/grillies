<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class ScheduleLog extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'schedule_logs';
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];
    public function schedule()
    {
        return $this->belongsTo('App\Schedule');
    }
    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
