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
use Mail;
class PhoneOrderController extends Controller
{
    //
    public function index()
    {
      $locations = RestaurantLocation::all();
      //dd($restaurantid);
      if(\Auth::check() && (\Auth::user()->role=='super' || \Auth::user()->role=='manager')){
             \Auth::logout();
            return redirect('/');
       }
       Cookie::queue(
         Cookie::forget('discount')
       ); //discount cookie deleted
       Cookie::queue(
         Cookie::forget('promocode')
       );

      return view ('phoneorder.index',compact('locations'));
    }
    public function modalcustomize()
    {
      //dd($request);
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
        $itemid=request('item_id');
        $item=Item::find($itemid);
        $category_id=request('category_id');
        $wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->get();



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
        
        return view('phoneorder.modal.modalbody',compact('itemid', 'category_id', 'wholeproductsrow', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'item', 'dodonitems','restaurant_id'));
    }

}
