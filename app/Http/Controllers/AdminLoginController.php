<?php
namespace App\Http\Controllers;
use App\Slab;
use App\User;
use App\Customer;
use App\SlabEvent;
use Carbon\Carbon;
use App\AdminLogin;
use App\OrderDetail;
use App\FlashMessage;
use App\OrderSummary;
use App\ErrorPaymentDetail;
use App\RestaurantLocation;
use App\CurrentDeliveryTime;
use App\RedemptionSystem;
use App\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminLoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         if(\Auth::check()){
            $current_date = date('Y-m-d'). ' 00:00:00';
            $currentenddate = date('Y-m-d'). ' 23:59:59';
            $current_time = Carbon::now()->toTimeString();
            if(\Auth::user()->role=='super'){
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->latest()->get();
                
                $locations = RestaurantLocation::all();
            }
            if (\Auth::user()->role=='seniormanager') {
                $locations = \Auth::user()->locations;
                $orderdetails = OrderSummary::whereIn('restaurant_id', \Auth::user()->getKeyLocations()->toArray())
                                ->whereBetween('created_at', [$current_date, $currentenddate])
                                ->latest()->get();
            }
            $orderdetails=$orderdetails->where('payment_status', 'paid');
            return view('/super.index', compact('orderdetails', 'current_time', 'locations'));;
        }
        return redirect('/login');
    }
    public function pointsystem()
    {
        if(\Auth::check()){
            if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
              $slab1=Slab::find(1);
              $slab2=Slab::find(2);
              $redemptionsystem = RedemptionSystem::find(1);
              return view('/super/pointsystem',compact('slab1','slab2','redemptionsystem'));
            }
            return redirect('/login');
         }
         return redirect('/login');
    }
    public function setminimumredemption(Request $request){
        if(RedemptionSystem::whereId(1)->exists()){
            RedemptionSystem::whereId(1)->update([
                'minimum_redemption'=>$request->points,
                'amount'=>$request->redemptionsystem_amount,
                'points'=>$request->redemptionsystem_points,
            ]);
        }
        else{
            RedemptionSystem::create([
                'minimum_redemption'=>$request->points,
                'amount'=>$request->redemptionsystem_amount,
                'points'=>$request->redemptionsystem_points,
            ]);
        }
    }
    public function saveslab1(Request $request)
    {
        // return $request->allevents;
        if(\Auth::check()){
            if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
            Slab::whereId(1)->update([
                'amount'=>$request->amount,
                'points'=>$request->points,
                'range1'=>$request->range1,
                'range2'=>$request->range2,
            ]);
            //   $flashdetail=FlashMessage::find(1);
            //   return $request->all();
              SlabEvent::where('slab_id',1)->delete();
              if(!is_null($request->allevents)){
                  foreach($request->allevents as $event){
                    SlabEvent::create([
                        'slab_id'=>1,
                        'event_id'=>$event['id'],
                        'title'=>$event['title'],
                        'start'=>$event['start'],
                        'end'=>$event['end'],
                        'allDay'=>$event['allDay'],
                        'mysqlstartdate'=>$event['mysqlstartdate'],
                        'mysqlenddate'=>$event['mysqlenddate']
                    ]);
                  }
              }
            }
            // return redirect('/login');
         }
        //  return redirect('/login');
    }
    public function saveslab2(Request $request)
    {
        // return $request->allevents;
        if(\Auth::check()){
            if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
            Slab::whereId(2)->update([
                'amount'=>$request->amount,
                'points'=>$request->points,
                'range1'=>$request->range1,
                'range2'=>$request->range2,
            ]);
            //   $flashdetail=FlashMessage::find(1);
            //   return $request->all();
              SlabEvent::where('slab_id',2)->delete();
              if(!is_null($request->allevents)){
                    foreach($request->allevents as $event){
                        SlabEvent::create([
                            'slab_id'=>2,
                            'event_id'=>$event['id'],
                            'title'=>$event['title'],
                            'start'=>$event['start'],
                            'end'=>$event['end'],
                            'allDay'=>$event['allDay'],
                            'mysqlstartdate'=>$event['mysqlstartdate'],
                            'mysqlenddate'=>$event['mysqlenddate']
                        ]);
                    }
                }
            }
            // return redirect('/login');
         }
        //  return redirect('/login');
    }
    public function supersfilter(){
        $locationvalue=request('location_filter');
        $filteroption=request('status_filter');
        $datefilter=request('datefilter');
        $firstdate=request('start');
        $seconddate=request('end');
        $seconddate=$seconddate.' 23:59:59';
        $current_time = Carbon::now()->toTimeString();
        $current_date = date('Y-m-d'). ' 00:00:00';
        $currentenddate = date('Y-m-d'). ' 23:59:59';
        $start = Carbon::now()->startOfMonth();

        if($datefilter==0){
           if($locationvalue==0 && $filteroption==3){
                $orderdetails=OrderSummary::latest()->get();
            }
            elseif($locationvalue==0 && $filteroption!=3){
                $orderdetails=OrderSummary::where('order_status', '=', $filteroption)->latest()->get();
            }
            elseif($locationvalue!=0 && $filteroption==3){
                $orderdetails=OrderSummary::where('restaurant_id', '=', $locationvalue)->latest()->get();
            }
            else{
                $orderdetails=OrderSummary::where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('restaurant_id', '=', $locationvalue)->latest()->get();
            }
         }
        else{
//if date filter ==today
          if($datefilter==1 && $locationvalue==0 && $filteroption==3){
               $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->latest()->get();
            }
            elseif($datefilter==1 && $locationvalue==0 && $filteroption!=3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->latest()->get();
            }
            elseif($datefilter==1 && $locationvalue!=0 && $filteroption==3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->get();
            }
            elseif($datefilter==1 && $locationvalue!=0 && $filteroption!=3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->latest()->get();
            }
//if date filter ==month
            elseif($datefilter==2 && $locationvalue==0 && $filteroption==3){
               $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->latest()->get();
            }
            elseif($datefilter==2 && $locationvalue==0 && $filteroption!=3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('order_status', '=', $filteroption)->latest()->get();
            }
            elseif($datefilter==2 && $locationvalue!=0 && $filteroption==3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->latest()->get();
            }
            elseif($datefilter==2 && $locationvalue!=0 && $filteroption!=3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->latest()->get();
            }
//if date filter==custom
            elseif($datefilter==3 && $locationvalue==0 && $filteroption==3){
               $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->latest()->get();
            }
            elseif($datefilter==3 && $locationvalue==0 && $filteroption!=3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->latest()->get();
            }
            elseif($datefilter==3 && $locationvalue!=0 && $filteroption==3){
                $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->latest()->get();
            }
            else{
                $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->latest()->get();
            }
        }
        $orderdetails=$orderdetails->where('payment_status', 'paid');
        return view('/super.filters-dashboard', compact('orderdetails', 'current_time'));
    }

public function superthumbvalue(){
  $locationvalue=request('location_filter');
  $filteroption=request('status_filter');
  $datefilter=request('datefilter');
  $firstdate=request('start');
  $seconddate=request('end');
  $seconddate=$seconddate.' 23:59:59';
  $current_time = Carbon::now()->toTimeString();
  $current_date = date('Y-m-d'). ' 00:00:00';
  $currentenddate = date('Y-m-d'). ' 23:59:59';
  $start = Carbon::now()->startOfMonth();
  // dd($currentenddate);
  if($datefilter==0){
     if($locationvalue==0 && $filteroption==3){
       $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->latest()->where('payment_status', 'paid')->sum('payableamount');
       $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->latest()->where('payment_status', 'paid')->sum('payableamount');
       $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
       $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->latest()->where('payment_status', 'paid')->sum('payableamount');
       // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
       //
       // return(1 .'and'.$allthumbvalue);
      }

      elseif($locationvalue==0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('payment_status', 'paid')->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(2222222  .'and'.$allthumbvalue);
      }
      elseif($locationvalue!=0 && $filteroption==3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "swipecard")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(3 .'and'.$allthumbvalue);
      }
      else{
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(4 .'and'.$allthumbvalue);
      }
   }
  else{
//if date filter ==today
    if($datefilter==1 && $locationvalue==0 && $filteroption==3){
         $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');

         // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
         //
         // return(5 .'and'.$allthumbvalue);
      }
      elseif($datefilter==1 && $locationvalue==0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(6 .'and'.$allthumbvalue);
      }
      elseif($datefilter==1 && $locationvalue!=0 && $filteroption==3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(7 .'and'.$allthumbvalue);
      }
      elseif($datefilter==1 && $locationvalue!=0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          //
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(8 .'and'.$allthumbvalue);
      }
//if date filter ==month
      elseif($datefilter==2 && $locationvalue==0 && $filteroption==3){
         $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
         $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('payment_status', 'paid')->sum('payableamount');

         // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
         //
         // return(9 .'and'.$allthumbvalue);
      }
      elseif($datefilter==2 && $locationvalue==0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');

          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(10 .'and'.$allthumbvalue);
      }
      elseif($datefilter==2 && $locationvalue!=0 && $filteroption==3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $swipecardt=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(11 .'and'.$allthumbvalue);
      }
      elseif($datefilter==2 && $locationvalue!=0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
            $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(12 .'and'.$allthumbvalue);
      }
//if date filter==custom
      elseif($datefilter==3 && $locationvalue==0 && $filteroption==3){
         $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('payment_status', 'paid')->sum('payableamount');
         $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('payment_status', 'paid')->sum('payableamount');
         $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('payment_status', 'paid')->sum('payableamount');
         $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('payment_status', 'paid')->sum('payableamount');
         // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
         //
         // return(13 .'and'.$allthumbvalue);
      }
      elseif($datefilter==3 && $locationvalue==0 && $filteroption!=3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(14 .'and'.$allthumbvalue);
      }
      elseif($datefilter==3 && $locationvalue!=0 && $filteroption==3){
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(15 .'and'.$allthumbvalue);
      }
      else{
          $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
          $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
          $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
          $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');

          // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
          //
          // return(16 .'and'.$allthumbvalue);
      }
  }
    //$onlinepayment=$onlinepayment->where('payment_status', 'a')->sum();
    //$cashpayment=$cashpayment->where('payment_status', 'a')->sum();
    //$totalrevenue=$totalrevenue->where('payment_status', 'a')->sum();
    //$pendingorderscount=$pendingorderscount->where('payment_status', 'a')->sum();
    $totalrevenue=decimal_limit($totalrevenue);
    $cashpayment=decimal_limit($cashpayment);
    $onlinepayment=decimal_limit($onlinepayment);
    $swipecard=decimal_limit($swipecard);
    $allthumbvalue=$swipecard.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
    return $allthumbvalue;
}

   public function cancelproduct(Request $request){
    //$referer=$request->headers->get('referer');
    //    dd($referer);
    $orderdetails=OrderSummary::all();
    $current_time = Carbon::now()->toTimeString();
    $cancelreason=request('cancelreason');
    $othercancelreason=request('othercancelreason');
    $cancelid=request('cancel_id');
    $phonenumber=OrderSummary::find($cancelid)->phone_no;
    $points_debit=OrderSummary::find($cancelid)->points_debit;
    $points_credit=OrderSummary::find($cancelid)->points_credit;
        if($cancelreason==null){
            OrderSummary::where('id','=', $cancelid)->update(array(
                'cancellation_reason'=>$othercancelreason,
                'order_status'=>'cancelled',
            ));
        }
        else{
           OrderSummary::where('id','=', $cancelid)->update(array(
            'cancellation_reason'=>$cancelreason,
            'order_status'=>'cancelled',
            ));
        }
        deductpoints($phonenumber,$points_credit);
        setPoints($phonenumber,$points_debit);
        return back();
        // if($referer=="http://localhost:8000/manager/2"){
        //     return view('/manager.index', compact('orderdetails', 'current_time'));
        // }else{
        //     return view('/super.index', compact('orderdetails', 'current_time'));
        // }
   }

   public function orderstatuschange(){
        $status_id=request('status_id');
        $status=request('status');
            if($status=='pending'){
               OrderSummary::where('id','=', $status_id)->update(array('order_status'=> 'delivered'
                ));
            }
            elseif($status=='delivered'){
                OrderSummary::where('id','=', $status_id)->update(array('order_status'=> 'pending'));
            }
            else{
                OrderSummary::where('id','=', $status_id)->update(array('order_status'=> 'cancelled'));
            }
            return back();
   }
   public function flashmsgdetailpage(){
       if(\Auth::check()){
          if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
            $flashdetail=FlashMessage::find(1);
            return view('/super/flash-msg', compact('flashdetail'));
          }
          return redirect('/login');
       }
       return redirect('/login');
   }

   public function flashmsgdetail(){
        if(\Auth::check()){
            if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
                $msg=request('flashmsg');
                $flashdetails=FlashMessage::all();
                $status=request('flash_status');
                $findflashmsg=FlashMessage::value('id');
                //dd($findflashmsg);
                if($findflashmsg==null){
                    if($status=='on'){
                        FlashMessage::create([
                            'active'=>1,
                            'message'=>$msg
                        ]);
                    }
                    else{
                        FlashMessage::create([
                            'active'=>0,
                            'message'=>$msg
                        ]);
                    }
                }
                else{
                    if($status=='on'){
                        FlashMessage::where('id', '=', 1)->update(array(
                            'active'=>1,
                            'message'=>$msg
                        ));
                    }
                    else{
                        FlashMessage::where('id', '=', 1)->update(array(
                            'active'=>0,
                            'message'=>$msg
                        ));
                    }
                }
                return back();
            }
            return redirect('/login');
         }
         return redirect('/login');

   }
    public function userinfo()
    {
      $locations = RestaurantLocation::all();
      $users = User::with('locations')
        ->where('role', '!=', 'super')
        ->where('role', '!=', 'user')
        ->where('role', '!=', 'selforder')
        ->where('role', '!=', 'employee')
        ->orderBy('name')->simplePaginate(15);
      return view('/super.users', compact('users', 'locations'));
    }
    public function adduser(Request $request)
    {
        $request->merge([
            'role' => $request->get('type'),
            'password' => bcrypt($request->get('password') ?: 'secret')
        ]);
        $user = User::create($request->except('_token', 'location', 'type'));
        $navigationlinks=$request->navigationlinks;
        $managementlinks=$request->managementlinks;
        $addschedules=false;
        if(is_array($request->navigationlinks)){
            if (in_array("Schedule", $navigationlinks)){
                $addschedules=true;
            }
            $navigationlinks=implode(',', $request->navigationlinks);
        }
        if(is_array($request->managementlinks)){
            if($addschedules){
                $request->managementlinks[]="Schedules";
            }
            $managementlinks=implode(',', $request->managementlinks);
        }
        else{
            if($addschedules){
                $managementlinks="Schedules";
            }
        }
        User::whereId($user->id)->update([
            'navigationlinks'=>$navigationlinks,
            'managementlinks'=> $managementlinks   
        ]);
        $user->locations()->attach(array_keys($request->location));
        return redirect('/super/users');
    }

////////////////////////////////////////////   manager part start   ////////////////////////////////////////

 public function orderreciept(){
    $order_id=request('order_id');
    $error_transaction_order_reciept=request('error_transaction_order_reciept');
        if(\Auth::check()){
            if(\Auth::user()->role=='manager'){
                 $order_id=$order_id;
            }
            elseif(\Auth::user()->role=='super'){
                 $order_id=$order_id;
            }
            else{
                if(OrderSummary::where('id', '=', $order_id)->where('user_id','=',\Auth::user()->id)->exists()){
                    $order_id=$order_id;
                }
                else{
                    // return redirect("/user/".\Auth::user()->id);
                }
            }
    $order_summarie_detail=OrderSummary::find($order_id);
    $order_detail=OrderDetail::where('order_id', '=', $order_id)->get();
    $transactiondetail=\App\Transaction::where("order_id",$order_id)->get()->first();
        if(!is_null($transactiondetail)){
          if(!is_null($transactiondetail->card_number)){
            $enc_cardnumber="xxxxxxxxxx".substr($transactiondetail->card_number, -4);
            $enc_cardtype=$transactiondetail->CardType;
          }
          else{
            $enc_cardnumber="";
            $enc_cardtype="";
          }
        }
        else{
          $enc_cardnumber="";
          $enc_cardtype="";
        }
    return view('/manager.pending-order-details' , compact('order_summarie_detail', 'order_detail', 'order_id','enc_cardnumber','enc_cardtype'));
        }
    else{
      if($error_transaction_order_reciept==1){
        $order_summarie_detail=OrderSummary::find($order_id);
        $order_detail=OrderDetail::where('order_id', '=', $order_id)->get();
        $transactiondetail=\App\Transaction::where("order_id",$order_id)->get()->first();
        if(!is_null($transactiondetail)){
          if(!is_null($transactiondetail->card_number)){
            $enc_cardnumber="xxxxxxxxxx".substr($transactiondetail->card_number, -4);
            $enc_cardtype=$transactiondetail->CardType;
          }
          else{
            $enc_cardnumber="";
            $enc_cardtype="";
          }
        }
        else{
          $enc_cardnumber="";
          $enc_cardtype="";
        }
        return view('/modal.error-order-details' , compact('order_summarie_detail', 'order_detail', 'order_id','enc_cardnumber','enc_cardtype'));
      }
      return redirect("/");
    }
   }
   public function cancelpendingorder($cancelpendorder){
    $order_id=$cancelpendorder;
    $order_summarie_detail=OrderSummary::where('id', '=', $cancelpendorder)->get();
    $order_detail=OrderDetail::where('order_id', '=', $cancelpendorder)->get();
    $transactiondetail=\App\Transaction::where("order_id",$order_id)->get()->first();
    if(!is_null($transactiondetail)){
      if(!is_null($transactiondetail->card_number)){
        $enc_cardnumber="xxxxxxxxxx".substr($transactiondetail->card_number, -4);
        $enc_cardtype=$transactiondetail->CardType;
      }
      else{
        $enc_cardnumber="";
        $enc_cardtype="";
      }
    }
    else{
      $enc_cardnumber="";
      $enc_cardtype="";
    }
    return view('manager.pending-order-details' , compact('order_summarie_detail', 'order_detail', 'order_id','enc_cardnumber','enc_cardtype'));
   }
   public function customerspendingorder($customer){
     $order_id=$customer;
     $order_summarie_detail=OrderSummary::where('user_id', '=', $customer)->get();
    return view('/manager.user-profile', compact('order_summarie_detail'));
   }
//manager use-profile start
   public function customercancelpendingorder($customercancel){
    $order_id=$customercancel;
    $order_summarie_detail=OrderSummary::where('user_id', '=', $customercancel)->get();
    return view('/manager.user-profile' , compact('order_summarie_detail'));
   }
    public function userfilter(){
        $filteroption=request('location_filter');
        $datefilter=request('datefilter');
        $firstdate=request('start');
        $seconddate=request('end');
        $seconddate=$seconddate.' 23:59:59';
        $current_time = Carbon::now()->toTimeString();
        //$current_date = date('Y-m-d'). ' 00:00:00';
        //$currentenddate = date('Y-m-d'). ' 23:59:59';
        $start = new Carbon('first day of this month');
        $user_id=request('customer_id');
        $current_date = date('Y-m-d'). ' 00:00:00';
        $currentenddate = date('Y-m-d'). ' 23:59:59';
        if($datefilter==0){
            if($filteroption==3){
                $order_summarie_detail=OrderSummary::where('user_id', '=', $user_id)->get();
            }
            else{
                $order_summarie_detail = OrderSummary::where('order_status', '=',  $filteroption)->where('user_id', '=', $user_id)->get();
            }
        }
        else{
//if date filter ==today
            if($datefilter==1 && $filteroption==3){
               $order_summarie_detail=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->get();
            }
            elseif($datefilter==1 && $filteroption!=3){
                $order_summarie_detail=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', $filteroption)->where('user_id', '=', $user_id)->get();
            }
//if date filter ==month
            elseif($datefilter==2 && $filteroption==3){
               $order_summarie_detail=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('user_id', '=', $user_id)->get();
            }
            elseif($datefilter==2 &&  $filteroption!=3){
                $order_summarie_detail=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', $filteroption)->where('user_id', '=', $user_id)->get();
            }
//if date filter==custom
            elseif($datefilter==3 && $filteroption==3){
               $order_summarie_detail=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('user_id', '=', $user_id)->get();
            }
            elseif($datefilter==3  && $filteroption!=3){
                $order_summarie_detail=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', $filteroption)->where('user_id', '=', $user_id)->get();
            }
        }
        $orderdetails=$orderdetails->where('payment_status', 'paid');
        return view('/manager.user-profile-filtered-dashboard', compact('current_time', 'order_summarie_detail'));
    }

     public function managerfilter(){
        $order_status=request('order_status');//orderstatus - pending / delivered / cancelled
        $datefilter=request('datefilter');
        $restaurant_id=request('restaurant_id');
        $firstdate=request('start');
        $seconddate=request('end');
        $seconddate=$seconddate.' 23:59:59';

        $current_time = Carbon::now()->toTimeString();
        $current_date = new Carbon('now');
        $currentenddate = date('Y-m-d'). ' 23:59:59';
        $start = new Carbon('first day of this month');
        if($datefilter==0){ //From beginning
          if ($order_status!='all') {
            $orderdetails=OrderSummary::where('restaurant_id', '=', $restaurant_id)->where('order_status','=',$order_status)->where('payment_status', 'paid')->latest()->get();
            $ids='';
            foreach($orderdetails as $details){
              $orderid=$details->id;
              $ids=$ids.$orderid.'& ';
            }
            $ids=rtrim($ids, '& ');
            return view('manager.manager-filtered-dashboard', compact('orderdetails'));
          } else {
            $orderdetails=OrderSummary::where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->latest()->get();
            $ids='';
            foreach($orderdetails as $details){
              $orderid=$details->id;
              $ids=$ids.$orderid.'& ';
            }
            $ids=rtrim($ids, '& ');
            return view('manager.manager-filtered-dashboard', compact('orderdetails'));
          }
        }
        else{
          //if date filter ==today
            if($datefilter==1){
              $current_date=\Carbon::now()->format('Y-m-d')." 00:00:00";
              $currentenddate=\Carbon::now()->format('Y-m-d')." 23:59:59";
              if ($order_status!='all') {
                $orderdetails=OrderSummary::whereBetween('created_at', [  $current_date, $currentenddate])->where('restaurant_id', '=', $restaurant_id)->where('order_status','=',$order_status)->latest()->get();
              }else {
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', $restaurant_id)->latest()->get();
                // dd($orderdetails);
              }
            }
            //if date filter ==month
            elseif($datefilter==2){
              if ($order_status!='all') {
                $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status','=',$order_status)->where('restaurant_id', '=', $restaurant_id)->latest()->get();
              } else {
                $orderdetails=OrderSummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('restaurant_id', '=', $restaurant_id)->latest()->get();
              }
            }
            //if date filter==custom
            elseif($datefilter==3){
              if ($order_status!='all') {
                $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $restaurant_id)->where('order_status','=',$order_status)->where('restaurant_id', '=', $restaurant_id)->latest()->get();
              } else {
                $orderdetails=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $restaurant_id)->latest()->get();
              }
            }
        $orderdetails=$orderdetails->where('payment_status', 'paid');
        $ids='';
        foreach($orderdetails as $details){
          $orderid=$details->id;
          $ids=$ids.$orderid.'& '; 
        }
        $ids=rtrim($ids, '& ');
        return view('manager.manager-filtered-dashboard', compact('orderdetails'));
        }
    }
//manager user profile end

public function managerthumbvalues(){

//    $order_status=request('order_status');//orderstatus - pending / delivered / cancelled
//    $datefilter=request('datefilter');
//    $restaurant_id=request('restaurant_id');
//    $firstdate=request('start');
//    $seconddate=request('end');
//    $current_time = Carbon::now()->toTimeString();
//    $current_date = new Carbon('now');
//    $currentenddate = date('Y-m-d'). ' 23:59:59';
//    $start = new Carbon('first day of this month');
//    $firstdate=date('Y-m-d 00:00:00', strtotime($firstdate));
//    $seconddate=date('Y-m-d 23:59:59', strtotime($seconddate));

//    if($datefilter==0){ //From beginning and custom
//        $pendingorderscount=Ordersummary::where('order_status', '=', 'pending')->where('order_status', '!=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//        $deliveredorderscount=Ordersummary::where('order_status', '=', 'delivered')->where('order_status', '!=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//        $cancelledorderscount=Ordersummary::where('order_status', '=', 'cancelled')->where('restaurant_id', '=',
//        $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//        return $pendingorderscount.'&'.$deliveredorderscount.'&'.$cancelledorderscount;
//    }
//    else{
//      //if date filter ==today
//        if($datefilter==1){
//            $pendingorderscount=Ordersummary::whereBetween('created_at', [$current_date->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'pending')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//            $deliveredorderscount=Ordersummary::whereBetween('created_at', [$current_date->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//            $cancelledorderscount=Ordersummary::whereBetween('created_at', [$current_date->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//            return $pendingorderscount.'&'.$deliveredorderscount.'&'.$cancelledorderscount;
//        }//if date filter ==today (end)
//        //if date filter ==month
//        elseif($datefilter==2){
//           $pendingorderscount=Ordersummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'pending')->where('payment_status', 'paid')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count();
//           $deliveredorderscount=Ordersummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//           $cancelledorderscount=Ordersummary::whereBetween('created_at', [$start->format('Y-m-d')." 00:00:00", $currentenddate])->where('order_status', '=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//           return $pendingorderscount.'&'.$deliveredorderscount.'&'.$cancelledorderscount;

//        }//if date filter ==month (end)
//        //if date filter==custom
//        elseif($datefilter==3){
//           $pendingorderscount=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', 'pending')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');

//           $deliveredorderscount=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//           $cancelledorderscount=OrderSummary::whereBetween('created_at', [$firstdate, $seconddate])->where('order_status', '=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
//           return $pendingorderscount.'&'.$deliveredorderscount.'&'.$cancelledorderscount;
//        }//if date filter==custom (end)
//    return '';
//    }
// $locationvalue=request('location_filter');
$locationvalue=request('restaurant_id');
// $filteroption=request('status_filter');
$filteroption=request('order_status');
$datefilter=request('datefilter');
$firstdate=request('start');
$seconddate=request('end');
$seconddate=$seconddate.' 23:59:59';
$current_time = Carbon::now()->toTimeString();
$current_date = date('Y-m-d'). ' 00:00:00';
$currentenddate = date('Y-m-d'). ' 23:59:59';
$start = Carbon::now()->startOfMonth();
// dd($currentenddate);
if($datefilter==0){
    return "541&54&54&540";
    if($locationvalue!=0 && $filteroption=="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "swipecard")->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(3 .'and'.$allthumbvalue);
    }
    else{
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(4 .'and'.$allthumbvalue);
    }
 }
else{
    
    if($datefilter==1  && $filteroption=="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(7 .'and'.$allthumbvalue);
    }
    elseif($datefilter==1 && $filteroption!="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        //
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(8 .'and'.$allthumbvalue);
    }
//if date filter ==month
    
    elseif($datefilter==2 && $filteroption=="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(11 .'and'.$allthumbvalue);
    }
    elseif($datefilter==2 && $filteroption!="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$start->format('Y-m-d'), $currentenddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(12 .'and'.$allthumbvalue);
    }
//if date filter==custom
    
    elseif($datefilter==3 && $filteroption=="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', 'delivered')->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(15 .'and'.$allthumbvalue);
    }
    elseif($datefilter==3 && $filteroption!="all"){
        $onlinepayment=Ordersummary::where('payment_mode', '=', "Online")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $cashpayment=Ordersummary::where('payment_mode', '=', "Cash")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        $totalrevenue=Ordersummary::where('order_status', '=', $filteroption)->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('payment_status', 'paid')->sum('payableamount');
        $swipecard=Ordersummary::where('payment_mode', '=', "Swipecard")->whereBetween('created_at', [$firstdate, $seconddate])->where('restaurant_id', '=', $locationvalue)->where('order_status', '=', $filteroption)->where('payment_status', 'paid')->sum('payableamount');
        // $allthumbvalue=$pendingorderscount.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
        //
        // return(15 .'and'.$allthumbvalue);
    }
    
}
  //$onlinepayment=$onlinepayment->where('payment_status', 'a')->sum();
  //$cashpayment=$cashpayment->where('payment_status', 'a')->sum();
  //$totalrevenue=$totalrevenue->where('payment_status', 'a')->sum();
  //$pendingorderscount=$pendingorderscount->where('payment_status', 'a')->sum();
  $totalrevenue=decimal_limit($totalrevenue);
  $cashpayment=decimal_limit($cashpayment);
  $onlinepayment=decimal_limit($onlinepayment);
  $swipecard=decimal_limit($swipecard);
  $allthumbvalue=$swipecard.'&'.$totalrevenue.'&'.$cashpayment.'&'.$onlinepayment;
  return $allthumbvalue;
}





///////////////////////////////////////////  manager part end  ////////////////////////////////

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
     * @param  \App\AdminLogin  $adminLogin
     * @return \Illuminate\Http\Response
     */
    public function show(AdminLogin $adminLogin)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\AdminLogin  $adminLogin
     * @return \Illuminate\Http\Response
     */
    public function edit(AdminLogin $adminLogin)
    {
        //
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AdminLogin  $adminLogin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) 
    {
        Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable',
        ])->validate();
        $request->merge([
            'role' => $request->get('type'),
        ]);
        $user = User::findOrFail($id);
         //dd($request->get('type'));
        if($request->get('type') == 'seniormanager'){
          $postion='Senior manager';
        }else
          {
          $postion='Manager';
        }
        Employee::where('id',$user->employee_id)->update(['position'=>$postion]);
        $user->update(array_merge($request->except('_token', 'location', 'type'), [
            'restaurant_id' => null
        ]));
        $navigationlinks=$request->navigationlinks;
        $managementlinks=$request->managementlinks;
        $addschedules=false;
        if(is_array($request->navigationlinks)){
            if (in_array("Schedule", $navigationlinks)){
                $addschedules=true;
            }
            $navigationlinks=implode(',', $request->navigationlinks);
        }
        if(is_array($request->managementlinks)){
            if($addschedules){
                $managementlinks[]="Schedules";
            }
            $managementlinks=implode(',', $managementlinks);
        }
        else{
            if($addschedules){
                $managementlinks="Schedules";
            }
        }
        User::whereId($id)->update([
            'navigationlinks'=>$navigationlinks,
            'managementlinks'=> $managementlinks,
            'restaurant_id' => array_keys($request->location)[0]
        ]);
       
         \DB::table('employee_restaurant_location')->where('employee_id', $user->employee_id)->delete();
        foreach($request->location as $key=>$value){
          \DB::table('employee_restaurant_location')->insert(
            ['employee_id' => $user->employee_id, 'restaurant_location_id' =>$key]
          );
        }
        $user->locations()->sync(array_keys($request->location));
        return redirect('/super/users');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AdminLogin  $adminLogin
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {
        $delete_id=request('deleteid');
        $delete_user=User::destroy($delete_id);
        return $delete_id;
    }
    public function errortransaction()
    {
      $error_details=ErrorPaymentDetail::get();
      return view('super/error-transaction-detail', compact('error_details'));
    }
    public function errorstatus(Request $request)
    {
      $user_id=$request->user_id;
      $status=$request->status;
      ErrorPaymentDetail::where('user_id', '=', $user_id)
      ->update([
        'payment_cleared'=>$status,
      ]);
      return back();
    }
}
