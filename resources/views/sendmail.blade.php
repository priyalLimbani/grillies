<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Grillies Order Receipt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

</head>
<body>
          <table class="table table-hover table-responsive table-bordered confirm-order-table receiptordertable" style="border-collapse: collapse; width:340px; font-family: Calibri, Arial, Helvetica, sans-serif">

          <tr>
          	<td colspan="3" style="padding-bottom:20px;">
          		 Order#: {{$order_summarie_detail->transaction !=null ? $order_summarie_detail->transaction->ReceiptId : 'NA'}}
               @if($order_summarie_detail->is_orderby_manager==1)
                     <span class="label label-primary">M</span>
                 @endif
              <br />
            </td>
          </tr>
        </table>
        <table class="table table-hover table-responsive table-bordered confirm-order-table receiptordertable" style="border-collapse: collapse; width:340px; font-family: Calibri, Arial, Helvetica, sans-serif">
          <tr>
            <td style="padding:10px; background:#000000; color:white; text-transform: uppercase; font-size: 150%; font-weight: bold;">
              <span class="label label-default highlighed_ordertype">{{reciept_highlighted_ordername($order_summarie_detail->order_type_id)}}</span>
            </td>
            <td style="padding: 10px 10px 10px 0px; background:#000000; color:white; font-size:100%; text-align:right;">
              <span style="display:inline-block;">
                @if($order_summarie_detail->user_id!=null || $order_summarie_detail->user_id!='' )
                    <?php $userrank=userrank($order_summarie_detail->user_id) ?>
                    {{$userrank[0]}} ({{$userrank[1]}})<br />
                @endif
              </span>
            </td>
          </tr>
        </table>
        <table class="table table-hover table-responsive table-bordered confirm-order-table receiptordertable" style="border-collapse: collapse; width:340px; font-family: Calibri, Arial, Helvetica, sans-serif">
          <tr style="border-bottom: thin solid grey;">
            <td colspan="3" style="padding-bottom:20px;">
              <br>
              @if($order_summarie_detail->order_type_id=='1')
                <b>
                  @if($order_summarie_detail->address!=null || $order_summarie_detail->address!='')
                  {{$order_summarie_detail->address->name}}
                  @else
                  @endif
                </b><br />
                {{$order_summarie_detail->address->company_apartment}} <br />
                {{$order_summarie_detail->address->street}}<br />
                {{$order_summarie_detail->address->city_provience}}  {{$order_summarie_detail->address->postal_code}} <br />
                <b>Mobile:</b> {{$order_summarie_detail->address->mobile_no}}<br />
                <b>Buzzer code:</b> {{$order_summarie_detail->address->buzzer_code}}<br />
                            @if($order_summarie_detail->order_type_id=='1' )
                              <b>Delivery instructions:</b> {{$order_summarie_detail->address->delivery_instrcution}}<br />
                            @else
                              <br/>
                            @endif
<b>Delivery:</b> {{Carbon::parse($order_summarie_detail->delivery_time)->toDayDateTimeString()}}<br />
                @elseif($order_summarie_detail->order_type_id=='2')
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
                <b>Name: </b>{{$order_summarie_detail->name}}<br>
                <b>Mobile: </b> {{$order_summarie_detail->phone_no}}<br>
                <b>Dinein</b>
                @else
                <b>Name: </b>{{$order_summarie_detail->name}}<br>
                <b>Mobile: </b> {{$order_summarie_detail->phone_no}}<br>
                <b>Takeaway</b>
                @endif
<br>
                  <b>Payment mode:</b> {{$order_summarie_detail->payment_mode}}<br />
                  @if($enc_cardnumber!='')
                  <b>Card number:</b> {{$enc_cardnumber}}<br />
                  @endif
                   <b>Restaurant</b>: 
                  <span class="label label-primary">{{$order_summarie_detail->restaurant->shortname}}</span>
                  <br />
                  {{-- Timestamp: {{$order_summarie_detail->created_at->toDayDateTimeString()}} --}}
          	</td>
          </tr>
            <tr style="vertical-align:top !important; text-align: left !important;">
              <th colspan="2" style="padding: 10px 0px;"><b>Item</b></th>
              <th class="pricecolumn" style="padding: 10px 0px;"><b>Price</b></th>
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
              <td style="padding-top:15px;">
                Sub Total
              </td>
              <td class="norightborder" style="padding-top:15px;">
                 ${{orders_amount_total_for_reciept($order_id)}}
              </td>
            </tr>
            <tr >
<td></td>
              <td class="lefttext">
                Discount
              </td>
              <td class="norightborder">
                (-)${{item_discount($order_id)}}
              </td>
            </tr>
            @if(delivery_charge_for_reciept($order_id)!='not valid')
            <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
                <td class="lefttext">
                  Delivery charges
                </td>
                <td class="norightborder">
                  ${{delivery_charge_for_reciept($order_id)}}
                </td>
              </tr>
            @endif
            <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
              <td class="lefttext">
                Taxable Amount
              </td>
              <td class="norightborder">
                 ${{item_subtotal($order_id)}}
              </td>
            </tr>
            <tr style="vertical-align:top !important; text-align: left !important;">
<td></td>
              <td class="lefttext">
                HST (13%)
              </td>
              <td class="norightborder">
                ${{item_tax($order_id)}}
              </td>
            </tr>
            @if(points_redeemed($order_id)>0)
              <tr style="vertical-align:top !important; text-align: left !important;">
                <td></td>
                <td class="lefttext">
                  Points redeemed({{ points_debit($order_id) }})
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
              <td class="norightborder">
              ${{item_tip($order_id)}}
              </td>
            </tr>
            <tr class="total">
<td></td>
              <td class="lefttext">
                <b>Grand Total (Amount payable)</b>
              </td>
              <td class="norightborder">
                ${{$order_summarie_detail->payableamount}}
              </td>
            </tr>
          </table>
</body>
</html>
