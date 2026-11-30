@extends('layouts.selforder.master')
@section('maincontent')
<div class="container-fluid">
  <div class="main-container">
@include('layouts.errors')
<br>
<div>@include('flash-message')</div>
    <div class="confirm-order" id="confirm-order">
      <input type="hidden" id="token" value="{{ csrf_token() }}">
@if(Request()->path()=='checkout' && \Cookie::get('temp_order_id')==null)
            <script type="text/javascript">
              window.location.href = "order-online";
            </script>
@endif
      <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true" >
        <!-- <div class="panel panel-default">
          <div class="panel-heading active" role="tab" id="headingOne" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            <h4 class="panel-title">
              <a role="button" class="panelheadinglink">
                1. Find Customer
              </a>
            </h4>
          </div>
          <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
            <div class="panel-body">
             <label for="yourmobileno">Your Phone Number</label>
              <div class="input-group">
                <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-phone"></span></span>
                  <input type="number" class="form-control find-customer" id="mobile" name="yourmobileno"  placeholder="Enter Phone Number" aria-describedby="basic-addon1">
              </div>
            <br><br>
            <button id="findmobilenobtn" class="btn btn-success uppercase">Proceed <span class="glyphicon glyphicon-forward"></span></button><br><br>

            </div>
          </div>
        </div> -->

        <div class="panel panel-default">
          <div class="panel-heading managerdeliverypickup
          @if($name==null)
              active
           @else
              null
         @endif"
           " role="tab" id="headingOne" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                1. Your Details
              </a>
            </h4>
          </div>
          <div id="collapseOne" class="panel-collapse collapse
          @if($name==null)
              in
           @else
              null
         @endif"
          "role="tabpanel" aria-labelledby="headingOne">
            <div class="panel-body">
                <br>Restaurant Location: &nbsp; <span class="label label-primary lb-lg"> {{location($location)}}</span>
                <br>
                <br>
                  <label for="yourname"> Your Name </label>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-user"></span></span>
                    <input type="text" class="form-control" id="yourname" name="yourname" value="{{$name!=null?$name:null}}" placeholder="Your name: Eg. Jackson" aria-describedby="basic-addon1">
                  </div>
                    <label for="yourmobileno">Your Phone Number</label>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-phone"></span></span>
                    <input type="number"  class="form-control" id="yourmobileno" name="yourmobileno" value="{{$phone!=null?$phone:null}}" placeholder="Your Phone Number" aria-describedby="basic-addon1">
                  </div>
                  <br>
                <button class="btn btn-success pickuppromocodenotreload" id="selforderpickuporderproceed">PROCEED <span class="glyphicon glyphicon-forward"></span></button><br><br>

            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading {{$name!=null?'active':null}}" role="tab" id="selfheadingTwo" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                2. Confirm order
              </a>
            </h4>
          </div>
          <div id="collapseTwo" class="panel-collapse collapse {{$name!=null?'in':null}}" role="tabpanel" aria-labelledby="headingTwo">
            <div class="panel-body">
                  @include ('/selforder/confirm-order-include/ordertable')
            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="selfheadingThree" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                3. Make payment
              </a>
            </h4>
          </div>
          <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
            <div class="panel-body">
            <form action="/selforder/payment" id="proceedtopay" class="finalpayment" method="post">
              {{csrf_field()}}
          <div class="radio">
            {{--<label>
              <input type="radio" name="paymenttype" value="Online" checked="checked">
              Credit Card
            </label>&nbsp;&nbsp;&nbsp;&nbsp;--}}
            <label>
              <input type="radio" name="paymenttype" checked value="Cash">
              Cash
            </label>&nbsp;&nbsp;&nbsp;&nbsp;
             <label>
              <input type="radio" name="paymenttype"  value="Swipecard">
              Card Swipe
            </label>
          </div>
              <div class="col-lg-5 nopadding ">
              {{--<div class="carddetails">
                    <label for="creditcardnumber">Credit Card</label>
                    <div class="input-group">
                      <span class="input-group-addon"><span class="glyphicon glyphicon-credit-card"></span></span>
                      <input type="number" name="creditcardnumber" id="creditcardnumber" autocomplete="cc-number" class="form-control" placeholder="Credit Card" required="required" />
                    </div>
                    <label for="creditcardnumber">Card expiry</label>
                    <div class="row">
                      <div class="col-lg-6">
                         <select name="month" id="input" class="form-control" autocomplete="cc-exp-month" required="required">
                          <option value="">MM</option>
                          <option value="01">01</option>
                          <option value="02">02</option>
                          <option value="03">03</option>
                          <option value="04">04</option>
                          <option value="05">05</option>
                          <option value="06">06</option>
                          <option value="07">07</option>
                          <option value="08">08</option>
                          <option value="09">09</option>
                          <option value="10">10</option>
                          <option value="11">11</option>
                          <option value="12">12</option>
                        </select>
                      </div>
                      <div class="col-lg-6">
                         <select name="year" id="input" class="form-control" required="required" autocomplete="cc-exp-year">
                          <option value="">YYYY</option>
                          @for($i=date('Y');$i<date('Y')+21; $i++)
                          <option value="{{$i-2000}}">{{$i}}</option>
                          @endfor
                        </select>
                      </div>
                    </div>
                    <label for="cvd">CVD</label>
                    <div class="">
                      <input type="number" max="999" name="cvd" id="cvd" autocomplete="cc-cvd" class="form-control" placeholder="CVD" required="required" />
                    </div>
                    <label for="avs_street_number">Street number</label>
                    <div class="">
                      <input type="text" name="avs_street_number" id="avs_street_number" autocomplete="off" class="form-control" placeholder="Cardholder street number" required="required" />
                    </div>
                    <label for="avs_street_name">Street name</label>
                    <div class="">
                      <input type="text" name="avs_street_name" id="avs_street_name" autocomplete="off" class="form-control" placeholder="Cardholder street name" required="required" />
                    </div>
                    <label for="avs_zipcode">Zip code</label>
                    <div class="">
                      <input type="text" name="avs_zipcode" id="avs_zipcode" autocomplete="off" class="form-control" placeholder="Cardholder zip code" required="required" />
                    </div>
                  </div>--}}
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
                  @if($discountval!=0)
                    <input type="hidden" name="gotoffer" value={{$discountval}} />
                  @else
                    <input type="hidden" name="gotoffer" value="0" />
                  @endif
              <input type="hidden" value="{{$checkorder_type}}" name="ordertypevalue" id="ordertypevalue">
              <input type="hidden" name="yourname" value="{{$name!=null?$name:null}}">
              <input type="hidden" name="yourmobileno" value="{{$phone!=null?$phone:null}}">
              <input type="hidden" class="address_id" name="address_id">
              <input type="hidden" name="nameyourorder">
              <input type="hidden" name="tipval" value="0">
              <?php $discountval=\Cookie::get('discount')?>
              <?php
              $rest_id=Request::segment(2) ;
              ?>
              <input type="hidden" value="{{$rest_id}}" name="rest_id">
              @if($discountval!='' && $discountval!=null)
              <?php $offerremovesubtotal= $subtotal-$discountval ?>
              <?php $taxafterdiscount=((($subtotal-$discountval)*13)/100)?>
              <?php $grandtotalwithoutoffer= $taxafterdiscount + $offerremovesubtotal?>
              @else
              <?php  $grand_total= $subtotal + $tax;
                $grand_total=decimal_limit($grand_total);
              ?>
              @endif
  @if(dealtype(\Cookie::get('promocode'))=='freeitem')
    <?php $discountval=basepriceforfreeitem(\Cookie::get('discount'))?>
  @else
  @endif
  <?php $amountafterdiscount =$subtotal-$discountval+$delivery_charges ?>
  <?php  $taxafterdiscount=((($subtotal-$discountval+$delivery_charges)*13)/100)?>
    @php($taxafterdiscount=decimal_limit($taxafterdiscount))
  <?php $grandtotalafterdiscount= $amountafterdiscount+$taxafterdiscount+$delivery_charges; ?>
              <button type="submit" class="btn btn-success paynow paynowbbutton">Pay now
@if($discountval!=null || $discountval!='')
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
@endif
        @if($discountval==null || $discountval=='')
          $<span class="grand_total grandtotal">@php($final_grandtotal=$grand_total+$delivery_charges) {{decimal_limit($final_grandtotal)}}</span>
        @else
          $<span class="grand_total grandtotal">{{decimal_limit($grandtotal)}}</span>
        @endif
              </button>
              </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /.confirm-order-->
  </div><!-- /.main-container-->
</div><!-- /.container-fluid -->
<script>
$(document).ready(function(){
  setTimeout(function(){ $('#vieworder').click(); }, 800);
})
</script>

@include ('modal.customize')
@endsection
