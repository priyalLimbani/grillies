<?php
namespace App\Listeners;
use App\User;
use App\Traits\Sms;
use App\Events\NotifyScheduleEvent;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
class NotifyManagerListener
{
    use Sms;
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }
    /**
     * Handle the event.
     *
     * @param  NotifyScheduleEvent  $event
     * @return void
     */
    public function handle(NotifyScheduleEvent $event)
    {
        $managers = User::whereHas('locations', function(Builder $builder) use ($event) {
            $builder->where('restaurant_locations.id', $event->location->id);
        })->where('role', 'manager')->get();
        $msgManager = '%0a';
        foreach ($event->schedules as $id => $schedule) {
            $employee = $event->employees->where('id', $id)->first();
            $msgManager .=view('mail.sms-render-employee', 
                [
                    'employee' => $employee, 
                    'schedule' => $schedule,
                ]
            )->render();
        }
        foreach ($managers as $manager) {
            if ($manager->phone) {
                $message = view('mail.sms-schedule-manager', 
                    [
                        'manager' => $manager, 
                        'location' => $event->location,
                        'msgManager' => $msgManager,
                        'start' => $event->start,
                        'end'   => $event->end,
                    ]
                )->render();
                $this->sendSms($manager->setupPhone(), $message);
            }
        }
    }
}
