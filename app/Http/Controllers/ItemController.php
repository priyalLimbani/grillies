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
use App\IceCream;
use Cookie;
use App\TempOrderLocation;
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
use App\RestaurantLocation;
use App\Offer;
use App\OfferItemLink;
use App\Dod;
use App\Mail\SendForPrint;
use App\Address;
use App\Itemprice_forreceipt;
use App\ItemSizePrice;
use App\UserPoint;
use App\Slab;
use Mail;
use GuzzleHttp;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function index()
     {
       if(\Auth::check() && (\Auth::user()->role=='super' || \Auth::user()->role=='manager' || \Auth::user()->role=='selforder')){
              \Auth::logout();
             return redirect('/');
        }
        Cookie::queue(
          Cookie::forget('discount')
        ); //discount cookie deleted
        Cookie::queue(
          Cookie::forget('promocode')
        );
       return view ('index');
     }

     public function tempstore()
    {
                $name='temp_order_id';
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
                $name='temp_order_id';
                $minutes=500;
                Cookie::queue($name, $value, $minutes);
                $val = Cookie::get($name);
                $loc=request('orderlocation');
                $fullcode=request('locationcode');
                $location = substr(request('locationcode'), 0, 3);
                $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
                $ordertype=request('checkdeliverytype');
                if($ordertype ==1){
                $restaurant_id=0;
                $locationid=$locations->id;
                }
                else{
                    $restaurant_id=$loc;
                    $locationid=null;
                }

               TempOrderLocation::create([
                    'temp_id'=>$value,
                    'order_type' => $ordertype,
                    'code' => $locationid,
                    'fullcode'=>$fullcode,
                    'location' => $restaurant_id,
                ]);
                Cookie::queue(
                  Cookie::forget('discount')
                ); //discount cookie deleted
                Cookie::queue(
                  Cookie::forget('promocode')
                );
               return redirect('/order-online');
    }

    public function restaurantstatus()
    {
        $ordertype=request('ordertype');
        $locationcode=request('locationcode');
        $orderlocation=request('orderlocation');
        if($ordertype==1)
        {
            $location = substr(request('locationcode'), 0, 3);
            $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
            $restaurant_status= $locations->restaurant->openClose->open;
            // if(\Auth::check() && (\Auth::user()->role=='manager')){
            if(false){
              $restaurant_status='1';
              return $restaurant_status;
            }
            else{
              if($restaurant_status==1){
                $delivery_close=$locations->restaurant->openClose->delivery_close;
                if($delivery_close==1){
                  $restaurant_status=0;
                  $closemessage="We are not accepting delivery orders at this moment. Please choose pickup option";
                  return $closemessage;
                }
              }
            }
            $orderlocation=getrestaurant_id($locationcode);
        }
        else
        {
            $test=RestaurantLocation::find($orderlocation);
            $restaurant_status=$test->openClose->open;
            // if(\Auth::check() && (\Auth::user()->role=='manager')){
            if(false){
              $restaurant_status='1';
              return $restaurant_status;
            }
            else{
              if($restaurant_status==1){
                $pickup_close=$test->openClose->pickup_close;
                if($pickup_close==1){
                  $restaurant_status==0;
                  $closemessage="We are not accepting Pickup orders at this moment. Please select delivery option";
                  return $closemessage;
                }
              }
            }
        }
        // if(\Auth::check() && (\Auth::user()->role=='manager')){
        if(false){
          $restaurant_status='1';
          return $restaurant_status;
        }
        else{
          if($restaurant_status==1){
            return  $restaurant_status;
          }
          else{
            $closemessage=  closemsg($orderlocation);
            return  $closemessage;
          }
        }


    }

    public function allproducts()
    {
      if(\Auth::check() && (\Auth::user()->role=='super' || \Auth::user()->role=='manager' || \Auth::user()->role=='selforder')){
             \Auth::logout();
            return redirect('/');
       }
       //dd(Cookie::get());exit;
            $name='temp_order_id';
            $val = Cookie::get($name);

            $name='discount';
            $discountval = Cookie::get($name);
           // dd($val);
            $productdatas=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
            $setordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
            $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
            $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
             $restaurant_id=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('location');
            //$deliverytime=CurrentDeliveryTime::value('show_minutes');

            $realdeliverytime=TempOrderLocation::where('temp_id', '=', $val)->orderBy('id', 'desc')->first();
            if(isset($realdeliverytime) && $realdeliverytime->code==null && $realdeliverytime->location!='0'){
               $deliverytime=CurrentDeliveryTime::where('id','=', $realdeliverytime->location)->value('show_minutes');
            }
            elseif (isset($realdeliverytime) && $realdeliverytime->code!=null && $realdeliverytime->location=='0') {
               $realdelivery=LocationCode::where('id', '=', $realdeliverytime->code)->value('restaurant_id');
               $deliverytime=CurrentDeliveryTime::where('id','=',  $realdelivery)->value('show_minutes');
            }
            else{
            }
            if($checkorder_type==1){
               $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
               $code_amount=LocationCode::find($code_value)->delivery_charges;
            }
            else{
              $code_amount=0;
            }
            //dd($code_amount);
            if($subtotal==0){
                $code_amount=0;
            }
            //dd($code_amount);
            if($subtotal==0){
                $code_amount=0;
            }
            $tax=round((($subtotal+$code_amount)*13)/100,2);
            $deliverychargeappear=GuestTempOrderdetail::where('temp_id', '=', $val)->value('amount');
            //dd($deliverychargeappear);
            $name='discount';
            $discountval = Cookie::get($name);
            $promocode=\Cookie::get('promocode');

              if(\Cookie::get('promocode')!=null ){
                    if(dealtype(\Cookie::get('promocode'))=='freeitem'){
                      $discountval=basepriceforfreeitem(\Cookie::get('discount'));
                      $taxable_amount= $subtotal-$discountval;
                      $tax=round((($taxable_amount+$code_amount)*13)/100,2);
                    }
                    else if(dealtype(\Cookie::get('promocode'))=='percentoff'){
                      $tax_amount=($subtotal*$discountval)/100;
                      $taxable_amount=$subtotal-$tax_amount;
                      $tax=round((($taxable_amount+$code_amount)*13)/100,2);
                    }
                    else if(dealtype(\Cookie::get('promocode'))=='freedelivery'){
                      $discountval = $code_amount;
                      $taxable_amount= $subtotal-$discountval;
                      $tax=round((($taxable_amount+$code_amount)*13)/100,2);
                    }
                    else{
                      $taxable_amount=$subtotal- $discountval;
                      $tax=round((($taxable_amount+$code_amount)*13)/100,2);
                    }
              }
            if($deliverychargeappear==null){
                $grand_total=0;
                $delivery_charges=0;
                $deliveryminimum=minimum_orderamount();
            }
            else{
                $delivery_charges=$code_amount;
                if($discountval!=0){
                  $grand_total=$taxable_amount+$tax+$delivery_charges;
                }
                else{
                  $grand_total=$subtotal+$tax+$delivery_charges;
                }
                 $deliveryminimum=minimum_orderamount()-$grand_total;
            }
            //dd($grand_total);
               //dd($realdelivery);
               $grand_total=decimal_limit($grand_total);
            return view('order', compact('productdatas', 'setordertype', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'deliverytime', 'deliverychargeappear', 'deliveryminimum', 'discountval', 'code_amount','restaurant_id'));
    }

    public function deliverylocationmodal(){
        $name='temp_order_id';
        $val = Cookie::get($name);
        $loc=request('orderlocation');
        $fullcode=request('locationcode');
        $location = substr(request('locationcode'), 0, 3);
        $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
        $ordertype=request('checkdeliverytype');
        if($ordertype ==1){
        $restaurant_id=0;
        $locationid=$locations->id;
        }
        else{
            $restaurant_id=$loc;
            $locationid=null;
        }
         value('restaurant_id');
        //dd($locationvalue);
        $prev_order_type=TempOrderLocation::where('temp_id', '=' , $val)->value('order_type');
        TempOrderLocation::where('temp_id', '=' , $val)->update([
            'order_type' => $ordertype,
            'code' => $locationid,
            'fullcode'=>$fullcode,
            'location' => $restaurant_id,
        ]);
//for removing and adding deal of the day discount from items price
    if($prev_order_type!=$ordertype){
        $order_items=GuestTempOrderdetail::where('temp_id', $val)->get();
        $itemshas_dod=[];
        foreach($order_items as $order_item){
          $day = Carbon::now()->format('D');
          /*if($daysondod=Dod::where('day', '=', $day)->where('itemid', '=', $order_item->item_id)->exists()){
            $itemshas_dod[]=$order_item->item_id;
          }*/
          if(dodValid($order_item->item_id,null,$loc)=='true')
          {
            $itemshas_dod[]=$order_item->item_id;
            //dd($itemshas_dod);
          }
        }
      if($order_items!=null && $order_items!=''){
        foreach($itemshas_dod as $item_id){
          $item_amount=GuestTempOrderdetail::where('temp_id', $val)->where('item_id', $item_id)->value('amount');
          $item_quantity=GuestTempOrderdetail::where('temp_id', $val)->where('item_id', $item_id)->value('quantity');
          $dod_offer_price=dodofferprice($item_id,$restaurant_id);
          $dod_offer_price=$dod_offer_price*$item_quantity;
          $base_price=Item::where('id', '=', $item_id)->value('base_price');
          $base_price=$base_price*$item_quantity;
          $is_dod_valid=dodValid($item_id,null,$loc);
          if($is_dod_valid=='false'){
            $item_amount=($item_amount-$dod_offer_price)+$base_price;
          }else{
            $item_amount=($item_amount-$base_price)+$dod_offer_price;
          }
          GuestTempOrderdetail::where('temp_id', $val)->where('item_id', $item_id)->update([
            'amount'=>$item_amount,
          ]);
        }
      }
    }


  //for checking offer validation start
        $name='temp_order_id';
        $tempid = Cookie::get($name);//temp id
        $subtotal=GuestTempOrderdetail::where('temp_id', '=', $tempid)->sum('amount');
        $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
          if($ordertype==2)
          {
            $ordertype='pickup';
            $delivery_charges=0;
          }
          else{
            $ordertype='delivery';
            $code_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('code');
            $delivery_charges=LocationCode::find($code_value)->delivery_charges;
          }
           $location_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('location');
          $location=$location_value;
          $name='discount';
          $discountval = Cookie::get($name);
          $promoname='promocode';
          $promocodevalue = Cookie::get($promoname);
          $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
    //for offer validation end
          if(validateOffer()==1)
            {
            $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid,$location);
            if($offervalidity=='Offer applied successfully')
              {
                return redirect('/order-online');
              }
            else{
              Cookie::queue(
                Cookie::forget('discount')
              );
              Cookie::queue(
                Cookie::forget('promocode')
              );
              $offerremovesubtotal=$subtotal;
              $offerremovetax = ($offerremovesubtotal*13)/100;
              $offerremovegrandtotal=$offerremovesubtotal+$offerremovetax;
              $alldata=$offerremovesubtotal. '&' . $offerremovetax. '&'. $delivery_charges . '&' . $offerremovegrandtotal. '&' ."offernotvalid min= $minimumamount,subtotal= $subtotal" ;
            }
          }
      return redirect('/order-online');
  }

     public function updaterestaurantstatus()
    {
        $ordertype=request('ordertype');
        $locationcode=request('locationcode');
        $orderlocation=request('orderlocation');
        if($ordertype==1)
        {
            $location = substr(request('locationcode'), 0, 3);
            $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
            $restaurant_status= $locations->restaurant->openClose->open;
            if(\Auth::check() && (\Auth::user()->role=='manager')){
              $restaurant_status='1';
              return $restaurant_status;
            }
            else{
              if($restaurant_status==1){
                $delivery_close=$locations->restaurant->openClose->delivery_close;
                if($delivery_close==1){
                  $restaurant_status=0;
                  $closemessage="We are not accepting delivery orders at this moment. Please choose pickup option";
                  return $closemessage;
                }
              }
            }
        }
        else
        {
            $test=RestaurantLocation::find($orderlocation);
            $restaurant_status=$test->openClose->open;
            if(\Auth::check() && (\Auth::user()->role=='manager')){
              $restaurant_status='1';
              return $restaurant_status;
            }
            else{
              if($restaurant_status==1){
                $pickup_close=$test->openClose->pickup_close;
                if($pickup_close==1){
                  $restaurant_status==0;
                  $closemessage="We are not accepting pickup orders at this moment. Please choose delivery option";
                  return $closemessage;
                }
              }
            }
        }


        if(\Auth::check() && (\Auth::user()->role=='manager')){
          $restaurant_status='1';
          return $restaurant_status;
        }
        else{
          return  $restaurant_status;
        }
    }

    public function fillingprice(){
        $fillingval=request('fillingval');
        $prevfilling=request('prevfilling');
        $product_price=request('product_price');
        $quantity=request('quantity');
        $item_id=request('item_id');
        if($fillingval=='base_price'){
            $filling_amount=0;
        }
        else{
            $filling_amount=Item::where('id', '=',  $item_id)->value($fillingval);
        }
        if($prevfilling=='base_price'){
            $prevfillingamount=0;
         }
         else{
            $prevfillingamount=Item::where('id', '=',  $item_id)->value($prevfilling);
         }
        $new_price= ($product_price+ ($filling_amount*$quantity))-($prevfillingamount*$quantity);
        $new_price=decimal_limit($new_price);
        return $new_price;
    }
     public function comboprice(){
        $comboval=request('comboval');
        $prevcombo=request('prevcombo');
        $product_price=request('product_price'); //item grand total
        $quantity=request('quantity');
       if($prevcombo==6){
            $prev_combo_amount=0;
       }
       else{
            $prev_combo_amount=Combo::where('id', '=',   $prevcombo)->value('price');
       }
        $combo_amount=Combo::find($comboval)->price;
        $new_price=$product_price + ($combo_amount*$quantity)- ($prev_combo_amount*$quantity);
        $new_price=decimal_limit($new_price);
        //dd($comboval, $prevcombo, $product_price, $combo_amount, $new_price);
        return $new_price;
    }
    public function extracheese(){
        $excheese=request('extracheese');
        $product_price=request('product_price');
        $prevcheese=request('prevcheese');
        $quantity=request('quantity');
        $excheeseprice=Extracheeses::find(1)->price;
        $prevcheeseprice=(Extracheeses::find($prevcheese)==null? 0 : Extracheeses::find($prevcheese)->price);
        if($excheese==1){
            $amount=($excheeseprice*$quantity)+$product_price;
            $amount=decimal_limit($amount);
           // dd($excheeseprice,$quantity, $product_price, $excheeseprice*$quantity, ($excheeseprice*$quantity)+$product_price);
        }
        else{
             $amount=$product_price-($prevcheeseprice*$quantity);
             $amount=decimal_limit($amount);
        }
       return $amount;
    }
    public function extraveggie(){
        $veggieprice=request('veggieprice');
        $veggieid=request('extraveggie');
        $product_price=request('product_price');
        $veggiestatus=request('veggiestatus');
        $quantity=request('quantity');
        if($veggieprice!='0'){
          $veggieidprice=Veggies::find($veggieid)->price;
          if ($veggiestatus=='0') {
            $amount=($veggieidprice*$quantity)+$product_price;
            $amount=decimal_limit($amount);
          }
          else{
            $amount=$product_price-($veggieidprice*$quantity);
            $amount=decimal_limit($amount);
          }
        }
        return $amount;
        // elseif ($veggieid=='15') {
        //   $veggieidprice=Veggies::find(15)->price;
        //   if ($veggiestatus=='0') {
        //     $amount=($veggieidprice*$quantity)+$product_price;
        //     $amount=decimal_limit($amount);
        //   }
        //   else{
        //     $amount=$product_price-($veggieidprice*$quantity);
        //     $amount=decimal_limit($amount);
        //   }
        // }
        // elseif ($veggieid=='19') {
        //   $veggieidprice=Veggies::find(19)->price;
        //   if ($veggiestatus=='0') {
        //     $amount=($veggieidprice*$quantity)+$product_price;
        //     $amount=decimal_limit($amount);
        //   }
        //   else{
        //     $amount=$product_price-($veggieidprice*$quantity);
        //     $amount=decimal_limit($amount);
        //   }
        // }
        // elseif ($veggieid=='20') {
        //   $veggieidprice=Veggies::find(20)->price;
        //   if ($veggiestatus=='0') {
        //     $amount=($veggieidprice*$quantity)+$product_price;
        //     $amount=decimal_limit($amount);
        //   }
        //   else{
        //     $amount=$product_price-($veggieidprice*$quantity);
        //     $amount=decimal_limit($amount);
        //   }
        // }
       return $amount;
    }
    public function noveggie()
    {
      $selectedveggies=request('selectedveggie');
      $total_paidveggies_price=0;
      $product_price=request('product_price');
      $veggiestatus=request('veggiestatus');
      $quantity=request('quantity');
      // foreach($selectedveggies as $selectedveggie){
      //   $paidveggieprice=Veggies::where('id', $selectedveggie)->value('price');
      //   if($paidveggieprice!='0'){
      //     $total_paidveggies_price=$total_paidveggies_price+$paidveggieprice;
      //   }
      // }
      // $product_price=request('product_price');
      // $veggiestatus=request('veggiestatus');
      // $quantity=request('quantity');
      // $gucamoleid='16';
      // $gucamoleprice=Veggies::find($gucamoleid)->price;
      // $friedid='15';
      // $friedprice=Veggies::find($friedid)->price;
      // $extrabaconid='19';
      // $extrabaconprice=Veggies::find($extrabaconid)->price;
      // $grilliedonionid='20';
      // $grilliedonionprice=Veggies::find($grilliedonionid)->price;
      if($selectedveggies!=''|| $selectedveggies!=0)
      {
        // $hasgucamole= in_array($gucamoleid, $selectedveggies);
        // if($hasgucamole=='true'){
        foreach($selectedveggies as $selectedveggie){
          $paidveggieprice=Veggies::where('id', $selectedveggie)->value('price');
          if($paidveggieprice!='0'){
            $total_paidveggies_price=$total_paidveggies_price+$paidveggieprice;
          }
        }
          $product_price=$product_price-($quantity*$total_paidveggies_price);
          $product_price=decimal_limit($product_price);
        // }
        // $hasfried= in_array($friedid, $selectedveggies);
        // if($hasfried=='true'){
        //   $product_price=$product_price-($quantity*$friedprice);
        //   $product_price=decimal_limit($product_price);
        // }
        // $hasbacon= in_array($extrabaconid, $selectedveggies);
        // if($hasbacon=='true'){
        //   $product_price=$product_price-($quantity*$extrabaconprice);
        //   $product_price=decimal_limit($product_price);
        // }
        // $hasgrilliedonion= in_array($grilliedonionid, $selectedveggies);
        // if($hasgrilliedonion=='true'){
        //   $product_price=$product_price-($quantity*$grilliedonionprice);
        //   $product_price=decimal_limit($product_price);
        // }
      }
    //  return $selectedveggies.','.$product_price.','.$veggiestatus.','.$quantity;
    return $product_price;
    }
public function promopageload()
{
  $cusname=request('name');
  $phone=request('phone');
  $addressid=request('addressid');
      $name= 'temp_order_id';
      $val = Cookie::get($name);
  $numberexist=UserPoint::where("phone",$phone)->exists();
  if($numberexist){
    $userPoint=UserPoint::where('phone',$phone)->first()->points;
  }
  else{
    $userPoint=0;
    UserPoint::create([
      'phone'=>$phone,
      'points'=>0
    ]);
  }
  GuestTempOrderdetail::where('temp_id', '=', $val)->update([
    'name' => $cusname,
    'phone' => $phone,
    'address_id' => $addressid,
    'available_points' => $userPoint,
  ]);
  return $userPoint;
}
public function sendotp(){
  $name= 'temp_order_id';
  $val = Cookie::get($name);
  $phone=GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
  $otp=mt_rand(100000, 999999);
  pointsonnumber($phone);
  UserPoint::where("phone",$phone)->update([
    'otp_requested'=>1,  
    'otp'=>$otp,  
  ]);
  // send otp to that number
  if ($phone && env('API_SMS')) {
    $client = new GuzzleHttp\Client();
    $phone = str_replace('+', '', $phone);
    $phone = str_replace(' ', '', $phone);
    $phone = str_replace('-', '', $phone);
    $headers = [
      'content-type' => 'application/json',
      'authkey' => env('API_SMS')
    ];
    $message = $otp." is your OTP to redeem your points at grillies";
    $body = [
      "sender" => "GRILLI",
      "route" => "4",
      "country" => "0",
      "sms" => [
        [
          "message" => $message,
          "to" => ['1'.$phone]
        ]
      ]
    ];
    $request = new GuzzleHttp\Psr7\Request('POST', 'https://api.msg91.com/api/v2/sendsms?country=0',
    $headers, json_encode($body));
    $response = $client->send($request);
    $result = $response->getBody();
    return response()->json(['msg' => 'SMS send '.$result, 'status' => 'success']);
  } else {
    return response()->json(['msg' => 'The vendor has no registered phone', 'status' => 'error']);
  }
}
public function redeempoints(Request $request){
  $name= 'temp_order_id';
  $val = Cookie::get($name);
  $phone=GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
  $otp=UserPoint::where("phone",$phone)->first()->otp;
  $available_pts=UserPoint::where("phone",$phone)->first()->points;
  $userpoints=$request->points;
  $userOTP=$request->otp;
  // stored calculation
  $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $val)->sum('amount');
  $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
  if($checkorder_type==1){
      $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
      $delivery_charges=LocationCode::find($code_value)->delivery_charges;
  }
  else{
    $delivery_charges=0;
  }
  //dd($code_amount);
    $promocode=\Cookie::get('promocode');
    $dealtype=dealtype($promocode);
    $discountval=\Cookie::get('discount');
    $discountval=prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges);
    $taxable_amount=taxable_amount($discountval, $subtotal, $delivery_charges);
    $hst=calculate_hst($taxable_amount);
    $grandtotal=grandtotal($taxable_amount, $hst, 0);
  
    $alldata=$request->tip+$grandtotal;
    $finalgrandtotal=decimal_limit($alldata);
  //OTP and points calculation 
  if(minimumRedemption()>$available_pts){
    $minredemption=minimumRedemption();
    return ['invalid',"You need at least $minredemption points to redeem",$finalgrandtotal];
  }
  if($otp!=$userOTP){
    return ['invalid',"OTP Not valid",$finalgrandtotal];
  }
  else{
    
    $redemptionSystem=redemptionSystem();
    
      
      $amountredeemed=decimal_limit(($redemptionSystem->amount/$redemptionSystem->points)*$userpoints);
      if($amountredeemed>$finalgrandtotal || $available_pts<$userpoints){
        return ["invalid","Points exceeding limits",$finalgrandtotal];
      }
      else{
        UserPoint::where("phone",$phone)->update([
          'lastredeemed_pts'=>$userpoints,
          'lastredeemed_amount'=>$amountredeemed
        ]);
        $netgrandtotal=decimal_limit($finalgrandtotal-$amountredeemed);
        return ['valid',$amountredeemed,$netgrandtotal];
      }
      // $userpoints
    return ['invalid',"No response",$finalgrandtotal];
  }

}
public function removeredeemedpoints(Request $request){
  $name= 'temp_order_id';
  $val = Cookie::get($name);
  $phone=GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
  UserPoint::where("phone",$phone)->update([
    'lastredeemed_pts'=>0,
    'lastredeemed_amount'=>0
  ]);
  $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $val)->sum('amount');
  $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
  if($checkorder_type==1){
      $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
      $delivery_charges=LocationCode::find($code_value)->delivery_charges;
  }
  else{
    $delivery_charges=0;
  }
  //dd($code_amount);
    $promocode=\Cookie::get('promocode');
    $dealtype=dealtype($promocode);
    $discountval=\Cookie::get('discount');
    $discountval=prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges);
    $taxable_amount=taxable_amount($discountval, $subtotal, $delivery_charges);
    $hst=calculate_hst($taxable_amount);
    $grandtotal=grandtotal($taxable_amount, $hst, 0);
  
    $alldata=$request->tip+$grandtotal;
    $finalgrandtotal=decimal_limit($alldata);
    return $finalgrandtotal;
}
    public function modalcustomize()
    {
      /* Defaults */
      $wholeproductsrow=null;
      $allbun=null;
      $allburritotortilla=null;
      $alltacotortilla=null;
      $baseprice=null;
      $fillingtwo=null;
      $fillingthree=null;
      $fillingfour=null;
      $cheese=null;
      $veggies=null;
      $sauces=null;
      $grillsauces=null;
      $combos=null;
      $cans=null;
      $beans=null;
      $salsas=null;
      $dippingsauces=null;
      $fruittoppings=null;
      $itemname=null;
      $proteins=null;
      $fruittopping=null;
      $icecream=null;
      $lemonadetype=null;
      $item=null;
      $dodonitems=null;
      /* Defaults */
        $itemid=request('item_id');
         $restaurant_id=request('restaurant_id');
        $item=Item::find($itemid);
        $category_id=request('category_id');
        $wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->get();
 //     $row=ProductCategory::where('id', '=' ,$category_id)->first();
 // dd($row->hasProtein);
        if($category_id==1){
            $allbun=Bun::all();
            $itemname=Item::find($itemid)->item_name;
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id', 'desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::where('id', '!=', 16)->get();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id', 'desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
            $dippingsauces=DippingSauce::orderby('sequence')->get();
        }
        else if($category_id==2){
            $allburritotortilla=BurritoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else if($category_id==3){
            $alltacotortilla=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        else if($category_id==4){
            //$allbun=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        else if($category_id==5){
            //$allbun=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        else if($category_id==6){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
        }
        else if($category_id==7){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
        }
        else if($category_id==8){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $dippingsauces=DippingSauce::orderby('id','desc')->get();
             //dd($dippingsauces);
        }
        else if($category_id==9){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $lemonadetype=Lemonadetype::all();
        }
        else if($category_id==10){
           $itemname=Item::where('id', '=', $itemid)->value('item_name');
           $baseprice=Item::where('id', '=', $itemid)->value('base_price');
           $fruittopping=FruitTopping::where('active', '=', 1)->get();
           $icecream=IceCream::all();
        }
        else if($category_id==11){
            $allbun=Bun::all();
            $itemname=Item::find($itemid)->item_name;
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
            $dippingsauces=DippingSauce::orderby('id','desc')->get();
        }
        else if($category_id==12){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $proteins=ProteinForSide::all();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        else if($category_id==13){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        else{
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::all();
            //$sauces=Sauce::all();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
        }
        $restaurant_id=request('restaurant_id');
        return view('modal.modalbody',compact('itemid', 'category_id', 'wholeproductsrow', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'item', 'dodonitems','restaurant_id'));
    }


    public function guesttemporderdetail()  //inserting data into guset_temporder table
    {
        $name='temp_order_id';
        $val = Cookie::get($name);
        $setcat_id= request('category_id');
        $setitemid=request('itemid');
        //$amount=request('item_amount');
        $setbaseprice=request('item_amount');
        $setitemquantity=request('item_quantity');
        $combo_id = request('item_combo');
        $extracheese=request('item_extracheese');
//new code for price calculation start
        $item_quantity=request('item_quantity');
        $bun_id=request('item_bun');
        $burrito_tortilla=request('item_burrito');
        $taco_tortilla=request('item_taco');
        $size=request('item_size');
        $protein_id=request('item_protein');
        $filling=request('filling');
        $bean_id=request('item_bean');
        $salsa_id=request('item_salsa');
        $cheese_id=request('item_cheese');
        $extracheese=request('item_extracheese');
        $dippingsauce_id=request('item_dippingsauce');
        $pieces=request('item_pieces');
        $lemonade_type=request('lemonade_type');
        $fruittop_id=request('item_fruittop');
        $icecream_id=request('item_icecream');
        $veggies_id=request('item_veggies');
        $sauce_id=request('item_sauce');
        $grillsauce_id=request('item_grillsauce');
        $combo_id=request('item_combo');
        $can_id=request('item_can');
        $extraitem_id=request('extra_item');
        $restaurant_id=request('restaurant_id');
       $total_price=calculate_item_total($setitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id,null,$restaurant_id);
       

///////// new code for price calculation end

        if($combo_id==5 || $combo_id==4){
           $can=0;
        }
        else{
            $can=request('item_can');
        }
        //dd($setitemid);
        if($setcat_id==7)
        {
          $filling=request('filling');
          $filling_amount=Item::where('id', '=', $setitemid)->value($filling);
          $joinveggie=0;
          $joinsauce=0;
          $combo_amount=0;
        }

        if($setcat_id!=6 &&  $setcat_id!=8  &&  $setcat_id!=9  &&  $setcat_id!=10){
            $filling=request('filling');
            if($filling==null || $filling==''){
                $filling='base_price';
            }
            $combo=request('item_combo');
            $filling_amount=Item::where('id', '=', $setitemid)->value($filling);
            $combo_amount=Combo::where('id', '=',  $combo)->value('price');
            $veggie = array();
            $sauce = array();
            $veggie=request('item_veggies');
            $sauce=request('item_sauce');
              if($veggie==null){
                $joinveggie=0;
              }
              else{
                $joinveggie = implode(",", $veggie);
              }
              if($sauce==null){
                $joinsauce=0;
              }
              else{
                $joinsauce = implode(",", $sauce);
              }
         }
         else{
        $joinveggie=0;
        $joinsauce=0;
        $filling=0;
        $filling_amount=0;
        $combo_amount=0;
     }
        //dd($combo_amount);
       //$amount= ($setitemquantity*$setbaseprice) ;
        if($setcat_id==2){
            $tortilla = request('item_burrito');
        }
        else if($setcat_id==3){
            $tortilla = request('item_taco');
        }
        else{
            $tortilla = 0;
        }
        $fruittopping= array();
        $fruittopping=request('item_fruittop');
        if($fruittopping == null){
            $joinfruittopping=0;
        }
        else{
            $joinfruittopping = implode(",", $fruittopping);
        }
        GuestTempOrderdetail::create([
            'temp_id' => $val,
            'amount' => $total_price,
            'filling' => $filling,
            'category_id' => request('category_id'),
            'item_id'=> request('itemid'),
            'label' => request('item_label'),
            'quantity' =>request('item_quantity'),
            'bun_id'=> request('item_bun'),
            'tortilla_id' => $tortilla,
            'beans_id' => request('item_bean'),
            'salsa_id' => request('item_salsa'),
            'cheese_id'=> request('item_cheese'),
            'extra_cheese'=> $extracheese,
            'veggies' => $joinveggie,
            'sauce' =>$joinsauce,
            'dipping_sauce' => request('item_dippingsauce'),
            'grill_sauce_id' => request('item_grillsauce'),
            'protein' => request('item_protein'),
            'fruit_topping' => $joinfruittopping,
            'icecream' => request('item_icecream'),
            'salad_id' => request('item_salad'),
            'itemsize' => request('item_size'),
            'lemonade_id' => request('lemonade_type'),
            'rice' => request('item_rice'),
            'combo_id' => request('item_combo'),
            'can_id' => $can,
            'extra_id'=> $extraitem_id,
            'special_instrcution'=>request('item_instruction')
        ]);
            return redirect('/order-online');
        }

    public function editsummariemodal()
    {
      /* Defaults */
        $allburritotortilla=null;
        $wholeproductsrow=null;
        $unique_id=null;
        $allbun=null;
        $alltacotortilla=null;
        $baseprice=null;
        $fillingtwo=null;
        $fillingthree=null;
        $fillingfour=null;
        $filling=null;
        $cheese=null;
        $veggies=null;
        $sauces=null;
        $grillsauces=null;
        $combos=null;
        $cans=null;
        $beans=null;
        $salsas=null;
        $dippingsauces=null;
        $fruittoppings=null;
        $itemname=null;
        $proteins=null;
        $fruittopping=null;
        $icecream=null;
        $lemonadetype=null;
        $temp_id=null;
        $guesttemporderdetail=null;
        $item=null;
        $ordertype=null;
      /* Defaults */

        $name='temp_order_id';
        $val = Cookie::get($name);
        $temp_id= $val;
        $itemid=request('item_id');
        $item=Item::find($itemid);
        $ordertype=TempOrderLocation::where('temp_id', '=', $temp_id)->value('order_type');
        $category_id=request('category_id');
        $unique_id=request('unique_id');
        $wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->where('id', '=', $category_id)->get();
        $guesttemporderdetail=GuestTempOrderdetail::find($unique_id);
        //dd($unique_id);
        if($category_id==1){
            $allbun=Bun::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            //$veggies=Veggies::where('id', '!=', 16)->get();
            $sauces=Sauce::orderby('sequence')->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            //$combos=Combo::all();
            $cans=Can::all();
            $dippingsauces=DippingSauce::orderby('id','desc')->get();
        }
        else if($category_id==2){
            $allburritotortilla=BurritoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else if($category_id==3){
            $alltacotortilla=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else if($category_id==4){
            //$allbun=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else if($category_id==5){
            //$allbun=TacoTortilla::all();
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
         else if($category_id==6){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
        }
        else if($category_id==7){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
        }
        else if($category_id==8){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $dippingsauces=DippingSauce::orderby('id','desc')->get();
        }
         else if($category_id==9){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $lemonadetype=Lemonadetype::all();
        }
        else if($category_id==10){
           $itemname=Item::where('id', '=', $itemid)->value('item_name');
           $baseprice=Item::where('id', '=', $itemid)->value('base_price');
           $fruittopping=FruitTopping::where('active', '=', 1)->get();
           $icecream=IceCream::all();
        }
        else if($category_id==11){
            $allbun=Bun::all();
            
            $itemname=Item::find($itemid)->item_name;
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
            $dippingsauces=DippingSauce::orderby('id','desc')->get();
        }
        else if($category_id==12){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $proteins=ProteinForSide::all();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else if($category_id==13){
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        else{
            $itemname=Item::where('id', '=', $itemid)->value('item_name');
            $baseprice=Item::where('id','=', $itemid)->value('base_price');
            $fillingtwo=Item::where('id','=', $itemid)->value('2x');
            $fillingthree=Item::where('id','=', $itemid)->value('3x');
            $fillingfour=Item::where('id','=', $itemid)->value('4x');
            $cheese=Cheese::orderby('id','desc')->get();
            $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
            $sauces=Sauce::orderby('sequence')->get();
            $beans=Bean::orderby('id','desc')->get();
            $salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
            $proteins=ProteinForSide::all();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
            $cans=Can::all();
        }
        return view('modal.edit-summarie-modal',compact('itemid', 'category_id', 'wholeproductsrow', 'unique_id', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'filling', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'temp_id','guesttemporderdetail', 'item', 'ordertype'));
    }

    public function updatemodal(Request $request)
    {
        //$referer=$request->headers->get('referer');
        //dd($referer);
        $name='temp_order_id';
        $val = Cookie::get($name);
        $updatecat_id= request('category_id');
        $updateitemid=request('itemid');
        $update_uniqueid=request('unique_id');
        // $amount=request('item_amount');
        $updateitemquantity=request('item_quantity');
        $combo_id = request('item_combo');
        if($combo_id==5 || $combo_id==4){
           $can=0;
        }
        else{
            $can=request('item_can');
        }

        if($updatecat_id==7)
        {
          $filling=request('filling');
          $filling_amount=Item::where('id', '=', $updateitemid)->value($filling);
          $joinveggie=0;
          $joinsauce=0;
          $combo_amount=0;
        }
        if($updatecat_id!=6 && $updatecat_id!=8 &&  $updatecat_id!=9 &&  $updatecat_id!=10){
            if($updateitemid=='5' || $updatecat_id=='15' || $updatecat_id=='16' || $updatecat_id=='17' || $updatecat_id=='18' || $updateitemid=='58'){
              $filling='base_price';
            }
            else{
              $filling=request('filling');
             if($filling==null || $filling==''){
                $filling='base_price';
              } //shubh
            }
            $filling_amount=Item::where('id', '=',$updateitemid)->value($filling);
            $combo=request('item_combo');
            $combo_amount=Combo::where('id', '=',  $combo)->value('price');
            $veggie = array();
            // $veggie = array();
            $sauce = array();
            $veggie=request('item_veggies');
            $sauce=request('item_sauce');
              if($veggie==null){
                $joinveggie=0;
              }
              else{
                $joinveggie = implode(",", $veggie);
              }
              if($sauce==null){
                $joinsauce=0;
              }
              else{
                $joinsauce = implode(",", $sauce);
              }
         }
         else{
            $joinveggie=0;
            $joinsauce=0;
            $filling=0;
            $filling_amount=0;
            $combo_amount=0;
         }
         //$amount= ($updateitemquantity*$updatebaseprice);
        if($updatecat_id==2){
            $tortilla = request('item_burrito');
        }
        else if($updatecat_id==3){
            $tortilla = request('item_taco');
        }
        else{
            $tortilla = 0;
        }
        $fruittopping= array();
        $fruittopping=request('item_fruittop');
        if($fruittopping == null){
            $joinfruittopping=0;
        }
        else{
            $joinfruittopping = implode(",", $fruittopping);
        }
        //new code for price calculation start
                $item_quantity=request('item_quantity');
                $bun_id=request('item_bun');
                $burrito_tortilla=request('item_burrito');
                $taco_tortilla=request('item_taco');
                $size=request('item_size');
                $protein_id=request('item_protein');
                $filling=request('filling');
                $bean_id=request('item_bean');
                $salsa_id=request('item_salsa');
                $cheese_id=request('item_cheese');
                $extracheese=request('item_extracheese');
                $dippingsauce_id=request('item_dippingsauce');
                $pieces=request('item_pieces');
                $lemonade_type=request('lemonade_type');
                $fruittop_id=request('item_fruittop');
                $icecream_id=request('item_icecream');
                $veggies_id=request('item_veggies');
                $sauce_id=request('item_sauce');
                $grillsauce_id=request('item_grillsauce');
                $combo_id=request('item_combo');
                $can_id=request('item_can');
                $extraitem_id=request('extra_item');
                $restaurant_id=request('restaurant_id');
                $total_price=calculate_item_total($updateitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id,$restaurant_id);
        ///////// new code for price calculation end

       GuestTempOrderdetail::where('id', '=' , $update_uniqueid)->update(array(
            'temp_id' => $val,
            'amount' => $total_price,
            'filling' =>$filling,
            'category_id' => request('category_id'),
            'item_id'=> request('itemid'),
            'label' => request('item_label'),
            'quantity' =>request('item_quantity'),
            'bun_id'=> request('item_bun'),
            'tortilla_id' => $tortilla,
            'beans_id' => request('item_bean'),
            'salsa_id' => request('item_salsa'),
            'cheese_id'=> request('item_cheese'),
            'extra_cheese'=> request('item_extracheese'),
            'veggies' => $joinveggie,
            'sauce' =>$joinsauce,
            'dipping_sauce' => request('item_dippingsauce'),
            'grill_sauce_id' => request('item_grillsauce'),
            'protein' => request('item_protein'),
            'fruit_topping' =>  $joinfruittopping,
            'icecream' => request('item_icecream'),
            'salad_id' => request('item_salad'),
            'itemsize' => request('item_size'),
            'lemonade_id' => request('lemonade_type'),
            'rice' => request('item_rice'),
            'combo_id' => request('item_combo'),
            'can_id' => $can,
            'extra_id'=> $extraitem_id,
            'special_instrcution'=>request('item_instruction')
       ));
       //for checking offer validation start
             $ordertype=request('ordertype');
             $name='temp_order_id';
             $tempid = Cookie::get($name);//temp id
             $subtotal=GuestTempOrderdetail::where('temp_id', '=', $tempid)->sum('amount');
             $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
             if($ordertype==2){
               $ordertype='pickup';
               $delivery_charges=0;
             }
             else{
               $ordertype='delivery';
               $code_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('code');
               $delivery_charges=LocationCode::find($code_value)->delivery_charges;
             }
             $name='discount';
             $discountval = Cookie::get($name);
             $promoname='promocode';
             $promocodevalue = Cookie::get($promoname);
             $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
       //for offer validation end
             if(validateOffer()!=1)
             {
              return back();
             }
             else{
               $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid);
               if($offervalidity=='Offer applied successfully')
               {
                 return back();
               }
               else{
                 Cookie::queue(
                   Cookie::forget('discount')
                 );
                 Cookie::queue(
                   Cookie::forget('promocode')
                 );
                 $offerremovesubtotal=$subtotal;
                 $offerremovetax = ($offerremovesubtotal*13)/100;
                 $offerremovegrandtotal=$offerremovesubtotal+$offerremovetax;
                 $alldata=$offerremovesubtotal. '&' . $offerremovetax. '&'. $delivery_charges . '&' . $offerremovegrandtotal. '&' ."offernotvalid min= $minimumamount,subtotal= $subtotal" ;
                 return back();
               }
             }
     return back();
    }

    public function summaryminusbtn(){
        $newquantity=request('new_minusquantity');
        $newamount=request('change_amount');
        $id=request('id');
        $name='discount';
      	$discountval = Cookie::get($name);
        $promocode=\Cookie::get('promocode');
        $dealtype=Offer::where('promo_code', $promocode)->value('deal_type');
//for checking offer validation start
        $ordertype=request('ordertype');
        $name='temp_order_id';
        $tempid = Cookie::get($name);//temp id
        $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
        if($ordertype==2){
          $ordertype='pickup';
        }
        else{
          $ordertype='delivery';
        }
//for checking offer validation end
        $minus_temp_id=request('temp_id');
        GuestTempOrderdetail::where('id', $id)->update(array('quantity' => $newquantity));
        GuestTempOrderdetail::where('id', $id)->update(array('amount' =>  $newamount));
        $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $minus_temp_id)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $minus_temp_id)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $minus_temp_id)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $code_amount=0;
        }
        //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
        $delivery_charges=$code_amount;
        $tax=round((($subtotal+$code_amount)*13)/100,2);
        $grand_total=$subtotal+$tax+$delivery_charges;
        $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;

  //for offer validation start
        $name='discount';
        $discountval = Cookie::get($name);
        $promoname='promocode';
        $promocodevalue = Cookie::get($promoname);
        $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
  //for offer validation end
         if(validateOffer()!=1)
          {
           $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
           return $alldata;
          }
          else{
          $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid);
      //new for taxable amount
          if($dealtype=='freeitem'){
            $taxable_amount=request('taxable_amount');
            $promo_row=\App\Offer::where('promo_code','=',$promocode)->first();
            $allowed_min_spend=$promo_row->min_spend;
            $deleteid=\Cookie::get('discount');
            $discountval=basepriceforfreeitem(\Cookie::get('discount'));
            $taxable_amount= $taxable_amount-$discountval;
            if($allowed_min_spend < $taxable_amount){
        		  $offervalidity='Offer applied successfully';
        		}
            else{
                $deleteditemid=GuestTempOrderdetail::where('temp_id', $tempid)->where('item_id', $deleteid)->orderby('id', 'desc')->value('id');
                GuestTempOrderdetail::where('id', $deleteditemid)->delete();
                $offervalidity= 'not valid';
            }
          }
      //for taxable amount end
          if($offervalidity=='Offer applied successfully')
          {
            $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
            return $alldata;
          }
          else{
            if($dealtype=='freeitem'){
              $deleteditemid=GuestTempOrderdetail::where('temp_id', $tempid)->where('item_id', $discountval)->orderby('id', 'desc')->value('id');
              GuestTempOrderdetail::where('id', $deleteditemid)->delete();
            }
            Cookie::queue(
              Cookie::forget('discount')
            );
            Cookie::queue(
              Cookie::forget('promocode')
            );
            $offerremovesubtotal=$subtotal;
            $offerremovetax = ($offerremovesubtotal*13)/100;
            $offerremovegrandtotal=$offerremovesubtotal+$offerremovetax;
            $alldata=$offerremovesubtotal. '&' . $offerremovetax. '&'. $delivery_charges . '&' . $offerremovegrandtotal. '&' ."offernotvalid min= $minimumamount,subtotal= $subtotal" ;
              return $alldata;
            }
          }

    }//summary minus button end
    public function summaryplusbtn(){
        $plusquantity=request('new_plusquantity');
        $plusamount=request('plus_change_amount');
        $id=request('id');
        $plus_temp_id=request('temp_id');
        GuestTempOrderdetail::where('id', $id)->update(array('quantity' => $plusquantity));
        GuestTempOrderdetail::where('id', $id)->update(array('amount' =>  $plusamount));
        $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $plus_temp_id)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $plus_temp_id)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $plus_temp_id)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $code_amount=0;
        }
        //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
        $tax=round((($subtotal+$code_amount)*13)/100,2);
        $delivery_charges=$code_amount;
        $grand_total=$subtotal+$tax+$delivery_charges;
        $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
        return  $alldata;
    }

    public function checkoutdetail(){
        $name='temp_order_id';
        $val = Cookie::get($name);
        $current_time = Carbon::now()->toTimeString();
        $products=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
        $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
        $name=GuestTempOrderdetail::where('temp_id', '=', $val)->value('name');
        $phone=GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
        $available_points=GuestTempOrderdetail::where('temp_id', '=', $val)->value('available_points');
        $addressid=GuestTempOrderdetail::where('temp_id', '=', $val)->value('address_id');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
           $location=0;
        }
        else{
          $code_amount=0;
          $location_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('location');
          $location=$location_value;

        }
       //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
      $tax=round((($subtotal+$code_amount)*13)/100,2);
      $delivery_charges=$code_amount;
      $grand_total=round($subtotal+$tax+$delivery_charges,2);
      return view('confirm-order', compact('products', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'checkorder_type', 'location', 'delivery_charges', 'current_time', 'name', 'phone', 'available_points','addressid'));
    }

    public function confirmminusbutton(){
        $newquantity=request('new_minusquantity');
        $newamount=request('change_amount');
        $id=request('id');
      //for checking offer validation start
        $ordertype=request('ordertype');
        $name='temp_order_id';
        $tempid = Cookie::get($name);//temp id
        $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
        if($ordertype==2){
          $ordertype='pickup';
        }
        else{
          $ordertype='delivery';
        }
      //for checking offer validation end
        $minus_temp_id=request('temp_id');
        GuestTempOrderdetail::where('id', $id)->update(array('quantity' => $newquantity));
        GuestTempOrderdetail::where('id', $id)->update(array('amount' =>  $newamount));
        $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $minus_temp_id)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $minus_temp_id)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $minus_temp_id)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $code_amount=0;
        }
        //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
        $tax=round((($subtotal+$code_amount)*13)/100,2);
        $delivery_charges=$code_amount;
        $grand_total=$subtotal+$tax+$delivery_charges;
        $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;

  //for offer validation start
        $name='discount';
        $discountval = Cookie::get($name);
        $promoname='promocode';
        $promocodevalue = Cookie::get($promoname);
        $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
        $dealtype=Offer::where('promo_code', $promocodevalue)->value('deal_type');
  //for offer validation end
         if(validateOffer()!=1)
          {
           $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
           return $alldata;
          }
          else{
          $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid);
          //new for taxable amount
              if($dealtype=='freeitem'){
                $taxable_amount=request('taxable_amount');
                $promo_row=\App\Offer::where('promo_code','=',$promocodevalue)->first();
                $allowed_min_spend=$promo_row->min_spend;
                $deleteid=\Cookie::get('discount');
                $discountval=basepriceforfreeitem(\Cookie::get('discount'));
                $taxable_amount= $taxable_amount-$discountval;
                if($allowed_min_spend < $taxable_amount){
                  $offervalidity='Offer applied successfully';
                }
                else{
                    $deleteditemid=GuestTempOrderdetail::where('temp_id', $tempid)->where('item_id', $deleteid)->orderby('id', 'desc')->value('id');
                    GuestTempOrderdetail::where('id', $deleteditemid)->delete();
                    $offervalidity= 'not valid';
                }
              }
          //for taxable amount end
          if($offervalidity=='Offer applied successfully')
          {
            $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
            return $alldata;
          }
          else{
            if($dealtype=='freeitem'){
              $deleteditemid=GuestTempOrderdetail::where('temp_id', $tempid)->where('item_id', $discountval)->orderby('id', 'desc')->value('id');
              GuestTempOrderdetail::where('id', $deleteditemid)->delete();
            }
            Cookie::queue(
              Cookie::forget('discount')
            );
            Cookie::queue(
              Cookie::forget('promocode')
            );
            $offerremovesubtotal=$subtotal;
            $offerremovetax = ($offerremovesubtotal*13)/100;
            $offerremovegrandtotal=$offerremovesubtotal+$offerremovetax;
            $alldata=$offerremovesubtotal. '&' . $offerremovetax. '&'. $delivery_charges . '&' . $offerremovegrandtotal. '&' ."offernotvalid min= $minimumamount,subtotal= $subtotal" ;
              return $alldata;
            }
          }
        }//confirmminus button end

    public function confirmplusbutton(){
        $plusquantity=request('new_plusquantity');
        $plusamount=request('plus_change_amount');
        $id=request('id');
        $plus_temp_id=request('temp_id');
        GuestTempOrderdetail::where('id', $id)->update(array('quantity' => $plusquantity));
        GuestTempOrderdetail::where('id', $id)->update(array('amount' =>  $plusamount));
        $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $plus_temp_id)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $plus_temp_id)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $plus_temp_id)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $code_amount=0;
        }
        //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
        $tax=round((($subtotal+$code_amount)*13)/100,2);
        $delivery_charges=$code_amount;
        $grand_total=$subtotal+$tax+$delivery_charges;
        $alldata=$subtotal. '&' . $tax . '&'. $delivery_charges . '&' . $grand_total;
        return   $alldata;
    }
    public function tipvalue(){
        $tip=request('tip_val');
        $name='temp_order_id';
        $val = Cookie::get($name);
        $phone=GuestTempOrderdetail::where('temp_id', '=',  $val)->sum('phone');
        pointsonnumber($phone);
        $lastredeemedamount=UserPoint::where("phone",$phone)->first()->lastredeemed_amount;
        $subtotal=GuestTempOrderdetail::where('temp_id', '=',  $val)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
           $delivery_charges=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $delivery_charges=0;
        }
        //dd($code_amount);
          $promocode=\Cookie::get('promocode');
          $dealtype=dealtype($promocode);
          $discountval=\Cookie::get('discount');
          $discountval=prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges);
          $taxable_amount=taxable_amount($discountval, $subtotal, $delivery_charges);
          $hst=calculate_hst($taxable_amount);
          $grandtotal=grandtotal($taxable_amount, $hst, 0);

        $alldata=$tip+$grandtotal-$lastredeemedamount;
        $alldata=decimal_limit($alldata);
        return $alldata;
    }

    public function paymentprocess()
    {
        $month=request('month');
        $ccnum=request('creditcardnumber');
        $year=request('year');
        $paymenttype=request('paymenttype');
        $ordertypevalue=request('ordertypevalue');
        $yourname=request('yourname');
        $yourmobileno=request('yourmobileno');
        $deliverycharges=request('deliverycharges');
        $discount=request('gotoffer');
        $pickup_order_time=request('order_pickup_time');
        $name='temp_order_id';
        $val = Cookie::get($name);
        if(\Auth::check() && \Auth::user()->role=='selforder'){
          $rest_id=\Auth::user()->restaurant_id;
        }
        if($ordertypevalue=='1' || $ordertypevalue=='3' || $ordertypevalue=='4'){
          $usermail='amit@codepenters.com';
        }
        //dd($paymenttype);
        if($ordertypevalue==2 && $yourname!="" || $yourname!=null || $ordertypevalue==3 && $yourname!="" || $yourname!=null || $ordertypevalue==4 && $yourname!="" || $yourname!=null){
             $yourname=request('yourname');
        }
        else{
            $yourname='';
        }
        if($ordertypevalue==2 && $yourmobileno!="" || $yourmobileno!=null || $ordertypevalue==3 && $yourmobileno!="" || $yourmobileno!=null  || $ordertypevalue==4 && $yourmobileno!="" || $yourmobileno!=null ){
            $yourmobileno=request('yourmobileno');
        }
        else{
            $yourmobileno='';
        }
        if($val!=null){
          if ($ordertypevalue==3 || $ordertypevalue==4) {
            $order_name= '';
          }
        $order_name= request('nameyourorder');
        $address_id= request('address_id');
//for guest order start
        if(!\Auth::check() && $ordertypevalue==1){
          $yourmobileno=Address::where('id', $address_id)->value('mobile_no');
          $yourname=Address::where('id', $address_id)->value('name');
        }
        
//for guest order ends
        //$user_id=\Auth::check()? \Auth::user()->id : 0 ;
        if(\Auth::check())
        {//auth check's if start
          if(\Auth::user()->role=='user')
          {
            $user_id=\Auth::user()->id;
            $usermail=request('usermail');
          }
          elseif(\Auth::user()->role=='manager')
          {
            $numberexists=Address::where('mobile_no', '=', $yourmobileno)->exists();
            if($numberexists=='true'){
              $user_id=Address::where('mobile_no', '=', $yourmobileno)->value('user_id');
              $usermail='amit@codepenters.com';
              if($ordertypevalue==1){
                // $yourmobileno=Address::where('id', $address_id)->value('mobile_no');
                $yourname=Address::where('id', $address_id)->value('name');
              }
            }
            else{
              $user_id=null;
              $usermail='amit@codepenters.com';
            }
          }
          else{
            $user_id=null;
          }
        }//auth check's if end
        else{
          $user_id=null;
          $usermail='amit@codepenters.com';
        }
        $current_time = Carbon::now()->toTimeString();
        $tip=request('tipval');
        $final_temp_id=$val;
        $resturent_location= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('location');
          if($resturent_location==0){
            if($ordertypevalue==3 || $ordertypevalue==4){
              $locationid= 0;
              $resturent_location= $rest_id;
            }
            else{
             $locationid= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('code');
             $resturent_location= LocationCode::find($locationid)->restaurant_id;
           }
          }
          else{
          $resturent_location= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('location');
          }
        if($ordertypevalue==2){
          $deliveryminutes=$pickup_order_time;
        }else{
          if(CurrentDeliveryTime::where("restaurant_id",'=',$resturent_location)->exists()){
            $deliveryminutes=CurrentDeliveryTime::where("restaurant_id",'=',$resturent_location)->value('minutes');
          }
          else {
            $deliveryminutes=60;
          }
        }
        $actualdeliverytime=date("Y-m-d H:i:s", strtotime("+$deliveryminutes minutes"));
        $order_type= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('order_type');
        $order_amount=GuestTempOrderdetail::where('temp_id', '=', $final_temp_id)->sum('amount');
        $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
        $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
        if($checkorder_type==1){
           $code_value=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('code');
           $code_amount=LocationCode::find($code_value)->delivery_charges;
        }
        else{
          $code_amount=0;
        }
        //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
      $final_tax=((($subtotal+$code_amount)*13)/100);
      $delivery_charges=$deliverycharges;
      $grand_total=$subtotal+$final_tax+$delivery_charges;
      $grand_total=round($grand_total,2);
      $finalamount=$tip+$grand_total;
      $offerdiscount = Cookie::get('discount');
      $dealtype= dealtype(Cookie::get('promocode'));
      if($dealtype==null && $ordertypevalue=='1'){
          $subtotal=$subtotal+$delivery_charges;
          $subtotal=decimal_limit($subtotal);
      }
      if($dealtype!=null || $dealtype!=0){
        $promocode=\Cookie::get('promocode');
        $dealtype=dealtype($promocode);
        $discountval=\Cookie::get('discount');
        $discount=prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges);
        $subtotal=taxable_amount($discount, $subtotal, $delivery_charges);
        $final_tax=calculate_hst($subtotal);
        $grand_total=grandtotal($subtotal, $final_tax, $tip);
        $finalamount=$grand_total;
      }
// dd('subtototal= '.$order_amount.' discount= '.$discount.' taxable_amount= '.$subtotal.' hst= '.$final_tax.' tip= '. $tip.' $grandtotal= '.$grand_total );
if(is_null($yourname) || $yourname==''){
  abort(503,"There was an error processing your order. Do not press back button of the browser, kindly click on 'RETRY' button below.");
}
      $order_by = isorder_bymanager();
      //insert order
      $phone=GuestTempOrderdetail::where('temp_id', '=', $final_temp_id)->value('phone');
      if($phone==''){
        $available_pts=0;
        $applied_pts=0;
        $applied_ptsamount=0;        
      }
      else{
        $available_pts=UserPoint::where("phone",$phone)->first()->points;
        $applied_pts=UserPoint::where("phone",$phone)->first()->lastredeemed_pts;
        $applied_ptsamount=UserPoint::where("phone",$phone)->first()->lastredeemed_amount;

      }
      $finalamount=$finalamount-$applied_ptsamount;
         $order_id=OrderSummary::create([
            'user_id' => $user_id,
            'address_id' => $address_id,
            'name' => $yourname,
            'phone_no' => $yourmobileno,
            'restaurant_id' => $resturent_location,
            'order_name' => $order_name,
            'order_type_id'=> $order_type,
            'promo_code' => null,
            'delivery_time' => $actualdeliverytime,
            //'order_status'=> '0',
            'cancellation_reason' => null,
            'payment_mode' => $paymenttype,
            //'payment_status' => '0',
            'orders_amount_total'=>  $order_amount,
            'discount'=> $discount,
            'tip' => $tip,
            'sub_total' =>  $subtotal,
            'tax' =>  $final_tax,
            'grand_total' =>  $grand_total,
            'is_orderby_manager' => $order_by,
            'payableamount' => $finalamount,
            'available_pts'=>$available_pts,
            'applied_pts'=>$applied_pts,
            'applied_ptsamount'=>$applied_ptsamount,
        ])->id;

        $all_orders=GuestTempOrderdetail::where('temp_id', '=', $final_temp_id)->get();
        foreach ($all_orders as $orders) {
            $category_id    =   $orders->category_id;
            $item           =   $orders->item_id;
            $label          =   $orders->label;
            $quantity       =   $orders->quantity;
            $bun_id         =   $orders->bun_id;
            $tortilla_id    =   $orders->tortilla_id;
            $filling        =   $orders->filling;
            $cheese_id      =   $orders->cheese_id;
            $extra_cheese   =   $orders->extra_cheese;
            $veggies        =   $orders->veggies;
            $sauce          =   $orders->sauce;
            $grill_sauce_id =   $orders->grill_sauce_id;
            $beans_id       =   $orders->beans_id;
            $salsa_id       =   $orders->salsa_id;
            $icecream=$orders->icecream;
            $salad_id=$orders->salsa_id;
            $itemsize=$orders->itemsize;
            $lemonade_id=$orders->lemonade_id;
            $rice=$orders->rice;
            $combo_id       =   $orders->combo_id;
            $can_id         =   $orders->can_id;
            $extraitem_id   =   $orders->extra_id;
            $fruit_topping  =   $orders->fruit_topping;
            $dipping_sauce  =   $orders->dipping_sauce;
            $protein        =   $orders->protein;
            $icecream       =   $orders->icecream;
            $amount         =   $orders->amount;
            $special_instrcution = $orders->special_instrcution;
            $finalorder=OrderDetail::create([
                    'order_id'        => $order_id,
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
                    'extra_id'          => $extraitem_id,
                    'fruit_topping'  =>   $fruit_topping,
                    'dipping_sauce'  =>   $dipping_sauce,
                    'protein'       =>   $protein,
                    //'ice_cream'      =>   $icecream,
                    'amount'         =>   $amount,
                    'special_instrcution' => $special_instrcution
            ]);
            $veggies=explode(',', $veggies);
            foreach($veggies as $veggie){
              $veggieprice=Veggies::where('id', $veggie)->value('price');
              if($veggieprice!=0){
                Itemprice_forreceipt::create([
                  'order_id' =>$finalorder->order_id,
                  'type' => 'veggie',
                  'type_id' => $veggie,
                  'price' => $veggieprice,
                ]);
              }
            }
              $comboprice=Combo::where('id', $combo_id)->value('price');
              if($comboprice!=0){
                Itemprice_forreceipt::create([
                  'order_id' =>$finalorder->order_id,
                  'type' => 'combo',
                  'type_id' => $combo_id,
                  'price' => $comboprice,
                ]);
              }
              if($itemsize=='Large'){
                $itemsizeprice=ItemSizePrice::where('item_id', $finalorder->item_id)->value('large');
                if($itemsizeprice!=0){
                  Itemprice_forreceipt::create([
                    'order_id' =>$finalorder->order_id,
                    'type' => 'size',
                    'type_id' => $finalorder->item_id,
                    'price' => $itemsizeprice,
                  ]);
                }
              }
              if($filling=='2x'){
                $fillingprice=Item::where('id', $finalorder->item_id)->value('2x');
                if($fillingprice!=0){
                  Itemprice_forreceipt::create([
                    'order_id' =>$finalorder->order_id,
                    'type' => 'filling',
                    'type_id' =>  $finalorder->item_id,
                    'price' => $fillingprice,
                  ]);
                }
              }
  //extra cheese
              if($extra_cheese!=null){
                $extra_cheeseprice=Extracheeses::value('price');
                if($extra_cheeseprice!=0){
                  Itemprice_forreceipt::create([
                    'order_id' =>$finalorder->order_id,
                    'type' => 'extracheese',
                    'type_id' =>  $finalorder->item_id,
                    'price' => $extra_cheeseprice,
                  ]);
                }
              }
  //dipping sauce
              if($dipping_sauce!=null){
                $dipping_sauceprice=DippingSauce::where('id', $dipping_sauce)->value('price');
                if($dipping_sauceprice!=0){
                  Itemprice_forreceipt::create([
                    'order_id' =>$finalorder->order_id,
                    'type' => 'dippingsauce',
                    'type_id' =>  $dipping_sauce,
                    'price' => $dipping_sauceprice,
                  ]);
                }
              }

        }//main (insert into orderdetail table) foreach end
        $avs_street_number=request('avs_street_number');
        $avs_street_name=request('avs_street_name');
        $avs_zipcode=request('avs_zipcode');
        $cvd=request('cvd');
        //whether ip is from share internet
        if (!empty($_SERVER['HTTP_CLIENT_IP']))   
          {
            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
          }
        //whether ip is from proxy
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
          {
            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
          }
        //whether ip is from remote address
        else
          {
            $ip_address = $_SERVER['REMOTE_ADDR'];
          }

        $avs_custip=$ip_address;
         $receiptId="GR-".$order_id."-".$paymenttype[0]."-".date("Ymd-H:i:s");
         $recieptidforselforder="GR-".$order_id;
         Transaction::create([
            "order_id"=>$order_id,
            "ReceiptId"=>$receiptId,
            "Complete"=>"false",
            "card_number"=>$ccnum,
            "card_expiry"=>$month.'/'.$year,
            "cvd"=>$cvd,
            "avs_street_number"=>$avs_street_number,
            "avs_street_name"=>$avs_street_name,
            "avs_zipcode"=>$avs_zipcode,
            "avs_custip"=>$avs_custip,
            ]);
      //order inserted
            $name='promocode';
            $promocode = Cookie::get($name);
            $offerid=Offer::where('promo_code', '=', $promocode)->value('id');
            $usetype=Offer::where('promo_code', '=', $promocode)->value('use_type');
            $offerstatus = Offer::offerstatus($offerid, $usetype); //call a function from model offer to delete autodestroy type order
            // $finalamount=$finalamount+$delivery_charges;
            Cookie::queue(
              Cookie::forget('discount')
            ); //discount cookie deleted
            Cookie::queue(
              Cookie::forget('promocode')
            );
             $order_summarie_detail=OrderSummary::find($order_id);
             $order_detail=OrderDetail::where('order_id', '=', $order_id)->get();

// for mail

           //Mail::to('online@grillies.ca')->send(new SendForPrint($order_id, $order_summarie_detail, $order_detail, $yourname));
      return view('/payment',compact('ccnum','month','year','finalamount','receiptId','paymenttype','order_id', 'yourname', 'recieptidforselforder','avs_street_number','avs_street_name','avs_zipcode','cvd','avs_custip','pickup_order_time'));
  }
  else{
    return redirect("/");
  }
    }

    public function destroy()
    {
      $cat_id=request('cat_id');
      $ordertype=request('ordertype');
      $delete_item=GuestTempOrderdetail::destroy($cat_id);
  //for checking offer validation start
        $ordertype=request('ordertype');
        $name='temp_order_id';
        $tempid = Cookie::get($name);//temp id
        $subtotal=GuestTempOrderdetail::where('temp_id', '=', $tempid)->sum('amount');
        $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
        if($ordertype==2){
          $ordertype='pickup';
          $delivery_charges=0;
        }
        elseif($orderype='3'){
          $ordertype='self';
          $delivery_charges=0;
        }
        elseif($orderype='4'){
          $ordertype='self';
          $delivery_charges=0;
        }
        else{
          $ordertype='delivery';
          $code_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('code');
          $delivery_charges=LocationCode::find($code_value)->delivery_charges;
        }
        $name='discount';
        $discountval = Cookie::get($name);
        $promoname='promocode';
        $promocodevalue = Cookie::get($promoname);
        $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
        $dealtypevalue=Offer::where('promo_code', $promocodevalue)->value('deal_type');

  //for offer validation end
        $cart=count($cart_item_ids);
        if(validateOffer()!=1)
        {
          return 'no offer n item deleted successfully';
        }
        else{
          $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid);
          if($offervalidity=='Offer applied successfully')
          {
            return 'item has offfer';
          }
          else{
            if($dealtypevalue=='freeitem'){
              $deleteditemid=GuestTempOrderdetail::where('temp_id', $tempid)->where('item_id', $discountval)->orderby('id', 'desc')->value('id');
              GuestTempOrderdetail::where('id', $deleteditemid)->delete();
            }
            Cookie::queue(
              Cookie::forget('discount')
            );
            Cookie::queue(
              Cookie::forget('promocode')
            );
            $offerremovesubtotal=$subtotal;
            $offerremovetax = ($offerremovesubtotal*13)/100;
            $offerremovegrandtotal=$offerremovesubtotal+$offerremovetax;
            $alldata=$offerremovesubtotal. '&' . $offerremovetax. '&'. $delivery_charges . '&' . $offerremovegrandtotal. '&' ."offernotvalid min= $minimumamount,subtotal= $subtotal" ;
            $delete_item=GuestTempOrderdetail::destroy($cat_id);
            return 'offer removes';
          }
        }
    }//destroy function end

}//document ready end
