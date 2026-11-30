<?php
namespace App\Http\Controllers;
use App\OpenClose;
use App\CurrentDeliveryTime;
use Illuminate\Http\Request;
use App\User;
class OpenCloseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
      if(\Auth::check()){
          if(\Auth::user()->role=='manager'){
              $restaurant_id=\Auth::user()->locations->first()->id;
          }
          elseif(\Auth::user()->role=='user'){
              return redirect('/');
          }
          else{
              $restaurant_id=$id;
          }
        //main code start
          // $restaurant_id=$id;
          $closeingreason=OpenClose::where('restaurant_id', '=', $restaurant_id)->value('reason');
          $checkopen=OpenClose::where('restaurant_id', '=', $restaurant_id)->value('open');
          $opentime=CurrentDeliveryTime::where('restaurant_id', '=', $restaurant_id)->value('minutes');
          return view('manager.settings' ,compact('closeingreason', 'checkopen', 'opentime','restaurant_id'));
          // Main code end
      }
      else{
          return redirect("/login");
      }
  }

  public function editmanagerprofile($id)
  {
    if(\Auth::check()){
        if(\Auth::user()->role=='manager'){
            $restaurant_id=\Auth::user()->locations->first()->id;
        }
        elseif(\Auth::user()->role=='user'){
            return redirect('/');
        }
        else{
            $restaurant_id=$id;
        }
      //main code start
        // $restaurant_id=$id;
        return view('manager.editmanagerprofile');
        // Main code end
    }
    else{
        return redirect("/login");
    }
}

public function changepassword($id)
{
  if(\Auth::check()){
      if(\Auth::user()->role=='manager'){
          $restaurant_id=\Auth::user()->locations->first()->id;
      }
      elseif(\Auth::user()->role=='user'){
          return redirect('/');
      }
      else{
          $restaurant_id=$id;
      }
    //main code start
      $manageremail = \Auth::user()->email;
      $managerpassword = \Auth::user()->password;
      $prevpass=request('existpass');
      $newpass=request('newpass');
      $reenternewpass=request('reenternewpass');
      if(\Hash::check($prevpass, $managerpassword)) {
          if($newpass!=$reenternewpass){
            return \Redirect::back()->withWarning( 'New Password and Re-enter Password does not matched' );
          }
          else{
            User::where('email', '=', $manageremail)->update([
                'password' => bcrypt($newpass),
            ]);
          }
          return \Redirect::back()->withSuccess( 'Password has been Updated' );
      }
      else{
        return \Redirect::back()->withWarning('Existing password is incorrect');
      }
      // Main code end
  }
  else{
      return redirect("/login");
  }
}

    public function delivertime($id){
      if(\Auth::check()){
          if(\Auth::user()->role=='manager'){
              $restaurant_id=\Auth::user()->locations->first()->id;
          }
          elseif(\Auth::user()->role=='user'){
              return redirect('/');
          }
          else{
              $restaurant_id=$id;
          }
        //main code start
            $deliverytime=request('delivery_time');
            $currendelivertime=CurrentDeliveryTime::value('id');
            $hours = floor($deliverytime / 60);
            $minutes = $deliverytime % 60;
            $show_minutes=($hours. ' hr' . ' ' .$minutes. ' min' );
             if($restaurant_id==1){
                if($currendelivertime==null){
                    CurrentDeliveryTime::create([
                     'restaurant_id'=> $restaurant_id,
                     'minutes'=> $deliverytime,
                     'show_minutes'=>$show_minutes
                    ]);
                }
                else{
                    CurrentDeliveryTime::where('id', '=', $restaurant_id)->update(array(
                     'restaurant_id'=>   $restaurant_id,
                     'minutes'=> $deliverytime,
                     'show_minutes'=> $show_minutes
                    ));
                }
             }
             if($restaurant_id!=1){
               $currendelivertime=CurrentDeliveryTime::where('restaurant_id',$restaurant_id)->exists();
               if($currendelivertime!='true'){
                   CurrentDeliveryTime::create([
                    'restaurant_id'=> $restaurant_id,
                    'minutes'=> $deliverytime,
                    'show_minutes'=>$show_minutes
                   ]);
               }
                else{
                    CurrentDeliveryTime::where('id', '=', $restaurant_id)->update(array(
                     'restaurant_id'=>   $restaurant_id,
                     'minutes'=> $deliverytime,
                     'show_minutes'=> $show_minutes
                    ));
                }
             }
            $redirecturl='/manager/'.$restaurant_id.'/settings';
            return redirect ($redirecturl);
      // Main code end
      }
      else{
          return redirect("/login");
      }
  }

    public function openclose(Request $request, $id)
    {
      if(\Auth::check()){
          if(\Auth::user()->role=='manager'){
              $restaurant_id=\Auth::user()->locations->first()->id;
          }
          elseif(\Auth::user()->role=='user'){
              return redirect('/');
          }
          else{
              $restaurant_id=$id;
          }
        //main code start
            $openclose=request('openclose');
            $reason=request('closingreason');

            $currentstatus= OpenClose::where('restaurant_id', '=', $restaurant_id)->value('id');
            $closestatus=$request->status;
            if($closestatus=='delivery'){
              $deliveryclose=1;
              $pickupclose=0;
            }
            elseif($closestatus=='pickup'){
              $deliveryclose=0;
              $pickupclose=1;
            }
            else{
              $deliveryclose=0;
              $pickupclose=0;
            }

                if($currentstatus==null)
                {
                    if($openclose==null){
                        $openclose=0;
                    }
                    else{
                        $openclose=1;
                    }
                    OpenClose::create([
                        'restaurant_id'=> $restaurant_id,
                        'open'=> $openclose,
                        'reason'=> $reason,
                        'delivery_close'=>$deliveryclose,
                        'pickup_close'=>$pickupclose,
                    ]);

                }
                else{
                    if($openclose==null){
                        $openclose=0;
                    }
                    else{
                        $openclose=1;
                    }
                    OpenClose::where('restaurant_id', '=', $restaurant_id)->update(array(
                        'open'=> $openclose,
                        'reason'=> $reason,
                        'delivery_close'=>$deliveryclose,
                        'pickup_close'=>$pickupclose,
                    ));
                }
            
            
          $redirecturl='/manager/'.$restaurant_id.'/settings';
          return redirect ($redirecturl);
      // Main code end
      }
      else{
          return redirect("/login");
      }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\OpenClose  $openClose
     * @return \Illuminate\Http\Response
     */
    public function show(OpenClose $openClose)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\OpenClose  $openClose
     * @return \Illuminate\Http\Response
     */
    public function edit(OpenClose $openClose)
    {
        //
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\OpenClose  $openClose
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OpenClose $openClose)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\OpenClose  $openClose
     * @return \Illuminate\Http\Response
     */
    public function destroy(OpenClose $openClose)
    {
        //
    }
}
