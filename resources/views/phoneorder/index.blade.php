@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Phone order at <span class="brightredtext">Grillies</span></h2>
<a href="#burgers" class="bannerbutton scroll">Get started</a>
 
</div>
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
  {{-- Mobile Product Navigation Starts --}}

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
	          </ul>
	        </div>
	      </div>
	  </div>
	</div>

	<div class="items" id="items">
		<div class="container-fluid">
		<div class="main-container">

			<div class="product-thumbs col-lg-12">
			<div class="phn-items">
			<strong><p class="phn-txt text-center"><h4><!-- To place your order on phone, simply call us on 647-748-1235 (for Danforth Avenue), 647-748-1236 (for Bayview Avenue) or 416-603-1232 (for Dundas Street). You can click on order now button located with each item to view the customization options. -->
			<p class="phn-txt text-center">You can click on ‘Check toppings’ button located with each item to view the customization
options.  To place your orders on Phone, simply call us on the following numbers:	</p><br>

			</h4></p></strong>
		</div>
			
		<div class="phn-items">
			<table class="table table-bordered contact-tbl text-center">
				<thead class="thead-dark">
				  <tr>
					<th class=" text-center">Location</th>
					<th class=" text-center">Phone</th>
				  </tr>
				</thead>
				<?php $result= restaurantlocation();
              		foreach ($result as $key => $value) {
              			if($key % 1 == 0){
              				echo "<tr></tr>";
              			}
               ?>
				
					<td class="rest-name">{{ $value->shortname }} </td>
					<td><span class="glyphicon glyphicon-earphone"></span> <a href="tel:{{ $value->phone }}">{{ $value->phone }} </a> </td>
				
				<?php } ?>
			  </table>
			</div>
	<div class="locationdiv" style="
	    text-align: center;
	    font-weight: bold;
	    font-size: 151%;
	    margin-top: 30px;
	    margin-bottom: 40px;
	">
	    Select location to view menu
	<br>			
		<div class="btn-group">
	      <button type="button" id="btn-locations" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color:blue !important;">
	      	<?php 
	      	
	      	if(isset($_GET['id']) && $_GET['id']) {
	      		$restaurant_id=$locations[$_GET['id']-1]->id;
	      		echo $locations[$_GET['id']-1]->shortname;
	      	}else{ 
	      		//echo $_GET['id'];
	      		$restaurant_id=$locations[0]->id;
	      		echo "Select Location"; } ?><span class="caret"></span>
	      </button>
	      <ul class="dropdown-menu">
	        @foreach($locations as $key => $location)
	          <li><a href="?id={{$location->id}}">{{$location->shortname}}</a></li>
	        @endforeach
	      </ul>
	    </div>
	  </div>
    	<?php if(isset($_GET['id']) && $_GET['id']) { ?>
				<div id="burgers">
					<h2>Burgers</h2>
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
		<?php } ?>
  @include ('phoneorder.modal.customize')
		 </div><!-- /.main-container-->
		</div><!-- /.container-fluid -->
	 </div><!-- /.second-banner -->


@endsection
