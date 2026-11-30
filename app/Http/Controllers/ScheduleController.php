<?php
namespace App\Http\Controllers;
use App\User;
use Log;
use GuzzleHttp;
use Carbon\Carbon;
use App\Schedule;
use App\EmployeeAvailability;
use App\Employee;
use App\ScheduleTemplate;
use App\RestaurantLocation as Location;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Events\NotifyScheduleEvent as NotifySchedule;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request=null)
    {
        $drafts = $limitDate = null;
        $queryLocation = Location::with('schedules');

        if(\Auth::user()->role =='super')
            $locations = $queryLocation->get();
        if (\Auth::user()->role=='seniormanager')
            $locations = $queryLocation
                            ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();
        
        if (\Auth::user()->role == 'manager' || request()->segment(1) == 'manager') {
            $locations = \Auth::user()->locations;
            $locations = $queryLocation
                            ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();

            if (Carbon::now()->dayOfWeekIso == 7) {
                $limitDate = [
                    'minDate' => Carbon::today()->toDateString(),
                    'maxDate' => Carbon::today()->addWeek()->subDay()->toDateString(),
                ];
            } else {
                $limitDate = [
                    'minDate' => Carbon::today()->startOfWeek()->subDay()->toDateString(),
                    'maxDate' => Carbon::today()->endOfWeek()->subDay()->toDateString(),
                ];
            }
            //dd($limitDate);
        }
        if (\Auth::user()->role != 'manager')
            $drafts = Schedule::whereIn('restaurant_location_id', array_keys($locations->keyBy('id')->toArray()))
                        ->where('status', '!=', 'active')->count();
        if(!is_null($request->f) && !is_null($request->t)){
            // dd($request->f,$request->t);
            $last_sunday = date('Y-m-d',strtotime('sunday', strtotime($request->f)));
            // dd($last_sunday,$request->f);
        }
        else{
            $last_sunday = date('Y-m-d',strtotime('last sunday'));
        }
        $looplastdate=date( "Y-m-d", strtotime( "$last_sunday +6 days" ) );
        $monthdate=date('M, Y');
        $monthdate_m=date('m');
        $monthdate_y=date('Y');
        $stored_leaves=[];
        $unavailabilties=EmployeeAvailability::all();
        
     
        return view('schedule1.index', compact('locations', 'drafts','unavailabilties', 'limitDate','last_sunday','looplastdate','monthdate','monthdate_m','monthdate_y'));
    }
    public function mobileindex(Request $request=null)
    {
        $drafts = $limitDate = null;
        $queryLocation = Location::with('schedules');

        if(\Auth::user()->role =='super')
            $locations = $queryLocation->get();
        if (\Auth::user()->role=='seniormanager')
            $locations = $queryLocation
                            ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();
        
        if (\Auth::user()->role == 'manager' || request()->segment(1) == 'manager') {
            $locations = \Auth::user()->locations;
            if (Carbon::now()->dayOfWeekIso == 7) {
                $limitDate = [
                    'minDate' => Carbon::today()->toDateString(),
                    'maxDate' => Carbon::today()->addWeek()->subDay()->toDateString(),
                ];
            } else {
                $limitDate = [
                    'minDate' => Carbon::today()->startOfWeek()->subDay()->toDateString(),
                    'maxDate' => Carbon::today()->endOfWeek()->subDay()->toDateString(),
                ];
            }
        }
        if (\Auth::user()->role != 'manager')
            $drafts = Schedule::whereIn('restaurant_location_id', array_keys($locations->keyBy('id')->toArray()))
                        ->where('status', '!=', 'active')->count();
        if(!is_null($request->f) && !is_null($request->t)){
            // dd($request->f,$request->t);
            $last_sunday = date('Y-m-d',strtotime('sunday', strtotime($request->f)));
            // dd($last_sunday,$request->f);
            if(!is_null($request->sd)){
                // dd($request->f,$request->t);
                $selected_date = date('Y-m-d',strtotime($request->sd));
                // dd($last_sunday,$request->f);
            }
            else{
                $selected_date = $last_sunday;
            }
        }
        else{
            $last_sunday = date('Y-m-d',strtotime('last sunday'));
            if(!is_null($request->sd)){
                // dd($request->f,$request->t);
                $selected_date = date('Y-m-d',strtotime($request->sd));
                // dd($last_sunday,$request->f);
            }
            else{
                $selected_date = date('Y-m-d');
            }
        }

        $looplastdate=date( "Y-m-d", strtotime( "$last_sunday +6 days" ) );
        $monthdate=date('M, Y');
        $monthdate_m=date('m');
        $monthdate_y=date('Y');
            // $last_sunday
            // $looplastdate
        $unavailabilties=EmployeeAvailability::all();
        $allemployees=Employee::all();
        $alllocations=Location::all();
        $stored_time=[];
        foreach($allemployees as $emp){
            foreach($alllocations as $location){
                $stored_hours=Schedule::whereBetween('start_date',[$last_sunday.' 00:00:00',$looplastdate.' 23:59:59' ])->whereDate('start_date','<>',$selected_date)->where('restaurant_location_id',$location->id)->where('employee_id',$emp->id)->sum('hours');
                $stored_minutes=Schedule::whereBetween('start_date',[$last_sunday.' 00:00:00',$looplastdate.' 23:59:59' ])->whereDate('start_date','<>',$selected_date)->where('restaurant_location_id',$location->id)->where('employee_id',$emp->id)->sum('minutes');
                
                $stored_time['hours_emp_'.$emp->id.'_location_id_'.$location->id]=$stored_hours;
                $stored_time['minutes_emp_'.$emp->id.'_location_id_'.$location->id]=$stored_minutes;
            }
        }
            Schedule::whereBetween('start_date',[$last_sunday.' 00:00:00',$looplastdate.' 23:59:59' ])->where('start_date',$selected_date.' 00:00:00')->groupBy('employee_id')->select('employee_id');
        return view('schedule1.mobileindex', compact('locations', 'unavailabilties','selected_date','drafts', 'limitDate','last_sunday','looplastdate','monthdate','monthdate_m','monthdate_y','stored_time'));
    }
    public function monthlydata(Request $request=null)
    {
        $drafts = $limitDate = null;
        $queryLocation = Location::with('schedules');

        if(\Auth::user()->role =='super')
            $locations = $queryLocation->get();
        if (\Auth::user()->role=='seniormanager')
            $locations = $queryLocation
                            ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();
        
        if (\Auth::user()->role == 'manager' || request()->segment(1) == 'manager') {
            $locations = \Auth::user()->locations;
            if (Carbon::now()->dayOfWeekIso == 7) {
                $limitDate = [
                    'minDate' => Carbon::today()->toDateString(),
                    'maxDate' => Carbon::today()->addWeek()->subDay()->toDateString(),
                ];
            } else {
                $limitDate = [
                    'minDate' => Carbon::today()->startOfWeek()->subDay()->toDateString(),
                    'maxDate' => Carbon::today()->endOfWeek()->subDay()->toDateString(),
                ];
            }
        }
        if (\Auth::user()->role != 'manager')
            $drafts = Schedule::whereIn('restaurant_location_id', array_keys($locations->keyBy('id')->toArray()))
                        ->where('status', '!=', 'active')->count();
        if(!is_null($request->f) && !is_null($request->t)){
            // dd($request->f,$request->t);
            $last_sunday = date('Y-m-01',strtotime($request->f));
            // dd($last_sunday,$request->f);
        }
        else{
            $last_sunday = date('Y-m-01');
        }
        $looplastdate=date( "Y-m-t", strtotime($last_sunday) );
        $monthdate=date('M, Y');
        $monthdate_m=date('m');
        $monthdate_y=date('Y');
            // $last_sunday
            // $looplastdate
        
        if(isset($_GET['l'])){
             if(empty($_GET['l'])){
                $allemployees=Employee::where('disabled',0)->get();
             }

            $resid=$_GET['l'];
            $allemp= Employee::with('restaurants')->where('disabled',0)->get();
            foreach ($allemp as $key => $value) {
                foreach ($value->restaurants as $keys => $val) {
                    # code...
                     if($val->id == $resid){
                        $allemployees[$key]=$value;
                     }
                }
                # code...
            }
        }else{
          $allemployees=Employee::where('disabled',0)->get();
        }
       /* $allemployees=EmployeeRestaurantLocation::with('Employee', function($q){
            $q->where('restaurant_location_id','=',$resid);
       // ->where('restaurant_location_id', $resid)
        })->get();*/
      // dd($allemployees);
        $alllocations=Location::all();
        
        return view('schedule1.monthlydata', compact('locations','drafts', 'limitDate','last_sunday','looplastdate','monthdate','monthdate_m','monthdate_y','allemployees'));
    }
    // public function index()
    // {
    //     $drafts = $limitDate = null;
    //     $queryLocation = Location::with('schedules');

    //     if(\Auth::user()->role =='super')
    //         $locations = $queryLocation->get();
    //     if (\Auth::user()->role=='seniormanager')
    //         $locations = $queryLocation
    //                         ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();
        
    //     if (\Auth::user()->role == 'manager' || request()->segment(1) == 'manager') {
    //         $locations = \Auth::user()->locations;
    //         if (Carbon::now()->dayOfWeekIso == 7) {
    //             $limitDate = [
    //                 'minDate' => Carbon::today()->toDateString(),
    //                 'maxDate' => Carbon::today()->addWeek()->subDay()->toDateString(),
    //             ];
    //         } else {
    //             $limitDate = [
    //                 'minDate' => Carbon::today()->startOfWeek()->subDay()->toDateString(),
    //                 'maxDate' => Carbon::today()->endOfWeek()->subDay()->toDateString(),
    //             ];
    //         }
    //     }
    //     if (\Auth::user()->role != 'manager')
    //         $drafts = Schedule::whereIn('restaurant_location_id', array_keys($locations->keyBy('id')->toArray()))
    //                     ->where('status', '!=', 'active')->count();
    //     return view('schedule.index', compact('locations', 'drafts', 'limitDate'));
    // }
    public function create(Request $request)
    {
       $request= json_decode($request->data,true);
       $insert=array(); 
       for($i=1;$i<=$request['total_timepicker'];$i++){
            $date=$request['datefor_timepickertext_'.$i];
           //ini_set('max_input_vars','2000' );
            $starttime=$request['timepickertextstart_'.$i];
            $endtime=$request['timepickertextend_'.$i];
              $location_id=$request['locationfor_timepickertext_'.$i];
            $cell_no=$request['cellfor_timepickertext_'.$i];
            $rowno=$request['rowfor_timepickertext_'.$i];
            $emp_id=$request['employee_for_row_'.$rowno];
            
            $mysql_start_date=$date.' '.date("H:i", strtotime($starttime)).':00';
            $mysql_end_date=$date.' '.date("H:i", strtotime($endtime)).':00';
            if(($starttime != "") && ($endtime !="") && ($emp_id != "")){
                 //dd($starttime);
                // if(substr($starttime, -2)=="PM" && substr($endtime, -2)=="AM"){
                if((int)explode(':',$starttime)[0] > (int)explode(':',$endtime)[0]){
                    $enddate=date('Y-m-d', strtotime($date . ' +1 day'));
                    $finalenddate=$enddate.' '.date("H:i", strtotime($endtime)).':00';
                    $hoursandmin=getHoursandmin($mysql_start_date,$finalenddate);
                }
                else{
                    $hoursandmin=getHoursandmin($mysql_start_date,$mysql_end_date);
                }
                $note="";
                if(isset($request['note'])){
                    if(is_array($request['note'])){
                            $note=$request['note'][0];    
                    }else{
                            $note=$request['note'];
                        }
                }
                //delete array
         $overlapemp=Schedule::where('restaurant_location_id','!=',$location_id)->where('employee_id',$emp_id)
            ->where(function($query) use ($mysql_start_date, $mysql_end_date){
                  $query->whereBetween('start_date',[$mysql_start_date,$mysql_end_date])
                        ->orWhereBetween('end_date',[$mysql_start_date,$mysql_end_date]);
                })->count();
            if($overlapemp > 0){
                return 'isoverlap';
            }
                

                  $insert[$i]= [
                        'employee_id'=>$emp_id,
                        'restaurant_location_id'=>$location_id,
                        'type_day'=>$cell_no,
                        'start_date'=>(string)$mysql_start_date,
                        'end_date'=>(string)$mysql_end_date,
                        'template_id'=>$rowno,
                        'hours'=>$hoursandmin[0],
                        'minutes'=>$hoursandmin[1],
                        'note'=>$note,
                    ];
            }
        }
        \DB::beginTransaction();
        try{
           //dd($request);
        if(isset($request["date-start"])){
            if(is_array($request["date-start"])){
            foreach ($request["date-start"] as $key => $value) {
                $restaurant_location_id=$request['res_location_id'][$key];
            $date_start=$request["date-start"][$key];
            $date_end=$request["date-end"][$key];    
            $delete=Schedule::whereBetween('start_date',[$date_start.' 00:00:00',$date_end.' 23:59:59' ])->where('restaurant_location_id',$restaurant_location_id)->ForceDelete();
            }
        }else{
                $date_start=$request["date-start"];
                $date_end=$request["date-end"];
                 $restaurant_location_id=$request['res_location_id'];
                $delete=Schedule::whereBetween('start_date',[$date_start.' 00:00:00',$date_end.' 23:59:59' ])->where('restaurant_location_id',$restaurant_location_id)->ForceDelete();
            }
        }
            Schedule::insert($insert); 
             \DB::commit();
        } catch (\Exception $e) {          
            Log::debug("From scheduler ::".$e);          
            DB::rollBack();
           //return back();
        }
       return back();
            // $employees = Employee::with(['restaurants' => function($query) use ($request) {
        //     $query->where('restaurant_locations.id', $request->restaurant_id);
        // }])->get();
        // $location = Location::with('employes')->find($request->restaurant_id);
        // $querySchedules = Schedule::where('restaurant_location_id', $request->restaurant_id)
        //                 ->whereBetween('start_date', [$request->start, $request->end]);
        // if (\Auth::user()->role != 'manager')
        //     $querySchedules->where('status', 'active');
        // $schedules = $this->setStructData($querySchedules->get())->toJson();
        // $start = $request->start;
        // $end = $request->end;
        // return view('schedule.create', compact('employees', 'location', 'schedules', 'start', 'end'));
    }
    public function mobilecreate(Request $request)
    {
         //ini_set('max_input_vars','2000' );
        //dd($request->note);
        // $request->date-start;
        // $request->date-end;
        // dd(Schedule::whereBetween('start_date',[$request->{"date-start"},$request->{"date-end"}])->get());
        $selected_date=$request->{"date-selected"};
          \DB::beginTransaction();
        try{

            $delete=Schedule::whereBetween('start_date',[$selected_date.' 00:00:00',$selected_date.' 23:59:59' ])->forceDelete();
            for($i=1;$i<=$request->total_timepicker;$i++){
                $date=$request->{'datefor_timepickertext_'.$i};
                $starttime=$request->{'timepickertextstart_'.$i};
                $endtime=$request->{'timepickertextend_'.$i};
                $location_id=$request->{'locationfor_timepickertext_'.$i};
                $cell_no=$request->{'cellfor_timepickertext_'.$i};
                $rowno=$request->{'rowfor_timepickertext_'.$i};
                $emp_id=$request->{'employee_for_row_'.$rowno};
                
                Schedule::whereBetween('start_date',[$request->{"date-start"}.' 00:00:00',$request->{"date-end"}.' 23:59:59' ])->where('template_id',$rowno)->update([
                        'employee_id'=>$emp_id
                ]);
                $mysql_start_date=$date.' '.date("H:i", strtotime($starttime)).':00';
                $mysql_end_date=$date.' '.date("H:i", strtotime($endtime)).':00';
                if(!is_null($starttime) && !is_null($endtime) && !is_null($emp_id)){
                    // dd($request->timepickertextstart_1,$starttime);
                    // dd($endtime);
                    if(substr($starttime, -2)=="PM" && substr($endtime, -2)=="AM"){
                        $enddate=date('Y-m-d', strtotime($date . ' +1 day'));
                        $finalenddate=$enddate.' '.date("H:i", strtotime($endtime)).':00';
                        $hoursandmin=getHoursandmin($mysql_start_date,$finalenddate);
                    }
                    else{
                        $hoursandmin=getHoursandmin($mysql_start_date,$mysql_end_date);
                    }
                    $insert=Schedule::create([
                        'employee_id'=>$emp_id,
                        'restaurant_location_id'=>$location_id,
                        'type_day'=>$cell_no,
                        'start_date'=>$mysql_start_date,
                        'end_date'=>$mysql_end_date,
                        'template_id'=>$rowno,
                        'hours'=>$hoursandmin[0],
                        'minutes'=>$hoursandmin[1],
                         'note'=>$request->note,
                    ]);
                }
            }
            \DB::commit();
          } catch (\Exception $e) {
             Log::debug("From Mobile scheduler ::".$e);
              DB::rollBack();
              return back();
           }
          
        return back();
        // $employees = Employee::with(['restaurants' => function($query) use ($request) {
        //     $query->where('restaurant_locations.id', $request->restaurant_id);
        // }])->get();
        // $location = Location::with('employes')->find($request->restaurant_id);
        // $querySchedules = Schedule::where('restaurant_location_id', $request->restaurant_id)
        //                 ->whereBetween('start_date', [$request->start, $request->end]);
        // if (\Auth::user()->role != 'manager')
        //     $querySchedules->where('status', 'active');
        // $schedules = $this->setStructData($querySchedules->get())->toJson();
        // $start = $request->start;
        // $end = $request->end;
        // return view('schedule.create', compact('employees', 'location', 'schedules', 'start', 'end'));
    }
    public function search(Request $request){
        $drafts = $limitDate = null;
        $queryLocation = Location::with('schedules');

        if(\Auth::user()->role =='super')
            $locations = $queryLocation->get();
        if (\Auth::user()->role=='seniormanager')
            $locations = $queryLocation
                            ->whereIn('id',  \Auth::user()->getKeyLocations()->toArray())->get();
        
        if (\Auth::user()->role == 'manager' || request()->segment(1) == 'manager') {
            $locations = \Auth::user()->locations;
            if (Carbon::now()->dayOfWeekIso == 7) {
                $limitDate = [
                    'minDate' => Carbon::today()->toDateString(),
                    'maxDate' => Carbon::today()->addWeek()->subDay()->toDateString(),
                ];
            } else {
                $limitDate = [
                    'minDate' => Carbon::today()->startOfWeek()->subDay()->toDateString(),
                    'maxDate' => Carbon::today()->endOfWeek()->subDay()->toDateString(),
                ];
            }
        }
        if (\Auth::user()->role != 'manager')
            $drafts = Schedule::whereIn('restaurant_location_id', array_keys($locations->keyBy('id')->toArray()))
                        ->where('status', '!=', 'active')->count();
       
        $last_sunday = $request->startdate;
        $looplastdate=$request->enddate;
        $actuallast_sunday = $request->actualstartdate;
        $actuallooplastdate=$request->actualenddate;
        $monthdate=date('M, Y', strtotime($request->actualstartdate));
        $monthdate_m=date('m', strtotime($request->actualstartdate));
        $monthdate_y=date('Y', strtotime($request->actualstartdate));
        $loca_id=$request->loca_id;
        return view('schedule1.duplicatedata', compact('locations', 'loca_id','drafts', 'limitDate','last_sunday','looplastdate','monthdate','monthdate_m','monthdate_y','actuallast_sunday','actuallooplastdate'));
    }
    public function sync(Request $request, $id)
    {
        $request->merge([
            'arry'  => collect(json_decode($request->get('arry'))),
        ]);
        $location = Location::findOrFail($id);
        $rows = $this->getArrayData($request->arry, $location);
        foreach ($rows->where('status', 'delete') as $row) {
            Schedule::find($row['id'])->update([
                'user_id' => isset($row['user_id']) ? $row['user_id'] : \Auth::id(),
                'status' => 'delete',
                'note' => $row['note']
            ]);
        }
        $template = ScheduleTemplate::firstOrCreate([
            'restaurant_location_id' => $location->id,
            'start_at' => $request->start,
            'end_at' => $request->end,
        ]);
            
        $drafts = [];
        foreach ($rows->where('status', '!=', 'delete') as $row) {
            if (\Auth::user()->role == 'manager' && !isset($row['status']))
                $row['status'] = 'draft';
            $row['template_id'] = $template->id;
            $dat = Schedule::firstOrCreate($row);
            $dat->logs()->create([
                'type' => isset($row['id']) ? 'edit' : 'create',
                'user_id' => \Auth::id()
            ]);
            if (\Auth::user()->role != 'manager' && $dat->status == 'draft') {
                $drafts[] = $dat->id;
                $dat->update([
                    'status' => 'active'
                ]);
            }
            
            if (!$dat->user_id)
                $dat->update([
                    'user_id' => \Auth::id()
                ]);
        }
        $location->load('schedules');
        /*
        if (\Auth::user()->role == 'manager') {
            if ($location->schedules()->where('status', 'draft')->count() > 0) {
                $seniors = User::whereHas('locations', function(Builder $builder) use ($id) {
                    $builder->where('restaurant_locations.id', $id);
                })->where('role', 'seniormanager')->get();
    
                if ($seniors->isNotEmpty())
                    foreach ($seniors as $senior) {
                        if ($senior->phone) {
                            $message = view('mail.sms-schedule-senior-manager', 
                                [
                                    'senior' => $senior, 
                                    'location' => $location,
                                    'start' => Carbon::parse($request->get('start')),
                                    'end'   => Carbon::parse($request->get('end')),
                                ]
                            )->render();
                            
                            $status = $this->sendSmsGuzzle($senior->setupPhone(), $message);
                        }
                    }
            }
        } 
        */
        $type = 'success';
        $msg = __('Employee has been updated');
        if (\Auth::user()->role == 'seniormanager')
            return redirect()->route('senior.schedules.index', $location)->with($type, $msg);
        elseif (\Auth::user()->role == 'manager')
            return redirect()->route('manager.schedules.index', $location)->with($type, $msg);
        else
            return redirect()->route('schedules.index')->with($type, $msg);
    }
    public function get(Request $request)
    {
        $request->merge([
            'start'  => Carbon::parse($request->get('start'))->startOfDay()->toDateTimeString(),
            'end'  => Carbon::parse($request->get('end'))->endOfDay()->toDateTimeString(),
        ]);
        $query = Schedule::with('employee', 'location');
        if (\Auth::user()->role == 'seniormanager' || \Auth::user()->role == 'manager')
            $query->whereHas('location', function (Builder $builder) {
                $builder->whereIn('id', \Auth::user()->getKeyLocations()->toArray());
            });
        if ($location = $request->get('location'))
            $query->where('restaurant_location_id', $location);
        
        if ($except = $request->get('except'))
            $query->where('restaurant_location_id', '!=', $except);
        
        if ($request->has('status') && $request->status == 'draft')
            $query->notActive();
        elseif (!$request->has('full'))
            $query->active();
        
        $query->whereBetween('start_date', [$request->start, $request->end]);
        $schedules = $query->get();
        return $this->setStructData($schedules)->toJson();
    }
    public function template(Request $request)
    {
        $query = Schedule::active()
                        ->where('restaurant_location_id', $request->get('location'));
        if (\Auth::user()->role=='seniormanager' || \Auth::user()->role == 'manager')
            $query->whereHas('location', function (Builder $builder) {
                $builder->whereIn('id', \Auth::user()->getKeyLocations()->toArray());
            });
        $nowStart = Carbon::now()->startOfDay()->addDays(4);
        $templates = collect([]);
        
        for ($i=0; $i < 4; $i++) { 
            
            if ($nowStart->isSunday()) {
                $nowEnd = $nowStart->copy()
                    ->addDays($nowStart->dayOfWeekIso - 1)
                    ->endOfDay();
            } else{
                $nowStart->subDays($nowStart->dayOfWeekIso);
                $nowEnd = $nowStart->copy()->addDays(6)->endOfDay();
            }
            $query->whereBetween('start_date', [
                $nowStart->toDateTimeString(), 
                $nowEnd->toDateTimeString()
            ]);
            if ($query->count())
                $templates->push([
                    'start_date' => $nowStart->toDateTimeString(),
                    'end_date' => $nowEnd->toDateTimeString(),
                ]);
            $nowStart->subWeek();
        }
         
        return $templates->toJson();
    }
    public function templateCopy(Request $request)
    {
        $request->merge([
            'start'  => Carbon::parse($request->get('start'))->startOfDay(),
            'end'  => Carbon::parse($request->get('end'))->endOfDay(),
            'template_start'  => Carbon::parse($request->get('template_start')),
            'template_end'  => Carbon::parse($request->get('template_end')),
        ]);
        
        $schedules = Schedule::active()
                        ->where('restaurant_location_id', $request->restaurant_id)
                        ->whereBetween('start_date', [
                            $request->template_start->toDateTimeString(), 
                            $request->template_end->toDateTimeString()
                        ])
                        ->get();
        
        foreach ($schedules as $schedule) {
            $dateStart = $request->start->toDateString().' '.$schedule->start_date->toTimeString();
            $dateEnd = $request->start->toDateString().' '.$schedule->end_date->toTimeString();
            $start = Carbon::parse($dateStart)->addDays($schedule->type_day);
            $end = Carbon::parse($dateEnd)->addDays($schedule->type_day);

            Schedule::create([
                'employee_id' => $schedule->employee_id,
                'restaurant_location_id' => $schedule->restaurant_location_id,
                'type_day' => $schedule->type_day,
                'hourly_rate' => $schedule->hourly_rate,
                'start_date' => $start,
                'end_date' => $end
            ]);
        }
        return redirect()->route('schedules.create', [
            'restaurant_id' => $request->restaurant_id,
            'start' => $request->start->toDateTimeString(),
            'end' => $request->end->toDateTimeString(),
        ]);
    }
    public function smsSend(Request $request)
    {
        if (!env('API_SMS')) {
            $msg = __('Error: :msg', ['msg' => 'Cannot send sms, service not configured']);
            return response()->json($msg, 400);
        }
        $response = [];
        $request->merge([
            'start'  => Carbon::parse($request->get('start'))->startOfDay(),
            'end'  => Carbon::parse($request->get('end'))->endOfDay(),
        ]);
        $employees = Employee::get();
        $location = Location::find($request->location);
        $managers = User::whereHas('locations', function(Builder $builder) use ($id) {
                    $builder->where('restaurant_locations.id', $id);
                })->where('role', 'manager')->get();
        $schedules = Schedule::active()
                        ->where('restaurant_location_id', $request->location)
                        ->whereBetween('start_date', [
                            $request->start->toDateTimeString(), 
                            $request->end->toDateTimeString()
                        ])
                        ->orderBy('start_date', 'asc')
                        ->get();
        $schedules = $schedules->groupBy('employee_id');
        $schedules = $schedules->map(function ($item, $key) {
            return $item->groupBy(function ($row, $ind) {
                return substr($row['start_date'], 0, 10);
            });
        });
        $msgManager = '%0a';
        foreach ($schedules as $id => $schedule) {
            $employee = $employees->where('id', $id)->first();
            $message = view('mail.sms-schedule', 
                [
                    'employee' => $employee, 
                    'location' => $location,
                    'schedule' => $schedule,
                    'start' => $request->start,
                    'end'   => $request->end,
                ]
            )->render();
            $msgManager .=view('mail.sms-render-employee', 
                [
                    'employee' => $employee, 
                    'schedule' => $schedule,
                ]
            )->render();
            $status = $this->sendSmsGuzzle($employee->setupPhone(), $message);
            $response[$id] = [
                'phone' => $employee->setupPhone(),
                'name' => $employee->fullname,
                'status' => json_decode($status)
            ];
            $msgManager .= '%0a';
        }
        foreach ($managers as $manager) {
            if ($manager->phone) {
                $message = view('mail.sms-schedule-manager', 
                    [
                        'manager' => $manager, 
                        'location' => $location,
                        'msgManager' => $msgManager,
                        'start' => $request->start,
                        'end'   => $request->end,
                    ]
                )->render();
                $status = $this->sendSmsGuzzle($manager->setupPhone(), $message);
                $response[$id] = [
                    'phone' => $manager->setupPhone(),
                    'name' => $manager->name,
                    'status' => json_decode($status)
                ];
            }
        }
        
        return $response;
    }
    public function showChangeSchedules(Request $request)
    {
        $drafts = ScheduleTemplate::with('schedules', 'location')
                    ->whereHas('schedules', function (Builder $builder) {
                        $builder->where('status', '!=', 'active');
                    })->get();
        return view('schedule.approved', compact('drafts'));
    }
    public function approved(Request $request)
    {
        try {
            if ($row = Schedule::find($request->id)) {
                if ($request->type == 'active') {
                    if ($request->status == 'delete')
                        $row->forceDelete();
                    else {
                        Schedule::whereBetween('start_date', [$request->start, $request->end])
                                ->where('status', 'active')
                                ->where('id', '!=', $request->id)
                                ->delete();
                        $row->update([
                            'status' => 'active'
                        ]);
                        $row->logs()->create([
                            'type' => 'approved',
                            'user_id' => \Auth::id()
                        ]);
                    }
                } else {
                    if ($request->status == 'delete') 
                        $row->update([
                            'status' => 'active'
                        ]);
                    else
                        $row->forceDelete();
                }
            }
            return response()->json([], 200);
        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'error' => [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage(),
                ],
            ];
            return response()->json($response, 400);
        }
    }
    public function sendSmsGuzzle($phone, $message)
    {
        $client = new GuzzleHttp\Client();
        $headers = [
            'content-type' => 'application/json',
            'authkey' => env('API_SMS')
        ];
        $body = [
            "sender" => "GRILLI",
            "route" => "4",
            "country" => "0",
            "sms" => [
                [
                    "message" => $message,
                    "to" => [$phone]
                ]
            ]
        ];
        $request = new GuzzleHttp\Psr7\Request(
            'POST', 
            'https://api.msg91.com/api/v2/sendsms?country=0',
            $headers, 
            json_encode($body)
        );
        $response = $client->send($request);
        $result = $response->getBody();
        return $result;
    }
    public function getArrayData($arry, $location)
    {
        $data = [];
        foreach ($arry as $row) {
            $head = [
                'restaurant_location_id' => $location->id,
                'employee_id' => $row->employee_id,
                'hourly_rate' => $row->hourly_rate,
            ];
            foreach ($row->schedules as $day => $dates) {
                if ($dates) {
                    $head['type_day'] = $day;
                    foreach ($dates as $date) {
                        if ($date) {
                            $dat = [
                                'start_date' => $date->start_date,
                                'end_date' => $date->end_date,
                            ];
                            if (isset($date->id))
                                $dat['id'] = $date->id;
                            
                            if (isset($date->status))
                                $dat['status'] = $date->status;
                            
                            if (isset($date->note))
                                $dat['note'] = $date->note;
                            if (isset($date->user))
                                $dat['user_id'] = $date->user->id;
                            else
                                $dat['user_id'] = null;
                            $data[] = array_merge($head, $dat);
                        }
                            
                    }
                }
            }
        }
        return collect($data);
    }
    public function setStructData($schedules)
    {
        $data = collect([]);
        foreach ($schedules as $row) {
            if ($data->where('employee_id', $row->employee_id)->count() == 0)
                $data->push([
                    'employee_id' => $row->employee_id,
                    'name' => $row->employee->fullname,
                    'hourly_rate' => $row->hourly_rate,
                    'schedules' => $row->getSchedule(),
                    'total_horus' => $row->getHorus(),
                    'total_paid' => $row->getPaid()
                ]);
            else {
                foreach ($row->getSchedule() as $key => $hour) 
                    foreach ($hour as $k => $value) {
                        $select = $data->where('employee_id', $row->employee_id)->first();
                        $select['schedules'][$key][$k] = $value;
                        $select['total_horus'] += $row->getHorus();
                        $select['total_paid'] += $row->getPaid();
                    }

                foreach ($data as $i => $dat)
                    if ($dat['employee_id'] == $select['employee_id'])
                        $data[$i] = $select;
            }
        }
        return $data;
    }
    public function setupPhone($phone)
    {
      $phone = str_replace('+', '', $phone);
      $phone = str_replace(' ', '', $phone);
      $phone = str_replace('-', '', $phone);
      $phone = str_replace('(', '', $phone);
      $phone = str_replace(')', '', $phone);
      return $phone;
    }

    public function updateApproval(Request $request){
        $data=explode(',', $request->id);
        foreach ($data as $key => $value) {
            //dd($value);
           $id=$value;
           $schedule=Schedule::find($id);
           if($request->updatestatus == "Pending"){
                $approval_status="Pending";
           }
           if($request->updatestatus == "Approved"){
            $approval_status="Approved";
           }
           $schedule->update(['approval_status'=>$approval_status]); 
        }
        return $approval_status;
    }
}
