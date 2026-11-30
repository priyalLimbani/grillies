<div class="order-summary col-lg-3"  id="order-summary-div">
<h4>Order summary</h4>
   <input type="hidden" id="token" value="{{ csrf_token() }}">
<!-- <form action="/checkout" method="get">
    {{csrf_field()}} -->

  <div class="thumbnail nopadding summary">
         <input type="hidden" value="{{$setordertype}}" class="ordertype">
         @if($setordertype==null)
            <script type="text/javascript">
                $(window).on('load',function(){
                    $('#deliveryTypeModal').modal({
                      backdrop: 'static',
                      keyboard: false
                     },'show');
                });
            </script>
         @endif
        <div class="deliverymethod">
           <span class="deliverytoggle {{$setordertype==1 ?'activecolor':null}}"><span class="glyphicon glyphicon-send"></span> Delivery</span>
            <label class="switch">
              <input type="checkbox" class="ordertype_checkbox"  data-toggle="modal" data-target="#summariemodal"
                @if ($setordertype == 1) unchecked
                @else
                  checked
              @endif>
              <div class="slider round"></div>
            </label>
            <span class="pickuptoggle {{$setordertype==2 ?'activecolor':null}}"><span class="glyphicon glyphicon-shopping-cart"></span> Pick-up</span>
            <!-- <p class="smalltext">You can select the time of pickup and location during checkout</p> -->
            @if($setordertype==1)
              <div class="s"><h6>Current Delivery Time: {{$deliverytime}}</h6></div>
            @else
              {{--<div class="s"><h6>Current Pickup Time: {{$deliverytime}}</h6></div>--}}
            @endif
        </div>
        @if($deliverychargeappear!=null)
          <table class="table table-hover ordersummarietable">
            <tr>
              <th>Item</th>
              <th class="quantity">Qty</th>
              <th class="pricecolumn">Price</th>
            </tr>

            @foreach($productdatas as $productdata)
                <input type="hidden" value="$productdata" class="itemcount"/>
            <tr>
              <td><span class="productcatsidebar"> {{$productdata->category->category_name}}:</span><br>{{$productdata->itemName->item_name}}
                @if($productdata->category_id==18 || $productdata->category_id==9)
                  @if($productdata->category_id==18)
                    ({{extraitemname($productdata->extra_id)}})<br />
                  @else
                    @if($productdata->can_id!=null && $productdata->can_id!=0)
                      ({{$productdata->can->name}})<br />
                    @endif
                  @endif
                @else
                  <br />
                @endif
                  <span class="label label-default modal_edit" id="{{$productdata->label=='Free item'?'freeitem':null}}"  data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Edit item</span>
                  <input type="hidden" value="{{$productdata->category_id}}" name="cat_id" class="catid">
                  <input type="hidden" value="{{$productdata->item_id}}" name="item_id" class="itemid">
                  <input type="hidden" value="{{$productdata->id}}" name="unique_id" class="uniqueid">
              </td>
              <td class="quantity">
                <div class="quantitybox">
                  @if($productdata->label!='Free item')
                    <span class="glyphicon glyphicon-minus-sign pointer minusbtn"></span>
                  @else
                  @endif
                  <input type="number" disabled min="1" class="form-control "value="{{$productdata->quantity}}">
                  @if($productdata->label!='Free item')
                    <span class="glyphicon glyphicon-plus-sign pointer plusbtn"></span>
                  @else
                  @endif
                  <input type="hidden" value="{{$productdata->id}}" name="unique_id">
                  <input type="hidden" value="{{$productdata->temp_id}}" name="item_id">
                </div>
              </td>
              <?php $productdataamount= $productdata->amount;
              $productdataamount = decimal_limit($productdataamount);?>
              <td>
                $<span class="summaryitem_amount">{{$productdataamount}}</span>
                @if($productdata->label!='Free item')
                  <input type="hidden"  value ="{{$productdata->id}}"> <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_product_item"></span></td>
                @else
                @endif
            </tr>
          @endforeach
          </table>
          {{--if dealtype='
          ' start--}}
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
      @else
            <div class="noitem"><h5> No Items Added </h5></div>
      @endif
      <div class="subtotalcontainer">
        <div class="subtotal subtotaldesign" id="subtotal">

          @if(\Cookie::get('discount')==null || \Cookie::get('discount')=='')
              <span class="dealcodedesign dealcode pointer" href="javascript:void(0)">Have promo code?</span>
          @else
              <span class=gotoffer>
                <div class="alert alert-success">
                  Coupon '{{couponcode()}}' Applied Succesfully
                  <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_offer"></span>
                </div>
            </span>
          @endif
            <div class="dealcodediv" hidden="true">

              <label for="dealcodebox">Promo code</label>
                <div class="input-group col-lg-16">
                  {{-- <span class="input-group-addon"><span class="fa fa-offer"></span></span> --}}
                  <input type="text" name="dealcodebox" class="form-control dealcodebox" value="{{@old('dealcodebox')}}" placeholder="Promo code" />
                  <span class="input-group-btn">
                    <button class="btn btn-success dealcodebutton" type="submit">Apply</button>
                  </span>
                </div>
<br>
            </div>
            <br>
          <table class="table noborder">
            <tr>
              <td>Sub Total</td>
              <td>$<span class="subtotal_amount">{{decimal_limit($subtotal)}}</span></td>
            </tr>
            @if($discountval!=0)
              <tr class="gotoffer">
                  <td>Discount</td>
                  <td><span class="gotoffer">(-)${{$discountval}}</span></td>
              </tr>
            @else
              <div class='gotoffer alert alert-danger' hidden="true">
            @endif
            @if($setordertype==1)
              <tr>
                <td>Delivery charges</td>
                <td>
                  @if(dealtype(\Cookie::get('promocode'))=='freedelivery')
                    $<span class="deliverycharges">0</span>
                  @else
                    $<span class="deliverycharges">{{$delivery_charges}}</span>
                  @endif
                </td>
              </tr>
            @endif
          <tr>
            <td>Taxable Amount</td>
            @if($discountval!=0)
              <td><span class="subtotal_amount taxable_amount">${{$taxable_amount}}</span></td>
            @else
              <td><span class="subtotal_amount taxable_amount">
                  <?php $taxable_amount=$subtotal+$delivery_charges?>
                ${{decimal_limit($taxable_amount)}}</span></td>
            @endif
          </tr>
        <?php
          $grand_total=number_format($grand_total, 2, '.', '');
        ?>
          <tr>
            <td>HST (13%)</td>
            @if($discountval!=0)
              <td><span class="tax">{{$hst}}</span></td>
            @else
              <td>$<span class="tax">{{decimal_limit($tax)}}</span></td>
            @endif
          </tr>

          <tr>
            <td><b>Grand Total</b></td>
            @if($discountval!=0)
              <td><b>$<span class="grandtotal">{{$grandtotal}}</span></b></td>
            @else
              <td><b>$<span class="grandtotal">{{decimal_limit($grand_total)}}</span></b></td>
            @endif
          </tr>
        </table>
      <div class="order-summary-checkout" id="order-summary-checkout">
      @if($grand_total < minimum_orderamount() && $setordertype==1)
        <div class="alert alert-warning centertext">
          <?php $deliveryminimum=decimal_limit($deliveryminimum);?>
          Please add ${{$deliveryminimum}} more to meet the delivery minimum.
        </div>
        <span class="btn btn-default minimumalert" >CHECKOUT <span class="glyphicon glyphicon-forward"></span></span>
      @elseif($grand_total <= 1 && $setordertype==2)
        <div class="alert alert-warning centertext">
          Please add a product to meet the delivery minimum.
        </div>
        <span class="btn btn-default pickupminimumalert">CHECKOUT <span class="glyphicon glyphicon-forward"></span></span>
      @else
      <!-- <button type="submit" class="btn btn-warning" role="button">CHECKOUT <span class="glyphicon glyphicon-forward"></span></button> -->
      <a href="/checkout" class="btn btn-warning">CHECKOUT <span class="glyphicon glyphicon-forward"></span></a>
      @endif
      </div>
        </div>
      </div>
    </div>
<!-- </form> -->
       @include('modal.summarie-modal')
</div>
</div>
