@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner">
  @endsection

  @section('bannercontent')
  <h2> <span class="brightredtext">Contact</span> us</h2>
  @endsection

  @section('maincontent')
  @if( Session::has( 'success' ))
  <div class="alert alert-success alert-block flashmsg">
    {{ Session::get( 'success' ) }}
  </div>
  @endif
  <div class="mainfeedback" id="mainfeedback">
    <div class="container-fluid">
      <div class="main-container">
        <div class="col-lg-12 rest-location">
          <div class="row rest-con">
            <div class="col-md-3">
              <big class="redtext "> Email us at</big>
              <p><a href="mailto:grilliesinc@gmail.com">grilliesinc@gmail.com</a> </p>
            </div>
            <div class="col-md-3">
              <div class="social">
                  <big class="redtext ">  Follow Us</big><br>
                <li><a target="_blank" href="https://www.facebook.com/GrilliesInc/"><img src="/images/social-icons/fb.png"  class=""></a></li>
                <li><a target="_blank" href="javascript:void()"><img src="/images/social-icons/twitter.png"  class=""></a></li>
                <li><a target="_blank" href="https://www.instagram.com/grillies/"><img src="/images/social-icons/insta.png"  class=""></a></li>
                <li><a target="_blank" href="https://www.tripadvisor.in/Restaurant_Review-g155019-d4602874-Reviews-Grillies-Toronto_Ontario.html"><img src="/images/social-icons/tripadvisor.png" class=""></a></li>
              </div>
            </div>
        </div>
      </div>
        <div class="col-lg-12 rest-location">
          <h3 class="redtext "> Restaurant Locations</h3>
          <div class="row">

            <?php $result= restaurantlocation();
              foreach ($result as $key => $value) {
              
            ?>

            <div class="col-mb-2 col-md-3 col-xs-12">
              <span class="glyphicon glyphicon-map-marker"></span>
              <h4><b>{{ $value->shortname }}</b></h4>
              <p>
                {{ $value->fullname }}
                <br>
                Phone: <a href="tel:{{$value->phone}}">{{$value->phone}}</a></p>
            </div>

            <?php } ?>

        </div>
        </div>
      </div><!-- /.main-container-->
    </div><!-- /.container-fluid -->
    <div class="container-fluid touch-back">
      <div class="main-container">
        <div class="col-lg-12">
          <h3 class="touch redtext">Get in touch</h3>
          <form method="post" action="/feedback" class="formwidth form-horizontal">
            {{ csrf_field() }}
            <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-10">
              <div class="">
                <label for="name">Your Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required />
             </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-10">
              <div class="">
                <label for="number">Contact Number</label>
                <input type="tel" name="contactno" id="contactno" class="form-control" placeholder="Contact number" required />
             </div>
            </div>
            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-10">
              <div class="">
                <label for="email">Email address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email address" required />
             </div>
            </div>
            <div class=" col-lg-12 col-md-12 col-sm-6 col-xs-10">
              <div class="">
                <label for="message">Message</label>
                <textarea name="message" rows="4" id="message" class="form-control" placeholder="Message" required></textarea>                               
            </div>
            </div>
          </div>
            @include('layouts.errors')
            <br />
            <div class="text-center">
            <button type="submit" class="btn btn-success">Submit</button>
            </div>
          </form>
        </div>
        
      </div><!-- /.main-container-->
    </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
  @endsection