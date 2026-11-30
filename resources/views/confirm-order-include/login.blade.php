<div class="checkout2 col-lg-5 nopadding">
  <div>
    <label for="email" class="smalltext">Please provide your Email to Login/Sign Up before you place the order </label>
    <input type="hidden" id="token" value="{{ csrf_token() }}">
        <div class="input-group">
          <span class="input-group-addon checkdiv" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="email" class="form-control checkdiv" id="checkemail"  placeholder="Email address" aria-describedby="basic-addon1" required>
        </div><br>

<!--form for signup -->
   <form class="form-horizontal signupform" role="form" method="POST" action="{{ route('register') }}" hidden="true">
        {{csrf_field()}}
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="email" class="form-control signupemail email" name="email" placeholder="Email address" aria-describedby="basic-addon1">
        </div><br>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="password" class="form-control password" name="password" placeholder="password" aria-describedby="basic-addon1">
        </div><br>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="confirm password" aria-describedby="basic-addon1">
        </div><br>
        <button  class="btn btn-primary uppercase fullwidth loginsignup" id="loginbutton" type="submit">Login/Signup <span class="glyphicon glyphicon-forward"></span></button><br><br>
  </form>

<!--form for login -->
   <form class="form-horizontal loginform" role="form" method="POST" action="{{ route('login') }}" hidden="true">
        {{csrf_field()}}
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="text" class="form-control loginemail" id="email" name="email" placeholder="Email address" aria-describedby="basic-addon1">
        </div><br>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-envelope"></span></span>
          <input type="password" class="form-control" id="password" name="password" placeholder="password" aria-describedby="basic-addon1">
        </div><br>
        <button  class="btn btn-primary uppercase fullwidth loginsignup" type="submit">Login/Signup <span class="glyphicon glyphicon-forward"></span></button><br><br>
  </form>

        <button id="loginproceed" class="btn btn-success uppercase fullwidth checkdiv" type="button" data-toggle="collapse">Proceed <span class="glyphicon glyphicon-forward"></span></button>
        <br><br>
  @if(!auth::check())
        <div class="centertext smalltext checkdiv">Or</div>
<br>
    <button class="btn btn-default uppercase fullwidth checkdiv" type="button" id="guestproceed"  data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Place order as Guest <span class="glyphicon glyphicon-forward"></span></button>
@endif
  </div>
</div>
