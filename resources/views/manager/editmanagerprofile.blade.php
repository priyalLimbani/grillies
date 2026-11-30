@extends('layouts.manager.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Change Password</h2>


@endsection

@section('maincontent')
<?php
  $restaurant_id= Request::segment(2);
 ?>

  <input type="hidden" id="token" value="{{csrf_token()}}">
  <div class="container-fluid">
    <div class="main-container">

      <br>
      @if( Session::has( 'success' ))
        <div class="alert alert-success alert-block flashmsg">
          {{ Session::get( 'success' ) }}
        </div>
      @endif
      @if( Session::has( 'warning' ))
        <div class="alert alert-warning alert-block flashmsg">
          {{ Session::get( 'warning' ) }}
        </div>
      @endif

      <br>
          <h3>Change Password</h3>
          <form action="/manager/{{$restaurant_id}}/changepassword" method="post">
            {{csrf_field()}}


            <div class="col-lg-6 nopadding">

              <table class="table table-bordered">
                <tr>
                  <td><label for="name">Enter Existing Password</label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                    <input type="password" class="form-control" name="existpass" placeholder="Enter Password" aria-describedby="basic-addon1" required>
                  </div>
                  </td>
                </tr>

                <tr>
                  <td><label for="name">Enter New Password</label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                    <input type="password" class="form-control" name="newpass" placeholder="Enter New Password" aria-describedby="basic-addon1" required>
                  </div>
                  </td>
                </tr>

                <tr>
                  <td><label for="name">Re-Enter New Password</label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                    <input type="password" class="form-control" name="reenternewpass"  placeholder="Re-enter new password" aria-describedby="basic-addon1" required>
                  </div>
                  </td>
                </tr>

              </table>

              <button class="btn btn-primary" type="submit">Submit</button>

          </form>
        </div>
      </div><!-- /.main-container-->
    </div><!-- /.container-fluid -->

@endsection
