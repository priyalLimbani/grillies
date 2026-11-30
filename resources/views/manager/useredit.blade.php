@extends('layouts.manager.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Edit Profile</h2>
<a href="/manager/user-profile" class="bannerbutton scroll">View orders</a>
@endsection
@section('maincontent')
</div>
      <div class="editusercontainer">
        <div class="container-fluid">
        <div class="main-container">
          <h2>Delivery address</h2>
          <div class="row">
          <div class="col-lg-3">
            <div class="thumbnail addressthumb nopadding">
              <div class="addressdetails">
                <span class="label label-default">John Doe</span>
                <br><br>
                  2632, Danforth Avenue <br>
                  M4C1L7<br>
                  Toronto, Ontario
                <div class="mobileno greytext">Mobile: +1-6477481235</div>
              </div>
              <div class="caption">
                <a class="btn btn-default" href=""><span class="glyphicon glyphicon-edit"></span> Edit</a>
                <a href="" class="btn btn-danger pull-right">Delete</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="thumbnail addressthumb nopadding">
              <div class="addressdetails">
                <span class="label label-default">John Doe</span>
                <br><br>
                  2632, Danforth Avenue <br>
                  M4C1L7<br>
                  Toronto, Ontario
                <div class="mobileno greytext">Mobile: +1-6477481235</div>
              </div>
              <div class="caption">
                <a class="btn btn-default" href=""><span class="glyphicon glyphicon-edit"></span> Edit</a>
                <a href="" class="btn btn-danger pull-right">Delete</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="thumbnail addressthumb nopadding">
              <div class="addressdetails">
                <span class="label label-default">John Doe</span>
                <br><br>
                  2632, Danforth Avenue <br>
                  M4C1L7<br>
                  Toronto, Ontario
                <div class="mobileno greytext">Mobile: +1-6477481235</div>
              </div>
              <div class="caption">
                <a class="btn btn-default" href=""><span class="glyphicon glyphicon-edit"></span> Edit</a>
                <a href="" class="btn btn-danger pull-right">Delete</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="thumbnail addressthumb nopadding addnewaddress pointer" id="addnewaddress">
              <div class="addressdetails">
                <span class="glyphicon glyphicon-plus"> </span><br>
                Add new address
              </div>
            </div>
          </div>
      </div>
          <div class="col-lg-4 nopadding">
            <label>Registered email</label>
            <div class="input-group">
                <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
                    @if (Auth::user()->role=="user")
                    <input type="text" class="form-control" id="email" placeholder="Email address" aria-describedby="basic-addon1" value="{{Auth::user()->email}}" readonly >
                  @else
                    <input type="text" class="form-control" id="email" placeholder="Email address" aria-describedby="basic-addon1" readonly >
                  @endif
                <span class="input-group-btn" id="basic-addon1"><button class="btn btn-success">Change password</button></span>
            </div>
          </div>

          @include ('modal.customize')

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection
