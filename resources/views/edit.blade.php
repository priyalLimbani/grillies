@extends('layouts.manager.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
<!-- @section('fixedheadercontent')
  <button type="button" class="btn btn-default backbutton"><span class="fa fa-chevron-left"></span> Back</button>
<br>
<h2 class="page-header">Album: {{$album->name}}</h2>
@endsection -->
@section('headercontent')
  <form method="post" action="/cms/album/{{$album->id}}/update" class="formwidth form-horizontal" id="select_album_form" >
    {{ csrf_field() }}
    {{ method_field('PATCH') }}
    <label for="album_name">Album name<span class="dangertext">*</span></label>
      <div class="input-group col-lg-8">
        <span class="input-group-addon"><span class="fa fa-picture-o"></span></span>
        <input required type="text" name="album_name" id="album_name" value="{{$album->name}}" class="form-control" placeholder="Album name" />
        <span class="input-group-btn">
          <button class="btn btn-success" type="submit">Update</button>
        </span>
      </div>

    @include('layouts.errors')
    <br />
  </form>
  <div class="row">
    @foreach ($album->albumimages as $images)
      <div class="col-lg-3">
        <div class="thumbnail">
            <img src="/storage/upload/gallery/thumb/{{$images->image_file}}" alt="">
            <div class="caption">
              <input type="hidden" class="image_id" value="{{$images->id}}">
              <button type="button" class="btn btn-danger deleteimage">
                Delete
              </button>
            </div>
        </div>
      </div>
    @endforeach
  </div>
  <h2>Add more files</h2>
  <form action="{{ url('cms/uploadpics')}}" class="dropzone formwidth form-horizontal" id="gallerydropzone">
    {{ csrf_field() }}
    <input type="hidden" name="album_id" value="{{$album->id}}">
  </form>
@endsection
