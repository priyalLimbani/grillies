@extends('layouts.super.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Error Transactions</h2>
@endsection

@section('maincontent')
  <!--table starts here-->
  <div class="super-container">
  <div class="container-fluid">
  <div class="main-container">

    {{-- <div class="form-group pull-right form-inline">
      <div class="input-group col-lg-6">
        <span class="input-group-addon searchglyph" id="basic-addon1"><span class="glyphicon glyphicon-search"></span></span>
        <input type="search" class="form-control searchbox" id="searchbox" placeholder="Search" aria-describedby="basic-addon1">
      </div>
      <a class="exportbutton displaynonemobonly" ><button class="btn btn-default pull-right">Export data</button></a>
    </div> --}}
  <div class="outerdiv">
    <table class="table table-responsive table-hover exportable_table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile</th>
          <th>Total Transaction</th>
          <th>Actual amount</th>
          <th>Amount paid</th>
          <th>Amount Pending</th>
          <th>Cash schedule date</th>
          <th>Cash schedule time</th>
          <th></th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($error_details as $detail)
        <tr>
          <td><a href="/dues-summary/{{$detail->user_id}}/{{$detail->phone}}" target="_blank">{{$detail->name}} (#{{$detail->user_id}})</a></td>
          <td>{{$detail->email}}</td>
          <td>{{$detail->phone}}</td>
          <td>{{$detail->no_of_transaction}}</td>
          <td>{{$detail->actual_amount}}</td>
          <td>{{$detail->amount_paid}}</td>
          <td>{{$detail->amount_due}}</td>
          <td>{{($detail->cash_date!=null)?$detail->cash_date:'-'}}</td>
          <td>{{($detail->cash_time!=null)?$detail->cash_time:'-'}}</td>
          <td>
            @if($detail->payment_cleared==1)
              <div class='glyphicon glyphicon-ok'></div>
            @endif
          </td>
          <td>
           
            <form method="post" action="/super/error-status" class="formwidth form-horizontal" >
              {{ csrf_field() }}
              <input type="hidden" value="{{$detail->user_id}}" name="user_id">
              <div class="input-group col-lg-16">
                <select class="form-control" name="status" id="status" style="width:100px">
                  <option value="0" {{($detail->payment_cleared==0)?'selected':null}}>Pending</option>
                  <option value="1" {{($detail->payment_cleared==1)?'selected':null}}>Cleared</option>
                </select>
                <span class="input-group-btn">
                  <button class="btn btn-success" type="submit">Submit</button>
                </span>
              </div>
              @include('layouts.errors')

            </form>

          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div> {{--main-container--}}
</div>  {{--fluid-container--}}
</div>  {{--super--}}
@endsection
