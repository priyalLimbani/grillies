<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Offer;
use App\ProductCategory;
use App\Item;
use App\Dod;
use App\GuestTempOrderdetail;
use Carbon;
use App\Combo;
use App\OfferItemLink;
use Cookie;
use App\OrderSummary;
use App\OrderDetail;
use App\RestaurantLocation;
use App\User;
use App\TempOrderLocation;
use App\Mail\SendForPrint;
use Mail;
class DealsController extends Controller
{
    //
    public function index()
    {
      if(\Auth::check()){
         if(\Auth::user()->role=='super' || \Auth::user()->role=='seniormanager'){
              $alloffers= Offer::all();
              $products= ProductCategory::all();
              $items= Item::all();
              $locationlist=RestaurantLocation::all();
              //  dd($location);
              $dealday='0';
              return view('super.deals', compact('alloffers', 'products', 'items','locationlist'));
            }
            return redirect('/login');
         }
         return redirect('/login');
    }
   public function showdeals()
    {
      $current_date=Carbon::now()->format('Y-m-d');
      $alldeals=Offer::where('deal_type', '!=', 'dod')->where('end_date', '>=', $current_date)->get();
      return view ('/deals', compact('alldeals'));
    }

    public function create()
    {

      //is offer valid for deliver
            $deliver=request('validondeliver');
            if ($deliver=='on') {
              $deliver=1;
            }else {
              $deliver=0;
            }
      //is offer valid for pickup
            $pickup=request('validonpickup');
            if ($pickup =='on') {
              $pickup=1;
            }else {
              $pickup=0;
            }
       if($deliver==0 && $pickup==0){
          return \Redirect::back()->withWarning( 'The Deal could not be added. Please Select at least one option from Pickup and Delivery.' );
        }

//offer valid on
      // $validon=request('selectall');
      // dd($validon);
      // if($validon==1){
      //   $validon='1';
      //   $validoncategory='All Products';
      //   $validonproduct='All Products';
      //   $categories=0;
      //   $products = 0;
      // }
      // else{
      //   $validon='0';
        // $validoncategory = request('category');
        // if($validoncategory==null){
        //   $categories= 1;
        // }else{
        //   $categories = implode("," , (array)$validoncategory);
        //   $categories = count($categories);
        // }
        // $veggie = array();
        // $veggie=request('item_veggies');
        // $sauce=request('item_sauce');
        //   if($veggie==null){
        //     $joinveggie=0;
        //   }
        //   else{
        //     $joinveggie = implode(",", $veggie);
        //   }
        $restaurant_array="";
        if(request('restaurant_array') != null){
            $restaurant_array= request('restaurant_array');
            $restaurant_array = implode("," , (array)$restaurant_array);
          }
        $products = array();
        $products= request('product');
          if($products == null){
            $validonproduct=1;
          }else{
            $validonproduct  = count($products);
            $products = implode("," , (array)$products);
        }
      // }

      if($validonproduct==1){
         $validon='1';
      }
      else{
        $validon='0';
      }
      //dd($products);
//offer details
      $dealtype=request('offertype');
      if ($dealtype  == "flatoff") {
        $offerdetail  = request('flatoff');
      }
      else if ($dealtype=="percentoff") {
        $offerdetail = request('percentoff');
      }
      else if ($dealtype=="freeitem"){
        $offerdetail = request('freeitems');
     }
      else if ($dealtype=="freedelivery") {
        $offerdetail = 'freedelivery';
        $pickup=0;
        $deliver=1;
      }
      // else if ($dealtype=="dod") {
      //   $days=request('dod');
      //   if($days==null){
      //     $offerdetail=0;
      //   }
      //   else{
      //     $offerdetail = implode(",", $days);
      //   }
      // }
      else if ($dealtype=="flatcombo") {
        $offerdetail = request('fixedoncombo');
      }
      else if ($dealtype=="percentoncombo") {
        $offerdetail = request('percentoncombo');
      }
      else if ($dealtype=="mealbundle") {
        $offerdetail = request('fixedpriceforbundle');
      }
      else {
          $offerdetail=0;
      }
      // dd($offerdetail);
      $offerid=Offer::create([
          'display_name'      => request('offername'),
          'deal_type'         => request('offertype'),
          'offers_detail'     => $offerdetail,//request('offername'),
          'min_spend'         => request('minimumspend'),
          'promo_code'        => request('couponcode'),
          'pickup'            => $pickup,
          'delivery'          => $deliver,
          'valid_on_all_item' => $validon,//request('offername'),
          'end_date'          => request('enddate'),
          'use_type'          => request('usetype'),
          'limit_per_user'    => request('limitperuser'),
          'valid_on_category' => 0,
          'valid_on_product'  => $validonproduct,
          // 'categories'        => $categories,
           'restaurant_ids'          => $restaurant_array,
         
          'featured'          => '0',//request('offername'),
          'times_used'        => '0',//request('offername'),
       ])->id;
       if($validon==0){
         OfferItemLink::create([
           'offer_id'=> $offerid,
           'valid_on_item_id' => $products,
         ]);
       }
      //  return back();
       return \Redirect::back()->withSuccess( 'Offer has been added successfully' );
    } //create function end

//offer edit start
public function edit()
{
  //is offer valid for deliver
        $offerid=request('editofferid');
        $deliver=request('editvalidondeliver');
        if ($deliver=='on') {
          $deliver=1;
        }else {
          $deliver=0;
        }
  //is offer valid for pickup
        $pickup=request('editvalidonpickup');
        if ($pickup =='on') {
          $pickup=1;
        }else {
          $pickup=0;
        }
        if($deliver==0 && $pickup==0){
          return \Redirect::back()->withWarning( 'The Deal could not be updated. Please Select at least one option from Pickup and Delivery.' );
        }

//offer valid on
  // $validon=request('selectall');
  // dd($validon);
  // if($validon==1){
  //   $validon='1';
  //   $validoncategory='All Products';
  //   $validonproduct='All Products';
  //   $categories=0;
  //   $products = 0;
  // }
  // else{
  //   $validon='0';
    // $validoncategory = request('category');
    // if($validoncategory==null){
    //   $categories= 1;
    // }else{
    //   $categories = implode("," , (array)$validoncategory);
    //   $categories = count($categories);
    // }
    // $veggie = array();
    // $veggie=request('item_veggies');
    // $sauce=request('item_sauce');
    //   if($veggie==null){
    //     $joinveggie=0;
    //   }
    //   else{
    //     $joinveggie = implode(",", $veggie);
    //   }
//dod start
    $products = array();
    $products= request('product');
      if($products == null){
        $validonproduct=1;
      }else{
        $validonproduct  = count($products);
        $products = implode("," , (array)$products);
    }
  // }
//dod end
  // $validoncategory = count($validoncategory);

//dd($products, $validonproduct);
  if($validonproduct==1){
     $validon='1';
  }
  else{
    $validon='0';
  }
  //dd($products);
//offer details
  $dealtype=request('editoffertype');
// dd($dealtype);
  if ($dealtype  == "flatoff") {
    $offerdetail  = request('editflatoff');
  }
  else if ($dealtype=="percentoff") {
    $offerdetail = request('editpercentoff');
  }
  else if ($dealtype=="freeitem"){
    $offerdetail = request('editfreeitems');
   }
  else if ($dealtype=="freedelivery") {
    $offerdetail = 'freedelivery';
    $pickup=0;
    $deliver=1;
  }
  // else if ($dealtype=="dod") {
  //   $days=request('dod');
  //   if($days==null){
  //     $offerdetail=0;
  //   }
  //   else{
  //     $offerdetail = implode(",", $days);
  //   }
  // }
  else if ($dealtype=="flatcombo") {
    $offerdetail = request('editfixedoncombo');
  }
  else if ($dealtype=="percentoncombo") {
    $offerdetail = request('editpercentoncombo');
  }
  else if ($dealtype=="mealbundle") {
    $offerdetail = request('editfixedpriceforbundle');
  }
  else {
      $offerdetail=0;
  }
  $restaurant_array="";
        if(request('restaurant_array') != null){
            $restaurant_array= request('restaurant_array');
            $restaurant_array = implode("," , (array)$restaurant_array);
          }
  Offer::where('id', '=' , $offerid)->update([
    'display_name'      => request('editoffername'),
    'deal_type'         => request('editoffertype'),
    'offers_detail'     => $offerdetail,//request('offername'),
    'min_spend'         => request('editminimumspend'),
    'promo_code'        => request('editcouponcode'),
    'pickup'            => $pickup,
    'delivery'          => $deliver,
    'valid_on_all_item' => $validon,//request('offername'),
    'end_date'          => request('editenddate'),
    'use_type'          => request('editusetype'),
    'limit_per_user'    => request('editlimitperuser'),
    'valid_on_category' => 0,
    'valid_on_product'  => $validonproduct,
    // 'categories'        => $categories,
    'restaurant_ids'          => $restaurant_array,
    'featured'          => '0',//request('offername'),
    'times_used'        => '0',//request('offername'),
   ]);
   if($validon==0){
     OfferItemLink::where('offer_id', '=' , $offerid)->update([
       'offer_id'=> $offerid,
       'valid_on_item_id' => $products,
     ]);
  }
  //  return back();
   return \Redirect::back()->withSuccess( 'Offer has been edited successfully' );
} //create function end


//offer edit end
//dod create start
  public function dodcreate(){
    //$offerid=Offer::orderBy('created_at', 'desc')->value('id');
    $dodname=request('dodname');
    $doddays=json_encode(request('day'));
     $restaurant_array="";
        if(request('restaurant_array') != null){
            $restaurant_array= request('restaurant_array');
            $restaurant_array = implode("," , (array)$restaurant_array);
          }
    //dd($doddays)
    $items=request('dod_on_item');
    $dodprice=request('dodprice');
    $offerid=Offer::create([
      'display_name'      => $dodname,
      'deal_type'         => 'dod',
      'offers_detail'     => null,//request('offername'),
      'min_spend'         => null,
      'promo_code'        => null,
      'pickup'            => null,
      'delivery'          => null,
      'valid_on_all_item' => null,//request('offername'),
      'end_date'          => null,
      'use_type'          => null,
      'limit_per_user'    => null,
      'valid_on_category' => null,
      'valid_on_product'  => null,
      'featured'          => '0',//request('offername'),
      'times_used'        => '0',//request('offername'),
      'restaurant_ids'          => $restaurant_array,
    ])->id;
    Dod::create([
      'offer_id' =>$offerid,
      'itemid'   =>$items,
      'price'    =>$dodprice,
       'day'     => $doddays
    ]);
    return back();
  }
//dod create end
 public function editoffer()
{
  $offerid=request('offerid');
  $editoffer=Offer::where('id', '=', $offerid)->first();
  $editdod=Offer::where('id', '=', $offerid)->where('deal_type','=','dod')->first();
   $locationlist=RestaurantLocation::all();
  $doddetail=dod::where('offer_id', '=', $offerid)->first();
  return view('super/editoffer', compact('editoffer', 'editdod', 'doddetail','locationlist'));
}
    // public function selectedcategories()
    // {
    //   $categories = request('validcategory');
    //   return view('super.modal.itemandproduct', compact('categories'));
    // }
    //
    // public function selectedproducts()
    // {
    //   $products = request('validproduct');
    //   return view ('super.modal.selectedofferitems', compact('products'));
    // }
    public function featuredupdate()
    {
      $offerid=request('offerid');
      $featured=request('featuredvalue');
      $isfeatured=Offer::pluck('featured');
      $featuredvalue=Offer::where('id', '=', $offerid)->value('featured');
      if($featuredvalue==0){
        Offer::where('id', '=', $offerid)->update([
          'featured'=> 1
        ]);
        Offer::where('id', '!=', $offerid)->update([
          'featured'=> 0
        ]);
      }
      else{
        Offer::where('id', '=', $offerid)->update([
          'featured'=> 0
        ]);
        Offer::where('id', '!=', $offerid)->update([
          'featured'=> 0
        ]);
      }
      return $isfeatured;
    }
    public function delete(){
      $offerid=request('offer_id');
      Offer::where('id', '=', $offerid)->delete();
      Dod::where('offer_id', '=', $offerid)->delete();
      OfferItemLink::where('offer_id', '=', $offerid)->delete();
      \Session::flash('success', 'Deal Deleted Successfully');
    }
// edit dod start
  public function editdodcreate(){
    //$offerid=Offer::orderBy('created_at', 'desc')->value('id');
    $offerid=request('editofferid');
    $dodname=request('editdodname');
    $doddays=json_encode(request('editday'));
    $items=request('editdod_on_item');
    $dodprice=request('editdodprice');
     $restaurant_array="";
        if(request('restaurant_array') != null){
            $restaurant_array= request('restaurant_array');
            $restaurant_array = implode("," , (array)$restaurant_array);
          }
    Offer::where('id', '=' , $offerid)->update([
      'display_name'      => $dodname,
      'deal_type'         => 'dod',
      'offers_detail'     => null,//request('offername'),
      'min_spend'         => null,
      'promo_code'        => null,
      'pickup'            => null,
      'delivery'          => null,
      'valid_on_all_item' => null,//request('offername'),
      'end_date'          => null,
      'use_type'          => null,
      'limit_per_user'    => null,
      'valid_on_category' => null,
      'valid_on_product'  => null,
      'featured'          => '0',//request('offername'),
      'times_used'        => '0',//request('offername'),
      'restaurant_ids'          => $restaurant_array,
    ]);
    Dod::where('offer_id', '=' , $offerid)->update([
      'offer_id' =>$offerid,
      'itemid'   =>$items,
      'price'    =>$dodprice,
       'day'     => $doddays
    ]);
    // return back();
    return \Redirect::back()->withSuccess( 'Deal of the day has been updated successfully' );
  }
// edit dod end
    public function promocode(){

      $promocode=request('promocode');
      $catid=request('catid');//categoryid
      $itemid=request('itemid');//use in meal bundle
      $uniqueid=request('uniqueid');//id

      $name='temp_order_id';
      $tempid = Cookie::get($name);//temp id
      $cart_item_ids=GuestTempOrderdetail::where('temp_id', '=', $tempid)->pluck('item_id')->toArray();//item ids in cart
      $ordertype=request('ordertype');//delivery type(pickup or order)
      $deliverycharges = request('deliverycharges');
      $grandtotal=request('grandtotal');//will get sub-total
      $currentdate = date('Y-m-d').' 00:00:00';
      $comboid = GuestTempOrderdetail::where('id', '=', $uniqueid)->value("combo_id");
      $comboprice = Combo::where('id', '=', $comboid)->value('price');
      $mealbundelproduct = GuestTempOrderdetail::where('temp_id', '=', $tempid)->where('label', '!=', 'free_item')->get();
        if($ordertype==2){
          $ordertype='pickup';
        }
        else{
          $ordertype='delivery';
        }
         $location_value=TempOrderLocation::where('temp_id', '=', $tempid)->orderby('id', 'desc')->value('location');
          $location=$location_value;
          if($location_value == ''){
             $location=\Auth::user()->restaurant_id;
          }
         //return 'location--'.$location;
       if(promocodeexists($promocode)=='true'){ // checking offer exist or not
         $offer = Offer::where('promo_code', '=', $promocode)->first();
            $offerid         =  $offer-> id;
            $dealtype        =  $offer-> deal_type;
            $offerdetail     =  $offer-> offers_detail;
            $minamount       =  $offer-> min_spend;
            $pickup          =  $offer-> pickup;
            $delivery        =  $offer-> delivery;
            $validforallitems=  $offer-> valid_on_all_item;
            $enddate         =  $offer-> end_date;
            $usetype         =  $offer-> use_type;
            $limitperuser    =  $offer-> limit_per_user;
            $offervalidity=checkoffervalidity($grandtotal, $ordertype, $promocode , $cart_item_ids, $tempid,$location);
            if($offervalidity=='Offer applied successfully') {
              $name='discount';
              $minutes=500;
              Cookie::queue($name, $offerdetail, $minutes);
              $discountval = Cookie::get($name);
              $name='discount';
              $discountval = Cookie::get($name);
              // return 'Apply offer code here'
              $name='promocode';
              $minutes=500;
              Cookie::queue($name, $promocode, $minutes);
              $promocodevalue = Cookie::get($name);

              if($dealtype == 'flatoff'){
                  $flatoff = $offerdetail;
                  $flatoff = number_format($flatoff, 2, '.', '');
                  $grandtotal = $grandtotal - $flatoff;
                  $grandtotal = number_format($grandtotal, 2, '.', '');
                  $newtax= ($grandtotal * 13)/100;
                  $newtax = number_format($newtax, 2, '.', '');
                  $newgrandtotal = $grandtotal + $newtax;
                  $newgrandtotal = number_format($newgrandtotal, 2, '.', '');
                  //$offerstatus = Offer::offerstatus($offerid, $usetype); //call a function from model offer
                  return $grandtotal. '&' .$flatoff. '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
              }
  //flatoff if end
              if($dealtype  == 'percentoff'){
                $percentoff = ($grandtotal * $offerdetail)/100;
                $percentoff = number_format($percentoff, 2, '.', '');
                $grandtotal = $grandtotal - $percentoff ;
                $grandtotal = number_format($grandtotal, 2, '.', '');
                $newtax= ($grandtotal * 13)/100;
                $newtax = number_format($newtax, 2, '.', '');
                $newgrandtotal = $grandtotal + $newtax;
                $newgrandtotal = number_format($newgrandtotal, 2, '.', '');
              //  $offerstatus = Offer::offerstatus($offerid, $usetype); //call a function from model offer
                return $grandtotal. '&' .$percentoff. '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
              }
  //percentoff if end
            if($dealtype  == 'freeitem'){
              // if($validforallitems==0){
              //   if(validForFreeitem($offerid, $cart_item_ids)=='true'){
                    $freeitem=$offerdetail;
                    $freecatid=Item::where('id', '=', $freeitem)->value('category_id');
                    $base_price=item::where('id', '=', $freeitem)->value('base_price');
                    $base_price = number_format($base_price, 2, '.', '');
                    GuestTempOrderdetail::create([
                      'temp_id' => $tempid,
                      'amount' => $base_price,
                      'filling' => 'base_price',
                      'category_id' => $freecatid,
                      'item_id'=> $freeitem,
                      'label' => 'Free item',
                      'quantity' => 1,
                      'bun_id'=> 1,
                      'tortilla_id' => 1,
                      'beans_id' => 1,
                      'salsa_id' => 1,
                      'cheese_id'=> 1,
                      'extra_cheese'=> 0,
                      'veggies' => 18,
                      'sauce' =>10,
                      'dipping_sauce' => 1,
                      'grill_sauce_id' => 1,
                      'protein' => 1,
                      'fruit_topping' => 1,
                      'icecream' => 1,
                      'salad_id' => 1,
                      'itemsize' => 'Small',
                      'lemonade_id' => 1,
                      'rice' => 1,
                      'combo_id' => 6,
                      'can_id' => 1
                ]);
                  $grandtotal=$grandtotal-$base_price;
                  $grandtotal = number_format($grandtotal, 2, '.', '');
                  $newtax= ($grandtotal * 13)/100;
                  $newtax = number_format($newtax, 2, '.', '');
                  $newgrandtotal = $grandtotal + $newtax;
                  $newgrandtotal = number_format($newgrandtotal, 2, '.', '');
                  return $grandtotal. '&' .$base_price. '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
    //freeitem if end
              //   }
              //   else{
              //     Cookie::queue(
              //       Cookie::forget('discount')
              //     );
              //     Cookie::queue(
              //       Cookie::forget('promocode')
              //     );
              //      return "Offer not valid on items selected in the cart";
              //   }
              // }//valid for all item
            }
              if($dealtype == 'freedelivery'){
                $freedelivery = $deliverycharges;
                $freedelivery = decimal_limit($freedelivery);
                $grandtotal = $grandtotal - $freedelivery;
                $grandtotal = decimal_limit($grandtotal);
                $newtax= ($grandtotal * 13)/100;
                $newtax = decimal_limit($newtax);
                $newgrandtotal = $grandtotal + $newtax;
                $newgrandtotal = decimal_limit($newgrandtotal);
                return $grandtotal. '&' . $freedelivery . '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
  //freedelivery if end
              }
              if($dealtype == 'flatcombo'){
                //if(validcombooffer($tempid, $offerid, $cart_item_ids, $validforallitems)!=0){
                  $combooff = $offerdetail;//offer price on combo
                  $combooff = decimal_limit($combooff);
                  $grandtotal = $grandtotal - $combooff;
                  $grandtotal  = decimal_limit($grandtotal);
                  $newtax= ($grandtotal * 13)/100;
                  $newtax = decimal_limit($newtax);
                  $newgrandtotal = $grandtotal + $newtax;
                  $newgrandtotal = decimal_limit($newgrandtotal);
                  return $grandtotal. '&' . $combooff . '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
                //}
                //else{
                //  Cookie::queue(
                  //  Cookie::forget('discount')
                  //);
                  //Cookie::queue(
                //    Cookie::forget('promocode')
                //  );
                //  return 'Offer valid only if combo selected';
              //  }
  //fixed on combo end
              }

              if($dealtype == 'mealbundle'){
                    $grandtotal=$grandtotal-$offerdetail;
                    $grandtotal  = decimal_limit($grandtotal);
                    $newtax= ($grandtotal * 13)/100;
                    $newtax = decimal_limit($newtax);
                    $newgrandtotal = $grandtotal + $newtax;
                    $newgrandtotal = decimal_limit($newgrandtotal);
                     return $grandtotal. '&' .$offerdetail. '&' .$dealtype. '&' .$newgrandtotal. '&' .$newtax. '&' .$promocode;
            //mealbundle if end
              }
            }//offer validate function end
            else
            {
              return $offervalidity; //Will return reason for offer rejection
            }
       }// checking offer exist or not
       else{
         return   'Promo code does not exists';
       }
    }// promo code function end
  public function changeoffer()
  {
    
    $tempid = Cookie::get('temp_order_id');
    $promocode = Cookie::get('promocode');
    $dealtype=Offer::where('promo_code', '=', $promocode)->value('deal_type');
    if($dealtype=='freeitem'){
      $freeproduct=GuestTempOrderdetail::where('temp_id', '=', $tempid)->where('label', '=', 'free item')->value('id');
      GuestTempOrderdetail::where('id', '=', $freeproduct)->delete();
    }
    Cookie::queue(
      Cookie::forget('discount')
    );
    Cookie::queue(
      Cookie::forget('promocode')
    );
    return 'offer destroyed';
  }
//for mail
   public function sendmail()
  {
    $order_id=request('orderid');
    $order_summarie_detail=OrderSummary::find($order_id);
    $order_detail=OrderDetail::where('order_id', '=', $order_id)->get();
    $yourname=OrderSummary::where('id', '=', $order_id)->value('name');
    $restaurant_id=$order_summarie_detail->restaurant_id;
    $restaurant_mail=RestaurantLocation::where('id', $restaurant_id)->value('email');
    $user_id=$order_summarie_detail->user_id;
    $user_mail=User::where('id', $user_id)->value('email');
// dd($restaurant_mail,$user_mail);
    \Mail::to('online@grillies.ca')->send(new SendForPrint($order_id, $order_summarie_detail, $order_detail, $yourname, $restaurant_mail, $user_mail));
    return \Redirect::back()->withSuccess( 'Mail has been sent' );
  }
}// main function end
