@extends('layouts.manager.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Order online at <span class="brightredtext">Grillies</span></h2>
<a href="#burgers" class="bannerbutton scroll">Get started</a>
@endsection
@section('maincontent')
  <input type="hidden" id="page" value="orderpage">
{{-- Mobile Product Navigation Starts --}}
<div data-spy="scroll" data-target="#items" data-offset="80" class="scrollspydiv">
<div id="navbar-order" class="productmobilemenu">
    <div class="container-fluid">
      <div class="main-container">
        <ul class="nav nav-tabs" role="tablist">
          <li class="productmobilemenuli"><a href="#burgers" class="scroll">Burgers</a></li>
          <li class="productmobilemenuli"><a href="#burritos" class="scroll">Burritos</a></li>
          <li class="productmobilemenuli"><a href="#taco" class="scroll">Tacos</a></li>
          <li class="productmobilemenuli"><a href="#salads" class="scroll">Salads</a></li>
          <li class="productmobilemenuli"><a href="#rice" class="scroll">Rice</a></li>
          <li class="productmobilemenuli"><a href="#sides" class="scroll">Sides</a></li>
          <li class="productmobilemenuli"><a href="#drinks" class="scroll">Drinks</a></li>
        </ul>
      </div>
    </div>
</div>
</div>
{{-- Mobile Product Navigation End --}}
<div data-spy="scroll" data-target="#items" data-offset="80" class="scrollspydiv">
<div id="navbar-order" class="prodmainmenu cartband">
    <div class="container-fluid">
      <div class="main-container">
        <ul class="nav nav-tabs" role="tablist">
          <li class="displaynonemobonly displaynonelgmob"><img  class="ordernavlogo" src="/images/grillies-logo-white.png"></a></li>
          <li class="displaynonemobonly"><a href="#burgers" class="scroll">Burgers</a></li>
          <li class="displaynonemobonly"><a href="#burritos" class="scroll">Burritos</a></li>
          <li class="displaynonemobonly"><a href="#taco" class="scroll">Tacos</a></li>
          <li class="displaynonemobonly"><a href="#salads" class="scroll">Salads</a></li>
          <li class="displaynonemobonly"><a href="#rice" class="scroll">Rice</a></li>
          <li class="displaynonemobonly"><a href="#sides" class="scroll">Sides</a></li>
          <li class="displaynonemobonly"><a href="#drinks" class="scroll">Drinks</a></li>
          @if($grand_total < minimum_orderamount()  && $setordertype==1)
            <div class="redbandcarttotal">  <a href="#order-summary-div" class="scroll redbandcarttotalbtn" redtab_scroll>
                  <span class="grandtotal redtab_grandtotal"><i class="glyphicon glyphicon-shopping-cart"></i> &nbsp${{decimal_limit($grand_total)}}</span>
            </a>
              <a href="/manager/{{$restaurant_id}}/managercheckout" class="redtab_checkout_btn">
              <span class="changecheckoutbutton">
                <span class="btn btn-default minimumalert">Checkout <span class="glyphicon glyphicon-forward"></span>
                </span>
              </span>
            </a></div>
          @elseif($grand_total <= 1  && $setordertype==2)
            <div class="redbandcarttotal">  <a href="#order-summary-div" class="scroll redbandcarttotalbtn" redtab_scroll>
                    <span class="grandtotal redtab_grandtotal"><i class="glyphicon glyphicon-shopping-cart"></i> &nbsp${{decimal_limit($grand_total)}}</span>
              </a>
              <a href="/manager/{{$restaurant_id}}/managercheckout" class="redtab_checkout_btn">
              <span class="changecheckoutbutton">
                <span class="btn btn-default pickupminimumalert">Checkout <span class="glyphicon glyphicon-forward"></span>
              </span>
            </span>
          </a></div>
            @else
            <div class="redbandcarttotal">  <a href="#order-summary-div" class="scroll redbandcarttotalbtn" redtab_scroll>
                    <span class="grandtotal redtab_grandtotal"><i class="glyphicon glyphicon-shopping-cart"></i> &nbsp${{decimal_limit($grand_total)}}</span>
              </a>
              <a href="/manager/{{$restaurant_id}}/managercheckout" class="redtab_checkout_btn">
             <span class="changecheckoutbutton">
                <span class="btn btn-warning">Checkout <span class="glyphicon glyphicon-forward"></span>
              </span>
            </span>
          </a></div>
            @endif
        </ul>
      </div>
    </div>
</div>
</div>

      <div class="items" id="items">
        <div class="container-fluid">
        <div class="main-container">
          <div class="product-thumbs col-lg-9">
            <input type="hidden" value="{{$checkorder_type}}" class="ordertype" id="ordertype" name="ordertype">
            <div id="burgers">
              <h2>Burgers</h2>
              <div class="row">
                @include ('manager.product-items.miniburger-each')
                @include ('manager.product-items.burger-each')
              </div>
            </div>
            <div id="burritos">
              <h2>Burritos</h2>
              <div class="row">
                @include ('manager.product-items.burrito-each')
              </div>
            </div>
            <div id="taco">
              <h2>Tacos</h2>
              <div class="row">

                @include ('manager.product-items.taco-each')

              </div>
            </div>
            <div id="salads">
              <h2>Salads</h2>
              <div class="row">
               @include ('manager.product-items.minisalad-each')
               @include ('manager.product-items.nachosalad-each')
                @include ('manager.product-items.salad-each')
              </div>
            </div>

            <div id="rice">
              <h2>Rice</h2>
              <div class="row">
                @include ('manager.product-items.minirice-each')
                @include ('manager.product-items.rice-each')
              </div>
            </div>
            <div id="sides">
              <h2>Sides</h2>
              <div class="row">
                 @include ('manager.product-items.side-each')
              </div>
            </div>
            <div id="drinks">
              <h2>Drinks</h2>
              <div class="row">
               @include ('manager.product-items.drink-each')

              </div>
            </div>

          </div>
          @include ('modal.customize')

           @include ('manager.ordersummary')

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
      <script type="text/javascript">
        window.onload=function(){
          setTimeout(function(){
              $('html, body').animate({
                      scrollTop: $('#items').offset().top-6
                  }, 1000);
            }, 200);
        }
      </script>
@endsection
