@extends('layouts.super.master')



@section('bannerclass')

<div class="order-banner internalbanner">

@endsection



@section('bannercontent')

<h2>Orders</h2>
    <div class="btn-group">
      <button type="button" id="btn-locations" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >
        Select a restaurant <span class="caret"></span>
      </button>
      <ul class="dropdown-menu dark">
        @foreach($locations as $location)
          <li><a href="/manager/{{$location->id}}"  target="blank">{{$location->shortname}}</a></li>
        @endforeach
      </ul>
    </div>

  {{--<a href="/manager/1"  target="blank" class="bannerbutton danmanager">Danforth Avenue</a>--}}

  {{--<a href="/manager/2"  target="blank" class="bannerbutton baymanager">Bayview Avenue</a>--}}



@endsection



@section('maincontent')



<input type="hidden" value="{{$current_time}}" name="current_time">



   <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container">

        <div class="container-fluid">

        <div class="main-container">



          <div class="row orderthumbs">



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-success">

                <b>Total revenue: </b><span class="totalrevenue">${{totalrevenue()}}</span>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-warning">

                <b>Cash On Delivery: </b><span class="cashpayment">${{cashpayment()}}</span><br>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-info">

                <b>Online payment: </b><span class="onlinepayment">${{onlinepayment()}}</span>

              </div>

            </div>



            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

              <div class="alert alert-danger">

                <b>Cardswipe: </b><span class="pendorder">${{swipecard()}}</span><br>

              </div>

            </div>









          </div>





          <div class="form-group form-inline pull-left superadminfilters">



              <form method="get" action="/supersfilter" id="superfilter">

                  {{csrf_field()}}

                  <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot locationfilter superfilter" name='location_filter'>

                  <option value='0' {{request('location_filter')==0?'SELECTED' : null}}>All locations</option>
                  @foreach($locations as $location)
                      <option value='{{$location->id}}' {{request('location_filter')==$location->id?'SELECTED' : null}}>{{$location->shortname}}</option>
                  @endforeach
                </select>

            <!-- </form> -->





            <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot datefilter superfilter" name='datefilter'>

                  <option value='1'>Today</option>

                  <option value='0'>From beginning</option>

                  <option value='2'>This month</option>

                  <option value='3'>Custom</option>

                </select>





                <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot statusfilter superfilter" name='statusfilter'>

                    <option value='3' {{request('status_filter')==3?'SELECTED' : null}}>All orders</option>

                    <option value='pending' {{request('status_filter')=='pending'?'SELECTED' : null}}>Placed</option>

                    <option value='delivered' {{request('status_filter')=='delivered'?'SELECTED' : null}}> Delivered</option>

                    <option value='cancelled' {{request('status_filter')=='cancelled'?'SELECTED' : null}}>Cancelled</option>

                  </select>



                    <input class="homepage_reset" type="reset" value="Reset" />



                </form>

          </div>





          <div class="form-group pull-right form-inline">

            <div class="input-group col-lg-6">

              <span class="input-group-addon searchglyph" id="basic-addon1"><span class="glyphicon glyphicon-search"></span></span>

              <input type="search" class="form-control searchbox" id="searchbox" placeholder="Search" aria-describedby="basic-addon1">

            </div>

            <a class="exportbutton displaynonemobonly" ><button class="btn btn-default pull-right">Export data</button></a>

          </div>



          <div class="customfilter" hidden="true">

          Select Custom Date

              <div class="input-daterange input-group">

                 <input type="text" class="input-sm form-control datepicker start" name="start" placeholder="From date" />

                  <span class="input-group-addon">to</span>

                  <input type="text" class="input-sm form-control datepicker end" name="end" placeholder="To date" />

                  <span class="input-group-btn">

                    <input type="button" class="btn btn-success btn-sm supercustomdatefilter" value="Submit">

                  </span>



              </div>





          </div>





<br><br><br>







          <table class="table table-responsive table-hover exportable_table">

          <thead>

            <tr>

              <th>Customer</th>

              <th>Phone No.</th>

              <th>Order #</th>

              <th>Type</th>

              <th>Status</th>

              <th>Payment mode</th>

              <th>Amount</th>
              <th>Points</th>
              <th>Closing balance</th>

              <th>Timestamp</th>

              <th>Location</th>

              {{-- <th>Last updated by</th> --}}

              <th></th>

            </tr>

          </thead>

          <tbody class="filterdata">

             @include ('super.filters-dashboard')

          </tbody>

          </table>



        </div><!-- /.main-container-->

        </div><!-- /.container-fluid -->

      </div><!-- /.second-banner -->



@endsection

