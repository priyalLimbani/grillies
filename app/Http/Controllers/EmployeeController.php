<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Employee;
use App\User;
use App\EmployeeDocument;
use App\RestaurantLocation;
use App\Schedule;
use App\EmployeeLeave;
use App\EmployeeAvailability;
use App\RestaurantLocation as Location;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\CreateEmployeeRequest as CreateEmployee;
use App\Http\Requests\UpdateEmployeeRequest as UpdateEmployee;
class EmployeeController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function __construct()
  {
       $this->middleware('auth');
  }
  public function index()
  {
    $locations = RestaurantLocation::all();
    $employees = Employee::with('restaurants')->get();
    return view('super.employees', compact('employees', 'locations'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(CreateEmployee $request)
  {
    try {
      // $employee = Employee::create($request->except('locations'));
      $employee = Employee::create([
        'first_name'=>$request->first_name,
        'last_name'=>$request->last_name,
        'phone'=>$request->phone,
        'email'=>$request->login_email,
        'employee_id'=>$request->employee_id,
        'position'=>$request->position,
        'hours'=>$request->hours,
        'per_hour_amount'=>$request->per_hour_amount,
        'lumpsum_amount'=>$request->lumpsum_amount,
        'lumpsum_time'=>$request->lumpsum_time,
        'notanemployee'=>$request->notanemployee=="1"?1:0,
      ]);
      $emp_id=$employee->id;
      // Employee::whereId($emp_id)->update([
      //   'employee_id'=>$emp_id,
      // ]);
      // $employee->restaurants()->attach($request->locations());
      foreach($request->locations() as $key=>$value){
        \DB::table('employee_restaurant_location')->insert(
          ['employee_id' => $emp_id, 'restaurant_location_id' =>$key]
        );
      }
      if($request->position=='Senior manager' || $request->position=='Manager'){
        
        if($request->position=='Senior manager'){
          $roletostore='seniormanager';
        }
        else{
          $roletostore='manager';
        }
        $user=User::create([
          'name'=>$request->first_name.' '.$request->last_name,
          'employee_id'=>$emp_id,
          'email'=>$request->login_email,
          'password'=>bcrypt($request->password),
          'role'=>$roletostore,
          'navigationlinks'=>'Settings,Change password',
        ]);
        $user->locations()->attach(array_keys($request->locations));
      }else{
        User::create([
          'name'=>$request->first_name.' '.$request->last_name,
          'employee_id'=>$emp_id,
          'email'=>$request->login_email,
          'password'=>bcrypt($request->password),
          'role'=>'employee',
        ]);
      }
      for($i=1;$i<6;$i++){
          $filename=$request->{'file_name_'.$i};
        // file start
          if ($request->hasFile('file_'.$i)) {
              $file = $request->file('file_'.$i);
              $filepaths='';
                  // foreach($files as $file){
                      $destinationPath = 'empdocuments';
                      $newfilename=date("dmY").date("His").'_'.str_replace(",","_",$file->getClientOriginalName());
                      $file->move($destinationPath,$newfilename);
                      // if(is_image($destinationPath.'/'.$newfilename)){
                      //     $destinationthumbPath = 'empdocuments';
                      //     createThumbnail($destinationPath.'/'.$newfilename, $destinationthumbPath.'/'.$newfilename, 600);
                      // }
                      $filepath=$newfilename;
                      // $filepath=$destinationPath.'/'.$newfilename;
                      $filepaths=$filepaths.','.$filepath;
                      unset($file);
                  // }
              $filepaths=ltrim($filepaths, ','); 
              $path=$filepaths;
          }
          else {$path=null;}
        // file end
          EmployeeDocument::create([
            'employee_id'=>$emp_id,
            'doc_number'=>$i,
            'name'=>$filename,
            'path'=>$path
          ]);
        
      }
      $type = 'success';
      $msg = __('Employee has been created');
    } catch (\Exception $e) {
      $type = 'error';
      $msg = __('Error: :msg', ['msg' => $e->getMessage()]);
    }

    return redirect()->route('employees.index')->with($type, $msg);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request,$id)
  {
    $this->validate($request, [
      'locations' => 'required|array|min:1',
      'first_name' => 'required|string',
      'last_name' => 'required|string',
      'phone' => 'nullable',
      'login_email' => 'required|email|unique:employees,email,'.$id,
      'employee_id' => 'required|string|unique:employees,employee_id,'.$id,
    ]);
    try {
      // $employee->update($request->except('locations'));
      $login_email=$request->login_email;
      $disable=$request->disable_employee;
      $oldposition=Employee::find($id)->position;
      $employee = Employee::whereId($id)->update([
        'first_name'=>$request->first_name,
        'last_name'=>$request->last_name,
        'phone'=>$request->phone,
        'email'=>$login_email,
        'employee_id'=>$request->employee_id,
        'position'=>$request->position,
        'hours'=>$request->hours,
        'per_hour_amount'=>$request->per_hour_amount,
        'lumpsum_amount'=>$request->lumpsum_amount,
        'lumpsum_time'=>$request->lumpsum_time,
        'notanemployee'=>$request->notanemployee=="1"?1:0,
        'disabled'=>$request->disable_employee=='1'?'1':0,
      ]);

      // $employee->restaurants()->sync($request->locations());
      
      \DB::table('employee_restaurant_location')->where('employee_id', $id)->delete();
      foreach($request->locations as $key=>$value){
        \DB::table('employee_restaurant_location')->insert(
          ['employee_id' => $id, 'restaurant_location_id' =>$key]
        );
      }
      if(!is_null($request->password)){
        User::where('employee_id',$id)->update([
          'name'=>$request->first_name.' '.$request->last_name,
          'email'=>$login_email,
          'password'=>bcrypt($request->password),
        ]);
      }
      else{
        User::where('employee_id',$id)->update([
          'name'=>$request->first_name.' '.$request->last_name,
          'email'=>$login_email
        ]);
      }
      if(($request->position=='Senior manager' || $request->position=='Manager')){
        
        if($request->position=='Senior manager'){
          $roletostore='seniormanager';
        }
        else{
          $roletostore='manager';
        }
        User::where('employee_id',$id)->update([
          'role'=>$roletostore,
          //'navigationlinks'=>'Settings,Change password',
        ]);
        $user_id=User::where('employee_id',$id)->first()->id;
        $user = User::findOrFail($user_id);
        User::whereId($user_id)->update([
            'restaurant_id' => null
        ]);
        // \DB::table('user_restaurant_location')->where('user_id', $user_id)->delete();
        $user->locations()->sync(array_keys($request->locations));
        // $user->locations()->attach(array_keys($request->locations));
      }
      if(($request->position!='Senior manager' && $request->position!='Manager')){
        
        User::where('employee_id',$id)->update([
          'role'=>'employee',
          //'navigationlinks'=>'',
        ]);
      }
      if($disable==1){
        $struser=date('YmdHis');
        Employee::whereId($id)->update([
          'email'=>$struser.'@temp.com',
        ]);
        User::where('employee_id',$id)->update([
          'email'=>$struser.'@temp.com',
          'password'=>bcrypt($struser),
        ]);
      }
      for($i=1;$i<6;$i++){
        $filename=$request->{'file_name_'.$i};
      // file start
        if ($request->hasFile('file_'.$i)) {
            $file = $request->file('file_'.$i);
            $filepaths='';
                // foreach($files as $file){
                    $destinationPath = 'empdocuments';
                    $newfilename=date("dmY").date("His").'_'.str_replace(",","_",$file->getClientOriginalName());
                    $file->move($destinationPath,$newfilename);
                    // if(is_image($destinationPath.'/'.$newfilename)){
                    //     $destinationthumbPath = 'empdocuments';
                    //     createThumbnail($destinationPath.'/'.$newfilename, $destinationthumbPath.'/'.$newfilename, 600);
                    // }
                    $filepath=$newfilename;
                    // $filepath=$destinationPath.'/'.$newfilename;
                    $filepaths=$filepaths.','.$filepath;
                    unset($file);
                // }
            $filepaths=ltrim($filepaths, ','); 
            $path=$filepaths;
        }
        else {$path=null;}
      // file end
        if(!is_null($path)){
          EmployeeDocument::where('doc_number',$i)->where('employee_id',$id)->delete();
          EmployeeDocument::create([
            'employee_id'=>$id,
            'doc_number'=>$i,
            'name'=>$filename,
            'path'=>$path
          ]);
        }
        EmployeeDocument::where('doc_number',$i)->where('employee_id',$id)->update([
          'name'=>$filename
        ]);
      }
      $type = 'success';
      $msg = __('Employee has been updated');
    } catch (\Exception $e) {
      $type = 'error';
      $msg = __('Error: :msg', ['msg' => $e->getMessage()]);
    }
    
    return redirect()->route('employees.index')->with($type, $msg);
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    $employee = Employee::findOrFail($id);
    $employee->restaurants()->detach();
    $employee->delete();
    return redirect(route('employees.index'));
  }

  public function shifts(Request $request){
    if(!is_null($request->f) && !is_null($request->t)){
      // dd($request->f,$request->t);
      $last_sunday = date('Y-m-01',strtotime($request->f));
      // dd($last_sunday,$request->f);
    }
    else{
        $last_sunday = date('Y-m-01');
    }
    $looplastdate=date( "Y-m-t", strtotime($last_sunday));
    // $monthdate=date('M, Y');
    // $monthdate_m=date('m');
    // $monthdate_y=date('Y');
    $alllocations=Location::all();
    $stored_time=[];
    foreach($alllocations as $location){
        $stored_hours=Schedule::where('employee_id',\Auth::user()->employee_id)->whereBetween('start_date',[$last_sunday.' 00:00:00',$looplastdate.' 23:59:59' ])->where('restaurant_location_id',$location->id)->sum('hours');
        $stored_minutes=Schedule::where('employee_id',\Auth::user()->employee_id)->whereBetween('start_date',[$last_sunday.' 00:00:00',$looplastdate.' 23:59:59' ])->where('restaurant_location_id',$location->id)->sum('minutes');
        
        $stored_time['hours_location_id_'.$location->id]=$stored_hours;
        $stored_time['minutes_location_id_'.$location->id]=$stored_minutes;
    }
    if(\Auth::user()->role=='employee'){
      return view('employee.shifts.index', compact('last_sunday','looplastdate','stored_time','alllocations'));
    }
    else if(\Auth::user()->role=='manager'){
      return view('employee.shifts.manager-index', compact('last_sunday','looplastdate','stored_time','alllocations'));
    }
    else if(\Auth::user()->role=='seniormanager'){
      return view('employee.shifts.seniormanager-index', compact('last_sunday','looplastdate','stored_time','alllocations'));
    }
  }
  public function saveleaves(Request $request){
    for($i=1;$i<=7;$i++){
      $leave=$request->{"leave_for_date_".$i};
      $date=$request->{"date_".$i};
      EmployeeLeave::where('employee_id',\Auth::user()->employee_id)->where('date',$date)->delete();
      if($leave=='1'){
        EmployeeLeave::create([
          'employee_id'=>\Auth::user()->employee_id,
          'date'=>$date,
        ]);
      }
    }
    return back();
  }
  public function weekshifts(Request $request){
    if(!is_null($request->f) && !is_null($request->t)){
      // dd($request->f,$request->t);
      $last_sunday = date('Y-m-d',strtotime('sunday', strtotime($request->f)));
      // dd($last_sunday,$request->f);
    }
    else{
        $last_sunday = date('Y-m-d',strtotime('last sunday'));
    }
    $looplastdate=date( "Y-m-d", strtotime( "$last_sunday +6 days" ) );
    // $monthdate=date('M, Y');
    // $monthdate_m=date('m');
    // $monthdate_y=date('Y');
    $alllocations=Location::all();
    
    if(\Auth::user()->role=='employee'){
      return view('employee.shifts.employee-week-shift', compact('last_sunday','looplastdate','alllocations'));
    }
    else if(\Auth::user()->role=='manager'){
      return view('employee.shifts.manager-employee-week-shift', compact('last_sunday','looplastdate','alllocations'));
    }
    else if(\Auth::user()->role=='seniormanager'){
      return view('employee.shifts.seniormanager-employee-week-shift', compact('last_sunday','looplastdate','alllocations'));
    }
  }
  public function weekshiftssuper(Request $request,$employee_id){
    if(!is_null($request->f) && !is_null($request->t)){
      // dd($request->f,$request->t);
      $last_sunday = date('Y-m-d',strtotime('sunday', strtotime($request->f)));
      // dd($last_sunday,$request->f);
    }
    else{
        $last_sunday = date('Y-m-d',strtotime('last sunday'));
    }
    $looplastdate=date( "Y-m-d", strtotime( "$last_sunday +6 days" ) );
    $alllocations=Location::all();
    $employeedetail=Employee::find($employee_id);
    return view('super.employee-week-shift', compact('last_sunday','employeedetail','employee_id','looplastdate','alllocations'));
  }

  public function saveavailability(Request $request){
    
    EmployeeAvailability::where('employee_id',\Auth::user()->employee_id)->delete();
    for($i=1;$i<=7;$i++){
      $starttime=$request->{"starttime_".$i};
      $endtime=$request->{"endtime_".$i};
      $date=$request->{"date_".$i};
      if(!is_null($starttime) && !is_null($endtime)){
        $idd=EmployeeAvailability::create([
          'employee_id'=>\Auth::user()->employee_id,
          'date'=>$date,
          'starttime'=>$starttime,
          'endtime'=>$endtime,
        ])->id;
      }
    }
    return back();
  }
  public function saveavailabilitysuper(Request $request, $employee_id){
    
    EmployeeAvailability::where('employee_id',$employee_id)->delete();
    for($i=1;$i<=7;$i++){
      $starttime=$request->{"starttime_".$i};
      $endtime=$request->{"endtime_".$i};
      $date=$request->{"date_".$i};
      if(!is_null($starttime) && !is_null($endtime)){
        $idd=EmployeeAvailability::create([
          'employee_id'=>$employee_id,
          'date'=>$date,
          'starttime'=>$starttime,
          'endtime'=>$endtime,
        ])->id;
      }
    }
    return back();
  }
  public function leavesdate(Request $request){
    
    $leaves=EmployeeLeave::where('employee_id',$request->emp_id)->whereBetween('date',[$request->start_date,$request->end_date])->get();
    $ret=[];
    foreach($leaves as $lv){
      $ret[]=date('Y_m_d',strtotime($lv->date));
    }
    return $ret;
  }
}
