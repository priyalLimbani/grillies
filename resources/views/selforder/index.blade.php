@extends('layouts.selforder.master')



<?php

$id=\Auth::user()->restaurant_id;

?>



@section('maincontent')



<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">



  <span class="logoutselforder"><a href="/logout"><span class="glyphicon glyphicon-off"></span></a></span>

  <?php

      $i=1;

   ?>

    <!-- Indicators -->



    <ol class="carousel-indicators">

      @foreach($albumpics as $album)

      <li data-target="#carousel-example-generic" data-slide-to="0" class="{{$i=='1'?'active':null}}"></li>

      <?php $i++; ?>

     @endforeach

    </ol>



    <?php

        $i=1;

     ?>

    <!-- Wrapper for slides -->

    <div class="carousel-inner" role="listbox">

        @foreach($albumpics as $album)

        <div class="item {{$i=='1'?'active':null}}">

           <img src="/images/album-photos/{{$album->image_name}}" alt="profile Pic"/>

         </div>

        <?php $i++; ?>

       @endforeach

    </div>



    <!-- Controls -->

    <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">

      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>

      <span class="sr-only">Previous</span>

    </a>

    <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">

      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>

      <span class="sr-only">Next</span>

    </a>

</div>





<div class="container-fluid">

  <div class="main-container">

    <div class="placeselforder">



      <h2>Place Your Order</h2>



      <form method="post" action="/selforder/neworderdine" class="form-horizontal">

        {{ csrf_field() }}

        <input type="hidden" value="{{$id}}" id="selfordertype" name="selfordertype">

        <input type="hidden" name="dine" value="DineIn">

        <input type="submit" class="btn btn-danger" value="Dine-In">

      </form>



      <form method="post" action="/selforder/newordertakeout" class="form-horizontal">

        {{ csrf_field() }}

        <input type="hidden" value="{{$id}}" id="selfordertype" name="selfordertype">

        <input type="hidden" name="takeout" value="takeout">

        <input type="submit" class="btn btn-danger" value="Take-Out">

      </form>



    </div>



  </div><!-- /.main-container-->

</div><!-- /.container-fluid -->









@endsection

