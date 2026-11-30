@extends('layouts.superadmin.master')

@section('fixedheadercontent')

  <h1 class="page-header">Vendor payment</h1>
  <div class="form-group pull-left form-inline">

    <div class="input-group searchgroup">
      <span class="input-group-addon searchglyph" id="basic-addon1"><span class="fa fa-search"></span></span>
      <input type="search" class="form-control searchbox superadminsearchbar" placeholder="Search" aria-describedby="basic-addon1" />
    </div>

  </div>

  <a href='/accounts/vendorpayments/new'><button type="button" class="btn btn-success"><span class="fa fa-plus"></span> New vendor payment</button></a>

  <div class="pull-right">

    <button type="button" class="btn btn-danger  deletebutton dispnone">
      <input type="hidden" name="pagename" class="pagename" value="accountsmain">
      {{-- <input type="hidden" name="deltype" class="deltype" value="permdelete"> --}}
      <input type="hidden" name="deltype" class="deltype" value="tempdelete">
      <span class="fa fa-trash "></span> Delete
    </button>

        <a class='exportbutton'>
            <button type="button" class="btn btn-default">
              <span class="fa fa-download"></span> Export
            </button>
         </a>

  </div>


@endsection


@section('headercontent')
<div class="form-group form-inline">

  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 nopadding">

    <div class="daterangepickerdiv col-lg-5 col-md-8 col-sm-8 col-xs-12 nopadding">
      <div class="input-daterange input-group" id="datepicker">

          <input type="text" class="form-control startdate" name="start" placeholder="Start date">
          <span class="input-group-addon">to</span>
          <input type="text" class="form-control enddate" name="end" placeholder="End date">

          <span class="input-group-btn">
            <button type="button" class="btn btn-success datefilter">
              Apply filter
            </button>
          </span>

      </div>
      <input type="hidden" id="datepickerpage" value="vendorpayment">
    </div>

      <br>
      <br>
      <br>

  </div>

</div>



@endsection


@section('tablecontent')
  <!--table starts here-->

  <div class="outerdiv">
    <table class="table table-condensed table-hover table-responsive">
      <thead>
        <tr class="active">
          <th><input type="checkbox" class='selectall' value="0"></th>
          <th>Ref #</th>
          <th>Vendor name</th>
          <th>Date</th>
          <th>Payment for</th>
          <th>Invoice#</th>
          <th>Total amount</th>
          <th>TDS</th>
          <th>Amount paid</th>
          <th>Payment details</th>
        </tr>
      </thead>
      <tbody>

          @include('accounts.vendorpayments.list')

      </tbody>
    </table>
  </div>


@endsection
