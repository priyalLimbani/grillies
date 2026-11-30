@extends('layouts.manager.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Upload Photos</h2>
@endsection
@section('maincontent')
<?php
  if(\Auth::user()->role=='super'){
    $id= Request::segment(2);
  }
  elseif(\Auth::user()->role=='manager'){
    $id=\Auth::user()->locations->first();
  }
  else{
  }
?>
<div class="container-fluid">
<div class="main-container">
<div class="input-group col-lg-8">
      <!-- <form method="post" action="/manager/{{$id}}/uploadalbum" class="formwidth form-horizontal" id="select_album_form" >
        {{ csrf_field() }}
        {{ method_field('PATCH') }}
        <label for="album_name">Album name<span class="dangertext">*</span></label>
            <span class="input-group-addon"><span class="fa fa-picture-o"></span></span>
            <span class="input-group-btn">
              <button class="btn btn-success" type="submit">Update</button>
            </span>

    </form> -->
    <br><br>
    <input type="hidden" value="{{$id}}" id="rest_id">
    <input type="hidden" id="token" value="{{ csrf_token() }}">
    <div class="row">
      @foreach($albumpics as $album)
        <div class="col-sm-6 col-md-4 col-lg-4">
          <div class="thumbnail">
           <img src="/images/album-thumbnails/{{$album->image_name}}" alt="profile Pic">
            <div class="caption">
              <a href="#" class="btn btn-danger delete-image" role="button">Delete</a>
                <input type="hidden" value="{{$album->id}}">
            </div>
          </div>
        </div>
      @endforeach
   </div>
    <br>
          <h2>Add more files</h2>
          <p>Recommended size: 1366px X 430px </p>
          <form method="post" action="/manager/{{$id}}/uploadalbum" class="dropzone albumupload" id="gallerydropzone">
            {{ csrf_field() }}
            <input type="hidden" value="{{$id}}" name="restid"/>
          </form>
        @include('layouts.errors')
        <br />
</div> <!--col-lg-8 -->
</div><!--container -->
</div><!--main -->
@endsection
