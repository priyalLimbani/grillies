@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner" style="height:345px;">
@endsection

@section('bannercontent')
<h2 style="margin-top:76px;"><span class="brightredtext">Dues</span> Summary</h2>
<a href="#dues-details" class="bannerbutton scroll">View transactions</a>
@endsection

@section('maincontent')
<div class="main-container" style="padding:0px 10px;" >
<div class="sorrymessage" style="padding-top:40px; max-width:700px; margin:auto; text-align:center;">
  @if(error_payment_cleared($due_user)=='true')
    <div class="payment_clear alert alert-info">
      <h4><b>Payment received</b></h4>
      Thank you <b>{{$user_name}}</b>, we have received the payment. <br />We hope to see you soon at Grillies.
    </div>
    <br />
  @else

  @if(cash_schedule_collection($due_user)=='true')
    <div class="cash_schedule alert alert-warning">
      <h4><b>Cash collection scheduled</b></h4>
      Scheduled date: {{cash_scheduled_detail($due_user)[0]}}<br />
      Scheduled time:  {{cash_scheduled_detail($due_user)[1]}}
    </div>
  @endif
  <p>
    <b>Dear {{$user_name}}</b>
  </p>

  <p>We are thrilled to have served you at <b>Grillies!</b></p>
  <p>This is to inform you that there was an error in your transactions with us from 13th April to 28th May 2018. Due to a glitch in payment gateway, only $0.05 per order were deducted from your bank instead of the order amount. You will be able to confirm this with your bank or in your credit card statement.
  </p>
  <p>
The total amount debited from your bank for {{$total_orders_count}} transaction (s) with us is <b>${{$total_paid_amount}}</b>. We request you to please pay the remaining amount of <b>${{$total_pending_amount}}</b>. You can do this either by <a href="javascript:void(0)" data-toggle="modal" data-target="#error_transaction_modal">paying online</a> or through <a href="#cash" data-toggle="modal" data-target="#paycash_modal">cash</a>.</p>
  <p>We deeply regret the inconvenience caused. The good news is that the problem has been resolved and won't happen in future.
  </p>
    <p>We hope to see you soon at Grillies.</p>
  <p><b>You can view all your transactions with us from 13th April to 28th May 2018 below.</b></p>
  <p>
    For any other query you can mail us at <a href="mailto:online@grillies.ca">online@grillies.ca</a> or call us at <a href="tel:6477481235">647-748-1235</a><br>
  </p>
  <a href="javascript:void(0)" class="btn btn-success" data-toggle="modal" data-target="#error_transaction_modal">Pay online (${{$total_pending_amount}})</a>
  <a href="javascript:void(0)" class="btn btn-info" data-toggle="modal" data-target="#paycash_modal">Pay by cash (${{$total_pending_amount}})</a>
</div>
<div id="dues-details" style="margin-top:50px; margin-bottom:20px;">
  <h3 style="text-align:center;"><u>Transaction details</u></h3>
<table style="margin-top:20px; margin:auto;" class="table table-responsive table-hover table-bordered">
  <tr>
    <th>S.No</th>
    <th>Order details</th>
    <th>Order Amount</th>
    <th>Amount Debited</th>
    <th>Pending Amount</th>
  </tr>
  <input type="hidden" id="token" value="{{ csrf_token() }}">
  @php($i=1)
  @foreach ($transaction_details as $detail)
  <tr>
    <td>{{$i}}</td>
    {{-- <td>{{($detail->transaction!='')?$detail->transaction->ReceiptId:null}}</td> --}}
    <td>
      <input type="hidden" value="1" class="error_order"/>
      <input type="hidden" value="{{$detail->order_id}}" />
      <a href='javascript:void(0)' class="orderreciept" data-toggle="modal" data-target="#orderreciept">
        {{($detail->transaction!='')?$detail->transaction->ReceiptId:null}}
      </a>
      <br>
      Date: {{$detail->orderdetail->created_at->toDayDateTimeString()}}
      <br>
      <small>{{$detail->order_type}} | Paid online</small>
      @include ('manager.modal.cancellation')
  </td>
    {{-- <td>Delivered</td>
    <td>Online</td> --}}
    <td>${{$detail->actual_amount}}</td>
    <td>${{$detail->amount_paid}}</td>
    <td>${{$detail->amount_due}}</td>
  </tr>
  @php($i++)
 @endforeach

 <!-- Modal -->
 <div class="modal fade" id="orderreciept" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
   <div class="modal-dialog" role="document">
     <div class="modal-content" >
       <div class="modal-header">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
         <h4 class="modal-title" id="myModalLabel">Order Reciept</h4>
       </div>
       <div class="modal-body">
         <div class="orderrecieptdetail">
         </div>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
       </div>
     </div>
   </div>
 </div>
 <!-- Modal -->



  <tr style="background-color:#ebebeb;">
    <td colspan="2"><b>Total no of transactions: &nbsp;&nbsp;{{$total_orders_count}}</b></td>
    <td><b>${{$total_orders_amount}}</b></td>
    <td><b>${{$total_paid_amount}}</b></td>
    <td><b>${{$total_pending_amount}}</b></td>
  </tr>
</table>
</div>
<div style="text-align:center;">
<a href="javascript:void(0)" class="btn btn-success" data-toggle="modal" data-target="#error_transaction_modal">Pay online (${{$total_pending_amount}})</a>
<a href="javascript:void(0)" class="btn btn-info" data-toggle="modal" data-target="#paycash_modal">Pay by cash (${{$total_pending_amount}})</a>
</div>

<!-- payment gateway Modal start -->
<div class="modal fade" id="error_transaction_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel" >Pay Online</h4></h4>
      </div>
      <div class="modal-body">
        <div id="dues-card-details">
          <h3>Enter your card details</h3>

          <form action="/proceedtopaymentgateway" method="post">
          <input type="hidden" value="{{$due_user}}" name="id">
          <input type="hidden" value="{{$phone}}" name="phone">
        <div class="carddetails">
              <label for="creditcardnumber">Credit Card</label>
              <div class="input-group">
                <span class="input-group-addon"><span class="glyphicon glyphicon-credit-card"></span></span>
                <input type="number" name="ccnum" id="creditcardnumber" autocomplete="cc-number" class="form-control" placeholder="Credit Card" required="required" />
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
                <input type="hidden" name="amount_due" value="{{$total_pending_amount}}">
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
            <button type="submit" class="btn btn-success" >Proceed to pay (${{$total_pending_amount}})</button>
          </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="paycash_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Schedule cash collection</h4>
      </div>
      <div class="modal-body">
        <p>We will send our executive at your doorstep to collect the cash. Please suggest a suitable date and time.</p>
        <form method="post" action="/error_transaction_scheduletime" class="formwidth form-horizontal" >
          {{ csrf_field() }}
          <input type="hidden" name="user_id" value="{{$due_user}}" />
          <label for="date">Date <span class="dangertext">*</span></label>
          <div class="input-group col-lg-8">
            <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-calendar"></span></span>
            <input type="text" id="date" name="suggested_date" value="{{@old('date')}}" class="form-control datepicker_error_transaction whiteback" required placeholder="yyyy-mm-dd"/>
            </select>
          </div>
          <label for="suggested_time">Suggested time <span class="dangertext">*</span></label>
          <div class="input-group col-lg-8">
            <span class="input-group-addon"><span class="glyphicon glyphicon-time"></span></span>
            <input type="text" name="suggested_time" id="suggested_time" value="{{@old('suggested_time')}}" required class="form-control" placeholder="Suggested time" />
          </div>
          @include('layouts.errors')
          <br />
          <button type="submit" class="btn btn-success">Submit</button>
        </form>
<br />
        {{-- <button type="submit" class="btn btn-success">
          Submit
        </button> --}}

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>



@endif
</div>
</div>
<!--================offer band start===============-->
@include ('layouts.offerband')
<!--================offer thumbnails start===============-->
<div class="deals" id="deals">
  <div class="container-fluid">
    <div class="main-container">
      <div class="deal-thumbs col-lg-12">
        <div class="row">


        </div>
      </div>
    </div>
  </div>
</div>
@endsection
