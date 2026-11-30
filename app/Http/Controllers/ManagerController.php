<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Address;
use App\Cookievalue;
use Cookie;
use App\LocationCode;
use App\TempOrderLocation;
use App\GuestTempOrderdetail;
use App\ProductCategory;
use App\OrderSummary;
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
use App\LemonadeType;
use App\Dod;
use App\CurrentDeliveryTime;
use App\Offer;
use App\Album;
use Carbon\Carbon;
use App\RestaurantLocation as Location;

class ManagerController extends Controller
{
    //
     public function manager($id){
        if(\Auth::check()){
            $current_date = date('Y-m-d'). ' 00:00:00';
            $currentenddate = date('Y-m-d'). ' 23:59:59';
            if(\Auth::user()->role=='manager'){
                $restaurant_id=\Auth::user()->locations->first()->id;
                Cookie::queue(
                  Cookie::forget('discount')
                ); //discount cookie deleted
                Cookie::queue(
                  Cookie::forget('promocode')
                );
                Cookie::queue(
                  Cookie::forget('userid_on_reorder')
                );
                Cookie::queue(
                  Cookie::forget('orderid_on_reorder')
                );

                  $orderdetails=OrderSummary::where('restaurant_id', '=', $restaurant_id)->whereBetween('created_at', [$current_date, $currentenddate])->where('order_status', '=', 'pending')->latest()->get();
                  $orderdetails=$orderdetails->where('payment_status', 'paid');
                  return view('/manager.index', compact('orderdetails', 'restaurant_id'));
            }
            elseif(\Auth::user()->role=='user'){
                  $restaurant_id=$id;
                 return redirect("/login");
            }
            else{
                $restaurant_id=$id;
                $orderdetails=OrderSummary::whereBetween('created_at', [$current_date, $currentenddate])->where('restaurant_id', '=', $restaurant_id)->where('order_status', '=', 'pending')->latest()->get();
                $orderdetails=$orderdetails->where('payment_status', 'paid');
                return view('/manager.index', compact('orderdetails','restaurant_id'));
            }
        }
        else{
            return redirect("/login");
        }
    }

    public function neworder($id)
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
            $name='temp_order_id';
            $val = Cookie::get($name);
            // dd($val);
            $productdatas=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
            $setordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
            $checkorder_type=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
            $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');

            $realdeliverytime=TempOrderLocation::where('temp_id', '=', $val)->orderBy('id', 'desc')->first();
            if($realdeliverytime->code==null && $realdeliverytime->location!='0'){
                $deliverytime=CurrentDeliveryTime::where('id','=', $realdeliverytime->location)->value('show_minutes');
            }
            elseif ($realdeliverytime->code!=null && $realdeliverytime->location=='0') {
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
            $name='discount';
            $discountval = Cookie::get($name);
            $promocode=\Cookie::get('promocode');

              if(\Cookie::get('promocode')!=null){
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
            $grand_total=decimal_limit($grand_total);
            return view('manager/new-order', compact('restaurant_id', 'productdatas', 'setordertype', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'deliverytime', 'deliverychargeappear', 'deliveryminimum', 'checkorder_type'));
        //main code end
        }
        else{
            return redirect("/login");
        }
    }


     public function tempstore($id)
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
            return redirect('manager/'.$restaurant_id.'/new-order');
       } //main code end
       else{
            return redirect("/login");
        }
    } // tempstore function end


     public function modalcustomize($id)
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
              $fillingtwo=[];
            $fillingthree=[];
            $fillingfour=[];$lemonadetype=[];
            $allburritotortilla=[];$fruittopping=[];$icecream=[];
            $alltacotortilla=[];$fruittoppings=[];$proteins=[];
            $beans=[];$salsas=[];$filling=[];
        //main code start
            $restaurant_id=$id;
            $itemid=request('item_id');
            $item=Item::find($itemid);
            $category_id=request('category_id');
            $wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->where('id', '=', $category_id)->get();
            //dd($wholeproductsrow);
            if($category_id==1){
                $allbun=Bun::all();
                $itemname=Item::find($itemid)->item_name;
                $baseprice=Item::where('id','=', $itemid)->value('base_price');
                $fillingtwo=Item::where('id','=', $itemid)->value('2x');
                $fillingthree=Item::where('id','=', $itemid)->value('3x');
                $fillingfour=Item::where('id','=', $itemid)->value('4x');
                $cheese=Cheese::orderby('id','desc')->get();
                $veggies=Veggies::orderby('sequence')->where('active', '1')->get();
                $sauces=Sauce::orderby('sequence')->get();
                $grillsauces=GrillSauce::all();
                $combos=Combo::orderby('id','desc')->get();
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
            else {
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
          if (!isset($wholeproductsrow)){ $wholeproductsrow = []; };
          if (!isset($allbun)){ $allbun = []; };
          if (!isset($allburritotortilla)){ $allburritotortilla = []; };
          if (!isset($alltacotortilla)){ $alltacotortilla = []; };
          if (!isset($cheese)){ $cheese = []; };
          if (!isset($veggies)){ $veggies = []; };
          if (!isset($sauces)){ $sauces = []; };
          if (!isset($grillsauces)){ $grillsauces = []; };
          if (!isset($combos)){ $combos = []; };
          if (!isset($cans)){ $cans = []; };
          if (!isset($beans)){ $beans = []; };
          if (!isset($salsas)){ $salsas = []; };
          if (!isset($dippingsauces)){ $dippingsauces = []; };
          if (!isset($fruittoppings)){ $fruittoppings = []; };
          if (!isset($proteins)){ $proteins = []; };
          if (!isset($fruittopping)){ $fruittopping = []; };
          if (!isset($icecream)){ $icecream = []; };
          if (!isset($lemonadetype)){ $lemonadetype = []; };
            return view('modal.modalbody',compact('itemid', 'category_id', 'wholeproductsrow', 'allbun',
              'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'cheese',
              'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings',
              'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'item'));

             //main code end
        }
        else{
            return redirect("/login");
        }
    } // modalcustomize function end

     public function guesttemporderdetail()  //inserting data into guset_temporder table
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
        // Main code
            $name='temp_order_id';
            $val = Cookie::get($name);
            $setcat_id= request('category_id');
            $setitemid=request('itemid');
            $setbaseprice=request('item_amount');
            $setitemquantity=request('item_quantity');
            $combo_id = request('item_combo');
            $extracheese=request('item_extracheese');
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
            if($setcat_id!=6 && $setcat_id!=8  &&  $setcat_id!=9  &&  $setcat_id!=10){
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
                    $total_price=calculate_item_total($setitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id,null,$restaurant_id);
            ///////// new code for price calculation end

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
                'extra_id'=>$extraitem_id,
                'special_instrcution'=>request('item_instruction')
            ]);
                return redirect('manager/'.$restaurant_id.'/new-order');
        //main code end
        }
         else{
            return redirect("/login");
         }
    }

    public function editsummariemodal($id)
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
            $fillingtwo=[];$allbun=[];$cheese=[];$veggies=[];$sauces=[];$grillsauces=[];$combos=[];$cans=[];$dippingsauces=[];
            $fillingthree=[];
            $fillingfour=[];$lemonadetype=[];
            $allburritotortilla=[];$fruittopping=[];$icecream=[];
            $alltacotortilla=[];$fruittoppings=[];$proteins=[];
            $beans=[];$salsas=[];$filling=[];
        //main code start
            $name='temp_order_id';
            $val = Cookie::get($name);
            $temp_id= $val;
            $itemid=request('item_id');
            $item=Item::find($itemid);
            $category_id=request('category_id');
            $unique_id=request('unique_id');
            $wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->where('id', '=', $category_id)->get();
            $guesttemporderdetail=GuestTempOrderdetail::find($unique_id);
            $ordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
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
            $sauces=Sauce::orderby('sequence')->get();
            $grillsauces=GrillSauce::all();
            $combos=Combo::orderby('id','desc')->get();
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
            //return view('manager.modal.edit-summarie-modal',compact('itemid'));
            return view('modal.edit-summarie-modal',compact('itemid', 'category_id', 'wholeproductsrow', 'unique_id', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'filling', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'temp_id','guesttemporderdetail', 'item', 'restaurant_id', 'ordertype'));
            //main code end
            }
         else{
            return redirect("/login");
         }
    }//edit summmarie modal end

     public function updatemodal($id)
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
            $name='temp_order_id';
            $val = Cookie::get($name);
            $updatecat_id= request('category_id');
            $updateitemid=request('itemid');
            $update_uniqueid=request('unique_id');
            $updateitemquantity=request('item_quantity');
            $combo_id = request('item_combo');
            $ordertype= request('ordertype');
            if($combo_id==4 || $combo_id==5){
               $can=0;
            }
            else{
                $can=request('item_can');
            }
            if($updatecat_id==7)
            {
              $filling=request('filling');
              $filling_amount=Item::where('id', '=', $updatecat_id)->value($filling);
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
                    $total_price=calculate_item_total($updateitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id,null,$restaurant_id);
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
                //for checking offer validation start
                'rice' => request('item_rice'),
                'combo_id' => request('item_combo'),
                'can_id' => $can,
                'extra_id'=>$extraitem_id,
                'special_instrcution'=>request('item_instruction')
           ));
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
                $location_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('location');
                $location=$location_value;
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
                   $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid,$location);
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
          //main code end
        }
        else{
            return redirect("/login");
         }
    }

    public function deliverylocationmodal($id)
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
        // Main code
            $name='temp_order_id';
            $val = Cookie::get($name);
            $loc=request('orderlocation');
            $fullcode=request('locationcode');
            $location = substr(request('locationcode'), 0, 3);
            $locations=LocationCode::where('codes', '=', $location)->orderBy('id','desc')->first();
            $ordertype=request('checkdeliverytype');
            if($ordertype ==1){
                $rest_id=0;
                $locationid=$locations->id;
            }
            else{
                $rest_id=$loc;
                $locationid=null;
            }
            value('restaurant_id');
            $prev_order_type=TempOrderLocation::where('temp_id', '=' , $val)->value('order_type');
            TempOrderLocation::where('temp_id', '=' , $val)->update([
                'order_type' => $ordertype,
                'code' => $locationid,
                'fullcode'=>$fullcode,
                'location' => $rest_id,
            ]);

            //for removing and adding deal of the day discount from items price
                if($prev_order_type!=$ordertype){
                    $order_items=GuestTempOrderdetail::where('temp_id', $val)->get();
                    $itemshas_dod=[];
                    foreach($order_items as $order_item){
                      $day = Carbon::now()->format('D');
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
                      $dod_offer_price=dodofferprice($item_id);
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
                    $name='discount';
                    $discountval = Cookie::get($name);
                    $promoname='promocode';
                    $promocodevalue = Cookie::get($promoname);
                    $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
              //for offer validation end
                    if(validateOffer()==1)
                      {
                      $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid);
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
            return redirect('manager/'.$restaurant_id.'/new-order');
        //main code end
        }
        else{
            return redirect("/login");
         }
    }

    public function checkoutdetail($id){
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
        // Main code
            $name='temp_order_id';
            $val = Cookie::get($name);
            $current_time = Carbon::now()->toTimeString();
            $products=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
            $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
            $name=GuestTempOrderdetail::where('temp_id', '=', $val)->value('name');
            $phone=GuestTempOrderdetail::where('temp_id', '=', $val)->value('phone');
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
                if($location_value==2){
                    // $location=LocationCode::where('id', '=',  2)->value('restaurant_id');
                    $location=2;
                }
                else{
                    // $location=LocationCode::where('id', '=',  1)->value('restaurant_id');
                    $location=1;
                }
            }
            if($subtotal==0){
                $code_amount=0;
            }
          $tax=round((($subtotal+$code_amount)*13)/100,2);
          $delivery_charges=$code_amount;
          $grand_total=round($subtotal+$tax+$delivery_charges,2);
          return view('manager.confirm-order', compact('products', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'checkorder_type', 'location', 'delivery_charges', 'current_time', 'restaurant_id', 'name', 'phone', 'addressid'));
        }
         else{
            return redirect("/login");
         }
    }

    public function findmobile($id){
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
            $mobile = request('mobileno');
            $ordertype= request('ordertype');
            $test=Address::where('mobile_no', '=', $mobile)->exists();
            $customername=Address::where('mobile_no', '=', $mobile)->value('name');
            if($ordertype==2 || $ordertype==3 || $ordertype==4){
               $reorder_orderid=\Cookie::get('orderid_on_reorder');
              if($customername==null && $reorder_orderid!=null){
                $customername=guestname($reorder_orderid);
                return $customername;
              }
              else if($customername==null && $reorder_orderid==null){
                    $customername=searchLastOrderName($mobile);
                return $customername;
              }
              else{
                return $customername;
              }
            }
            else{
              if ($test=='true'){
                  $address=Address::where('mobile_no', '=', $mobile)->get();
                  return view('manager.confirm-order-include.address', compact('address'));
              }
              else {
                  return " ";
              }
            }
        // main code end
        }
        else{
            return redirect("/login");
         }
    }
}//main function end
