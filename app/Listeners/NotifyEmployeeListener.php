<?php
namespace App\Listeners;
use App\Traits\Sms;
use App\Events\NotifyScheduleEvent;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
class NotifyEmployeeListener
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
        foreach ($event->schedules as $id => $schedule) {
            $employee = $event->employees->where('id', $id)->first();
            $message = view('mail.sms-schedule', 
                [
                    'employee' => $employee, 
                    'location' => $event->location,
                    'schedule' => $schedule,
                    'start' => $event->start,
                    'end'   => $event->end,
                ]
            )->render();
            $this->sendSms($employee->setupPhone(), $message);
        }
    }
}
