<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\ProductCategory;
use App\Item;
use App\Bun;
use App\Cheese;
use App\Veggies;
use App\Sauce;
use App\GrillSauce;
use App\Combo;
use App\Can;
use App\BurritoTortilla;
use App\Bean;
use App\Salsa;
use App\TacoTortilla;
use App\DippingSauce;
use App\FruitTopping;
use App\ProteinForSide;
use App\Icecream;
use Cookie;
use App\TempOrderLocation;
use App\RestaurantLocation;
use App\GuestTempOrderdetail;
use App\Cookievalue;
use App\OrderSummary;
use App\OrderDetail;
use App\LocationCode;
use App\Extracheeses;
use App\LemonadeType;
use App\CurrentDeliveryTime;
use App\Transaction;
use Carbon\Carbon;
use App\Address;
use App\OpenClose;
class UserController extends Controller
{
    //
    public function index($id)
    {
    	if(\Auth::check()){
    		if(\Auth::user()->role=='user'){
    			$user_id=\Auth::user()->id;
    		}
    		else{
    			$user_id=$id;
    		}
    			$orders=OrderSummary::where("user_id",'=',$user_id)->where('payment_status', '=', 'paid')->latest()->get();
          $orderdetails=$orders->where('payment_status', 'paid');
	    	    return view('user',compact('orders','user_id'));
    		}
    		else{
    			return redirect("/");
    		}
    		return redirect("/");
    }
     //
    public function managerreorder()
    {
        $userid=request('userid');
        $orderid=request('orderid');
        if(\Auth::check()){
      		if(\Auth::user()->role=='manager'){
            $managerid=\Auth::user()->locations->first()->id;
          }
        }

        if(\Auth::check()){
      		if(\Auth::user()->role=='user'){
      			$user_id=\Auth::user()->id;
      		}
      		else{
      			$user_id=$userid;
      		}
    				if(OrderSummary::where("id",'=',$orderid)->exists()){
    					$value=Cookievalue::orderby('id', 'desc')->value('count');
				        if($value==null){
				            Cookievalue::create([
				                'count'=>1
				            ]);
				            $value=1;
				        }
				        else{
				            $value=$value+1;
				            Cookievalue::create([
				                'count'=>$value
				            ]);
				        }
                $val=$value;
				        $name='temp_order_id';
				        $minutes=500;
				        Cookie::queue('temp_order_id', $value, 50);
              }

              $order=OrderSummary::where("user_id",'=',$user_id)->where("id",'=',$orderid)->first();
        			$orderdetails=OrderDetail::where("order_id",'=',$order->id)->get();
    				        if($order->order_type_id ==1){
    				        $restaurant_id=0;
    				        // if($order->restaurant_id==3){
    				        // 	$order->restaurant_id=2;
    				        // }
                      $address_id=OrderSummary::where('id', '=', $orderid)->value('address_id');
                      $postalcode=Address::where('id', '=', $address_id)->value('postal_code');
                      $postalcode=substr($postalcode, 0 , 3);
                      $locationid=LocationCode::where('codes', $postalcode)->value('id');
                    }
    				        else{
    				            $restaurant_id=$order->restaurant_id;
    				            $locationid=null;
    				        }
    				       TempOrderLocation::create([
    				            'temp_id'=>$val,
    				            'order_type' => $order->order_type_id ,
    				            'code' => $locationid,
    				            'location' => $restaurant_id,
    				        ]);
    				       foreach($orderdetails as $orderdetail){
                     if($orderdetail->label!='Free item')
                     {
    										$category_id    =   $orderdetail->category_id;
    							            $item           =   $orderdetail->item_id;
    							            $label          =   $orderdetail->label;
    							            $quantity       =   $orderdetail->quantity;
    							            $bun_id         =   $orderdetail->bun_id;
                              if($item==30){
                                $pieces=5;
                              }else{
                                $pieces=null;
                              }
                              if($category_id==2){
                                $burrito_tortilla = $orderdetail->tortilla_id;
                                $taco_tortilla = 0;
                              }
                              else if($category_id==3){
                                $taco_tortilla = $orderdetail->tortilla_id;
                                $burrito_tortilla = 0;
                              }
                              else{
                                $burrito_tortilla = $orderdetail->tortilla_id;
                                $taco_tortilla = $orderdetail->tortilla_id;
                              }
                              $tortilla_id    = $orderdetail->tortilla_id;
    							            $filling        =   $orderdetail->filling;
    							            $cheese_id      =   $orderdetail->cheese_id;
    							            $extra_cheese   =   $orderdetail->extra_cheese;
    							            $veggies= OrderDetail::where('id', $orderdetail->id)->pluck('veggies')->toArray();
                              $veggies=implode($veggies);
                              $sauce= OrderDetail::where('id', $orderdetail->id)->pluck('sauce')->toArray();
                              $sauce=implode($sauce);
    							            $grill_sauce_id =   $orderdetail->grill_sauce_id;
    							            $beans_id       =   $orderdetail->beans_id;
    							            $salsa_id       =   $orderdetail->salsa_id;
    							            $icecream=$orderdetail->icecream;
    							            $salad_id=$orderdetail->salsa_id;
    							            $itemsize=$orderdetail->itemsize;
    							            $lemonade_id=$orderdetail->lemonade_id;
    							            $rice=$orderdetail->rice;
    							            $combo_id       =   $orderdetail->combo_id;
    							            $can_id         =   $orderdetail->can_id;
                              $extraitem_id   =   $orderdetail->extra_id;
                              $fruit_topping= OrderDetail::where('id', $orderdetail->id)->pluck('fruit_topping')->toArray();
                              $fruit_topping=implode($fruit_topping);
                              if($fruit_topping==0){
                                $fruit_topping=null;
                              }
    							            $dipping_sauce  =   $orderdetail->dipping_sauce;
    							            $protein        =   $orderdetail->protein;
    							            $icecream       =   $orderdetail->icecream;
    							            $amount         =   $orderdetail->amount;
    							            $special_instrcution = $orderdetail->special_instrcution;
                            $total_price=calculate_item_total($item,$quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$itemsize,$filling,$beans_id,$protein,$salsa_id,$cheese_id,$extra_cheese,$dipping_sauce,$pieces,$lemonade_id,$fruit_topping,$icecream,$veggies,$sauce,$grill_sauce_id,$combo_id,$can_id,$extraitem_id,$orderid);

                            if($veggies==null){
                              $veggies=0;
                            }
                            if($sauce==null){
                              $sauce=0;
                            }
    							            GuestTempOrderdetail::create([
    							                    'temp_id'        => $val,
    							                    'category_id'     =>  $category_id ,
    							                    'item_id'         =>   $item,
    							                    'label'          =>   $label,
    							                    'quantity'       =>   $quantity,
    							                    'bun_id'         =>    $bun_id,
    							                    'tortilla_id'    =>   $tortilla_id,
    							                    'filling'       =>   $filling,
    							                    'cheese_id'      =>   $cheese_id,
    							                    'extra_cheese'   =>   $extra_cheese,
    							                    'veggies'        =>   $veggies,
    							                    'sauce'          =>   $sauce,
    							                    'grill_sauce_id' =>   $grill_sauce_id,
    							                    'beans_id'       =>   $beans_id,
    							                    'salsa_id'       =>   $salsa_id,
                                      'icecream' => $icecream,
                                      'salad_id' => $salsa_id,
                                      'itemsize' => $itemsize,
                                      'lemonade_id' => $lemonade_id,
                                      'rice' => $rice,
    							                    'combo_id'       =>   $combo_id,
    							                    'can_id'          =>   $can_id,
                                      'extra_id'        =>  $extraitem_id,
    							                    'fruit_topping'  =>   $fruit_topping,
    							                    'dipping_sauce'  =>   $dipping_sauce,
    							                    'protein'       =>   $protein,
    							                    //'ice_cream'      =>   $icecream,
    							                    'amount'         =>   $total_price,
    							                    'special_instrcution' => $special_instrcution
    							            ]);
                      }// end of (if orderlabel != freeitem)
    				       }
                   $name='userid_on_reorder';
                   $minutes=500;
                   Cookie::queue($name, $user_id, $minutes);
                   $name='orderid_on_reorder';
                   $minutes=500;
                   Cookie::queue($name, $orderid, $minutes);
                   return $managerid;
            }

      }//userreorder

    public function reorder($id, $orderid)
    {
    	if(\Auth::check()){
    		if(\Auth::user()->role=='user'){
    			$user_id=\Auth::user()->id;
    		}
    		else{
    			$user_id=$id;
    		}
    			$order=OrderSummary::where("user_id",'=',$user_id)->where("id",'=',$orderid)->first();
          $orderdetails=OrderDetail::where("order_id",'=',$order->id)->get();
          
          /**
           *status check start
           **/
          $block = false;
          $blockmsg = '';
          $ordertype = $order->order_type_id;
          $locationcode = !is_null($order->address)?$order->address->postal_code:null;
          $orderlocation = $order->restaurant_id;
          if($ordertype==1)
          {
              $location = substr(request('locationcode'), 0, 3);
              $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
              $restaurant_status= is_restaurant_open($order->id);
              // if(\Auth::check() && (\Auth::user()->role=='manager')){
              if(false){
                $restaurant_status='1';
                return $restaurant_status;
              }
              else{
                if($restaurant_status==1){
                  $delivery_close=is_delivery_close($order->id);
                  if($delivery_close==1){
                    $restaurant_status=0;
                    $closemessage="We are not accepting delivery orders at this moment. Please choose pickup option";
                    $block=true;
                    $blockmsg=$closemessage;
                  }
                }
                else{
                  $block=true;
                  $blockmsg=closemsg($orderlocation);
                }
              }
              $orderlocation=getrestaurant_id($locationcode);
          }
          else
          {
              $test=RestaurantLocation::find($orderlocation);
              $restaurant_status=is_restaurant_open($order->id);
              // if(\Auth::check() && (\Auth::user()->role=='manager')){
              if(false){
                $restaurant_status='1';
                return $restaurant_status;
              }
              else{
                if($restaurant_status==1){
                  // $pickup_close=$test->openClose->pickup_close;
                  $pickup_close=is_pickup_close($order->id);
                  if($pickup_close==1){
                    $restaurant_status==0;
                    $closemessage="We are not accepting Pickup orders at this moment. Please select delivery option";
                    // return $closemessage;
                    $block=true;
                    $blockmsg=$closemessage;
                  }
                }
                else{
                  $block=true;
                  $blockmsg=closemsg($orderlocation);
                }
              }
          }
          /**
          *status check end
          **/
          if($block){
            \Session::flash('warning',$blockmsg);
            return back();
          }
          if($order->order_type_id == 1){
            $restaurant_id=0;
            if($order->restaurant_id==3){
              $order->restaurant_id=2;
            }
            $address_id=OrderSummary::where('id', '=', $orderid)->value('address_id');
            $postalcode=Address::where('id', '=', $address_id)->value('postal_code');
            $postalcode=substr($postalcode, 0 , 3);
            $locationid=LocationCode::where('codes', $postalcode)->value('id');
          }
          else{
              $restaurant_id=$order->restaurant_id;
              $locationid=null;
          }

    				if(OrderSummary::where("user_id",'=',$user_id)->where("id",'=',$orderid)->exists()){
    					$value=Cookievalue::orderby('created_at', 'desc')->value('count');
				        if($value==null){
				            Cookievalue::create([
				                'count'=>1
				            ]);
				            $value=1;
				        }
				        else{
				            $value=$value+1;
				            Cookievalue::create([
				                'count'=>$value
				            ]);
				        }

				        $name='temp_order_id';
				        $minutes=500;
				        Cookie::queue('temp_order_id', $value, 50);
				        return view("reorder",compact('orderid','id'));
				    }
				}

   }
   function reordertwo($id, $orderid){
   		  $val = Cookie::get('temp_order_id');
   			if(\Auth::user()->role=='user'){
    			$user_id=\Auth::user()->id;
    		}
    		else{
    			$user_id=$id;
    		}
   				$order=OrderSummary::where("user_id",'=',$user_id)->where("id",'=',$orderid)->first();
    			$orderdetails=OrderDetail::where("order_id",'=',$order->id)->get();
				        if($order->order_type_id ==1){
				        $restaurant_id=0;
				        if($order->restaurant_id==3){
				        	$order->restaurant_id=2;
				        }
                $address_id=OrderSummary::where('id', '=', $orderid)->value('address_id');
                $postalcode=Address::where('id', '=', $address_id)->value('postal_code');
                $postalcode=substr($postalcode, 0 , 3);
                $locationid=LocationCode::where('codes', $postalcode)->value('id');
				        }
				        else{
				            $restaurant_id=$order->restaurant_id;
				            $locationid=null;
				        }
				        //dd($locationvalue);
				       TempOrderLocation::create([
				            'temp_id'=>$val,
				            'order_type' => $order->order_type_id ,
				            'code' => $locationid,
				            'location' => $restaurant_id,
				        ]);
                foreach($orderdetails as $orderdetail){
                  if($orderdetail->label!='Free item')
                  {
                     $category_id    =   $orderdetail->category_id;
                           $item           =   $orderdetail->item_id;
                           $label          =   $orderdetail->label;
                           $quantity       =   $orderdetail->quantity;
                           $bun_id         =   $orderdetail->bun_id;
                           if($item==30){
                             $pieces=5;
                           }else{
                             $pieces=null;
                           }
                           if($category_id==2){
                             $burrito_tortilla = $orderdetail->tortilla_id;
                             $taco_tortilla = 0;
                           }
                           else if($category_id==3){
                             $taco_tortilla = $orderdetail->tortilla_id;
                           }
                           else{
                             $burrito_tortilla = $orderdetail->tortilla_id;
                             $taco_tortilla = $orderdetail->tortilla_id;
                           }
                           $tortilla_id    = $orderdetail->tortilla_id;
                           $filling        =   $orderdetail->filling;
                           $cheese_id      =   $orderdetail->cheese_id;
                           $extra_cheese   =   $orderdetail->extra_cheese;
                           $veggies= OrderDetail::where('id', $orderdetail->id)->pluck('veggies')->toArray();
                           $veggies=implode($veggies);
                           $sauce= OrderDetail::where('id', $orderdetail->id)->pluck('sauce')->toArray();
                           $sauce=implode($sauce);
                           $grill_sauce_id =   $orderdetail->grill_sauce_id;
                           $beans_id       =   $orderdetail->beans_id;
                           $salsa_id       =   $orderdetail->salsa_id;
                           $icecream=$orderdetail->icecream;
                           $salad_id=$orderdetail->salsa_id;
                           $itemsize=$orderdetail->itemsize;
                           $lemonade_id=$orderdetail->lemonade_id;
                           $rice=$orderdetail->rice;
                           $combo_id       =   $orderdetail->combo_id;
                           $can_id         =   $orderdetail->can_id;
                           $extraitem_id   =   $orderdetail->extra_id;
                           $fruit_topping= OrderDetail::where('id', $orderdetail->id)->pluck('fruit_topping')->toArray();
                           $fruit_topping=implode($fruit_topping);
                           if($fruit_topping==0){
                             $fruit_topping=null;
                           }
                           $dipping_sauce  =   $orderdetail->dipping_sauce;
                           $protein        =   $orderdetail->protein;
                           $icecream       =   $orderdetail->icecream;
                           $amount         =   $orderdetail->amount;
                           $special_instrcution = $orderdetail->special_instrcution;
                         $total_price=calculate_item_total($item,$quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$itemsize,$filling,$beans_id,$protein,$salsa_id,$cheese_id,$extra_cheese,$dipping_sauce,$pieces,$lemonade_id,$fruit_topping,$icecream,$veggies,$sauce,$grill_sauce_id,$combo_id,$can_id,$extraitem_id,$orderid);

                         if($veggies==null){
                           $veggies=0;
                         }
                         if($sauce==null){
                           $sauce=0;
                         }
                           GuestTempOrderdetail::create([
                                   'temp_id'        => $val,
                                   'category_id'     =>  $category_id ,
                                   'item_id'         =>   $item,
                                   'label'          =>   $label,
                                   'quantity'       =>   $quantity,
                                   'bun_id'         =>    $bun_id,
                                   'tortilla_id'    =>   $tortilla_id,
                                   'filling'       =>   $filling,
                                   'cheese_id'      =>   $cheese_id,
                                   'extra_cheese'   =>   $extra_cheese,
                                   'veggies'        =>   $veggies,
                                   'sauce'          =>   $sauce,
                                   'grill_sauce_id' =>   $grill_sauce_id,
                                   'beans_id'       =>   $beans_id,
                                   'salsa_id'       =>   $salsa_id,
                                   'icecream' => $icecream,
                                   'salad_id' => $salsa_id,
                                   'itemsize' => $itemsize,
                                   'lemonade_id' => $lemonade_id,
                                   'rice' => $rice,
                                   'combo_id'       =>   $combo_id,
                                   'can_id'          =>   $can_id,
                                   'fruit_topping'  =>   $fruit_topping,
                                   'dipping_sauce'  =>   $dipping_sauce,
                                   'protein'       =>   $protein,
                                   //'ice_cream'      =>   $icecream,
                                   'amount'         =>   $total_price,
                                   'special_instrcution' => $special_instrcution
                           ]);
                  } // if (orderlabel != 'freeitem')
                }
    					return redirect('/checkout');

	}
	public function editview($id)
	{
		if(\Auth::check()){
    		if(\Auth::user()->role=='user'){
    			$user_id=\Auth::user()->id;
    		}
    		else{
    			$user_id=$id;
    		}
    		return view('useredit',compact('user_id'));
		}
			return redirect("/");
	}
}
