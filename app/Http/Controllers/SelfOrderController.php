<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Address;
use App\Cookievalue;
use Cookie;
use App\LocationCode;
use App\Transaction;
use App\TempOrderLocation;
use App\GuestTempOrderdetail;
use App\ProductCategory;
use App\OrderDetail;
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
use App\CurrentDeliveryTime;
use App\Offer;
use App\Album;
use App\UserPoint;
use Carbon\Carbon;
class SelfOrderController extends Controller
{
    //
    public function index(){
      Cookie::queue(
        Cookie::forget('temp_order_id')
      );//temp_order_id deleted
      Cookie::queue(
        Cookie::forget('discount')
      ); //discount cookie deleted
      Cookie::queue(
        Cookie::forget('promocode')
      );
      $restid=\Auth::user()->restaurant_id;
      $albumpics=Album::where('restaurant_id', '=' , $restid)->get();
      return view('/selforder/index', compact('albumpics'));
   }//index function end
public function neworderdine(){
  $name='temp_order_id';
  $val = Cookie::get($name);
  if($val==null){
    return view ('/selforder/index');
  }
  else{
    $restaurant_id=\Auth::user()->restaurant_id;
    $discountval='0';
    $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
    $tax=round((($subtotal)*13)/100,2);
    $delivery_charges=0;
    $name='discount';
    $discountval = Cookie::get($name);
    $promocode=\Cookie::get('promocode');
      if(\Cookie::get('promocode')!=null){
            $taxable_amount=$subtotal- $discountval;
            $tax=round((($taxable_amount)*13)/100,2);
           if(dealtype(\Cookie::get('promocode'))=='freeitem'){
              $discountval=basepriceforfreeitem(\Cookie::get('discount'));
              $taxable_amount= $subtotal-$discountval;
              $tax=round((($taxable_amount)*13)/100,2);
            }
            if(dealtype(\Cookie::get('promocode'))=='percentoff'){
              $tax_amount=($subtotal*$discountval)/100;
              $taxable_amount=$subtotal-$tax_amount;
              $tax=round((($taxable_amount)*13)/100,2);
            }
      }
    if($discountval!=0){
      $grand_total=$taxable_amount+$tax+$delivery_charges;
      $grand_total=decimal_limit($grand_total);
    }
    else{
      $grand_total=$subtotal+$tax+$delivery_charges;
      $grand_total=decimal_limit($grand_total);
    }
    $deliveryminimum=minimum_orderamount();
    $deliverychargeappear=GuestTempOrderdetail::where('temp_id', '=', $val)->value('amount');
    $setordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
    $productdatas=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
    return view('selforder/neworder', compact('deliverychargeappear','restaurant_id','setordertype', 'productdatas', 'discountval', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'deliveryminimum'));
  }
}
public function newordertakeout(){
  $name='temp_order_id';
  $val = Cookie::get($name);
  if($val==null){
    return view ('/selforder/index');
  }
  else{
    $restaurant_id=\Auth::user()->restaurant_id;
    $discountval='0';
    $subtotal=GuestTempOrderdetail::where('temp_id', '=', $val)->sum('amount');
    $tax=round((($subtotal)*13)/100,2);
    $delivery_charges=0;
    $name='discount';
    $discountval = Cookie::get($name);
    $promocode=\Cookie::get('promocode');
      if(\Cookie::get('promocode')!=null){
            $taxable_amount=$subtotal- $discountval;
            $tax=round((($taxable_amount)*13)/100,2);
            if(dealtype(\Cookie::get('promocode'))=='freeitem'){
              $discountval=basepriceforfreeitem(\Cookie::get('discount'));
              $taxable_amount= $subtotal-$discountval;
              $tax=round((($taxable_amount)*13)/100,2);
            }
            if(dealtype(\Cookie::get('promocode'))=='percentoff'){
              $tax_amount=($subtotal*$discountval)/100;
              $taxable_amount=$subtotal-$tax_amount;
              $tax=round((($taxable_amount)*13)/100,2);
            }
      }
      if($discountval!=0){
        $grand_total=$taxable_amount+$tax+$delivery_charges;
        $grand_total=decimal_limit($grand_total);
      }
      else{
        $grand_total=$subtotal+$tax+$delivery_charges;
        $grand_total=decimal_limit($grand_total);
      }
    $deliveryminimum=minimum_orderamount();
    $deliverychargeappear=GuestTempOrderdetail::where('temp_id', '=', $val)->value('amount');
    $setordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
    $productdatas=GuestTempOrderdetail::where('temp_id', '=', $val)->get();
    return view('selforder/neworder', compact('deliverychargeappear','restaurant_id', 'setordertype', 'productdatas', 'discountval', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'deliveryminimum'));
  }
}
   public function dinein()
   {
       //main code start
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
           $minutes=500;
           Cookie::queue($name, $value, $minutes);
           $val = Cookie::get($name);
           $restid=\Auth::user()->restaurant_id;
           $dine=request('dine');
           $name='temp_order_id';
           $val = Cookie::get($name);
           TempOrderLocation::create([
               'temp_id'=>$value,
               'order_type' => '3',
           ]);
                 return redirect('/selforder/neworderdine');
   }//neworder function end

   public function takeout()
   {
       //main code start
           $name='temp_order_id';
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
           $minutes=500;
           Cookie::queue($name, $value, $minutes);
           $val = Cookie::get($name);
           $restid=\Auth::user()->restaurant_id;
           $dine=request('takeout');
           TempOrderLocation::create([
               'temp_id'=>$value,
               'order_type' => 4,
           ]);
                  return redirect('/selforder/newordertakeout');
   }//neworder function end

  public function modalcustomize()
 {
     //main code start
         $restaurant_id=\Auth::user()->restaurant_id;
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
         return view('modal.modalbody',compact('itemid', 'category_id', 'wholeproductsrow', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'item', 'dodonitems'));
         //main code end
 } // modalcustomize function end
 public function guesttemporderdetail()  //inserting data into guset_temporder table
{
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
                $total_price=calculate_item_total($setitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id);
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
            'extra_id'=> request('extra_item'),
            'special_instrcution'=>request('item_instruction')
        ]);
            return back();
}//guest temp order detail end
public function editsummariemodal()
{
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
        //return view('manager.modal.edit-summarie-modal',compact('itemid'));
        return view('modal.edit-summarie-modal',compact('itemid', 'category_id', 'wholeproductsrow', 'unique_id', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'filling', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'temp_id','guesttemporderdetail', 'item', 'ordertype'));

    //main code end
}//edit summmarie modal end

 public function updatemodal()
{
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
          $filling_amount=Item::where('id', '=', $updateitemid)->value($filling);
          $joinveggie=0;
          $joinsauce=0;
          $combo_amount=0;
        }
        if($updatecat_id!=6 &&  $updatecat_id!=8 &&  $updatecat_id!=9 &&  $updatecat_id!=10){
            if($updateitemid=='5' || $updatecat_id=='15' || $updatecat_id=='16' || $updatecat_id=='17' || $updatecat_id=='18'  || $updateitemid=='58'){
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
                $extraitem_id= request('extra_item');
                $total_price=calculate_item_total($updateitemid,$item_quantity, $bun_id,$burrito_tortilla,$taco_tortilla,$size,$filling,$bean_id,$protein_id,$salsa_id,$cheese_id,$extracheese,$dippingsauce_id,$pieces,$lemonade_type,$fruittop_id,$icecream_id,$veggies_id,$sauce_id,$grillsauce_id,$combo_id,$can_id,$extraitem_id);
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
             if($ordertype==3){
               $ordertype='Dine-In';
               $delivery_charges=0;
             }
             else{
               $ordertype='Take-Out';
               $code_value='0';
               $delivery_charges='0';
             }
             $name='discount';
             $discountval = Cookie::get($name);
             $promoname='promocode';
             $promocodevalue = Cookie::get($promoname);
             $minimumamount=Offer::where('promo_code', '=', $promocodevalue)->value('min_spend');
       //for offer validation end
              $location_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('location');
             if(validateOffer()!=1)
             {
              return back();
             }
             else{
               $offervalidity=checkoffervalidity($subtotal, $ordertype, $promocodevalue ,$cart_item_ids, $tempid,$location_value);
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
    // }
    // else{
    //     return redirect("/login");
    //  }
}//updatemodal end
public function checkoutdetail(){
     // if(\Auth::check()){
     //    if(\Auth::user()->role=='selforder'){
     //        $restaurant_id=\Auth::user()->restaurant_id;
     //    }
     //    elseif(\Auth::user()->role=='user'){
     //        return redirect('/');
     //    }
     //    else{
     //        $restaurant_id=$id;
     //    }
    // Main code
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
            if($location_value==2){
                // $location=LocationCode::where('id', '=',  2)->value('restaurant_id');
                $location=2;
            }
            else{
                // $location=LocationCode::where('id', '=',  1)->value('restaurant_id');
                $location=1;
            }
        }
       //dd($code_amount);
        if($subtotal==0){
            $code_amount=0;
        }
      $tax=round((($subtotal+$code_amount)*13)/100,2);
      $delivery_charges=$code_amount;
      $grand_total=round($subtotal+$tax+$delivery_charges,2);
      return view('selforder.confirm-order', compact('products', 'subtotal', 'tax', 'delivery_charges', 'grand_total', 'checkorder_type','available_points', 'location', 'delivery_charges', 'current_time', 'name', 'phone', 'addressid'));
     // else{
     //    return redirect("/login");
     // }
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
/*        if(!\Auth::check() && $ordertypevalue==1){
          $yourmobileno=Address::where('id', $address_id)->value('mobile_no');
          $yourname=Address::where('id', $address_id)->value('name');
        }*/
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
            }
            else{
              $user_id=null;
              $usermail='amit@codepenters.com';
            }
          }
          else{
            $user_id=null; //self order case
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
              $resturent_location= $rest_id; //selforder case
            }
            else{
             $locationid= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('code');
             $resturent_location= LocationCode::find($locationid)->restaurant_id;
           }
          }
          else{
          $resturent_location= TempOrderLocation::where('temp_id', '=', $final_temp_id)->orderby('id', 'desc')->value('location');
          }
        if(CurrentDeliveryTime::where("restaurant_id",'=',$resturent_location)->exists()){
        $deliveryminutes=CurrentDeliveryTime::where("restaurant_id",'=',$resturent_location)->value('minutes');
         }
        else {
            $deliveryminutes=60;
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
            'payableamount'=>$finalamount,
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
            OrderDetail::create([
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
                    'extra_id'        => $extraitem_id,
                    'fruit_topping'  =>   $fruit_topping,
                    'dipping_sauce'  =>   $dipping_sauce,
                    'protein'       =>   $protein,
                    //'ice_cream'      =>   $icecream,
                    'amount'         =>   $amount,
                    'special_instrcution' => $special_instrcution
            ]);
        }

         $receiptId="GR-".$order_id."-".$paymenttype[0]."-".date("Ymd-H:i:s");
         $recieptidforselforder="GR-".$order_id;
         Transaction::create([
            "order_id"=>$order_id,
            "ReceiptId"=>$receiptId,
            "Complete"=>"false",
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

           //Mail::to($mailid)->send(new SendForPrint($order_id, $order_summarie_detail, $order_detail, $yourname));

      return view('selforder.selforderpayment',compact('ccnum','month','year','finalamount','receiptId','paymenttype','order_id', 'yourname', 'recieptidforselforder'));
  }
  else{
    return redirect("/selforder");
  }
    }

} //main function end
