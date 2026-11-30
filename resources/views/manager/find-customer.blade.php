`@extends('layouts.manager.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Find customer</h2>

@endsection

@section('maincontent')

      <div class="manager-container">
        <div class="container-fluid">
        <div class="main-container">

          <div class="confirm-order" id="confirm-order">

            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true" >
            <input type="hidden" value="{{$restaurant_id}}" class="restaurant">
            <input type="hidden" value="0" class="mobilenumber">
            <input type="hidden" id="token" value="{{ csrf_token() }}">
            <input type="hidden" id="mobileget" value="0">
           
              <div class="panel panel-default">
                <div class="panel-heading active" role="tab" id="headingOne" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  <h4 class="panel-title">
                    <a role="button" class="panelheadinglink" >
                      1. Find using mobile number
                    </a>
                  </h4>
                </div>
                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                  <div class="panel-body">

                    @include ('/manager/find-customer-include/find-mobile-number')

                  </div>
                </div>
              </div>

             
              <div class="panel panel-default">
                <div class="panel-heading loadaddress" role="tab" id="headingTwo" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  <h4 class="panel-title">
                    <a class="collapsed panelheadinglink" role="button">
                      2. Delivery address
                    </a>
                  </h4>
                </div>
                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                  <div class="panel-body">

                    @include('/manager/find-customer-include/delivery-type')

                    <br><br>

                    @include ('/manager/find-customer-include/newaddress')

                  </div>
                </div>
              </div>

               <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingThree" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  <h4 class="panel-title">
                    <a class="collapsed panelheadinglink" role="button">
                      3. Make Your Order

                    </a>
                  </h4>
                </div>
                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                  <div class="panel-body">
                        @include ('/manager/find-customer-include/makeyourorder')
                  </div>
                </div>
              </div>



          </div>



        </div>


        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@endsection
