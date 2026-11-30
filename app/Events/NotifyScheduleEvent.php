<?php
namespace App\Events;
use App\Schedule;
use App\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
class NotifyScheduleEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $schedules;
    public $employees;
    public $location;
    public $start;
    public $end;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($location, $start, $end)
    {
        $this->schedules = Schedule::active()
                        ->where('restaurant_location_id', $location->id)
                        ->whereBetween('start_date', [
                            $start->toDateTimeString(), 
                            $end->toDateTimeString()
                        ])
                        ->orderBy('start_date', 'asc')
                        ->get();
        $this->employees = Employee::whereHas('schedules', function(Builder $builder) use ($location, $start, $end) {
            $builder->where('schedules.restaurant_location_id', $location->id)
                    ->whereBetween('start_date', [
                        $start, 
                        $end
                    ]);
        })->get();
        $this->schedules = $this->schedules->groupBy('employee_id');
        $this->schedules = $this->schedules->map(function ($item, $key) {
            return $item->groupBy(function ($row, $ind) {
                return substr($row['start_date'], 0, 10);
            });
        });

        $this->location = $location;
        $this->start = $start;
        $this->end = $end;
    }
    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
