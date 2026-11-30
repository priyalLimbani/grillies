@if(auth::user()->role=='user')
    @php($layout='layouts.master')
@else
  @php($layout='layouts.manager.master')
@endif
@extends($layout)

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Edit Profile</h2>
<a href="/user/{{$user_id}}" class="bannerbutton scroll">View orders</a>
@endsection

@section('maincontent')
</div>
      <div class="editusercontainer">
        <div class="container-fluid">
        <div class="main-container">
          @if( Session::has( 'success' ))
            <div class="alert alert-success alert-block flashmsg">
              {{ Session::get( 'success' ) }}
            </div>
          @endif
          @php($userrank=userrank($user_id))
          <h3><b>Total order count:</b> {{$userrank[0]}} ({{$userrank[1]}})</h3>
          <h2>Delivery address</h2>
              @include ('/confirm-order-include/address')
              @include ('/confirm-order-include/newaddress')
          <div class="col-lg-12 changepasswordtext">
          <div class="col-lg-4 nopadding">
            <label>Registered email</label>
            <div class="input-group">
                <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
                  @if (useremail($user_id)!=null || useremail!='')
                    <input type="text" class="form-control" id="email" placeholder="Email address" aria-describedby="basic-addon1" value="{{useremail($user_id)}}" readonly >
                  @else
                    <input type="text" class="form-control" id="email" placeholder="Email address" aria-describedby="basic-addon1" readonly value="No email found" >
                  @endif
                {{-- <span class="input-group-btn" id="basic-addon1"><button class="btn btn-success"  data-toggle="modal" data-target="#changepass">Change password</button></span> --}}
            </div>
          </div>
        </div>
          @include ('modal.customize')
          @include('modal.changepassword')

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection
