<div class="order-summary col-lg-3" id="order-summary-div">
<h4>Order summary</h4>
   <input type="hidden" id="token" value="{{ csrf_token() }}">
    {{csrf_field()}}
  <div class="thumbnail nopadding summary">
         <input type="hidden" value="{{$setordertype}}" class="ordertype" name="ordertype" id="ordertype">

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
            @if($setordertype==3)
              <span class="activecolor"> Dine-in</span>
            @else
              <span class="activecolor"> Take-out</span>
            @endif
            <!-- <label class="switch">
              <input type="checkbox" class="ordertype_checkbox"
                @if ($setordertype == 3) unchecked
                @else
                  checked
              @endif>
              <div class="slider round"></div>
            </label> -->
            <!-- <span class="pickuptoggle {{$setordertype==4 ?'activecolor':null}}"><span class="glyphicon glyphicon-shopping-cart"></span> Take-out</span> -->
            <!-- <p class="smalltext">You can select the time of pickup and location during checkout</p> -->
        </div>
        @if($deliverychargeappear!=null)
          <table class="table table-hover">
            <tr>
              <th>Item</th>
              <th class="quantity">Qty</th>
              <th class="pricecolumn">Price</th>
            </tr>

            @foreach($productdatas as $productdata)
              <input type="hidden" value="$productdata" class="itemcount"/>
            <tr>
              <td><span class="productcatsidebar">
                {{$productdata->category->category_name}}:</span><br>{{$productdata->itemName->item_name}}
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
                <span class="label label-default selforder_modal_edit" id="{{$productdata->label=='Free item'?'freeitem':null}}" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">Edit item</span>
                  <input type="hidden" value="{{$productdata->category_id}}" name="cat_id">
                  <input type="hidden" value="{{$productdata->item_id}}" name="item_id">
                  <input type="hidden" value="{{$productdata->id}}" name="unique_id">
              </td>
              <td class="quantity">
                <div class="quantitybox sidebarquantity">
                @if ($productdata->label!='Free item')
                  <span class="glyphicon glyphicon-minus-sign pointer minusbtn"></span>
               @else
               @endif
                  <input type="number" disabled min="1" class="form-control " value="{{$productdata->quantity}}">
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
              <td>$<span class="summaryitem_amount">{{$productdataamount}}</span>
                @if ($productdata->label!='Free item')
                  <input type="hidden"  value ="{{$productdata->id}}"> <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete_product_item"></span>
                @else
                @endif
                </td>
            </tr>
          @endforeach
          </table>
      @else
            <div class="noitem"><h5> No Items Added</h5></div>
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
            <br>
            <table class="table noborder">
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
              <tr>
                <td> Sub Total</td>
                <td>$<span class="subtotal_amount">{{$subtotal}}</span></td>
              </tr>
              @if($discountval!=0)
                <tr class="gotoffer">
                    <td>Discount</td>
                    <td><span class="gotoffer">(-)${{$discountval}}</span></td>
                </tr>
              @else
                <div class='gotoffer alert alert-danger' hidden="true">
              @endif
              <td>Taxable Amount</td>
              @if($discountval!=0)
                <td>$<span class="subtotal_amount taxable_amount">{{$taxable_amount}}</span></td>
              @else
                <td>$<span class="subtotal_amount taxable_amount">{{decimal_limit($subtotal)}}</span></td>
              @endif
            </tr>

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
              <?php
                $grand_total=decimal_limit($grand_total);
              ?>
              @if($discountval!=0)
                <td><b>$<span class="grandtotal">{{$grandtotal}}</span></b></td>
              @else
                <td><b>$<span class="grandtotal">{{decimal_limit($grand_total)}}</span></b></td>
              @endif
            </tr>
          </table>

        <div class="order-summary-checkout">
          @if($grand_total <= 1)
            <span class="btn btn-default pickupminimumalert">CHECKOUT <span class="glyphicon glyphicon-forward"></span></span>
          @else
              <a href="/selforder/selfordercheckout" class="btn btn-warning">CHECKOUT <span class="glyphicon glyphicon-forward"></span></a>
          @endif
        </div>
        </div>
      </div>
    </div>
<!-- </form> -->

  @include('modal.summarie-modal')

</div>
</div>
