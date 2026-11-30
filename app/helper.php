<?php
function check_in_range($start_date, $end_date, $date_from_user) {
  // Convert to timestamp
  $start = strtotime($start_date);
  $end = strtotime($end_date);
  $check = strtotime($date_from_user);

  // Check that user date is between start & end
  return (($start <= $check ) && ($check <= $end));
}
function salads(){
	return App\Salad::all();
}
function minimum_orderamount(){
	return 60;
}
function cans(){
	return App\Can::all();
}
function itemdetail($catid){
	$items=App\Item::where('category_id','=', $catid)->where('active',1)->get();
	return $items;
}
function changePaymentStatus($id){
	App\OrderSummary::where('id','=',$id)->update([
		'payment_status'=>'paid'
		]);
}
function getUrlPath(){
	return $urlpath=Request()->path();
}
function location_code(){
	$code=App\LocationCode::all();
	return $code;
}
//////// in order summarie/edit item
function quantity($unique_id){
	$quantity=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('quantity');
	return trim($quantity);
}
//////modal product,item ,and filling selection start
function deliverytimeleft($id){
//place order on
    $set_time = App\OrderSummary::where('id', '=', $id)->value('delivery_time');
    $set_date = App\OrderSummary::where('id', '=', $id)->value('created_at');
//already set time for deliver a order
    $setdeliverytime=App\CurrentDeliveryTime::value('minutes');
//delivery must be on
    $delivertime = strtotime("+".$setdeliverytime."min", strtotime($set_time));
    $exactdeliverytime=date('H:i:s', $delivertime);
//how many minutes left for delivery
    $current_time = \Carbon\Carbon::now()->toTimeString();
    $to = \Carbon\Carbon::createFromFormat('H:i:s', $current_time );
    $from = \Carbon\Carbon::createFromFormat('H:i:s', $exactdeliverytime);
    $diff_in_hours = $from->diffInSeconds($to);
    $diff_in_hours =date('H:i:s',  $diff_in_hours);
//dd(  $diff_in_hours.'min'  );
    return($diff_in_hours );
}
function orderdeliveryon($id){
//place order on
    $set_time = App\OrderSummary::where('id', '=', $id)->value('delivery_time');
    $set_date = App\OrderSummary::where('id', '=', $id)->value('created_at');
//already set time for deliver a order
    $setdeliverytime=App\CurrentDeliveryTime::value('minutes');
//delivery must be on
    $delivertime = strtotime("+".$setdeliverytime."min", strtotime($set_time));
    $exactdeliverytime=date('H:i:s', $delivertime);
    return($exactdeliverytime);
}

function itemhasfilling($unique_id){
	$itemhasfilling=App\ExceptionsFillingItem::where('item_id', '=', $unique_id)->value('has_filling');
	return $itemhasfilling;
}
function selectedfilling($id){
	$selectedfilling=App\GuestTempOrderdetail::where('id', '=', $id)->value('filling');
	return $selectedfilling;
}
function itemhascheese($unique_id){
	$itemhascheese=App\ExceptionsFillingItem::where('item_id', '=', $unique_id)->value('has_cheese');
	return $itemhascheese;
}
function itemhascheesetype($unique_id, $cheese_id){
	$itemhascheese=App\ExceptionsCheeseCat::where('category_id', '=', $unique_id)->where('cheese_id', '=', $cheese_id)->exists('has_cheese');
	return $itemhascheese;
}
function itemhassaucetype($unique_id, $sauce_id){
	$itemhassaucetype=App\ExceptionsSauceCat::where('category_id', '=', $unique_id)->where('sauce_id', '=', $sauce_id)->exists('has_sauce');
	return $itemhassaucetype;
}
function itemhasveggietype($unique_id, $veggie_id){
	$itemhasveggietype=App\ExceptionsVeggiesCat::where('category_id', '=', $unique_id)->where('veggie_id', '=', $veggie_id)->exists('has_veggie');
	return $itemhasveggietype;
}
//////modal product,item ,and filling selection end
function amount($unique_id){
	$amount=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('amount');
	return $amount;
}
function label($unique_id){
	$label=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('label');
	return $label;
}
function bunexist($bunid, $unique_id){
	$bun=App\GuestTempOrderdetail::where('bun_id', '=', $bunid)->where('id', '=', $unique_id)->exists();
	return $bun;
}
function tortillaexist($tortillaid, $unique_id){
	$tortilla=App\GuestTempOrderdetail::where('tortilla_id', '=', $tortillaid)->where('id', '=', $unique_id)->exists();
	return $tortilla;
}
function fillingexist($filling, $unique_id){
	$filling=App\GuestTempOrderdetail::where('filling', '=', $filling)->where('id', '=', $unique_id)->exists();
	return $filling;
}

function beansexist($beansid, $unique_id){
	$beans=App\GuestTempOrderdetail::where('beans_id', '=', $beansid)->where('id', '=', $unique_id)->exists();
	return $beans;
}
function salsaexist($salsaid, $unique_id){
	$salsa=App\GuestTempOrderdetail::where('salsa_id', '=', $salsaid)->where('id', '=', $unique_id)->exists();
	return $salsa;
}
function cheeseexist($cheeseid, $unique_id){
	$cheese=App\GuestTempOrderdetail::where('cheese_id', '=', $cheeseid)->where('id', '=', $unique_id)->exists();
	return $cheese;
}
function excheeseexist($unique_id){
	$excheese=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('extra_cheese');
	return $excheese;
}
function dippingsauceexist($dippingsauceid, $unique_id){
	$dippingsauce=App\GuestTempOrderdetail::where('dipping_sauce', '=', $dippingsauceid)->where('id', '=', $unique_id)->exists();
	return $dippingsauce;
}
function grillsauceexist($grillsauceid, $unique_id){
	$grillsauce=App\GuestTempOrderdetail::where('grill_sauce_id', '=', $grillsauceid)->where('id', '=', $unique_id)->exists();
	return $grillsauce;
}
function comboexist($comboid, $unique_id){
	$combo=App\GuestTempOrderdetail::where('combo_id', '=', $comboid)->where('id', '=', $unique_id)->exists();
	return $combo;
}
function comboID($unique_id){
	$combo=App\GuestTempOrderdetail::find($unique_id)->combo_id;
	return $combo;
}
function canexist($canid, $unique_id){
	$can=App\GuestTempOrderdetail::where('can_id', '=', $canid)->where('id', '=', $unique_id)->exists();
	return $can;
}
function extraitemexist($extraid, $unique_id){
	$extra=App\GuestTempOrderdetail::where('extra_id', '=', $extraid)->where('id', '=', $unique_id)->exists();
	return $extra;
}
function icecreamexist($icecream, $unique_id){
	$can=App\GuestTempOrderdetail::where('icecream', '=', $icecream)->where('id', '=', $unique_id)->exists();
	return $can;
}
function proteinexist($protein, $unique_id){
	$can=App\GuestTempOrderdetail::where('protein', '=', $protein)->where('id', '=', $unique_id)->exists();
	return $can;
}
function instrcution($unique_id){
	$instrcution=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('special_instrcution');
	return $instrcution;
}
function veggieexist($unique_id,$veggieid){
	$veggie=App\GuestTempOrderdetail::find($unique_id)->veggies;
	$veggieexplode=explode(',', $veggie);
	return in_array
	($veggieid, $veggieexplode);
}
function fruittoppingexist($unique_id, $fruittop_id){
	$fruittop=App\GuestTempOrderdetail::find($unique_id)->fruit_topping;
	$fruittopexplode=explode(',', $fruittop);
	return in_array($fruittop_id, $fruittopexplode);
}
function veggiesName($ids){
	if($ids==0){
		return "No veggies";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		foreach($idarray as $id){
			$name=App\Veggies::find($id)->name;
			$namestring=$namestring.$name.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}
function veggiesName_price($ids){
	if($ids==0){
		return "No veggies";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		$pricestring='';
		foreach($idarray as $id){
			$name=App\Veggies::find($id)->name;
			$price=App\Veggies::find($id)->price;
			if($price==0){
				$pricestring='';
			}else{
				$pricestring=' ($'.$price.' extra)';
			}
				$namestring=$namestring.$name.$pricestring.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}

function sauceName($ids){
	if($ids==0){
		return "No Sauce";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		foreach($idarray as $id){
			$name=App\Sauce::find($id)->name;
			$namestring=$namestring.$name.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}
function fruitName($ids){
	if($ids==0){
		return "No Fruit";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		foreach($idarray as $id){
			$name=App\FruitTopping::find($id)->name;
			$namestring=$namestring.$name.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}
function ItemName($ids){
	if($ids==0){
		return "No Items";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		foreach($idarray as $id){
			$name=App\Item::find($id)->item_name;
			$namestring=$namestring.$name.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}
function sauceexist($unique_id,$sauceid){
	$sauce=App\GuestTempOrderdetail::find($unique_id)->sauce;
	$sauceexplode=explode(',', $sauce);
	return in_array($sauceid, $sauceexplode);
}

function customer_existing_address($id){
	$existing_address=App\Address::select('mobile_no')->distinct('mobile_no')->where('user_id', '=', $id)->get();
	return $existing_address;
}

///////////////super admin//////////////
function swipecard(){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$swipecard=App\Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
	$swipecard=round($swipecard,2);
	return $swipecard;
}
function totalrevenue(){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$totalrevenue=App\Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->sum('payableamount');
	$totalrevenue=round($totalrevenue,2);
	return $totalrevenue;
}
function onlinepayment(){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$onlinepayment=App\Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
	$onlinepayment=round($onlinepayment,2);
	return $onlinepayment;
}
function cashpayment(){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$cashpayment=App\Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->sum('payableamount');
	$cashpayment=round($cashpayment,2);
	return $cashpayment;
}
// manager function
function managerswipecard($locationvalue){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$swipecard=App\Ordersummary::where('payment_mode', '=', "Swipecard")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->where('restaurant_id', '=', $locationvalue)->sum('payableamount');
	$swipecard=round($swipecard,2);
	return $swipecard;
}
function managertotalrevenue($locationvalue){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$totalrevenue=App\Ordersummary::where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $locationvalue)->sum('payableamount');
	$totalrevenue=round($totalrevenue,2);
	return $totalrevenue;
}
function manageronlinepayment($locationvalue){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$onlinepayment=App\Ordersummary::where('payment_mode', '=', "Online")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->where('restaurant_id', '=', $locationvalue)->sum('payableamount');
	$onlinepayment=round($onlinepayment,2);
	return $onlinepayment;
}
function managercashpayment($locationvalue){
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$cashpayment=App\Ordersummary::where('payment_mode', '=', "Cash")->where('order_status', '=', 'delivered')->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->where('restaurant_id', '=', $locationvalue)->sum('payableamount');
	$cashpayment=round($cashpayment,2);
	return $cashpayment;
}
// manager function
function managerpendingorders($restaurant_id)
{
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$pendingorderscount=App\Ordersummary::where('order_status', '=', 'pending')->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
	return $pendingorderscount;
}
function pickedorders($restaurant_id)
{
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$pendingorderscount=App\Ordersummary::where('order_status', '=', 'delivered')->where('order_status', '!=', 'cancelled')->where('order_type_id', '=', 2)->whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
	return $pendingorderscount;
}
function deliveredorders($restaurant_id)
{
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$pendingorderscount=App\Ordersummary::whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', 'delivered')->where('restaurant_id', '=', $restaurant_id)->where('payment_status', 'paid')->count('order_status');
	return $pendingorderscount;
}
function cancelledorders($restaurant_id)
{
	$current_date = date('Y-m-d'). ' 00:00:00';
	$currentenddate = date('Y-m-d'). ' 23:59:59';
	$pendingorderscount=App\Ordersummary::where('order_status', '=', 'cancelled')->where('restaurant_id', '=', $restaurant_id)->whereBetween('created_at', [$current_date, $currentenddate])->where('payment_status', 'paid')->count('order_status');
	return $pendingorderscount;
}
function customeremail($customerid){
	$customer=App\User::where('id', '=', $customerid)->value('email');
	return $customer;
}
function customername($customerid){
	$customer=App\User::where('id', '=', $customerid)->value('name');
	return $customer;
}
/////////////// manager pending order page //////////
function item_name($item_id){
	$pendorderitemname=App\Item::where('id', '=', $item_id)->value('item_name');
	return $pendorderitemname;
}
function item_tax($item_id){
	$pendorderitemtax=App\OrderSummary::where('id', '=', $item_id)->value('tax');
	return $pendorderitemtax;
}
function item_discount($item_id){
	$pendorderitemdiscount=App\OrderSummary::where('id', '=', $item_id)->value('discount');
	return $pendorderitemdiscount;
}
function points_redeemed($item_id){
	$points_redeemed=App\OrderSummary::where('id', '=', $item_id)->value('applied_ptsamount');
	return $points_redeemed;
}
function points_debit($item_id){
	$points_debit=App\OrderSummary::where('id', '=', $item_id)->value('points_debit');
	return $points_debit;
}
function item_tip($item_id){
	$pendorderitemtip=App\OrderSummary::where('id', '=', $item_id)->value('tip');
	return $pendorderitemtip;
}
function item_subtotal($item_id){
	$pendorderitemtotal=App\OrderSummary::where('id', '=', $item_id)->value('sub_total');
	$pendorderitemtota=decimal_limit($pendorderitemtotal);
	return $pendorderitemtotal;
}
function item_grandtotal($item_id){
	$pendorderitemgrandtotal=App\OrderSummary::where('id', '=', $item_id)->value('grand_total');
	$pendorderitemgrandtotal=decimal_limit($pendorderitemgrandtotal);
	return $pendorderitemgrandtotal;
}
function street($id){
	$addressstreet=App\Address::where('id', '=', $id)->value('street');
	return $addressstreet;
}
function phone($id){
	$addressstreet=App\Address::where('id', '=', $id)->value('mobile_no');
	return $addressstreet;
}
///for restaurant location in (confirmorder.blade.php)///
function location($id){
	$location=App\RestaurantLocation::where('id', '=', $id)->value('fullname');
	return $location;
}
//restaurant location for home page modal
function restaurantlocation(){
	$restaurantlocation=App\RestaurantLocation::all();
	return $restaurantlocation;
}
//for user mob no in super admin dashboard/////////////
function mob_no($id){
	$mobile=App\Address::where('id', '=', $id)->value('mobile_no');
	return $mobile;
}

//for delivery type modal or home page modal/////////////
function storemode(){
	$status=App\OpenClose::where('id', '=', 1)->value('open');
	return $status;
}
function closereason(){
	$closereason=App\OpenClose::where('id', '=', 1)->value('reason');
	return $closereason;
}
function getrestaurant_id($restaurant_code)
{
	$restaurant_id=App\LocationCode::where('codes', '=', $restaurant_code)->value('restaurant_id');
	return $restaurant_id;
}
function closemsg($restaurant_id){
	$closereason=App\OpenClose::where('restaurant_id', '=', $restaurant_id)->value('reason');
	return $closereason;
}
function locationdetail(){
	$locations=App\LocationCode::all();
	return $locations;
}
function extracheeseamount(){
	$extracheeseamount=App\Extracheeses::where('id', '=', 1)->value('price');
	return $extracheeseamount;
}
function hascheesebox($unique_id){
	$excheesebox=App\GuestTempOrderdetail::where('id', '=', $unique_id)->value('cheese_id');
	return $excheesebox;
}
function username($user_id){
	$username=App\Address::where('id', '=', $user_id)->value('name');
	return $username;
}
function guestname($order_id){
	$guestname=App\OrderSummary::where('id', '=', $order_id)->value('name');
	return $guestname;
}
function searchLastOrderName($mobilenumber){
	$guestname=App\OrderSummary::where('phone_no', '=', $mobilenumber)->latest()->value('name');
	return $guestname;
}
function useremail($user_id){
	$username=App\User::where('id', '=', $user_id)->value('email');
	return $username;
}
function flashmessagestatus(){
	$flashstatus =App\FlashMessage::where('id', '=', 1)->value('active');
	return $flashstatus;
}
function flashmessage(){
	$flashmessage= App\Flashmessage::where('id', '=', 1)->value('message');
	return $flashmessage;
}
function dipsauceregularprice(){
	$regularprice=App\DippingSauce::where('id', '!=', '5')->value('price');
	return $regularprice;
}

//offer/deals start
function promocodeexists($promocode){
	if($promocode==null || $promocode == ''){
		return 'false';
	}
	else{
		 $offerexist = App\Offer::where('promo_code', '=', $promocode)->exists();
		 if($offerexist =='true'){
			 return 'true';
		 }
		 else{
			 return 'false';
		 }
	}
}

// function validamount($setamount, $subtotal){
// 	$isamountvalid = $setamount > $subtotal;
// 	return $isamountvalid;
// }
// function offerexpire($setdate, $orderdate){
// 	 $isofferexpired = $setdate <= $orderdate;
// 	return $isofferexpired;
// }
// function validforpickup($ordertype, $setpickup){
// 	if($ordertype=='pickup' && $setpickup!=1){
// 		$isvalidforpickup='false';
// 	}
// 	else{
// 		$isvalidforpickup='true';
// 	}
// 	return $isvalidforpickup;
// }
//
// function validfordelivery($ordertype, $setdelivery){
// 	if($ordertype=='delivery' && $setdelivery!=1){
// 		$isvalidfordelivery='false';
// 	}
// 	else{
// 		$isvalidfordelivery='true';
// 	}
// 	return $isvalidfordelivery;
// }
//
// function validforitem($offerid, $cart_item_ids){
// 		$offer=App\Offer::find($offerid);
// 		$validforproducts=$offer->validItemList->valid_on_item_id;
// 		$validforproducts  = explode("," , $validforproducts);
// 		$existingitemids= array_intersect($validforproducts, $cart_item_ids);
// 		$existingitemids = count($existingitemids);
// 		if($existingitemids != 0){
// 			return 'true';
// 		}else{
// 			return 'false';
// 		}
// }

function validForFreeitem($offerid, $cart_item_ids){
	$offer=App\Offer::find($offerid);
	$offerfreeitemids = $offer->validItemList->valid_on_item_id;
	$offerfreeitemids  = explode("," , $offerfreeitemids);
	$existingitemids = array_intersect($offerfreeitemids, $cart_item_ids);
	$isfreeitemvalid = array_diff($offerfreeitemids, $existingitemids);
	$isfreeitemvalid  = count($isfreeitemvalid );
	if($isfreeitemvalid == 0){
		return 'true';
	}else{
		return 'false';
	}
}
function itemnames(){
	$names=App\Item::orderby('category_id')->get();
	return $names;
}
function isordertypedelivery($source_order_id_for_reorder=null){
	if($source_order_id_for_reorder!=null){
		$order_summary=App\OrderSummary::find($source_order_id_for_reorder);
		if(!empty($order_summary) && !is_null($order_summary)){
			if($order_summary->order_type_id==1){
				return 'true';
			}
		}
	}
	$temp_id = \Cookie::get('temp_order_id');
	$ordertype=App\TempOrderLocation::where('temp_id', $temp_id)->value('code');
		// dd($ordertype,$temp_id);
	if($ordertype!=null){
		return 'true';
	}else{
		return 'false';
	}
}
function dodValid($itemid,$source_order_id_for_reorder=null,$restaurant_id=null){
	$day = Carbon::now()->format('D');
	$daysondod=App\Dod::where('itemid', '=', $itemid)->get();
		if(count($daysondod) > 0 ){
			foreach ($daysondod as $key => $value) {
						
					$day_array=json_decode($value->day); 
                        if($day_array == null){
                          $day_array =array();
                          array_push($day_array,$value->day);
                       		// echo "dd";dd($day_array);
                        }

				if(in_array($day,$day_array)){
					 $offerid=$value->offer_id;
					if($restaurant_id != null){
						$first=App\Offer::where('id', '=', $offerid)->first();
							if($first){
								$resids=explode(',',$first->restaurant_ids);
								if(in_array($restaurant_id,$resids)){
								$isordertypedelivery=isordertypedelivery();
								if($source_order_id_for_reorder!=null){
									$isordertypedelivery=isordertypedelivery($source_order_id_for_reorder);
								}
								if($isordertypedelivery=='false'){
									return 'true';
								}
								else{
									return 'false';
								}
							}
						}
				 }
				}
			}
		}else{
				return 'false';
			}
	
}
function flashdetail()
{
	return $flashdetail=App\FlashMessage::get();
}
function itemsCount($id){
	$item=App\OfferItemLink::where('offer_id', '=', $id)->value('valid_on_item_id');
	$itemarray=explode(',', $item);
	$itemcount=count($itemarray);
	return $itemcount;
}
function checkedofferitem($offerid){
	$offeritems=App\OfferItemLink::where('offer_id', '=', $offerid)->value('valid_on_item_id');
	return $offeritems;
}
function itemsName($ids){
		 $name=App\Item::where('id', '=', $ids)->value('item_name');
		 return $name;
}
function categoryIds($id){
		 $name=App\Item::where('id', '=', $id)->value('category_id');
		 return $name;
}
function categoryName($id){
		 $name=App\ProductCategory::where('id', '=', $id)->value('category_name');
		 return $name;
}
function featuredOffer(){
	$current_date=Carbon::now()->format('Y-m-d');
	$featuredoffer=App\Offer::where('featured', '=', 1)->where('active', '=', 1)->where('end_date', '>=', $current_date)->get();
	return $featuredoffer;
}
function dodofferprice($itemid,$restaurant_id=null){
	$day=Carbon::now()->format('D');
	$daysondod=App\Dod::where('itemid', '=', $itemid)->get();
		if(count($daysondod) > 0 ){
			foreach ($daysondod as $key => $value) {
						
					$day_array=json_decode($value->day); 
                        if($day_array == null){
                          $day_array =array();
                          array_push($day_array,$value->day);
                       		// echo "dd";dd($day_array);
                        }

                    if(in_array($day,$day_array)){
					   $offerid=$value->offer_id;
					if($restaurant_id != null){
						$first=App\Offer::where('id', '=', $offerid)->first();
							if($first){
								$resids=explode(',',$first->restaurant_ids);
								if(in_array($restaurant_id,$resids)){
									return $offerid=$value->price;
								}
							}
						}
					}				
				    

			}
		}			
				
}
function lessDodPrice($itemid,$restaurant_id=null){
	$day=Carbon::now()->format('D');
	$daysondod=App\Dod::where('itemid', '=', $itemid)->get();
		if(count($daysondod) > 0 ){
			foreach ($daysondod as $key => $value) {
						
					$day_array=json_decode($value->day); 
                        if($day_array == null){
                          $day_array =array();
                          array_push($day_array,$value->day);
                       		// echo "dd";dd($day_array);
                        }

                  if(in_array($day,$day_array)){
					   $offerid=$value->offer_id;
					if($restaurant_id != null){
						$first=App\Offer::where('id', '=', $offerid)->first();
							if($first){ 

								$resids=explode(',',$first->restaurant_ids);
								if(in_array($restaurant_id,$resids)){
										return 1;
									}	
							}
					}
				}
			}
		}else{
		return 0;
	}
}

function validateOffer(){
	$name='discount';
	$discountval = Cookie::get($name);
	if($discountval!=0 || $discountval=='freedelivery'){
				return 1;
	}
	else{
		return 0;
	}
}

function checkoffervalidity($subtotal, $ordertype, $promocode, $cart_item_ids, $tempid,$location){
	$promo_row=\App\Offer::whereRaw('FIND_IN_SET("'.$location.'",restaurant_ids) AND promo_code ="'. $promocode.'"')->first();
	$promovalid='false';	
if($promo_row){
	$offerid=$promo_row->id;
	$allowed_min_spend=$promo_row->min_spend;
	$offervaliddate=$promo_row->end_date;
	$offervaliforpickup=$promo_row->pickup;
	$offervalifordeliver=$promo_row->delivery;
	$offerstatus=$promo_row->active;
	$offerforitems=$promo_row->valid_on_all_item;
	$offerdealtype=$promo_row->deal_type;
	$today=Carbon::today();
	$promovalid='true';
		if($allowed_min_spend > $subtotal){  //check validation for minimum amount
		 	return $notvalidreason='This offer requires sub-total to be at least '.$allowed_min_spend;
			$promovalid='false';
		}
		if($offervaliddate < $today){  //check validation for enddate
	 	 	return $notvalidreason='This offer has expired';
			$promovalid='false';
		}
		if($ordertype=='pickup' && $offervaliforpickup != 1){ //check validation for pickup
	 	 		return $notvalidreason='This offer is not valid on pickup';
				$promovalid='false';
			}
		if($ordertype=='delivery' && $offervalifordeliver !=1){ //check validation for delivery
	 	 	  return $notvalidreason='This offer is not valid on delivery';
				$promovalid='false';
			}
		if($offerstatus==0){ //check validation for delivery
	 	 	  return $notvalidreason='This offer has expired';
				$promovalid='false';
			}
		if($offerforitems!=1){ //offer is valid for cart items or not
			$offer=\App\Offer::find($offerid);
			$validforproducts=$offer->validItemList->valid_on_item_id;
			$validforproducts  = explode("," , $validforproducts);
			$existingitemids= array_intersect($validforproducts, $cart_item_ids);
			$existingitemids = count($existingitemids);
			if($existingitemids == 0){
				return $notvalidreason='This offer is not valid on the items selected';
				$promovalid='false';
			}
		}
	if($offerdealtype=='mealbundle'){
			if($offerforitems!=1){ //for mealbundle
				$offer=App\Offer::find($offerid);
				$offermealbundelids = $offer->validItemList->valid_on_item_id;
				$offermealbundelids  = explode("," , $offermealbundelids);
				$existingitemids = array_intersect($offermealbundelids, $cart_item_ids);
				$ismealbundlevalid = array_diff($offermealbundelids, $existingitemids);
				$ismealbundlevalid  = count($ismealbundlevalid );
				if($ismealbundlevalid != 0){
						return $notvalidreason='Offer not valid on items selected in the cart';
						$promovalid='false';
				}
		 }
	}
		if(\Auth::check()){
			$userrole=\Auth::user()->role;
			if($offerdealtype=='freedelivery' && $userrole=='selforder'){
				return $notvalidreason='This offer is not valid on Selforder';
				$promovalid='false';
			}
		}
		if($offerdealtype=='flatcombo'){
				$combocount=0; //check validation for product has combo
				if($offerforitems==0){
						$offer=App\Offer::find($offerid);
						$setmealbundelids = $offer->validItemList->valid_on_item_id;
						$setmealbundelids  = explode("," , $setmealbundelids);
						$existingitemids = array_intersect($cart_item_ids, $setmealbundelids);
					 	//return $existingitemids;
				}
				else{
					$existingitemids=$cart_item_ids ;
				}
				foreach($existingitemids as $existingitemid){
					$offerhasCombo=App\GuestTempOrderdetail::where('temp_id', '=', $tempid)->where('item_id', '=', $existingitemid)->value('combo_id');
					if($offerhasCombo!=null && $offerhasCombo!=6) //6 is ID for No combo
						{
							$combocount++;
						}
				}
				if($combocount==0){
					return $notvalidreason='This offer is not valid on the items selected';
					$promovalid='false';
				}
		}
	}else{
		$notvalidreason='This offer is not valid on this restaurant';
	}
	
				if ($promovalid=='true') {
					return 'Offer applied successfully';
				} else {
					return $notvalidreason;
				}
}
// function validcombooffer($tempid, $offerid, $cart_item_ids, $validforallitems){
//
// }

function dealtype($promocode){
	$deal=App\Offer::where('promo_code', '=', $promocode)->first();
	if($deal!=null){
		$dealtype=$deal->deal_type;
	}else{
		$dealtype='';
	}
	return $dealtype;
}
function basepriceforfreeitem($id){
	$baseprice=App\Item::where('id', '=', $id)->value('base_price');
	return $baseprice;
}
function displaynamefordeal($id){
	$deal_type=App\Offer::where('id', '=', $id)->value('deal_type');
			if($deal_type=='freeitem'){
				$displayname = 'Free item';
			}
			elseif($deal_type=='dod'){
				$displayname = 'Deal of the day';
			}
			elseif($deal_type=='flatoff')
			{
				$displayname = 'Flat off on subtotal';
			}
			elseif($deal_type=='percentoff')
			{
				$displayname =' Percent off on subtotal';
			}
			elseif($deal_type=='freedelivery')
			{
				$displayname = 'Free delivery';
			}
			elseif($deal_type=='flatcombo')
			{
				$displayname = 'Flat off on subtotal if combo selected';
			}
			elseif($deal_type=='mealbundle')
			{
				$displayname = 'Flat off on subtotal if meal bundle selected';
			}
		return $displayname;
}
function couponcode(){
	return $promocode=\Cookie::get('promocode');
}
function editofferproducts($offerid, $itemid)
{
	$validon=App\Offer::where('id', '=', $offerid)->value('valid_on_all_item');
	if($validon==0){
		$valid_items=App\OfferItemLink::where('offer_id', '=', $offerid)->value('valid_on_item_id');
		$valid_items=explode(',' ,$valid_items);
		$isitemvalid=in_array($itemid, $valid_items);
		return $isitemvalid;
	}
	else{
		return false;
	}
}//editofferproducts end
//offer/deals end
//getting the name of customer if he has no address and if he is not a regular user start
function getcusname($id){
	$cusname = App\OrderSummary::where('id', '=', $id)->value('name');
	return $cusname;
}
function getcusphone($id){
	$cusphone = App\OrderSummary::where('id', '=', $id)->value('phone_no');
	return $cusphone;
}
function namebyuserid($id){
	$cusname = App\Address::where('id', '=', $id)->value('name');
	return $cusname;
}
function phonebyid($id){
	$cusname = App\Address::where('id', '=', $id)->value('mobile_no');
	return $cusname;
}
//getting the name of customer if he has no address and if he is not a regular user end
//for getting the header of a page start
function getpath()
{
	$urlpath=Request()->path();
	$path=explode('/', $urlpath)[1];
	return $path;
}
function getpathfirst()
{
	$urlpath=Request()->path();
	$path=explode('&', $urlpath)[0];
	return $urlpath;
}

//get usermail in manager panel from phone number start
function usermailfromphone($mobileno){
$usermob=App\Address::where('mobile_no', '=', $mobileno)->exists();
$hasuser='';
	if($usermob=='true'){
		$userid=App\Address::where('mobile_no', '=', $mobileno)->value('user_id');
		if($userid!=null || $userid!=''){
			$usermail=App\User::where('id', '=', $userid)->value('email');
			$hasuser=$usermail;
		}else{
			$hasuser='false';
		}
	}
	else{
		$hasuser='false';
	}
	return $hasuser;
}
function username_without_address($cus_id)
{
	return $name=App\OrderSummary::where('user_id', $cus_id)->value('name');
}
function userphone_without_address($cus_id)
{
	return $name=App\OrderSummary::where('user_id', $cus_id)->value('phone_no');
}
function customer_name($order_id)
{
	$order=App\OrderSummary::find($order_id);
	$address_id=$order->address_id;
	$name=$order->name;
		if(!empty($address_id)){
			$cus_name=App\Address::where('id', $address_id)->value('name');
			return $cus_name;
		}
		else{
			return $name;
		}
}
function user_has_address($user_id){
	$address=App\Address::where('user_id', $user_id)->exists();
	return $address;
}
function sizeprice($itemid){
	$itemsize=App\ItemSizePrice::where('item_id','=', $itemid)->value('large');
	return $itemsize;
}
function decimal_limit($number){
	 $number=floatval($number);
	return number_format($number, 2, '.', '');
}
function prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges){
	$dealtype=dealtype($promocode);
 if($dealtype=='freeitem'){
	 $discountval=basepriceforfreeitem($discountval);
	 $discountval=decimal_limit($discountval);
	 return $discountval;
 }
 elseif($dealtype=='percentoff'){
	 $discountval=($subtotal*$discountval)/100;
	 $discountval=decimal_limit($discountval);
	 return $discountval;
 }
 elseif($dealtype=='freedelivery'){
	 $discountval = $delivery_charges;
	 $discountval=decimal_limit($discountval);
	 return $discountval;
 }
 else{
	  $discountval=decimal_limit($discountval);
		return $discountval;
 }
}
function taxable_amount($discount_price, $subtotal, $delivery_charges){
	$taxable_amount=$subtotal-$discount_price+$delivery_charges;
	$taxable_amount=decimal_limit($taxable_amount);
	return $taxable_amount;
}
function calculate_hst($taxable_amount){
	$calculate_hst=($taxable_amount*13)/100;
	$calculate_hst=decimal_limit($calculate_hst);
	return $calculate_hst;
}
function grandtotal($taxable_amount, $hst, $tip){
	$grandtotal=($taxable_amount+$hst+$tip);
	$grandtotal=decimal_limit($grandtotal);
	return $grandtotal;
}
function delivery_charge_for_reciept($order_id){
	$order_type=App\OrderSummary::where('id', '=', $order_id)->value('order_type_id');
	if($order_type==1){
			$address_id=App\OrderSummary::where('id', '=', $order_id)->value('address_id');
			$postalcode=App\Address::where('id', '=', $address_id)->value('postal_code');
			$postalcode=substr($postalcode, 0 , 3);
			$delivery_charges=App\LocationCode::where('codes', $postalcode)->value('delivery_charges');
	}else{
			$delivery_charges='not valid';
	}
	return $delivery_charges;
}
function orders_amount_total_for_reciept($order_id){
	$order_amount_total=App\OrderSummary::where('id', $order_id)->value('orders_amount_total');
	$order_amount_total=decimal_limit($order_amount_total);
	return $order_amount_total;
}

function getbunprice($bun_id){
	if($bun_id!=null){
		$bunprice=App\Bun::where('id', $bun_id)->value('price');
	}
	else{
		$bunprice=0;
	}
	return $bunprice;
}
function get_burritotortilla_price($burrito_tortilla){
	if($burrito_tortilla!=null){
		$burrito_tortilla_price=App\BurritoTortilla::where('id', $burrito_tortilla)->value('price');
	}
	else{
		$burrito_tortilla_price=0;
	}
	return $burrito_tortilla_price;
}
function get_tacotortilla_price($taco_tortilla){
	if($taco_tortilla!=null){
		$taco_tortilla_price=App\TacoTortilla::where('id', $taco_tortilla)->value('price');
	}
	else{
		$taco_tortilla_price=0;
	}
	return $taco_tortilla_price;
}
function sizelargeprice($size, $item_id){
	if($size!=null && $size=='Large'){
		$sizeprice=App\ItemSizePrice::where('item_id', $item_id)->value('large');
	}
	else{
		$sizeprice=0;
	}
	return $sizeprice;
}
function filling2xprice($filling, $item_id){
	if($filling!=null && $filling=='2x'){
		$fillingprice=App\Item::where('id', $item_id)->value('2x');
	}
	else{
		$fillingprice=0;
	}
	return $fillingprice;
}
function beanprice($bean_id){
	if($bean_id!=null){
		$beanprice=App\Bean::where('id', $bean_id)->value('price');
	}
	else{
		$beanprice=0;
	}
	return $beanprice;
}
function proteinprice($protein_id){
	if($protein_id!=null){
		$proteinprice=App\ProteinForSide::where('id', $protein_id)->value('price');
	}
	else{
		$proteinprice=0;
	}
	return $proteinprice;
}
function salsaprice($salsa_id){
	if($salsa_id!=null){
		$salsaprice=App\Salsa::where('id', $salsa_id)->value('price');
	}
	else{
		$salsaprice=0;
	}
	return $salsaprice;
}
function cheeseprice($cheese_id){
	if($cheese_id!=null){
		$cheeseprice=App\Cheese::where('id', $cheese_id)->value('price');
	}
	else{
		$cheeseprice=0;
	}
	return $cheeseprice;
}
function extracheeseprice($extracheese)
{
	if($extracheese!=null){
		$extracheeseprice=App\Extracheeses::value('price');
	}
	else{
		$extracheeseprice=0;
	}
	return $extracheeseprice;
}
function dippingsauceprice($dippingsauce_id)
{
	if($dippingsauce_id!=null){
		$dippingsauceprice=App\DippingSauce::where('id', $dippingsauce_id)->value('price');
	}
	else{
		$dippingsauceprice=0;
	}
	return $dippingsauceprice;
}
function lemonadetype_price($lemonade_type)
{
	if($lemonade_type!=null){
		$lemonadeprice=App\LemonadeType::where('id', $lemonade_type)->where('name', 'Soda')->value('price');
	}
	else{
		$lemonadeprice=0;
	}
	return $lemonadeprice;
}
function icecream_price($icecream_id)
{
	if($icecream_id!=null){
		$icecreamprice=App\IceCream::where('id', $icecream_id)->value('price');
	}
	else{
		$icecreamprice=0;
	}
	return $icecreamprice;
}
function grillsauce_price($grillsauce_id)
{
	if($grillsauce_id!=null){
		$grillsauceprice=App\GrillSauce::where('id', $grillsauce_id)->value('price');
	}
	else{
		$grillsauceprice=0;
	}
	return $grillsauceprice;
}
function combo_price($combo_id)
{
	if($combo_id!=null){
		$comboprice=App\Combo::where('id', $combo_id)->value('price');
	}
	else{
		$comboprice=0;
	}
	return $comboprice;
}
function can_price($can_id)
{
	if($can_id!=null){
		$canprice=App\Can::where('id', $can_id)->value('price');
		return $canprice;
	}
	else{
		$canprice=0;
	}
	return $canprice;
}
function extraitem_price($extraitem_id)
{
	if($extraitem_id!=null){
		$extraitemprice=App\ExtraItem::where('id', $extraitem_id)->value('price');
		return $extraitemprice;
	}
	else{
		$extraitemprice=0;
	}
	return $extraitemprice;
}
function fruittop_price($fruittop_id)
{
	if($fruittop_id!=null){
		$i=0;
		if(!is_array($fruittop_id)){
			$fruittop_id= $fruittop_id=explode(',', $fruittop_id);
		}
		foreach($fruittop_id as $fruittop){
			$i++;
		}
		if($i>2){
			$fruitprice=$i-2;
		}
		else{
			$fruitprice=0;
		}
	}
	else{
		$fruitprice=0;
	}
	return $fruitprice;
}
function veggie_price($veggies_id){
	if($veggies_id!=null){
		$veggies_price=0;
		if(!is_array($veggies_id)){
			$veggies_id= $veggies_id=explode(',', $veggies_id);
		}
		foreach($veggies_id as $veggieid){
			$price=App\Veggies::where('id', $veggieid)->value('price');
			$veggies_price=$veggies_price+$price;
		}
	}
	else{
		$veggies_price=0;
	}
	return $veggies_price;
}
function sauce_price($sauce_id){
	if($sauce_id!=null){
		if(!is_array($sauce_id)){
			$sauce_id= $sauce_id=explode(',', $sauce_id);
		}
		$sauce_price=0;
		foreach($sauce_id as $sauceid){
			$price=App\Sauce::where('id', $sauceid)->where('active', 0)->value('price');
			$sauce_price=$sauce_price+$price;
		}
	}
	else{
		$sauce_price=0;
	}
	return $sauce_price;
}

function basepriceforitem($id,$source_order_id_for_reorder=null,$restaurant_id=null){
	//dd($restaurant_id);
	if(dodValid($id,$source_order_id_for_reorder,$restaurant_id)=='true'){
		return dodofferprice($id,$restaurant_id);
	}else{
		$baseprice=App\Item::where('id', '=', $id)->value('base_price');
		return $baseprice;
	}
}
function calculate_item_total($item_id,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id,$source_order_id_for_reorder=null,$restaurant_id=null){
	//echo "dd".$restaurant_id;exit;
$basepriceforitem =       basepriceforitem($item_id,null,$restaurant_id);
if($source_order_id_for_reorder!=null){
	$basepriceforitem =       basepriceforitem($item_id,$source_order_id_for_reorder,$restaurant_id);
}
//dd($basepriceforitem);
$getbunprice =       getbunprice($bun_id);
$get_burritotortilla_price =       get_burritotortilla_price($burrito_tortilla);
$get_tacotortilla_price =       get_tacotortilla_price($taco_tortilla);
$sizelargeprice =       sizelargeprice($size, $item_id);
$filling2xprice =       filling2xprice($filling, $item_id);
$beanprice =       beanprice($bean_id);
$proteinprice =       proteinprice($protein_id);
$salsaprice =       salsaprice($salsa_id);
$cheeseprice =       cheeseprice($cheese_id);
$extracheeseprice =       extracheeseprice($extracheese);
$lemonadetype_price =       lemonadetype_price($lemonade_type);
$icecream_price =       icecream_price($icecream_id);
$grillsauce_price =       grillsauce_price($grillsauce_id);
$combo_price =       combo_price($combo_id);
$can_price =       can_price($can_id);
$extraitem_price=  extraitem_price($extraitem_id);
$fruittop_price =       fruittop_price($fruittop_id);
$veggie_price =       veggie_price($veggies_id);
$sauce_price =       sauce_price($sauce_id);
$dipsauce_price=        dippingsauceprice($dippingsauce_id);

$price=$basepriceforitem+$getbunprice+$get_burritotortilla_price+$get_tacotortilla_price+$sizelargeprice+$filling2xprice+$beanprice+$proteinprice+$salsaprice+$cheeseprice+$extracheeseprice+$lemonadetype_price+$icecream_price+$grillsauce_price+$combo_price+$can_price+$extraitem_price+$fruittop_price+$veggie_price+$sauce_price+$dipsauce_price;
$pricetotal=decimal_limit($price*$item_quantity);
return $pricetotal;
}//main function calculate_item_total end
//get usermail in manager panel from phone number end
//for getting the header of a page end
function mail_ids(){
	$restaurant_mail='';
	$user_mail='';
	if(\Auth::check()){
	if(\Auth::user()->role=='manager'){
			// $login_id=\Auth::user()->id;
			// $restaurant_id=App\User::where('id', $login_id)->value('restaurant_id');
			// $restaurant_mail=App\RestaurantLocation::where('id', $restaurant_id)->value('email');
			// $user_mail=null;
			$temp_id = \Cookie::get('temp_order_id');
			$ordercode=App\TempOrderLocation::where('temp_id', $temp_id)->value('code');
				if($ordercode!=null){
					$restaurant_id=App\LocationCode::where('id', $ordercode)->value('restaurant_id');
					$restaurant_mail=App\RestaurantLocation::where('id', $restaurant_id)->value('email');
				}else{
					$location_id=App\TempOrderLocation::where('temp_id', $temp_id)->value('location');
					$restaurant_mail=App\RestaurantLocation::where('id', $location_id)->value('email');
				}
		}
		elseif(\Auth::user()->role=='selforder'){
			$login_id=\Auth::user()->id;
			$restaurant_id=App\User::where('id', $login_id)->value('restaurant_id');
			$restaurant_mail=App\RestaurantLocation::where('id', $restaurant_id)->value('email');
			$user_mail=null;
		}
		elseif(\Auth::user()->role=='user'){
			$user_mail=\Auth::user()->email;
			$temp_id = \Cookie::get('temp_order_id');
			$ordercode=App\TempOrderLocation::where('temp_id', $temp_id)->value('code');
				if($ordercode!=null){
					$restaurant_id=App\LocationCode::where('id', $ordercode)->value('restaurant_id');
					$restaurant_mail=App\RestaurantLocation::where('id', $restaurant_id)->value('email');
				}else{
					$location_id=App\TempOrderLocation::where('temp_id', $temp_id)->value('location');
					$restaurant_mail=App\RestaurantLocation::where('id', $location_id)->value('email');
				}
		}
		else{
			$restaurant_mail= null;
			$user_mail= null;
		}
	}
	else{
			$temp_id = \Cookie::get('temp_order_id');
			$ordercode=App\TempOrderLocation::where('temp_id', $temp_id)->value('code');
			if($ordercode!=null){
				$restaurant_id=App\LocationCode::where('id', $ordercode)->value('restaurant_id');
				$restaurant_mail=App\RestaurantLocation::where('id', $restaurant_id)->value('email');
			}else{
				$location_id=App\TempOrderLocation::where('temp_id', $temp_id)->value('location');
				$restaurant_mail=App\RestaurantLocation::where('id', $location_id)->value('email');
			}
		$user_mail= null;
	}
	 return [$restaurant_mail, $user_mail];
}//mail_ids end

function sendMailFunc($order_id, $order_summarie_detail, $order_detail, $yourname)
{
	 $mail_ids=mail_ids();
	  $restaurant_mail=$mail_ids[0];
	  $user_mail=$mail_ids[1];
	 //$restaurant_mail='amit@codepenters.com';
	 //$user_mail='amit@codepenter.com';
   	 \Mail::to('online@grillies.ca')->send(new App\Mail\SendForPrint($order_id, $order_summarie_detail, $order_detail, $yourname, $restaurant_mail, $user_mail));
	// \Mail::to('amit@codepenters.com')->send(new App\Mail\SendForPrint($order_id, $order_summarie_detail, $order_detail, $yourname, $restaurant_mail, $user_mail));
	return "test";
}
function username_for_pickuporder($ordertype)
{
	$user_id=\Auth::id();
	$address=$usermob=App\Address::where('user_id', $user_id)->exists();
	if($ordertype=='2' && !$address){
		$username=App\OrderSummary::where('user_id', $user_id)->value('name');
		$userphone=App\OrderSummary::where('user_id', $user_id)->value('phone_no');
		return [$username, $userphone];
	}
	else{
			return null;
	}
}
function hasaddress($address_id)
{
	return App\Address::where('id', $address_id)->exists();
}
function haspostalcode(){
	$temp_id = \Cookie::get('temp_order_id');
	$ordercode=App\TempOrderLocation::where('temp_id', $temp_id)->value('fullcode');
	if($ordercode!=null){
		return $ordercode;
	}else{
		return null;
	}
}
function reciept_highlighted_ordername($order_type_id)
{
	$ordertype='';
	if($order_type_id=='1'){
		$ordertype='Delivery';
	}
	elseif($order_type_id=='2'){
		$ordertype='PICKUP';
	}
	elseif($order_type_id=='3'){
		$ordertype='Dinein';
	}
	else{
		$ordertype='Takeaway';
	}
	return $ordertype;
}
function isorder_bymanager(){
	$orderby_manager='';
	if(\Auth::check()){
		if(\Auth::user()->role=='manager'){
			$orderby_manager=1;
		}
		else{
			$orderby_manager=0;
		}
	}
	else{
			$orderby_manager=0;
	}
	return $orderby_manager;
}
function extraitemname($extra_id){
	return App\ExtraItem::where('id', $extra_id)->value('name');
}
function user_phone($id){
	$user_phone=App\Address::where('user_id', '=', $id)->value('mobile_no');
	if($user_phone==null){
		$user_phone=App\OrderSummary::where('user_id', '=', $id)->value('phone_no');
	}
	$user_phone=$string = preg_replace('/\s+/', '', $user_phone);
	return $user_phone;
}
function guestphone($orderid){
	$guestphone=App\OrderSummary::where('id', '=', $orderid)->value('phone_no');
	return $guestphone;
}
function reorderbutton_inreciept($ordertype, $user_id){
	$reorder_button='';
	// if($user_id!=null){
		if($ordertype==1 || $ordertype==2){
			$reorder_button='appear';
		}
		else{
			$reorder_button='disappear';
		}
	// }
	// else{
	// 	$reorder_button='disappear';
	// }
	return $reorder_button;
}
function userrank($userid)
{
	$totalorder_byuser=App\OrderSummary::where('user_id', $userid)->where('payment_status', '=', 'paid')->where('order_status', '=' ,'delivered')->count();
	$userrank='';
	if($totalorder_byuser<10){
		$userrank= 'New';
	}
	elseif ($totalorder_byuser>=10 && $totalorder_byuser<=39){
		$userrank= 'Silver';
	}
	elseif ($totalorder_byuser>=40 && $totalorder_byuser<=69){
			$userrank= 'Gold';
	}
	elseif ($totalorder_byuser>=70 && $totalorder_byuser<=99){
			$userrank= 'Platinum';
	}
	elseif ($totalorder_byuser>=100 && $totalorder_byuser<=199){
			$userrank= 'VIP';
	}
	elseif($totalorder_byuser>=200){
			$userrank= 'VVIP';
	}
	return [$totalorder_byuser, $userrank];
}
function is_restaurant_open($order_id)
{
	$restaurant_id=App\OrderSummary::where('id', $order_id)->value('restaurant_id');
	$restaurant_open=App\OpenClose::where('restaurant_id', $restaurant_id)->value('open');
	return $restaurant_open;
}
function is_delivery_close($order_id)
{
	$restaurant_id=App\OrderSummary::where('id', $order_id)->value('restaurant_id');
	$delivery_close=App\OpenClose::where('restaurant_id', $restaurant_id)->value('delivery_close');
	return $delivery_close;
}
function is_pickup_close($order_id)
{
	$restaurant_id=App\OrderSummary::where('id', $order_id)->value('restaurant_id');
	$pickup_close=App\OpenClose::where('restaurant_id', $restaurant_id)->value('pickup_close');
	return $pickup_close;
}
// items price for reciept start
function pricefor_recieptveggies($ids, $order_id){
	if($ids==0){
		return "No veggies";
	}
	else{
		$idarray=explode(",",$ids);
		$namestring='';
		$pricestring='';
		foreach($idarray as $id){
			$name=App\Veggies::find($id)->name;
			$price=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $id)->where('type', 'veggie')->value('price');
			if($price==0){
				$pricestring='';
			}else{
				$pricestring=' ($'.$price.' extra)';
			}
				$namestring=$namestring.$name.$pricestring.', ';
		}
		$namestring=rtrim($namestring, ', ');
		return $namestring;
	}
	explode($ids);
}

function pricefor_recieptcombo($order_id, $combo_id)
{
	$comboprice_forreceipt=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $combo_id)->where('type', 'combo')->value('price');
	if($comboprice_forreceipt==null){
		return '';
	}
	else{
		return '($'.$comboprice_forreceipt.' extra)';
	}
}
function pricefor_recieptitemsize($order_id, $item_id)
{
	$itemsizeprice_forreceipt=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $item_id)->where('type', 'size')->value('price');
	if($itemsizeprice_forreceipt==null){
		return '';
	}
	else{
		return ' - $'.$itemsizeprice_forreceipt.' extra';
	}
}
function pricefor_recieptfilling($order_id, $item_id)
{
	$fillingprice_forreceipt=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $item_id)->where('type', 'filling')->value('price');
	if($fillingprice_forreceipt==null){
		return '';
	}
	else{
		return '$'.$fillingprice_forreceipt.' extra';
	}
}
function pricefor_recieptextracheese($order_id, $item_id)
{
	$extracheeseprice_forreceipt=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $item_id)->where('type', 'extracheese')->value('price');
	if($extracheeseprice_forreceipt==null){
		return '';
	}
	else{
		return '($'.$extracheeseprice_forreceipt.' extra)';
	}
}
function pricefor_recieptdippingsauce($order_id, $dippingsauce_id)
{
	$dippingsauceprice_forreceipt=App\Itemprice_forreceipt::where('order_id', $order_id)->where('type_id', $dippingsauce_id)->where('type', 'dippingsauce')->value('price');
	if($dippingsauceprice_forreceipt==null){
		return 'uiui';
	}
	else{
		return '($'.$dippingsauceprice_forreceipt.' extra)';
	}
}
function cash_schedule_collection($user_id)
{
	$scheduled=App\ErrorPaymentDetail::where('user_id', '=', $user_id)->value('cash_date');
	if($scheduled!=null || $scheduled!=''){
		return true;
	}
	else{
		return false;
	}
}
function cash_scheduled_detail($user_id){
	$date=App\ErrorPaymentDetail::where('user_id', '=', $user_id)->value('cash_date');
	$time=App\ErrorPaymentDetail::where('user_id', '=', $user_id)->value('cash_time');
	return [$date, $time];
}
function error_payment_cleared($user_id)
{
	$payment=App\ErrorPaymentDetail::where('user_id', '=', $user_id)->value('payment_cleared');
	if($payment!=0){
		return true;
	}
	else{
		return false;
	}
}
function is_delivery_open($restaurant_id)
{
	$delivery_open=App\OpenClose::where('restaurant_id', '=', $restaurant_id)->value('delivery_close');
	return $delivery_open;
}
function is_pickup_open($restaurant_id)
{
	$pickup_open=App\OpenClose::where('restaurant_id', '=', $restaurant_id)->value('pickup_close');
	return $pickup_open;
}
function metataggetpath()
{
  return $urlpath=Request()->path();
}
function extraitems()
{
	return App\ExtraItem::get();
}

// items price for reciept end

function navigationlinks(){
	return ['Statement','Expenses','Cash register','Settings','Schedule','Deals','Flash message','Change password','Management'];
}
function managementlinks(){
	return ['Employees','Schedules','Food services','Vendors'];
}
function getPanelName(){
	if(Auth::user()->role == 'seniormanager')
		return "Senior Manager";
	elseif(Auth::user()->role == 'manager')
		return "Manager Panel";
	else
		return "Super Admin";
}
function shouldContinue($cardtype, $code){
	/* 
	M = MasterCard
    V = Visa
    AX = American Express
    NO = Novus/Discover in (Canada only) 
    D = Debit (Canada only) 
    C1 = JCB
	*/
	$ret=false;
	switch($cardtype){

		case "V":
			if($code=="D" || $code=="F" || $code=="M" || $code=="U" || $code=="Y"){
				$ret=true;
			}
		break;
		case "M":
			if($code=="S" || $code=="X" || $code=="Y" || $code=="U"){
				$ret=true;
			}
		break;
		case "NO":
			if($code=="S" || $code=="X" || $code=="Y" || $code=="U"){
				$ret=true;
			}
		break;
		case "AX":
			if($code=="E" || $code=="S" || $code=="U" || $code=="Y"){
				$ret=true;
			}
		break;
		case "C1":
			if($code=="E" || $code=="S" || $code=="U" || $code=="Y"){
				$ret=true;
			}
		break;
		default: $ret=false;
		break;
	}
	if($cardtype!="V" && $cardtype!="M" && $cardtype!="NO" && $cardtype!="AX" && $cardtype!="C1"){
		$ret=true;
	}
	return $ret;
}

function activeSlab(){
	$currenttime=date("Y-m-d H:i:s");
	// course_date >= '2015-10-07' and course_date < '2015-10-08'
	// select * from `slab_events` where `mysqlstartdate` <= "2020-06-08 17:20:20" and `mysqlenddate` >= "2020-06-08 17:20:20"
	return \App\SlabEvent::where("mysqlstartdate",'<=',$currenttime)->where("mysqlenddate",'>',$currenttime)->get();
}
function activeSlabName(){
	$currenttime=date("Y-m-d H:i:s");
	// course_date >= '2015-10-07' and course_date < '2015-10-08'

	return \App\SlabEvent::where("mysqlstartdate",'<=',$currenttime)->where("mysqlenddate",'>',$currenttime)->distinct('title')->pluck('title')->toArray();
}
function minimumRedemption(){
	return \App\RedemptionSystem::find(1)->minimum_redemption;
}
function redemptionSystem(){
	return \App\RedemptionSystem::find(1);
}

function resetAppliedPoints(){
	$name= 'temp_order_id';
  	$val = \Cookie::get($name);
	  $phone=\App\GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
	//   dd($phone);
	  \App\UserPoint::where("phone",$phone)->update([
          'lastredeemed_pts'=>0,
          'lastredeemed_amount'=>0
        ]);
}

function pointsonnumber($phone){
	$numberexist=\App\UserPoint::where("phone",$phone)->exists();
	if($numberexist){
		$userPoint=\App\UserPoint::where('phone',$phone)->first()->points;
	}
	else{
		$userPoint=0;
		\App\UserPoint::create([
		'phone'=>$phone,
		'points'=>0
		]);
	}
	return $userPoint;
}

function deductpoints($phone, $points=0){
	//DB::table('user_points')->where('phone',$phone)->decrement('points', $points);
	$userPointold=\App\UserPoint::where('phone',$phone)->first()->points;
	\App\UserPoint::where('phone',$phone)->update([
		'points'=>($userPointold-$points),
		'otp_requested'=>0,
		'otp'=>'~~NOT APPLICABLE~~',
		'lastredeemed_pts'=>0,
		'lastredeemed_amount'=>0,
	]);
}

function calculatepoints($subtotal){
	$slabs=activeSlabName();
	$slab2inactive=true;
	if(in_array('Slab 2',$slabs)){
		$range1=\App\Slab::find(2)->range1;
		$range2=\App\Slab::find(2)->range2;
		$amount=\App\Slab::find(2)->amount;
		$points=\App\Slab::find(2)->points;
		if($subtotal>=$range1 && $subtotal<=$range2){
			return $applicable_points=round((($points/$amount)*$subtotal),2);
		}
		$slab2inactive=false;
	}
	if(in_array('Slab 1',$slabs)){
		$range1=\App\Slab::find(1)->range1;
		$range2=\App\Slab::find(1)->range2;
		$amount=\App\Slab::find(1)->amount;
		$points=\App\Slab::find(1)->points;
		if($slab2inactive){
			if($subtotal>=$range1){
				return $applicable_points=round((($points/$amount)*$subtotal),2);
			}
		}
		else{
			if($subtotal>=$range1 && $subtotal<=$range2){
				return $applicable_points=round((($points/$amount)*$subtotal),2);
			}
		}
	}
	return 0;
}
function setPoints($phonenumer,$pointstoallot){
	//DB::table('user_points')->where('phone',$phonenumer)->increment('points', $pointstoallot);
	$userPointold=\App\UserPoint::where('phone',$phonenumer)->first()->points;
	\App\UserPoint::where('phone',$phonenumer)->update([
		'points'=>($userPointold+$pointstoallot),
	]);
	
}
function setCredit($order_id){
	\App\OrderSummary::whereId($order_id)->update([
		'is_points_credited'=>1
	]);
}

function getSetScheduleTime($date,$location_id,$allrowcounter,$cellno){
	return App\Schedule::where('restaurant_location_id',$location_id)->whereDate('start_date',$date)->where('template_id',$allrowcounter)->where('type_day',$cellno)->get();
}
function getSetEmployeeForRow($begin,$end,$location_id,$allrowcounter){
	$row= App\Schedule::where('restaurant_location_id',$location_id)->whereBetween('start_date',[$begin.' 00:00:00',$end.' 23:59:59'])->where('template_id',$allrowcounter)->first();
	// dd($row,$begin,$end,$location_id,$allrowcounter);
	if(!is_null($row)){
		return $row->employee_id;
	}
	else{
		return null;
	}
}

function getHoursandmin($start,$end){
	// dd($start,$end);
	$difference = strtotime($end) - strtotime($start);
                    $hours = $difference / 3600; // 3600 seconds in an hour
                    $minutes = ($hours - floor($hours)) * 60; 
                    $final_hours = floor($hours);
					$final_minutes = round($minutes);
					
					return [$final_hours,$final_minutes];
}
function getTimeSlot($date,$location_id,$employee_id){
	return App\Schedule::where("employee_id",$employee_id)
	//->where('approval_status','Approved')
	->whereDate('start_date',$date)->where('restaurant_location_id',$location_id)->get();
}
function isTimeSlotExist($date,$location_ids,$employee_id){
	return App\Schedule::where("employee_id",$employee_id)
	//->where('approval_status','Approved')
	->whereDate('start_date',$date)->whereIN('restaurant_location_id',$location_ids)->exists();
}
function alllocations(){
	return \App\RestaurantLocation::query()->pluck('id')->toArray();
}

function getEmpUnavialibility($date,$employee_id){
	return App\EmployeeAvailability::where("employee_id",$employee_id)->whereRaw("DAYNAME(date)='$date'")->first();
}
function getEmployeeLeave($employee_id,$date){
	if(is_null($employee_id)){
		return false;
	}
	return App\EmployeeLeave::where('employee_id',$employee_id)->where('date',$date)->exists();
}
function firstHalfMonthHours($employee_id,$date,$loc_id){
	$firstday=date('Y-m-01', strtotime($date));
	$lastdate=date('Y-m-15', strtotime($date));
	$query=App\Schedule::where("employee_id",$employee_id);
	//$query->where("approval_status","Approved");
	if(!(empty($loc_id))){
		$query->where("restaurant_location_id",$loc_id);
    }
    $query=$query->whereBetween('start_date',[$firstday.' 00:00:00',$lastdate.' 23:59:59' ]);
	$hours= $query->sum('hours');
	$minutes= $query->sum('minutes');
	$minutes=round($minutes/60,2);

	return $hours+$minutes;
}
function secondHalfMonthHours($employee_id,$date,$loc_id){
	$firstday=date('Y-m-16', strtotime($date));
	$lastdate=date('Y-m-t', strtotime($date));
	
	$query= App\Schedule::where("employee_id",$employee_id);
	//$query->where("approval_status","Approved");
	if(!(empty($loc_id))){
		$query->where("restaurant_location_id",$loc_id);
    }
    $query->whereBetween('start_date',[$firstday.' 00:00:00',$lastdate.' 23:59:59' ]);
	$hours=$query->sum('hours');

	$minutes= $query->sum('minutes');
	$minutes=round($minutes/60,2);

	return $hours+$minutes;
}
function monthHours($employee_id,$date,$loc_id){
	$query= App\Schedule::where("employee_id",$employee_id);
	//$query->where("approval_status","Approved");
	if(!(empty($loc_id))){
		$query->where("restaurant_location_id",$loc_id);
    }
    $query->whereMonth('start_date',date('m',strtotime($date)));
	$hours=$query->sum('hours');
	$minutes= $query->sum('minutes');
	$minutes=round($minutes/60,2);

	return $hours+$minutes;
}

function maxWeeklyhours(){
	return App\Employee::select('id','hours')->get();
}
function getlocationNames($restaurant_ids){
	$ids=explode(',', $restaurant_ids);
	return App\RestaurantLocation::select('shortname')->whereIn('id', $ids)->get();
}