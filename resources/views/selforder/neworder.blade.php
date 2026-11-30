@extends('layouts.selforder.master')
  <?php
  $id=Request::segment(2) ;
  ?>
@section('maincontent')
<?php
  $rest_id=Request::segment(2);
 ?>
{{-- Mobile Product Navigation Starts --}}
<div data-spy="scroll" data-target="#items" data-offset="80" class="scrollspydiv">
<div id="navbar-order" class="productmobilemenu fixedtotop">
    <div class="container-fluid">
      <div class="main-container">
        <ul class="nav nav-tabs" role="tablist">
          <li class="productmobilemenuli"><a href="#burgers" class="scroll">Burgers</a></li>
          <li class="productmobilemenuli"><a href="#burritos" class="scroll">Burritos</a></li>
          <li class="productmobilemenuli"><a href="#taco" class="scroll">Taco</a></li>
          <li class="productmobilemenuli"><a href="#salads" class="scroll">Salads</a></li>
          <li class="productmobilemenuli"><a href="#rice" class="scroll">Rice</a></li>
          <li class="productmobilemenuli"><a href="#sides" class="scroll">Sides</a></li>
          <li class="productmobilemenuli"><a href="#drinks" class="scroll">Drinks</a></li>
        </ul>
      </div>
    </div>
</div>
</div>
{{-- Mobile Product Navigation Starts --}}
<div data-spy="scroll" data-target="#items" data-offset="80" class="scrollspydiv">
  <div id="navbar-order" class="prodmainmenu cartband fixedtotop">
      <div class="container-fluid">
        <div class="main-container">
          <ul class="nav nav-tabs" role="tablist">
      <?php
        $id=\Auth::user()->restaurant_id;
      ?>
            <!-- <li class="displaynonemobonly displaynonelgmob"><a href="/selforder/{{$id}}"><img  class="selfordernavlogo" src="/images/grillies-logo-white.png"></a></li> -->
            <li class="displaynonemobonly displaynonelgmob">
              <a href="/selforder">
                <img class="ordernavlogo selforder" src="/images/grillies-logo-white.png" style="display: inline;">
              </a>
            </li>
            <li class="displaynonemobonly"><a href="#burgers" class="scroll">Burgers</a></li>
            <li class="displaynonemobonly"><a href="#burritos" class="scroll">Burritos</a></li>
            <li class="displaynonemobonly"><a href="#taco" class="scroll">Tacos</a></li>
            <li class="displaynonemobonly"><a href="#salads" class="scroll">Salads</a></li>
            <li class="displaynonemobonly"><a href="#rice" class="scroll">Rice</a></li>
            <li class="displaynonemobonly"><a href="#sides" class="scroll">Sides</a></li>
            <li class="displaynonemobonly"><a href="#drinks" class="scroll">Drinks</a></li>

            @if($grand_total <= 1)
              <div class="redbandcarttotal">
                 <a href="#order-summary-div" class="scroll redbandcarttotalbtn" redtab_scroll>
                    <span class="grandtotal redtab_grandtotal"><i class="glyphicon glyphicon-shopping-cart"></i> &nbsp${{decimal_limit($grand_total)}}</span>
                 </a>
                 <a href="/checkout" class="redtab_checkout_btn">
                    <span class="changecheckoutbutton">
                      <span class="btn btn-default pickupminimumalert">Checkout <span class="glyphicon glyphicon-forward"></span>
                      </span>
                    </span>
                </a>
            </div>
              @else
                <div class="redbandcarttotal">
                  <a href="#order-summary-div" class="scroll redbandcarttotalbtn" redtab_scroll>
                     <span class="grandtotal redtab_grandtotal"><i class="glyphicon glyphicon-shopping-cart"></i> &nbsp${{decimal_limit($grand_total)}}</span>
                  </a>
                  <a href="/selforder/selfordercheckout" class="redtab_checkout_btn">
                    <span class="changecheckoutbutton">
                      <span class="btn btn-warning">Checkout <span class="glyphicon glyphicon-forward"></span>
                      </span>
                    </span>
                  </a>
              </div>
              @endif

        </div>
      </div>
  </div>
</div>
<?php
$val = Cookie::get('temp_order_id');
?>
<!-- <span><a href="/selforder/{{$id}}"><span class="glyphicon glyphicon-arrow-left"></span> Home</a>&nbsp&nbsp
<span><a href="/logout">Logout</a></span>
<form id="logout-form" action="logout" method="POST" style="display: none;">
 {{ csrf_field() }}
 </form> -->
      <div class="items" id="selfitems">
        <div class="container-fluid">
        <div class="main-container">
          <div class="product-thumbs col-lg-9">
            <div id="burgers">
              <h2>Burgers </h2>
              <div class="row">
                @include ('product-items.miniburger-each')
                @include ('product-items.burger-each')
              </div>
            </div>
            <div id="burritos">
              <h2>Burritos</h2>
              <div class="row">
                @include ('product-items.burritos-each')
              </div>
            </div>
            <div id="taco">
              <h2>Tacos</h2>
              <div class="row">

                @include ('product-items.taco-each')

              </div>
            </div>
            <div id="salads">
              <h2>Salads</h2>
              <div class="row">
               @include ('product-items.minisalad-each')
               @include ('product-items.nachosalad-each')
                @include ('product-items.salad-each')
              </div>
            </div>

            <div id="rice">
              <h2>Rice</h2>
              <div class="row">
                @include ('product-items.minirice-each')
                @include ('product-items.rice-each')
              </div>
            </div>
            <div id="sides">
              <h2>Sides</h2>
              <div class="row">
                 @include ('product-items.side-each')
              </div>
            </div>
            <div id="drinks">
              <h2>Drinks</h2>
              <div class="row">
               @include ('product-items.drink-each')

              </div>
            </div>
          </div>
@include('modal.customize')
@include('selforder.ordersummary')

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
      <!-- <script type="text/javascript">
        window.onload=function(){
          setTimeout(function(){
              $('html, body').animate({
                      scrollTop: $('#items').offset().top-6
                  }, 1000);
            }, 200);
        }
      </script> -->
@endsection
