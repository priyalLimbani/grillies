<!-- $prevurl=URL::previous();  for previous page's url -->
<!--{{ Request::segment(1) }} for segment of a url -->
<?php
  $role=auth::user()->role;
  $user_id=auth::user()->id;
      $prevurl=URL::previous();
      $prevurlarray=explode('/', $prevurl);
      $prevurl_consist_user=in_array('user', $prevurlarray);
      $cururl=basename(request()->path());
?>
<form action='/sendmail' method="POST">
  {{csrf_field()}}
  <input type="hidden" value="{{$order_summarie_detail->id}}" class="orderid" name="orderid" id="recieptorderid"/>
  @if($role!='user')
    @if(($role=='manager' || $role=='super') && $prevurl_consist_user=='user')
    @else
      <button class="btn btn-primary pull-right sendmailbutton"><span class="glyphicon glyphicon-print"></span> Reprint</button>
    @endif
  @else
  @endif
</form>
@if($role=='manager')
      @if(reorderbutton_inreciept($order_summarie_detail->order_type_id, $order_summarie_detail->user_id)=='appear' && is_restaurant_open($order_summarie_detail->id))
        <input type="hidden" value="{{$order_summarie_detail->user_id}}">
        <input type="hidden" value="{{$order_summarie_detail->id}}">
        <button class="btn btn-warning reorderfrommanager pull"><span class="glyphicon glyphicon-repeat"></span>Reorder</button>
        @if($role!='manager')
          <input type="hidden" value="{{is_restaurant_open($order_summarie_detail->id)}}" class="restaurant_status" />
        @else
          <input type="hidden" value="1" class="restaurant_status" />
        @endif
        <input type="hidden" value="{{$order_summarie_detail->order_type_id}}" class="orderdetail_ordertype" />
        <input type="hidden" value="{{!is_null($order_summarie_detail->address)?$order_summarie_detail->address->postal_code:null}}" class="orderdetail_locationcode" />
        <input type="hidden" value="{{$order_summarie_detail->restaurant_id}}" class="orderdetail_orderlocation" />
        
      @endif
      {{-- <input type="hidden" value="{{$order_summarie_detail->user_id}}">
      <input type="hidden" value="{{$order_summarie_detail->id}}">
      <button class="btn btn-warning reorderfrommanager pull"><span class="glyphicon glyphicon-repeat"></span>Reorder</button>
      <input type="hidden" value="{{is_restaurant_open($order_summarie_detail->id)}}" class="restaurant_status" /> --}}
@endif

    <div class="confirm-order" id="confirm-order">
      @if( Session::has( 'success' ))
        <div class="alert alert-success alert-block flashmsg">
          {{ Session::get( 'success' ) }}
        </div>
      @endif
      <br />
      <div class="thumbnail addressthumb nopadding receiptaddress">
          <div class="addressdetails receiptaddressdetails">
<div class="receiptorder">

            Order#: {{$order_summarie_detail->transaction !=null ? $order_summarie_detail->transaction->ReceiptId : 'NA'}}      @if($order_summarie_detail->is_orderby_manager==1)
                  <span class="label label-primary">M</span>
              @endif
            <br>
            <?php
                  if($order_summarie_detail->order_status=='pending'){
                    $ordercolor="warning";
                  }
                  elseif($order_summarie_detail->order_status=='delivered'){
                    $ordercolor="success";
                  }
                  else{
                    $ordercolor="danger";
                  }
            ?>
            {{-- <span class="label label-{{$ordercolor}}">{{ucfirst($order_summarie_detail->order_status)}}</span> --}}
            <br>

            @if($order_summarie_detail->order_type_id=='1')
              <span class="label label-default highlighed_ordertype">{{reciept_highlighted_ordername($order_summarie_detail->order_type_id)}}</span><br /><br />
              <b>Name: </b>{{$order_summarie_detail->address->name}}<br>
              <b>Address: </b>{{$order_summarie_detail->address->company_apartment}} <br>
              {{$order_summarie_detail->address->street}}<br>
              {{$order_summarie_detail->address->city_provience}}  {{$order_summarie_detail->address->postal_code}} <br>
              <b>Mobile: </b> {{$order_summarie_detail->address->mobile_no}}<br>
              <b>Delivery:</b> {{Carbon::parse($order_summarie_detail->delivery_time)->toDayDateTimeString()}}<br />
            @elseif($order_summarie_detail->order_type_id=='2')
              <span class="label label-default highlighed_ordertype">{{reciept_highlighted_ordername($order_summarie_detail->order_type_id)}}</span><br /><br />
              <b>Name: </b>{{$order_summarie_detail->name}}<br>
              <b>Mobile: </b> {{$order_summarie_detail->phone_no}}<br>
              <b>Pickup: </b>{{Carbon::parse($order_summarie_detail->delivery_time)->toDayDateTimeString()}}<br />
              <?php
              $startTime=Carbon::parse($order_summarie_detail->created_at);
              $deliverTime=Carbon::parse($order_summarie_detail->delivery_time);
              $timetaken = $startTime->diffInMinutes($deliverTime);
              ?>
              <b>Pickup after: </b>{{$timetaken}} minutes
            @elseif($order_summarie_detail->order_type_id=='3')
              <span class="label label-default highlighed_ordertype">{{reciept_highlighted_ordername($order_summarie_detail->order_type_id)}}</span><br /><br />
              <b>Name: </b>{{$order_summarie_detail->name}}<br>
              <b>Mobile: </b> {{$order_summarie_detail->phone_no}}<br>
              <b>Dinein</b>
            @else
              <span class="label label-default highlighed_ordertype">{{reciept_highlighted_ordername($order_summarie_detail->order_type_id)}}</span><br /><br />
              <b>Name: </b>{{$order_summarie_detail->name}}<br>
              <b>Mobile: </b> {{$order_summarie_detail->phone_no}}<br>
              <b>Takeaway</b>
          @endif
          @if($order_summarie_detail->order_type_id=='1' )
            {{-- <b>Mobile: </b> {{$order_summarie_detail->address->mobile_no}}<br> --}}
            <b>Buzzer code: </b> {{$order_summarie_detail->address->buzzer_code}}<br />
            <b>Delivery instructions: </b> {{$order_summarie_detail->address->delivery_instrcution}}<br />
          @else
          @endif
</div>
              <div class="paymode">
                <b>Payment mode</b>: {{$order_summarie_detail->payment_mode}}<br>
                @if($enc_cardnumber!='')
                  <b>Card number</b>: {{$enc_cardnumber}}<br />
                @endif
                   @if($order_summarie_detail->user_id!=null || $order_summarie_detail->user_id!='' )
                    <?php $userrank=userrank($order_summarie_detail->user_id) ?>
                    <b>Order count:</b> {{$userrank[0]}} ({{$userrank[1]}})<br />
                   @endif
                  <b>Restaurant</b>: 
                  <span class="label label-primary">{{$order_summarie_detail->restaurant->shortname}}</span>
                  <br>
                {{-- <b>Timestamp</b>: {{$order_summarie_detail->created_at->toDayDateTimeString()}} --}}
              </div>

              <br />

              @if($role=='user')
                @if(reorderbutton_inreciept($order_summarie_detail->order_type_id, $order_summarie_detail->user_id)=='appear')
                  <a href='/reorder/{{$order_summarie_detail->user_id}}/{{$order_summarie_detail->id}}'>
                    <button class="btn btn-warning reorderbyuser"><span class="glyphicon glyphicon-repeat"></span>Reorder</button>
                    <input type="hidden" value="{{is_restaurant_open($order_summarie_detail->id)}}" class="restaurant_status" />
                  </a>
                @endif
              @endif
          </div>
        </div>

        <table class="table table-hover table-bordered confirm-order-table pendingordertable">
          <tr>
            <th>Qty</th>
            <th>Item</th>
            <th class="pricecolumn" colspan="2">Price</th>
          </tr>
          <?php $i=1 ?>
          @foreach($order_detail as $detail)
           <tr style="vertical-align:top !important; text-align: left !important;">
             <td class="lefttext" style="padding-bottom: 10px;">
               <b>{{$detail->quantity}}x</b>
             </td>
             <td class="lefttext" style="padding-bottom: 10px;">
               <span class="productcatsidebar"><b>{{$detail->category->category_name}}:</b></span>
               <b>{{item_name($detail->item_id)}}</b>
                 @if($detail->filling!=null && $detail->protein!=null)
                    ({{($detail->proteinname->name)}}&nbsp;-
                      @if($detail->filling=='base_price')
                        1x)
                      @elseif($detail->filling=='2x')
                        2x - {{pricefor_recieptfilling($detail->order_id, $detail->item_id)}})
                      @elseif($detail->filling=='0'|| $detail->filling==null )
                      @endif
                 @elseif ($detail->filling!=null && $detail->protein==null)
                    @if($detail->filling=='base_price')
                      (1x)
                    @elseif($detail->filling=='2x')
                      (2x - {{pricefor_recieptfilling($detail->order_id, $detail->item_id)}})
                    @elseif($detail->filling=='0'|| $detail->filling==null )
                    @endif
                @elseif ($detail->filling==null && $detail->protein!=null)
                    ({{($detail->proteinname->name)}})
                @endif
                 @if($detail->itemsize!=null)
                   ({{$detail->itemsize}}{{pricefor_recieptitemsize($detail->order_id, $detail->item_id)}})
                 @endif
                 @if($detail->lemonade_id!=null)
                   ({{$detail->lemonade->name}})
                 @endif
                 @if($detail->category_id==9 && $detail->can!=null)
                   ({{$detail->can->name}})
                 @endif
                 @if($detail->category_id==18 && $detail->extra_id!=null)
                   ({{extraitemname($detail->extra_id)}})
                 @endif
               <br />
      <!-- start -->
               @if($detail->category_id==1)
                     @if($detail->bun_id!=null || $detail->bun_id!=0)
                       {{$detail->bun->name}},
                     @endif
                     @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                       <b>{{$detail->grillsauce->name}}</b><br />
                     @endif
                     @if($detail->veggies!=null || $detail->veggies!=0)
                       {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                     @else
                       No toppings
                     @endif
                     <br />
                     @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                       {{$detail->cheese->name}}
                       @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                         <span > - 2x {{pricefor_recieptextracheese($detail->$order_id, $detail->item_id)}}</span>
                       @endif
                     @else
                       No cheese
                     @endif
                     <br />
                     @if($detail->sauce!=null || $detail->sauce!=0)
                       {{sauceName($detail->sauce)}}
                     @else
                       No sauce
                     @endif
                     <br />
                     @if($detail->combo_id!=null || $detail->combo_id!=0)
                     <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                     @else
                       No combo,
                     @endif
                     @if($detail->can_id!=null || $detail->can_id!=0)
                       @if($detail->can!=null)
                         <span>Can: </span>{{$detail->can->name}}
                       @endif
                     @endif<br />
                     @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                       <b>{{$detail->special_instrcution}}</b>
                     @else
                       No instructions
                     @endif<br />
                     @if($detail->label!=null || $detail->label!='')
                     Label: {{$detail->label}}
                     @else
                       No label
                     @endif
                     <br />
             @endif
                     @if($detail->category_id==2)
                       <!--   $a='Burrito Tortilla'; -->
                       @if($detail->tortilla_id!=null || $detail->tortilla_id!=0)
                         {{$detail->burrito->name}},
                       @endif
                       @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                         <b>{{$detail->grillsauce->name}}</b><br />
                       @endif
                       @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                           {{$detail->salsa->name}}
                       @endif<br />
                       @if($detail->veggies!=null || $detail->veggies!=0)
                         {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                       @else
                         No toppings
                       @endif
                       <br />
                       @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                         {{$detail->cheese->name}} @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                           <span> - 2x {{pricefor_recieptextracheese($detail->$order_id, $detail->item_id)}}</span>
                         @endif
                       @else
                         No cheese
                       @endif
                       <br />
                       @if($detail->sauce!=null || $detail->sauce!=0)
                         {{sauceName($detail->sauce)}}
                       @else
                         No sauce
                       @endif
                       <br />
                       @if($detail->beans_id!=null || $detail->beans_id!=0)
                         {{$detail->beans->name}}<br />
                       @endif
                       @if($detail->combo_id!=null || $detail->combo_id!=0)
                         <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                       @else
                         No combo,
                       @endif
                       @if($detail->can_id!=null || $detail->can_id!=0)
                         @if($detail->can!=null)
                             <span >Can: </span> {{$detail->can->name}}
                           @endif
                       @endif<br />
                       @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                         <b>{{$detail->special_instrcution}}</b>
                       @else
                         No instructions
                       @endif<br />
                       @if($detail->label!=null || $detail->label!='')
                       Label: {{$detail->label}}
                       @else
                         No label
                       @endif
                       <br />
                     @endif
                     @if($detail->category_id==3)
                  <!--          $a='Taco Tortilla'; -->
                  @if($detail->tortilla_id!=null || $detail->tortilla_id!=0)
                     {{$detail->taco->name}},
                   @endif
                   @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                     <b>{{$detail->grillsauce->name}}</b><br />
                   @endif
                   @if($detail->beans_id!=null || $detail->beans_id!=0)
                   {{$detail->beans->name}}
                   @else
                     No beans
                   @endif<br />
                   @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                       {{$detail->salsa->name}}
                   @else
                     No salsa
                   @endif<br />
                   @if($detail->veggies!=null || $detail->veggies!=0)
                     {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                   @else
                     No toppings
                   @endif
                   <br />
                   @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                     {{$detail->cheese->name}} @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                       <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span>
                     @endif
                   @else
                     No cheese
                   @endif
                   <br />
                   @if($detail->sauce!=null || $detail->sauce!=0)
                     {{sauceName($detail->sauce)}}<br />
                   @else
                     No sauce<br />
                   @endif
                   @if($detail->combo_id!=null || $detail->combo_id!=0)
                     <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                   @else
                     No combo,
                   @endif
                   @if($detail->can_id!=null || $detail->can_id!=0)
                     @if($detail->can!=null)
                       <span >Can: </span>  {{$detail->can->name}}
                     @endif
                   @endif <br />
                   @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                     <b>{{$detail->special_instrcution}}</b>
                   @else
                   No instructions
                 @endif<br/>
                   @if($detail->label!=null || $detail->label!='')
                     Label: {{$detail->label}}
                   @else
                     No label
                   @endif
                 <br />
               @endif
                     @if($detail->category_id==4)
                           <!-- $a='Salad'; -->
                           @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                             <b>{{$detail->grillsauce->name}}</b><br />
                           @endif
                           @if($detail->beans_id!=null || $detail->beans_id!=0)
                             {{$detail->beans->name}}<br />
                           @else
                             No beans <br />
                           @endif
                           @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                               {{$detail->salsa->name}}<br />
                           @else
                             No salsa <br />
                           @endif
                           @if($detail->veggies!=null || $detail->veggies!=0)
                           {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                           @else
                             No toppings
                           @endif
                           <br />
                           @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                             {{$detail->cheese->name}} @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                               <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span>
                             @endif<br />
                           @else
                             No cheese <br />
                           @endif
                           @if($detail->sauce!=null || $detail->sauce!=0)
                             {{sauceName($detail->sauce)}}<br />
                           @else
                             No sauce<br />
                           @endif
                           @if($detail->combo_id!=null || $detail->combo_id!=0)
                             <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                           @else
                             No combo, <br />
                           @endif
                           @if($detail->can_id!=null || $detail->can_id!=0)
                              @if($detail->can!=null)
                               <span >Can: </span> {{$detail->can->name}}
                             @endif
                           @endif <br />
                           @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                             <b>{{$detail->special_instrcution}}</b>
                           @else
                             No instructions
                           @endif <br />
                           @if($detail->label!=null || $detail->label!='')
                             Label: {{$detail->label}}
                           @else
                             No label
                           @endif
                           <br />
                    @endif
                     @if($detail->category_id==5)
                           <!-- $a='Rice'; -->
                           @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                             <b>{{$detail->grillsauce->name}}</b><br />
                           @endif
                           @if($detail->beans_id!=null || $detail->beans_id!=0)
                             {{$detail->beans->name}}<br />
                           @else
                             No beans <br />
                           @endif
                           @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                               {{$detail->salsa->name}}<br />
                           @else
                             No salsa <br />
                           @endif
                           @if($detail->veggies!=null || $detail->veggies!=0)
                             {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                           @else
                             No toppings
                           @endif<br />
                           @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                             {{$detail->cheese->name}} @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                               <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span>@endif<br />
                           @else
                               No cheese <br />
                           @endif
                           @if($detail->sauce!=null || $detail->sauce!=0)
                           {{sauceName($detail->sauce)}}
                           @else
                             No sauce
                           @endif<br />
                           @if($detail->combo_id!=null || $detail->combo_id!=0)
                             <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                           @else
                             No combo, <br />
                           @endif
                           @if($detail->can_id!=null || $detail->can_id!=0)
                             @if($detail->can!=null)
                                 {{$detail->can->name}}
                               @endif
                           @endif<br />
                           @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                             <b>{{$detail->special_instrcution}}</b>
                           @else
                             No instructions
                           @endif<br />
                           @if($detail->label!=null || $detail->label!='')
                           Label: {{$detail->label}}
                           @else
                             No label
                           @endif
                           <br />
                     @endif
                     @if($detail->category_id==6)
                       @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                         <b>{{$detail->special_instrcution}}</b>
                       @else
                         No instructions
                       @endif <br />
                       @if($detail->label!=null || $detail->label!='')
                         Label: {{$detail->label}}
                       @else
                         No label
                       @endif
                       <br />
                     @endif
                     @if($detail->category_id==7)
                         <!--   a='Sides2'; -->
                         @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                         <b>{{$detail->grillsauce->name}}</b><br />
                         @endif
                         @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                           <b>{{$detail->special_instrcution}}</b>
                         @else
                            No instructions
                         @endif<br />
                         @if($detail->label!=null || $detail->label!='')
                         Label: {{$detail->label}}
                         @else
                           No label
                         @endif
                         <br />
                     @endif
                     @if($detail->category_id==8)
                           <!--$a='Sides3';-->
                           5 pieces<br />
                           @if($detail->dipping_sauce!=null || $detail->dipping_sauce!=0)
                           {{$detail->dippingsauce->name}} {{pricefor_recieptdippingsauce($detail->order_id, $detail->dipping_sauce)}}<br />
                           @endif
                           @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                             <b>{{$detail->special_instrcution}}</b>
                           @else
                            No instructions
                           @endif <br />
                           @if($detail->label!=null || $detail->label!='')
                             Label: {{$detail->label}}
                           @else
                             No label
                           @endif
                         <br />
                     @endif
                     @if($detail->category_id==9)
                           <!--$a='drink1';-->
                           @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                           <b>{{$detail->special_instrcution}}</b>
                           @else
                           No instructions
                           @endif<br />
                           @if($detail->label!=null || $detail->label!='')
                             Label: {{$detail->label}}
                           @else
                             No label
                           @endif
                         <br />
                     @endif
                     @if($detail->category_id==10)
                           <!--$a='drink2';-->
                           @if($detail->fruit_topping!=null && $detail->fruit_topping!=0)
                           {{fruitName($detail->fruit_topping)}}<br />
                           @endif
                           @if($detail->icecream!=null)
                           {{$detail->icecreamname->name}}<br />
                           @endif
                           @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                             <b>{{$detail->special_instrcution}}</b>
                           @else
                             No instructions
                           @endif<br />
                           @if($detail->label!=null || $detail->label!='')
                             Label: {{$detail->label}}
                           @else
                             No label
                           @endif
                           <br />
                     @endif
               @if($detail->category_id==11)
                 @if($detail->bun_id!=null || $detail->bun_id!=0)
                 {{$detail->bun->name}},
                 @endif
                 @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                   <b>{{$detail->grillsauce->name}}</b><br />
                 @endif
                 @if($detail->veggies!=null || $detail->veggies!=0)
                   {{veggiesName_price($detail->veggies)}} <br />
                 @else
                   No toppings
                 @endif
                 @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                    {{$detail->cheese->name}}@if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                     <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span>
                     @endif
                 @else
                   No cheese
                 @endif<br />
                 @if($detail->sauce!=null || $detail->sauce!=0)
                 {{sauceName($detail->sauce)}}
                 @else
                   No sauce
                 @endif<br />
                 @if($detail->combo_id!=null || $detail->combo_id!=0)
                   <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                 @else
                   No combo, <br />
                 @endif
                 @if($detail->can_id!=null || $detail->can_id!=0)
                    @if($detail->can!=null)
                     <span >Can: </span>{{$detail->can->name}}
                     @endif
                 @endif<br />
                 @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                   <b>{{$detail->special_instrcution}}</b>
                 @else
                   No instructions
                 @endif<br />
                 @if($detail->label!=null || $detail->label!='')
                   Label: {{$detail->label}}
                 @else
                   No label
                 @endif
                 <br />
               @endif
                @if($detail->category_id==12)
                     <!-- $a='Rice'; -->
                     @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                       <b>{{$detail->grillsauce->name}}</b><br />
                     @endif
                     @if($detail->beans_id!=null || $detail->beans_id!=0)
                       {{$detail->beans->name}}
                     @else
                       No beans
                     @endif<br />
                     @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                         {{$detail->salsa->name}}
                     @else
                       No salsa
                     @endif<br />
                     @if($detail->veggies!=null || $detail->veggies!=0)
                       {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                     @else
                       No toppings
                     @endif
                     <br />
                     @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                       {{$detail->cheese->name}} @if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                         <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span> @endif<br />
                     @endif
                     @if($detail->sauce!=null || $detail->sauce!=0)
                       {{sauceName($detail->sauce)}}
                     @else
                       No sauce
                     @endif
                     <br />
                     @if($detail->combo_id!=null || $detail->combo_id!=0)
                       <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                     @else
                       No combo, <br />
                     @endif
                     @if($detail->can_id!=null || $detail->can_id!=0)
                       @if($detail->can!=null)
                         <span >Can: </span> {{$detail->can->name}}
                       @endif
                     @endif<br />
                     @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                       <b>{{$detail->special_instrcution}}</b>
                     @else
                       No instructions
                     @endif<br />
                     @if($detail->label!=null || $detail->label!='')
                       Label: {{$detail->label}}
                     @else
                       No label
                     @endif
                     <br />
               @endif
              @if($detail->category_id==13 || $detail->category_id==14)
                @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                   <b>{{$detail->grillsauce->name}}</b><br />
                 @endif
                 @if($detail->beans_id!=null || $detail->beans_id!=0)
                 {{$detail->beans->name}}<br />
                 @else
                 No beans <br />
                 @endif
                 @if($detail->salsa_id!=null || $detail->salsa_id!=0)
                     {{$detail->salsa->name}}<br />
                 @else
                   No salsa <br />
                 @endif
                 @if($detail->veggies!=null || $detail->veggies!=0)
                   {{pricefor_recieptveggies($detail->veggies, $detail->order_id)}}
                 @else
                    No toppings
                 @endif<br />
                 @if($detail->cheese_id!=null || $detail->cheese_id!=0)
                    {{$detail->cheese->name}}@if($detail->extra_cheese!=null && $detail->extra_cheese!=0)
                     <span > - 2x {{pricefor_recieptextracheese($detail->order_id, $detail->item_id)}}</span>@endif<br />
                 @else
                   No cheese <br />
                 @endif
                 @if($detail->sauce!=null || $detail->sauce!=0)
                   {{sauceName($detail->sauce)}}
                 @else
                   No sauce
                 @endif<br />
                 @if($detail->combo_id!=null || $detail->combo_id!=0)
                 <b>{{$detail->combo->name}} {{pricefor_recieptcombo($detail->order_id, $detail->combo_id)}}</b>,
                 @else
                   No combo, <br />
                 @endif
                 @if($detail->can_id!=null || $detail->can_id!=0)
                    @if($detail->can!=null)
                      <span >Can: </span> {{$detail->can->name}}
                    @endif
                 @endif<br />
                 @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                   <b>{{$detail->special_instrcution}}</b>
                 @else
                   No instructions
                 @endif<br />
                 @if($detail->label!=null || $detail->label!='')
                   Label: {{$detail->label}}
                 @else
                   No label
                 @endif
                 <br />
              @endif

              @if($detail->category_id==15)
                @if($detail->veggies!=null || $detail->veggies!=0)
                  <span class='greytext'>Toppings:</span>  {{veggiesName_price($detail->veggies)}} <br>
                @endif
                @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                  <b>{{$detail->special_instrcution}}</b>
                @else
                  No instructions
                @endif<br />
                @if($detail->label!=null || $detail->label!='')
                  Label: {{$detail->label}}
                @else
                  No label
                @endif
                <br />
              @endif
              @if($detail->category_id==16)
                @if($detail->veggies!=null || $detail->veggies!=0)
                  <span class='greytext'>Toppings:</span>  {{veggiesName_price($detail->veggies)}} <br>
                @endif
                @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                  <span class='greytext'>Grill sauce:</span> {{$detail->grillsauce->name}}<br>
                @endif
                @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                  <b>{{$detail->special_instrcution}}</b>
                @else
                  No instructions
                @endif<br />
                @if($detail->label!=null || $detail->label!='')
                  Label: {{$detail->label}}
                @else
                  No label
                @endif
                <br />
              @endif
              @if($detail->category_id==17)
                @if($detail->veggies!=null || $detail->veggies!=0)
                  <span class='greytext'>Toppings:</span>{{veggiesName_price($detail->veggies)}}<br>
                @endif
                @if($detail->grill_sauce_id!=null || $detail->grill_sauce_id!=0)
                  <span class='greytext'>Grill sauce:</span> {{$detail->grillsauce->name}}<br>
                @endif
                @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                  <b>{{$detail->special_instrcution}}</b>
                @else
                  No instructions
                @endif<br />
                @if($detail->label!=null || $detail->label!='')
                  Label: {{$detail->label}}
                @else
                  No label
                @endif
                <br />
              @endif
              @if($detail->category_id==18)
                @if($detail->special_instrcution!=null || $order_summarie_detail->special_instrcution!='')
                  <b>{{$detail->special_instrcution}}</b>
                @else
                  No instructions
                @endif<br />
                @if($detail->label!=null || $detail->label!='')
                  Label: {{$detail->label}}
                @else
                  No label
                @endif
                <br />
              @endif
 <!-- end     -->
             </td>
             <td>
               ${{decimal_limit($detail->amount)}}
             </td>
           </tr>
           <?php   $i++ ?>
         @endforeach
           <tr style="border-top:thin solid grey !important; padding-top:40px;">
<td style="padding-top:15px;"></td>
             <td class="lefttext" style="padding-top:15px;">
               Sub Total             </td>
             <td  style="padding-top:15px;">
                ${{orders_amount_total_for_reciept($order_id)}}
             </td>
           </tr>
           <tr >
<td></td>
             <td class="lefttext">
               Discount
             </td>
             <td >
               (-)${{item_discount($order_id)}}
             </td>
           </tr>
           @if(delivery_charge_for_reciept($order_id)!='not valid')
           <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
               <td class="lefttext">
                 Delivery charges
               </td>
               <td >
                 ${{delivery_charge_for_reciept($order_id)}}
               </td>
             </tr>
           @endif
           <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
             <td class="lefttext">
               Taxable Amount
             </td>
             <td>
                ${{item_subtotal($order_id)}}
             </td>
           </tr>
           <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
             <td class="lefttext">
               HST (13%)
             </td>
             <td >
               ${{item_tax($order_id)}}
             </td>
           </tr>
            @if(points_redeemed($order_id)>0)
              <tr style="vertical-align:top !important; text-align: left !important;">
                <td></td>
                <td class="lefttext">
                  Points redeemed ({{ points_debit($order_id) }})
                </td>
                <td >
                (-)${{points_redeemed($order_id)}}
                </td>
             </tr>
            @endif
           <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
             <td class="lefttext">
               Tip
             </td>
             <td >
             ${{item_tip($order_id)}}
             </td>
           </tr>
           <tr class="total">
<td></td>
             <td class="lefttext">
               <b>Grand Total (Amount payable)</b>
             </td>
             <td >
               ${{$order_summarie_detail->payableamount}}
             </td>
           </tr>
         </table>
      </div>
