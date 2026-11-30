<!-- Brand and toggle get grouped for better mobile display -->
<?php $urlpath=getUrlPath();

if ($urlpath=='super/flash-msg'){
  $active='flash';
}
elseif ($urlpath=='super/deals'){
  $active='deals';
}
elseif ($urlpath=='super/users'){
  $active='manager';
}
elseif ($urlpath=='super/statements'){
  $active='statements';
}
elseif ($urlpath=='super/locations'){
  $active='locations';
}
elseif ($urlpath=='super/employees'){
  $active='employees';
}
elseif ($urlpath=='super/food_services'){
  $active='food_services';
}
elseif ($urlpath=='super/vendors'){
  $active='vendors';
}
elseif ($urlpath=='super/error-transaction-detail'){
  $active='error';
}
else {
    $active='';
}
?>
<div class="navbar-header">
  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
    <span class="sr-only">Toggle navigation</span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
  </button>
  <a class="navbar-brand nopadding" href="/super"><img src="/images/grillies-logo.png" class="logo" alt="Grillies logo"></a>
</div>

<!-- Collect the nav links, forms, and other content for toggling -->
<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

  <ul class="nav navbar-nav navbar-right firstnav">
    @if(Auth::check())
      <li>
        <a href="/logout" class="active-nav">
            Logout
        </a>
        <form id="logout-form" action="logout" method="POST" style="display: none;">
         {{ csrf_field() }}
         </form>
      </li>
    @endif  
    </ul>

</div><!-- /.navbar-collapse -->


<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

  <ul class="nav navbar-nav navbar-right secondnav" id="main-menu">
    <li><a class="nopadding" href="/"><img class="ordernavlogo" src="/images/grillies-logo-white.png"></a></li>
    <li><a href="/employee/shifts" class="{{request()->path()=='employee/shifts'?'active-nav':null}}"> &nbsp;Shifts</a></li>
    <li><a href="/employee/shifts/week-shift" class="{{request()->path()=='employee/shifts/week-shift'?'active-nav':null}}"> &nbsp;Unavailability</a></li>
  </ul>

</div><!-- /.navbar-collapse -->


<!-- Responsive Menu -->
<div class="dispnone mob-menu">
  <input type="hidden" id="menustatus" value="hidden">
<a id="menu-toggle" href="#" class="toggle"><i class="glyphicon glyphicon-menu-hamburger"></i></a>
<div id="sidebar-wrapper">
  <ul class="sidebar-nav">
    <li><a href="/employee/shifts">Shifts</a></li>
    <li><a href="/employee/shifts/week-shift">Unavailability</a></li>
    @if(Auth::check())
      
      <li>
        <a href="/logout">
            Logout
        </a>
        <form id="logout-form" action="logout" method="POST" style="display: none;">
         {{ csrf_field() }}
         </form>
      </li>
    @endif
  </ul>
</div>
</div>
