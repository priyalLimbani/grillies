Hi {{$employee->fullname}}; update of the schedule from {{$location->shortname}}on the date {{$start->format('d')}} to {{$end->format('d, M Y')}}:%0a
@foreach ($schedule as $day => $hours)
-{{Carbon::parse($day)->format('D d, M')}}:%0a
@foreach ($hours as $i => $hour)
    +{{$hour->start_date->format('H:i')}} - {{$hour->end_date->format('H:i')}}@if($i < $hours->count())%0a @endif
@endforeach 
@endforeach