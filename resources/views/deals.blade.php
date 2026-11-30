@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Latest <span class="brightredtext">deals</span></h2>
<!--<a href="#burgers" class="bannerbutton scroll">Get started</a>-->
@endsection

@section('maincontent')

<!--================offer band start===============-->
@include ('layouts.offerband')
<!--================offer thumbnails start===============-->
<div class="deals" id="deals">
  <div class="container-fluid">
    <div class="main-container">
      <div class="deal-thumbs col-lg-12">
        <div class="row">

          @if($alldeals->isEmpty())
            <h2>NO DEALS AVAILABLE. STAY TUNED FOR EXCITING DEALS</h2>
          @else
            @include ('deal-each')
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
