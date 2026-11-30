@extends('layouts.manager.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>User: John Doe</h2>
<a href="#usercontainer" class="bannerbutton scroll">View orders</a>
<a href="/manager/user/edit" class="bannerbutton">Edit profile</a>
@endsection

@section('maincontent')
</div>
      <input type="hidden" id="token" value="{{ csrf_token() }}">
      <div class="usercontainer" id="usercontainer">
        <div class="container-fluid">
        <div class="main-container">

          <div class="form-group form-inline pull-left">

            <select class="form-control col-lg-4 datefilter userdatefilter" name='datefilter'>
              <option value='0'>From beginning</option>
              <option value='1'>Today</option>
              <option value='2'>This month</option>
              <option value='3'>Custom</option>
            </select>

            @foreach($order_summarie_detail as $detail)
                  <input type="hidden" value="{{$detail->user_id}}"  class="customer_id">
            @endforeach
              <select class="form-control col-lg-6  userlocationfilter" name="status_filter">
                  <option value='3' {{request('status_filter')==3?'SELECTED' : null}}>All orders</option>
                  <option value='pending' {{request('status_filter')=='pending'?'SELECTED' : null}}>Pending</option>
                  <option value='delivered' {{request('status_filter')=='delivered'?'SELECTED' : null}}> Delivered</option>
                  <option value='cancelled' {{request('status_filter')=='cancelled'?'SELECTED' : null}}>Cancelled</option>
              </select>

          </div>

          <div class="form-group pull-right form-inline">

            <div class="input-group col-lg-6">
              <span class="input-group-addon searchglyph" id="basic-addon1"><span class="glyphicon glyphicon-search"></span></span>
              <input type="search" class="form-control searchbox" id="searchbox" placeholder="Search" aria-describedby="basic-addon1">
            </div>
          </div>

          <div class="customfilter" hidden="true">
              <div class="input-daterange input-group">
                <input type="text" class="input-sm form-control datepicker start" name="start" />
                <span class="input-group-addon">to</span>
                <input type="text" class="input-sm form-control datepicker end" name="end" />
              </div>
                <input type="button" class="btn btndefault setcustomdate" value="set">
          </div>
<br><br><br>
          <table class="table table-responsive table-hover">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Order name</th>
              <th>Type</th>
              <th>Status</th>
              <th>Payment mode</th>
              <th>Amount</th>
              <th>Timestamp</th>
            </tr>
          </thead>
          <tbody class="user_profile_filter">
          @include('manager.user-profile-filtered-dashboard')
           </tbody>
          </table>
          @include ('modal.customize')
        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@endsection
