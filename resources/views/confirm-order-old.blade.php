@extends('layouts.master')
@section('bannerclass')
<div class="checkoutbanner internalbanner">
@endsection

@section('bannercontent')
<h2>Place order</h2>
<a href="#confirm-order" class="bannerbutton scroll" id="vieworder">View order</a>
@endsection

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
        <div class="panel panel-default">
          <div class="panel-heading
          @if($name!=null  || $addressid!=null)
               null
         @elseif($name==null  || $addressid==null)
           @if(!auth::check())
             active
           @else
              null
           @endif
         @endif"
            role="tab" id="headingOne" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            <h4 class="panel-title">
              <a role="button" class="panelheadinglink" >
                1. Log In / Sign up
              </a>
            </h4>
          </div>
          <div id="collapseOne" class="panel-collapse collapse
          @if($name!=null  || $addressid!=null)
               null
          @elseif($name==null  || $addressid==null)
            @if(!auth::check())
              in
            @else
               null
            @endif
          @endif"
           role="tabpanel" aria-labelledby="headingOne">
            <div class="panel-body">
<br>
            @if(!auth::check())
                    @include ('/confirm-order-include/login')
            @else
            You are logged in as <span class="label label-success lb-lg">{{Auth::user()->email}}</span>
            <br><br>
            <button  class="btn btn-success uppercase alreadyloginproceed">Proceed <span class="glyphicon glyphicon-forward"></span></button><br><br>
            @endif
            </div>
            <br>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading
          @if($checkorder_type==2)
            @if($name!=null  || $addressid!=null)
                 null
            @elseif($name==null  || $addressid==null)
              @if(auth::check())
                active
              @else
                 null
              @endif
            @endif
          @else
            @if($addressid!=null)
                 null
            @elseif($addressid==null)
              @if(auth::check())
                active
              @else
                 null
              @endif
            @endif
        @endif"
           role="tab" id="headingTwo" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                2. {{($checkorder_type==1)?"Delivery address":" Pickup Location"}}
              </a>
            </h4>
          </div>
          <div id="collapseTwo" class="panel-collapse collapse
          @if($name!=null  || $addressid!=null)
               null
          @elseif($name==null  || $addressid==null)
            @if(auth::check())
              in
            @else
               null
            @endif
         @endif"
           role="tabpanel" aria-labelledby="headingTwo">
            <div class="panel-body">
              <?php
                if (!auth::check()) {
                  $usermail='';
                  $usermobile='';
                  $yourname='';
                }elseif(auth::check() && Auth::user()->role=='user') {
                  $user_id=Auth::user()->id;
                  if(user_has_address($user_id)){
                    $usermail=Auth::user()->email;
                    $yourname=Auth::user()->name;
                    if(Auth::user()->name==null){
                      $yourname=Auth::user()->address->first()->name;
                    }
                    $usermobile=Auth::user()->address->first()->mobile_no;
                  }
                  else{
                    $usermail=Auth::user()->email;
                    $yourname=Auth::user()->name;
                    if(Auth::user()->name==null){
                      $yourname='';
                    }
                    $usermobile='';
                  }
                }elseif(auth::check() && Auth::user()->role!='user') {
                //  $usermobile='';
                  $usermail='';
                  $yourname='';
                  $usermobile='';
                }
              ?>
        <?php
          //$userdetail=username_for_pickuporder($checkorder_type);
          //$yourname=$userdetail[0];
          //$usermobile=$userdetail[1]
        ?>

            @if($checkorder_type==1)
              <div class="address_div">
                @include ('/confirm-order-include/address')
                @include ('/confirm-order-include/newaddress')
              </div>
            @else
                <br>Order Pickup Location: &nbsp; <span class="label label-primary lb-lg"> {{location($location)}}</span>
                <br>
                <br>
                <label for="pickup_order_time">Select Your Pickup Time</label>
                <div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-time"></span></span>
                    <select required class="form-control pickup_order_time" id="pickup_order_time" name="pickup_order_time">
                      <option value="">Select Dropdown</option>
                      @for($i=20; $i<=130; $i=$i+10)
                        <option value="{{$i}}" {{$i == \Cookie::get('pickup_order_time')?'selected':null}}>After {{$i}} min</option>
                      @endfor
                    </select>
                </div>

                  <label for="yourname"> Your Name </label>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-user"></span></span>
                    <input type="text" class="form-control" id="yourname" name="yourname"
                    value="{{$name!=null?$name:$yourname}}"
                    placeholder="Your name: Eg. Jackson" aria-describedby="basic-addon1">
                  </div>
                    <label for="yourmobileno">Your Phone Number </label>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-phone"></span></span>
                    <input type="number" maxlength="10" class="form-control" id="yourmobileno" name="yourmobileno" placeholder="Your Phone Number"
                    value="{{$phone!=null?$phone:$usermobile}}"
                    aria-describedby="basic-addon1">
                  </div>
                  <br>
                <button class="btn btn-success pickuppromocodenotreload" id="pickuporderproceed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">PROCEED <span class="glyphicon glyphicon-forward"></span></button><br><br>
            @endif
            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading
         @if($checkorder_type==2)
           {{$name!=null?'active':null}}
         @else
           {{$addressid!=null?'active':null}}
         @endif
           " role="tab" id="headingThree" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                3. Confirm order
              </a>
            </h4>
          </div>
          <div id="collapseThree" class="panel-collapse collapse collapseThree
         @if($checkorder_type==2)
           {{$name!=null?'in':null}}
         @else
           {{$addressid!=null?'in':null}}
         @endif"
          role="tabpanel" aria-labelledby="headingThree">
            <div class="panel-body confirm_address_div">
              @include ('/confirm-order-include/ordertable')
            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading" role="tab" id="headingFour" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            <h4 class="panel-title">
              <a class="collapsed panelheadinglink" role="button">
                4. Make payment
              </a>
            </h4>
          </div>
          <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
            <div class="panel-body">
            <form action="/payment" id="proceedtopay" class="finalpayment" method="post">
              {{csrf_field()}}
          <div class="radio">
            <label>
              <input type="radio" name="paymenttype" value="Online" checked="checked">
              Pay Online
            </label>&nbsp;&nbsp;&nbsp;&nbsp;
            <label>
              <input type="radio" name="paymenttype"  value="Cash">
              Cash
            </label>&nbsp;&nbsp;&nbsp;&nbsp;
            {{-- <label>
              <input type="radio" name="paymenttype"  value="Swipecard">
              Card Swipe
            </label> --}}
          </div>
              <div class="col-lg-5 nopadding ">
              <div class="carddetails">
                    
                    <label for="creditcardnumber">Credit Card</label>
                    <div class="input-group">
                      <span class="input-group-addon"><span class="glyphicon glyphicon-credit-card"></span></span>
                      <input type="number" name="creditcardnumber" id="creditcardnumber" autocomplete="cc-number" class="form-control" placeholder="Credit Card number" required="required" />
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
                         <select name="year" class="form-control" required="required" autocomplete="cc-exp-year">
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
                  </div>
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
              <input type="hidden" value="{{$delivery_charges}}" class="delivery_charge deliverycharges" name="deliverycharges">
              <input type="hidden" name="yourname" value="{{(!empty($name))?$name:$yourname}}">
              <input type="hidden" name="yourmobileno" value="{{(!empty($phone))?$phone:$usermobile}}">
              <input type="hidden" class="address_id delete_id_on_delete_address" value="{{($addressid!=null)?$addressid:null}}"  name="address_id">
              <input type="hidden" name="nameyourorder">
              @if(auth::check())
                <input type="hidden" value="{{$usermail}}" name="usermail">
              @else
              @endif
              <input type="hidden" name="tipval" value="0"/>
              <input type="hidden" value="{{!is_null(\Cookie::get('pickup_order_time'))?\Cookie::get('pickup_order_time'):60}}" name="order_pickup_time"/>
              <?php $discountval=\Cookie::get('discount') ?>
              @if($discountval=='freedelivery')
                <?php $discountval=$delivery_charges; ?>
                <?php $delivery_charges=0; ?>
              @endif
              @if($discountval!='' && $discountval!=null)
              <?php $offerremovesubtotal= $subtotal-$discountval ?>
              <?php $taxafterdiscount=((($subtotal-$discountval)*13)/100)?>
              <?php $grandtotalwithoutoffer= $taxafterdiscount + $offerremovesubtotal?>
              @else
              <?php  $grand_total= decimal_limit($subtotal + $tax); ?>
              @endif
<div class="outerpaymentdiv">
<br>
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
                  <span class="grand_total grandtotal">${{$grand_total+$delivery_charges}}</span>
                @else
                  <span class="grand_total grandtotal">${{$grandtotal}}</span>
                @endif

                {{-- @if($discountval==null || $discountval=='')
                  ($<span class="grand_total">{{$grand_total +  $delivery_charges}}</span>)
                @else
                  ($<span class="grand_total">
                  {{$grandtotalwithoutoffer +  $delivery_charges}}
                  </span>)
                @endif --}}
              </button>
</div>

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
