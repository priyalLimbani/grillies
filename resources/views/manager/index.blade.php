@extends('layouts.manager.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Orders</h2>
<a href="#orders" class="bannerbutton scroll">Active orders</a>
@if (Auth::user()->role!="super")
  <a href="javascript:void(0)" class="bannerbutton" data-toggle="modal" data-target="#deliveryTypeModal"> New order</a>
@else
@endif
@endsection
@section('maincontent')
   <input type="hidden" id="token" value="{{csrf_token()}}">
      <div class="super-container" id="orders">
        <div class="container-fluid">
        <div class="main-container">
          <div class="row orderthumbs">
            <!-- <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6">
              <div class="alert alert-danger">
                <b>Delivery pending:</b> <span class="pendcounter">{{managerpendingorders($restaurant_id)}}</span><br>
              </div>
            </div>
            {{-- <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
              <div class="alert alert-success">
                <b>Picked-up:</b> <span class="pickupcounter">{{pickedorders($restaurant_id)}}</span>
              </div>
            </div> --}}
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6">
              <div class="alert alert-warning">
                <b>Delivered:</b> <span class="delivercounter">{{deliveredorders($restaurant_id)}}</span>
              </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6">
              <div class="alert alert-info">
                <b>Cancelled:</b> <span class="cancelcounter">{{cancelledorders($restaurant_id)}}</span>
              </div>
            </div> -->
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-success">

                <b>Total revenue: </b><span class="totalrevenue">${{managertotalrevenue(getpath())}}</span>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-warning">

                <b>Cash On Delivery: </b><span class="cashpayment">${{managercashpayment(getpath())}}</span><br>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-info">

                <b>Online payment: </b><span class="onlinepayment">${{manageronlinepayment(getpath())}}</span>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-danger">

                <b>Cardswipe: </b><span class="pendorder">${{managerswipecard(getpath())}}</span><br>

              </div>

            </div>

          </div>
<form method="post" action="new" class="formwidth form-horizontal resetform">
  {{ csrf_field() }}
  <div class="form-inline pull-left manageradminfilters">
    <input type="hidden" name="restaurant_id" class="restaurant_id" value="{{getpath()}}">
    <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot datefilter managerdatefilter managerfilter firstdatefilter" name='datefilter'>
      <option value='1' selected>Today</option>
      <option value='0'>From beginning</option>
      <option value='2'>This month</option>
      <option value='3'>Custom</option>
    </select>
    <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot  managerlocationfilter maanagerfilter secondstatusfilter" name="status_filter">
          <option value='all'>All orders</option>
          <option value='pending'  selected>Placed</option>
          <option value='delivered'> Delivered</option>
          <option value='cancelled' >Cancelled</option>
      </select>
  </div>
  <div class="pull-right form-inline">
    <div class="input-group col-lg-6">
      <span class="input-group-addon searchglyph" id="basic-addon1"><span class="glyphicon glyphicon-search"></span></span>
      <input type="search" class="form-control searchbox" id="searchbox" placeholder="Search" aria-describedby="basic-addon1">
    </div>
    <a class="exportbutton displaynonemobonly"><button class="btn btn-default pull-right">Export data</button></a>
</div>
<div class="customfilter" hidden="true">
      <div class="input-daterange input-group">
        <input type="text" class="input-sm form-control datepicker start" name="start" />
        <span class="input-group-addon">to</span>
        <input type="text" class="input-sm form-control datepicker end" name="end" />
        <span class="input-group-btn">
          <input type="button" class="btn btn-success btn-sm setcustomdate" value="Submit">
        </span>
      </div>
</div>
  <br />
  <input class="homepage_reset" type="reset" value="Reset" />
</form>


          <table class="table table-responsive table-hover exportable_table">
          <thead>
            <tr>
              <th>Customer</th>
              <th>Street</th>
              <th>Phone</th>
              <th>Order #</th>
              <th>Type</th>
              <th>Status</th>
              <th>Time for delivery</th>
              <th>Payment mode</th>
              <th>Amount</th>
              <th>Points</th>
              <th>Closing balance</th>
              <th>Timestamp</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="manager-filter-dashboard">
            @include('manager.manager-filtered-dashboard')
          </tbody>
          </table>
        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@include('manager.modal.deliverytype')


@endsection
