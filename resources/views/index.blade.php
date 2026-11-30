@extends('layouts.master')
@section('bannerclass')
<div class="home-banner banner">
<div class="video">
		<video class="video-bg displaynonemobonly" preload="auto" muted autoplay loop>
    	<source src="/images/grilliesnewvideo.mp4" type="video/mp4">
		</video>
		<div class="black-trans">
			<div class="main-banner">
					<div class="main-container">
@endsection
@section('bannercontent')
  <div class="homebanner-text">
    <h1>Eat fresh <span class="brightredtext">from the Grill...</span></h1>
    <a href="#ordertype" class="bannerbutton scroll">Get started</a>
  </div>
          </div>
        </div>
      </div>
</div>
@endsection
@section('maincontent')

<!--================offer band start===============-->
              @include ('layouts.offerband')
<!--================Main content start===============-->

      <div class="secondband" id="ordertype">
        <div class="container-fluid">
        <div class="main-container">
          <h2 >Pick your <span class="redtext">order type</span></h2>
          <div class="row">
            
             <div class="col-sm-4 col-md-4 col-lg-4">
              <div class="thumbnail pickup">
                <span class="secondbandimg glyphicon glyphicon-shopping-cart"></span>
                <div class="caption">
                  <h3 class="redtext">Online pickup order</h3>
                  <p>Hungry and in a hurry? Order your food online and pick it up en route your meeting. We will keep it nicely packed for you.</p>
                  <p>
                    <a href="javascript:void(0)">
                      <button type="button" class="btn btn-danger indexpickupbtn" data-toggle="modal" data-target="#deliveryTypeModal">Order now</button>
                    </a>
                  </p>
                </div>
              </div>
            </div>

            <div class="col-sm-4 col-md-4 col-lg-4">
              <div class="thumbnail">
                <span class="secondbandimg glyphicon glyphicon-phone-alt"></span>
                <div class="caption">
                  <h3 class="redtext">Phone order</h3>
                  <p>Delicious food is just one quick phone call away. Call us now to get your next meal delivered right at the comfort of your home
</p>
                  <p><a href="/phoneorder" class="btn btn-danger" role="button">Order now</a></p>
                </div>
              </div>
            </div>
						<div class="col-sm-4 col-md-4 col-lg-4">
              <div class="thumbnail">
                <span class="secondbandimg glyphicon glyphicon-send"></span>
                <div class="caption">
                  <h3 class="redtext">Online delivery order</h3>
                  <p>Customize your meal to any extent with our online order system and get it delivered hot & fresh at your home for that next meal.</p>
                  <p>
                    <a href="javascript:void(0)">
                      <button type="button" class="btn btn-danger indexdeliverybtn" data-toggle="modal" data-target="#deliveryTypeModal">Order now</button>
                    </a>
                  </p>
                </div>
              </div>
            </div>
           
</div>
          </div>
@include('modal.deliverytype')
        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection
