@if(auth::user()->role=='user')
    @php($layout='layouts.master')
@else
  @php($layout='layouts.manager.master')
@endif
@extends($layout)

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>User Profile</h2>
<a href="/user/edit/{{$user_id}}" class="bannerbutton">Edit profile</a>
@endsection
</div>
  @if(auth::check())
  <?php $role=auth::user()->role; ?>
    @if($role=='manager')
    <?php $id=auth::user()->restaurant_id; ?>
    @else
    @endif
  @else
  no
  @endif
@section('maincontent')
      <div class="usercontainer" id="usercontainer">
        <div class="container-fluid">
        <div class="main-container">
          @if( Session::has( 'warning' ))
            <div class="alert alert-warning alert-block flashmsg">
              {{ Session::get( 'warning' ) }}
            </div>
          @endif
          <div>
          
          <div class="row orderthumbs">
            @foreach(customer_existing_address($user_id) as $existing_address)
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                  <div class="alert alert-info">
                    Mob: <b class="large">{{$existing_address->mobile_no}}</b><br>
                    <b class="xx-l"><span class="glyphicon glyphicon-fire"></span> {{pointsonnumber($existing_address->mobile_no)}}</b> points<br>
                  </div>
                </div>
            @endforeach
          </div>
          <div class="form-group form-inline pull-left">
                  <select class="form-control col-lg-6 userorder">
                    <option value='tr-all'>All orders</option>
                    <option value="tr-pending">Placed</option>
                    <option value="tr-delivered">Delivered</option>
                    <option value="tr-cancelled">Cancelled</option>
                  </select>
          </div>
          <div class="form-group pull-right form-inline">
            <div class="input-group col-lg-6">
              <span class="input-group-addon searchglyph" id="basic-addon1"><span class="glyphicon glyphicon-search"></span></span>
              <input type="search" class="form-control searchbox usersearchbox" placeholder="Search" aria-describedby="basic-addon1">
            </div>
          </div>
<br><br><br>
          <table class="table table-responsive table-hover">
            <tr>
              <th>Order #</th>
              <th>Order name</th>
              <th>Type</th>
              <th>Status</th>
              <th>Payment mode</th>
              <th>Amount</th>
              <th>Points</th>
              <th>Closing balance</th>
              <th>Timestamp</th>
              {{-- <th></th> --}}
            </tr>
            @foreach($orders as $order)
              <tr class="tr-{{$order->order_status}} tr-all {{$order->order_status=='cancelled'?'strike':null}}">
                <?php
                  if($order->order_status=='pending'){
                    $ordercolor="warning";
                    $orderstatus="Placed";
                  }
                  elseif($order->order_status=='delivered'){
                    $ordercolor="success";
                    $orderstatus="Delivered";
                  }
                  else{
                    $ordercolor="danger";
                    $orderstatus="Cancelled";
                  }
                \Cookie::queue(
                 \Cookie::forget('temp_order_id')
                );
                 ?>
                <td>
                  <input type="hidden" value="{{$order->id}}" />
                  <a href='javascript:void(0)' class="orderreciept" data-toggle="modal" data-target="#orderreciept">
                    {{$order->transaction==null ? 'NA' : $order->transaction->ReceiptId}}
                  </a>
                @if($order->is_orderby_manager==1)
                    <span class="label label-primary">M</span>
                @endif
                </td>
                <td>{{$order->order_name}}</td>
                <td>{{$order->order_type_id==1 ? 'Delivery' : 'Pickup'}}: {{date('h:i A',strtotime($order->delivery_time))}}</td>
                <td><span class="label label-{{$ordercolor}}">{{$orderstatus}}</span></td>
                <td>{{$order->payment_mode}}</td>
                <td>${{decimal_limit($order->payableamount)}}</td>
                @if($order->applied_pts==0)
                  <td>
                    +{{$order->points_credit}}
                  </td>
                  <td>
                    {{ $order->available_pts+$order->points_credit }}
                  </td>
                @else
                  <td>
                    -{{$order->points_debit}}
                  </td>
                  <td>
                    {{ $order->available_pts-$order->points_debit }}
                  </td>
                @endif
                <td>{{$order->created_at->toDayDateTimeString()}}</td>
                {{-- <td>
                <input type="hidden" value="{{$order->user_id}}">
                <input type="hidden" value="{{$order->id}}">
                @if($role=='manager')
                  <button class="btn btn-warning reorderfromuser btn-xs"><span class="glyphicon glyphicon-repeat"></span>Reorder</button>
                @else
                <a href='/reorder/{{$order->user_id}}/{{$order->id}}'>
                  <button class="btn btn-warning reorderfromuser btn-xs"><span class="glyphicon glyphicon-repeat"></span>Reorder</button>
                </a>
                @endif
                </td> --}}
              </tr>
            @endforeach
          </table>
          @include ('modal.customize')
        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection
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
