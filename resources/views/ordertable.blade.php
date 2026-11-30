<div class="confirmsubtotal">
      <input type="hidden" id="token" value="{{ csrf_token() }}">
      <div class="col-lg-5 nopadding">
        <label for="nameyourorder">Name this order, so you can order it again (Optional) </label>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-cutlery"></span></span>
          <input type="text" class="form-control" id="nameyourorder" name="nameyourorder" placeholder="Order name: Eg. Lunch with Mom" aria-describedby="basic-addon1">
        </div>
        <br>
              <input type="hidden" class="address_id" name="address_id">
      </div>
      <div class="pull-right">
      <a href="order-online">
        <button type="button" class="btn btn-success pull-right add-more-button">
          <span class="glyphicon glyphicon-plus"></span> Add more items
        </button>
      </a>
      </div>
      <table class="table table-hover table-responsive table-bordered confirm-order-table">
        <tr>
          <th>S.No.</th>
          <th>Item</th>
          <th>Quantity</th>
          <th class="pricecolumn" colspan="2">Price</th>
        </tr>
        <?php $i=1 ?>
      @foreach($products as $product)
          <input type="hidden" value="$product" class="itemcount"/>
        <tr>
          <td>{{$i}}</td>
          <td class="lefttext">
            <b><span class="productcatsidebar"> {{$product->category->category_name}}:</span><br>{{$product->itemName->item_name}}</b>
            <p class="descriptionpara">
              <span class="greytext">Label:</span> {{$product->label}}<br>
              @if($product->category_id==1)
                      @if($product->bun_id!=null && $product->bun_id!=0)
                        <span class='greytext'>Bun:</span> {{$product->bun->name}}<br>
                      @endif
                      @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                        <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                      @endif
                      @if($product->filling!=null && $product->filling!=0)
                        <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                      @endif
                      @if($product->cheese_id!=null && $product->cheese_id!=0)
                        <span class='greytext'>Cheese:</span> {{$product->cheese->name}}
                        @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                          <span class='greytext'>-2x<br>
                        @endif
                        <br>
                      @endif
                      @if($product->veggies!=null && $product->veggies!=0)
                        <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                      @endif
                      @if($product->sauce!=null && $product->sauce!=0)
                        <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                      @endif
                      @if($product->combo_id!=null && $product->combo_id!=0)
                        <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                      @endif
                      @if($product->can_id!=null && $product->can_id!=0)
                        <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                      @endif
              @endif
              @if($product->category_id==2)
                  <!--   $a='Burrito Tortilla'; -->
                  @if($product->tortilla_id!=null && $product->tortilla_id!=0)
                    <span class='greytext'>Burrito Tortilla:</span> {{$product->burrito->name}} <br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif<br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==3)
           <!--          $a='Taco Tortilla'; -->
                 @if($product->tortilla_id!=null && $product->tortilla_id!=0)
                    <span class='greytext'>Burrito Tortilla:</span> {{$product->taco->name}} <br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif<br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==4)
                    <!-- $a='Salad'; -->
                  @if($product->salad_id!=null && $product->salad_id!=0)
                    <span class='greytext'>Salad:</span> $product->salad->name<br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif<br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==5)
                    <!-- $a='Rice'; -->
                  @if($product->rice!=null && $product->rice!=0)
                    <span class='greytext'>Rice:</span> {{$product->rice}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif<br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==6)
                    <!-- $a='Sides'; -->
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Size:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
              @endif
              @if($product->category_id==7)
                  <!--   a='Sides2'; -->
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Size:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->protein!=null && $product->protein!=0)
                    <span class='greytext'>protein:</span> {{$product->proteinname->name}}<br>
                  @endif
              @endif
              @if($product->category_id==8)
                   <!-- $a='Sides3'; -->
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Size:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->dipping_sauce!=null && $product->dipping_sauce!=0)
                    <span class='greytext'>Dipping sauce:</span> {{$product->dippingsauce->name}}<br>
                  @endif
              @endif
              @if($product->category_id==9)
                    {{-- $a='drink1'; --}}
                    @if($product->item_id==31)
                      @if($product->lemonade_id!=null && $product->lemonade_id!=0)
                        <span class='greytext'>Size:</span> {{$product->lemonade->name}} <br>
                      @endif
                    @else
                      @if($product->itemsize!=null && $product->itemsize!=0)
                        <span class='greytext'>Size:</span> {{$product->itemsize}} <br>
                      @endif
                    @endif
              @endif
              @if($product->category_id==10)
                    <!--$a='drink2';-->
                     @if($product->itemsize!=null && $product->itemsize!=0)
                        <span class='greytext'>Size:</span> {{$product->itemsize}} <br>
                      @endif
                    @if($product->fruit_topping!=null && $product->fruit_topping!=0)
                        <span class='greytext'>Topping:</span>{{fruitName($product->fruit_topping)}}<br>
                    @endif
                    @if($product->icecream!=null && $product->icecream!=0)
                    <span class='greytext'>Ice cream:</span> {{$product->icecreamname->name}}<br>
                    @endif
              @endif
              @if($product->category_id==11)
                      @if($product->protein!=null && $product->protein!=0)
                        <span class='greytext'>protein:</span> {{$product->proteinname->name}}<br>
                      @endif
                      @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                        <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                      @endif
                      @if($product->filling!=null && $product->filling!=0)
                        <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                      @endif
                      @if($product->cheese_id!=null && $product->cheese_id!=0)
                        <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                          <span class='greytext'>-2x</span> <br>
                        @endif<br>
                      @endif
                      @if($product->veggies!=null && $product->veggies!=0)
                        <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                      @endif
                      @if($product->sauce!=null && $product->sauce!=0)
                        <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                      @endif
                      @if($product->combo_id!=null && $product->combo_id!=0)
                        <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                      @endif
                      @if($product->can_id!=null && $product->can_id!=0)
                        <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                      @endif
              @endif
               @if($product->category_id==12)
                    <!-- $a='Rice'; -->
                  @if($product->protein!=null && $product->protein!=0)
                    <span class='greytext'>protein:</span> {{$product->proteinname->name}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==13 || $product->category_id==14)
                    <!-- $a='Salad'; -->
                  @if($product->protein!=null && $product->protein!=0)
                    <span class='greytext'>protein:</span> {{$product->proteinname->name}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null && $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null && $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? '1x' : $product->filling}} <br>
                  @endif
                  @if($product->cheese_id!=null && $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span> <br>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null && $product->veggies!=0)
                    <span class='greytext'>Veggies:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null && $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null && $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null && $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null && $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null && $product->can_id!=0)
                    <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                  @endif
              @endif
              @if($product->category_id==18)
                @if($product->extra_id!=null)
                  <span class='greytext'>Extra Item: </span>{{extraitemname($product->extra_id)}}<br>
                @endif
              @endif

  <input type="hidden" value="{{$checkorder_type}}" name="ordertype" class="ordertype">
<!-- end     -->
          @if($product->special_instrcution!=null && $product->special_instrcution!='')
            <span class='greytext'>Instructions:</span> {{$product->special_instrcution}} <br>
          @endif
            <span class="label label-default modal_edit" id="{{$product->label=='Free item'?'freeitem':null}}"  data-toggle="modal" data-target="#myModal">Edit item</span>
              <input type="hidden" value="{{$product->category_id}}" name="cat_id" class="cat_id">
              <input type="hidden" value="{{$product->item_id}}" name="item_id" class="item_id">
              <input type="hidden" value="{{$product->id}}" name="unique_id" class="unique_id">
              <input type="hidden" value="{{$product->temp_id}}" name="temp_id" class="temp_id">
            </p>
          </td>
          <td>
            <div class="nopadding quantitybox">
              <span class="input-group">
              @if($product->label!='Free item')
                <span class="input-group-btn confirm-minus">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-minus "></span></button>
                </span>
              @else
              @endif
                <input type="number" disabled min="1" class="form-control" value="{{$product->quantity}}">
             @if($product->label!='Free item')
                <span class="input-group-btn confirm-plus">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-plus "></span></button>
                </span>
            @else
            @endif
              </span>
            </div>
          </td>
          <td class="amount-box">
            <?php $productamount= $product->amount;
            $productamount = decimal_limit($productamount);?>
            <span class="amount">{{$productamount}}</span>
            <input type="hidden"  value ="{{$product->id}}">
            <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_product_item"></span>
          </td>
        </tr>
      <?php   $i++ ?>
      @endforeach
      <input type="hidden" value={{$i}} class="yes">
{{--for offer start --}}
      <tr>
         <td></td>
         <td class="lefttext" colspan="2">
           <?php $discountval=\Cookie::get('discount') ?>
           @if(\Cookie::get('promocode')!=null)
                 @if(dealtype(\Cookie::get('promocode'))=='freeitem')
                   <?php $discountval=basepriceforfreeitem(\Cookie::get('discount'))?>
                 @else
                 @endif
         {{--if dealtype='freeitem' end--}}
         {{--if dealtype='freeitem' start--}}
                 @if(dealtype(\Cookie::get('promocode'))=='percentoff')
                   <?php $discountval=($subtotal*$discountval)/100; ?>
                 @else
                 @endif
         {{--if dealtype='freeitem' end--}}
         {{--if dealtype='freeitem' start--}}
                 @if(dealtype(\Cookie::get('promocode'))=='freedelivery')
                 <?php $discountval = $delivery_charges ?>
                 @else
                 @endif
         {{--if dealtype='freeitem' end--}}
           @else
           @endif
             @if(\Cookie::get('discount')==null || \Cookie::get('discount')=='')
                 <span class="dealcodedesign dealcode pointer" href="javascript:void(0)">Have promo code?</span>
             @else
               <div class="alert alert-success">
                 Coupon '{{couponcode()}}' Applied Succesfully
                 <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_offer"></span>
               </div>
             @endif
             <br>
               <div class="dealcodediv" hidden="true">
                 {{-- <input type="text" class="dealcodebox">
                 <input type="button" class="dealcodebutton" value="Apply"> --}}
                 <label for="dealcodebox">Promo code</label>
                   <div class="input-group col-lg-16">
                     {{-- <span class="input-group-addon"><span class="fa fa-offer"></span></span> --}}
                     <input type="text" name="dealcodebox" class="form-control dealcodebox" value="{{@old('dealcodebox')}}" placeholder="Promo code" />
                     <span class="input-group-btn">
                       <button class="btn btn-success dealcodebutton" type="submit">Apply</button>
                     </span>
                   </div>
                   <br><br>
                </div>
                     <div class='gotoffer alert alert-danger' hidden="true">

         </td>
         <td class="norightborder" colspan="2">
           <div class="discountamountdiv">
             <?php $discountval=decimal_limit($discountval); ?>
               @if($discountval!='' || $discountval!=null)
                  (-) ${{$discountval}}
               @else
                  (-) $0
               @endif
           </div>
         </td>
      </tr>

{{--for offer end--}}
        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            Sub Total
          </td>
          <td class="norightborder" colspan="2">
              @if($discountval!='' && $discountval!=null)
                $<span class="order_amount subtotal_amount"><?php $amountafterdiscount =$subtotal-$discountval ?>{{$amountafterdiscount}} </span>
              @else
                $<span class="order_amount subtotal_amount">{{$subtotal}}</span>
              @endif
          </td>
        </tr>
        @if($discountval!=0)
          <tr class="gotoffer">
              <td></td>
              <td class="lefttext" colspan="2">Discount</td>
              <td class="norightborder" colspan="2"><span class="gotoffer">(-)${{$discountval}}</span></td>
          </tr>
        @else
        @endif
           <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            Delivery Charge
          </td>
          <td class="norightborder" colspan="2">
            <span class="delivery_charge deliverycharges">{{$delivery_charges}}</span>
            <input type="hidden" value=" deliverycharges{{$subtotal}}" name="subtotal">
          </td>
        </tr>
        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            HST (13%)
          </td>
          <td class="norightborder" colspan="2">
               @if($discountval!='' && $discountval!=null)
                 $<span class="tax">
                    @php 
                    $taxafterdiscount=((($subtotal-$discountval+$delivery_charges)*13)/100)
                    $taxafterdiscount=decimal_limit($taxafterdiscount);
                    @endphp
                    @php($hiddentaxval=$taxafterdiscount)
                  {{$taxafterdiscount}}</span>
               @else
                 @php($hiddentaxval=$tax)
                 $<span class="tax">{{$tax}}</span>
               @endif
               <input type="hidden" value="{{$hiddentaxval}}" name="tax">
          </td>
        </tr>
        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            Tip
          </td>
          <td class="norightborder" colspan="2">
                <input type="hidden" value="
                @if($discountval!='' && $discountval!=null)
                  <?php $grandtotalafterdiscount= $amountafterdiscount+$taxafterdiscount;?>{{$grandtotalafterdiscount}}
                @else
                  {{$grand_total}}
                @endif
               ">
            <select class="form-control tip" name="tip">
              <option>0</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
              <option>6</option>
              <option>7</option>
              <option>8</option>
              <option>9</option>
              <option>10</option>
            </select>
          </td>
        </tr>
        <tr class="total">
          <td></td>
          <td class="lefttext" colspan="2">
            Grand Total (Amount payable)
          </td>
          <td class="norightborder" colspan="2">
                @if($discountval!='' && $discountval!=null)
                  $<span class="grand_total grandtotal"><?php $grandtotalafterdiscount= $amountafterdiscount+$taxafterdiscount; ?>{{$grandtotalafterdiscount}}</span>
                @else
                  $<span class="grand_total grandtotal">{{$grand_total}}</span>
                @endif
                <input type="hidden" value="
                  @if($discountval!='' && $discountval!=null)
                    <?php $grandtotalafterdiscount=$amountafterdiscount+$taxafterdiscount;?>{{$grandtotalafterdiscount}}
                  @else
                    {{$grand_total}}
                  @endif
                "name="grand_total">
                <input type="hidden" value="{{$checkorder_type}}">
          </td>
        </tr>
      </table>
      <div>
        <button class="btn btn-success uppercase fullwidth confirmorder" type="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">Place order <span class="glyphicon glyphicon-forward"></span></button>
      </div>
</div>
