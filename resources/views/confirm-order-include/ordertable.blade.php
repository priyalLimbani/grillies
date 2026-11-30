<div class="confirmsubtotal">

      <input type="hidden" id="token" value="{{ csrf_token() }}">
      <div class="col-lg-5 nopadding">
        <label for="nameyourorder">Name this order, so you can order it again (Optional) </label>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-cutlery"></span></span>
          <input type="text" class="form-control" id="nameyourorder" name="nameyourorder" placeholder="Order name: Eg. Lunch with Mom" aria-describedby="basic-addon1">
        </div>
        <br>
              <input type="hidden" class="address_id" value="{{$addressid!=null?$addressid:null}}"  name="address_id">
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
              @if($product->label!=null)
                <span class="greytext">Label:</span> {{$product->label}}<br>
              @endif
              @if($product->category_id==1)
                      @if($product->bun_id!=null || $product->bun_id!=0)
                        <span class='greytext'>Bun:</span> {{$product->bun->name}}<br>
                      @endif
                      @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                        <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                      @endif
                      @if($product->filling!=null || $product->filling!=0)
                        <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                      @endif
                      @if($product->cheese_id!=null || $product->cheese_id!=0)
                        <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                          <span class='greytext'>-2x</span>
                        @endif<br>
                      @endif
                      @if($product->veggies!=null || $product->veggies!=0)
                        <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                      @endif
                      @if($product->sauce!=null || $product->sauce!=0)
                        <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                      @endif
                      @if($product->combo_id!=null || $product->combo_id!=0)
                        <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                      @endif
                      @if($product->can_id!=null || $product->can_id!=0)
                        @if($product->can!=null)
                         <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                       @endif
                      @endif
              @endif
              @if($product->category_id==2)
                  <!--   $a='Burrito Tortilla'; -->
                  @if($product->tortilla_id!=null || $product->tortilla_id!=0)
                    <span class='greytext'>Tortilla:</span> {{$product->burrito->name}} <br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                  	@if($product->can!=null)
                     <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                   @endif
                  @endif
              @endif
              @if($product->category_id==3)
           <!--          $a='Taco Tortilla'; -->
                 @if($product->tortilla_id!=null || $product->tortilla_id!=0)
                    <span class='greytext'>Taco Tortilla:</span> {{$product->taco->name}} <br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                   @if($product->can!=null)
                     <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                   @endif
                  @endif
              @endif
              @if($product->category_id==4)
                    <!-- $a='Salad'; -->
                  @if($product->salad_id!=null || $product->salad_id!=0)
                    <span class='greytext'>Salad:</span> {{$product->salad->name}}<br
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                    @if($product->can!=null)
                      <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                    @endif
                  @endif
              @endif
              @if($product->category_id==5)
                    <!-- $a='Rice'; -->
                  @if($product->rice!=null || $product->rice!=0)
                    <span class='greytext'>Rice:</span> {{$product->rice}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                    @if($product->can!=null)
                     <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                   @endif
                  @endif
              @endif
              @if($product->category_id==6)
                    <!-- $a='Sides'; -->
                   @if($product->itemsize!=null || $product->itemsize!=0)
                    <span class='greytext'>Size: </span>{{$product->itemsize}}<br>
                  @endif
              @endif
              @if($product->category_id==7)
                  <!--   a='Sides2'; -->
                   @if($product->itemsize!=null || $product->itemsize!=0)
                    <span class='greytext'>Size: </span>{{$product->itemsize}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : $product->filling}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->protein!=null || $product->protein!=0)
                    <span class='greytext'>Protein:</span> {{$product->proteinname->name}}<br>
                  @endif
              @endif
              @if($product->category_id==8)
                   <!-- $a='Sides3'; -->
                    <span class='greytext'>Pieces:</span> 5 pieces<br>
                  @if($product->dipping_sauce!=null || $product->dipping_sauce!=0)
                    <span class='greytext'>Dipping sauce:</span> {{$product->dippingsauce->name}}<br>
                  @endif
              @endif
              @if($product->category_id==9)
                    {{-- $a='drink1'; --}}
                    @if($product->can_id!=null || $product->can_id!=0)
                      @if($product->can!=null)
                       <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                     @endif
                    @endif
                      @if($product->lemonade_id!=null || $product->lemonade_id!=0)
                        <span class='greytext'>Type:</span> {{$product->lemonade->name}} <br>
                      @endif
                      @if($product->itemsize!=null || $product->itemsize!=0)
                        <span class='greytext'>Size:</span> {{$product->itemsize}} <br>
                      @endif
              @endif
              @if($product->category_id==10)
                    <!--$a='drink2';-->
                     @if($product->itemsize!=null || $product->itemsize!=0)
                        <span class='greytext'>Size:</span> {{$product->itemsize}} <br>
                      @endif
                    @if($product->fruit_topping!=null && $product->fruit_topping!=0)
                        <span class='greytext'>Topping:</span>{{fruitName($product->fruit_topping)}}<br>
                    @endif
                    @if($product->icecream!=null || $product->icecream!=0)
                    <span class='greytext'>Ice cream:</span> {{$product->icecreamname->name}}<br>
                    @endif
              @endif
              @if($product->category_id==11)
                      @if($product->bun_id!=null || $product->bun_id!=0)
                        <span class='greytext'>Bun:</span> {{$product->bun->name}}<br>
                      @endif
                      @if($product->protein!=null || $product->protein!=0)
                        <span class='greytext'>Protein:</span> {{$product->proteinname->name}}<br>
                      @endif
                      @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                        <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                      @endif
                      @if($product->filling!=null || $product->filling!=0)
                        <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                      @endif
                      @if($product->cheese_id!=null || $product->cheese_id!=0)
                        <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                          <span class='greytext'>-2x</span>
                        @endif<br>
                      @endif
                      @if($product->veggies!=null || $product->veggies!=0)
                        <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                      @endif
                      @if($product->sauce!=null || $product->sauce!=0)
                        <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                      @endif
                      @if($product->combo_id!=null || $product->combo_id!=0)
                        <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                      @endif
                      @if($product->can_id!=null || $product->can_id!=0)
                       @if($product->can!=null)
                      <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                    @endif
                      @endif
              @endif
               @if($product->category_id==12)
                    <!-- $a='Rice'; -->
                  @if($product->protein!=null || $product->protein!=0)
                    <span class='greytext'>Protein:</span> {{$product->proteinname->name}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}}@if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif <br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                    @if($product->can!=null)
                      <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                    @endif
                  @endif
              @endif
              @if($product->category_id==13 || $product->category_id==14)
                    <!-- $a='Salad'; -->
                  @if($product->protein!=null || $product->protein!=0)
                    <span class='greytext'>Protein:</span> {{$product->proteinname->name}}<br>
                  @endif
                  @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                    <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
                  @endif
                  @if($product->filling!=null || $product->filling!=0)
                    <span class='greytext'>Filling:</span> {{$product->filling=='base_price'? 'Regular Meat' : 'Double Meat'}} <br>
                  @endif
                  @if($product->cheese_id!=null || $product->cheese_id!=0)
                    <span class='greytext'>Cheese:</span> {{$product->cheese->name}} @if($product->extra_cheese!=null && $product->extra_cheese!=0)
                      <span class='greytext'>-2x</span>
                    @endif<br>
                  @endif
                  @if($product->veggies!=null || $product->veggies!=0)
                    <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
                  @endif
                  @if($product->sauce!=null || $product->sauce!=0)
                    <span class='greytext'>Sauce:</span> {{sauceName($product->sauce)}}<br>
                  @endif
                  @if($product->beans_id!=null || $product->beans_id!=0)
                    <span class='greytext'>Beans:</span> {{$product->beans->name}}<br>
                  @endif
                  @if($product->salsa_id!=null || $product->salsa_id!=0)
                    <span class='greytext'>Salsa:</span> {{$product->salsa->name}}<br>
                  @endif
                  @if($product->combo_id!=null || $product->combo_id!=0)
                    <span class='greytext'>Combo:</span> {{$product->combo->name}} <br>
                  @endif
                  @if($product->can_id!=null || $product->can_id!=0)
                    @if($product->can!=null)
                     <span class='greytext'>Can:</span> {{$product->can->name}} <br>
                   @endif
                  @endif
              @endif
            @if($product->category_id==15)
              @if($product->itemsize!=null || $product->itemsize!=0)
                <span class='greytext'>Size: </span>{{$product->itemsize}}<br>
              @endif
              @if($product->veggies!=null || $product->veggies!=0)
                <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
              @endif
            @endif
            @if($product->category_id==16)
              @if($product->itemsize!=null || $product->itemsize!=0)
                <span class='greytext'>Size: </span>{{$product->itemsize}}<br>
              @endif
              @if($product->veggies!=null || $product->veggies!=0)
                <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
              @endif
              @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
              @endif
            @endif
            @if($product->category_id==17)
              @if($product->itemsize!=null || $product->itemsize!=0)
                <span class='greytext'>Size: </span>{{$product->itemsize}}<br>
              @endif
              @if($product->veggies!=null || $product->veggies!=0)
                <span class='greytext'>Toppings:</span> {{veggiesName($product->veggies)}} <br>
              @endif
              @if($product->grill_sauce_id!=null || $product->grill_sauce_id!=0)
                <span class='greytext'>Grill sauce:</span> {{$product->grillsauce->name}}<br>
              @endif
            @endif
            @if($product->category_id==18)
              @if($product->extra_id!=null)
                <span class='greytext'>Extra Item: </span>{{extraitemname($product->extra_id)}}<br>
              @endif
            @endif

  <input type="hidden" value="{{$checkorder_type}}" name="ordertype" class="ordertype">
<!-- end     -->
          @if($product->special_instrcution!=null || $product->special_instrcution!='')
            <span class='greytext'>Instructions:</span> {{$product->special_instrcution}} <br>
          @endif
            <button class="btn btn-default btn-xs modal_edit" id="{{$product->label=='Free item'?'freeitem':null}}"  data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Edit item</button>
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
            @if ($product->label!='Free item')
            <input type="hidden"  value ="{{$product->id}}">
            <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_product_item"></span>
            @else
            @endif
          </td>
        </tr>
      <?php   $i++ ?>
      @endforeach
      <input type="hidden" value={{$i}} class="yes">
{{--for offer start --}}
      <tr>
        <td></td>
        <td class="lefttext" colspan="2">Sub Total</td>
        <td>$<span class="order_amount subtotal_amount">{{$subtotal}}</span></td>
      </tr>
      <tr>
         <td></td>
         <td class="lefttext" colspan="2">
 <?php
   $promocode=\Cookie::get('promocode');
   $dealtype=dealtype($promocode);
   $discountval=\Cookie::get('discount');
 ?>
 <?php
   $discountval=prices_after_discount($promocode, $discountval, $subtotal, $delivery_charges);
   $taxable_amount=taxable_amount($discountval, $subtotal, $delivery_charges);
   $hst=calculate_hst($taxable_amount);
   $grandtotal=grandtotal($taxable_amount, $hst, 0);
 ?>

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
                     </div>
         </td>
         <td class="norightborder" colspan="2">
           <div class="discountamountdiv">
               @if($discountval!='' || $discountval!=null)
                  ${{$discountval}}
               @else
                  (-) $0
               @endif
           </div>
         </td>
      </tr>

{{--for offer end--}}
    @if($checkorder_type==1)
      <tr>
        <td></td>
        <td class="lefttext" colspan="2">
          Delivery Charge
        </td>
        <td class="norightborder" colspan="2">
          @if(dealtype(\Cookie::get('promocode'))=='freedelivery')
            <span class="delivery_charge deliverycharges">$0</span>
          @else
            <span class="delivery_charge deliverycharges">${{$delivery_charges}}</span>
          @endif
          <input type="hidden" value=" deliverycharges{{$subtotal}}" name="subtotal">
        </td>
      </tr>
    @endif
        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            Taxable Amount
          </td>
          <td class="norightborder" colspan="2">
              @if($discountval!='' && $discountval!=null)
                $<span class="order_amount subtotal_amount taxable_amount">{{$taxable_amount}}</span>
              @else
                $<span class="order_amount subtotal_amount taxable_amount">
                  <?php $taxable_amount=$subtotal+$delivery_charges?>
                  {{decimal_limit($taxable_amount)}}</span>
              @endif
          </td>
        </tr>
        @if($discountval!=0)
          <tr class="gotoffer" hidden="true">
              <td></td>
              <td class="lefttext" colspan="2">Discount</td>
              <td class="norightborder" colspan="2"><span class="gotoffer" name="gotoffer">(-)${{$discountval}}</span></td>
          </tr>
        @else
        @endif

        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            HST (13%)
          </td>
          <td class="norightborder" colspan="2">
               @if($discountval!='' && $discountval!=null)
                 <span class="tax"> ${{$hst}}</span>
               @else
                 $<span class="tax">{{decimal_limit($tax)}}</span>
               @endif
               <input type="hidden" value="
                   @if($discountval!='' && $discountval!=null)
                    {{$hst}}
                   @else
                     {{$tax}}
                   @endif
               " name="tax">
          </td>
        </tr>
        <tr>
          <td>{{resetAppliedPoints()}}</td>
          <td class="lefttext" colspan="2">
            <span class="glyphicon glyphicon-fire text-danger"></span> Points redeemed<br> <strong><span class="text-success">(Available: <span class="available_points">{{$available_points}}</span>)</span></strong> <a class="pointer redeemnow_sendotp" hred="javascript:void(0)"><i>Redeem now</i></a>
            <div class="points_redemption_div">
              <div class="input-group col-lg-16">
                <span class="input-group-btn">
                  <input type="number" name="otp_to_redeem" class="form-control otp" value="{{@old('otp')}}" placeholder="OTP" />
                </span>
                <input type="number" name="points_to_redeem" min="{{minimumRedemption()}}" class="form-control points_to_redeem" value="{{@old('points_to_redeem')}}" placeholder="Points to redeem" />
                <span class="input-group-addon">
                  Points
                </span>
                <span class="input-group-btn">
                  <button class="btn btn-success checkoutredeem" type="button">Apply</button>
                </span>
              </div>
              <span class="pointer resendotp disable"><i>Resend OTP</i><span class="removeextra_aftertimeup"> in <span class="resendtimer" id="timeleft">20</span> seconds</span></span>
            </div>
            <br><strong><span class="otpresponse text-danger"></span></strong>
          </td>
          <td class="norightborder" colspan="2">
            (-)$<span class="redeemedamount">0</span> <span class="removeredeemedpoints glyphicon glyphicon-remove-sign text-danger"></span>
          </td>
        </tr>
        <tr>
          <td></td>
          <td class="lefttext" colspan="2">
            Tip<input type="hidden" class="redval" value="{{minimumRedemption()}}">
          </td>
          <td class="norightborder" colspan="2">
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
                @if($discountval!=0)
                  $<span class="grand_total grandtotal">{{$grandtotal}}</span>
                @else
                  $<span class="grand_total grandtotal">
                    <?php $grandtotal=$grand_total?>
                    {{decimal_limit($grandtotal)}}
                  </span>
                @endif
                <input type="hidden" class="grand_total" value="
                @if($discountval!=0)
                    {{$grandtotal}}
                @else
                  <?php $grandtotal=$grand_total?>
                  {{decimal_limit($grandtotal)}}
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
