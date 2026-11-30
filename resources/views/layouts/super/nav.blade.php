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
    @if(Auth::user()->role=='manager')
      <li><a href="/manager/{{Auth::user()->restaurant_id}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
    @elseif(Auth::user()->role=='super')
      <li><a href="/super"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
    @elseif(Auth::user()->role=='seniormanager')
      <li><a href="/senior-manager"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
    @else
      <li><a href="/user/{{Auth::user()->id}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
    @endif
      <li>
        <a href="/logout">
            Logout
        </a>
        <form id="logout-form" action="logout" method="POST" style="display: none;">
         {{ csrf_field() }}
         </form>
      </li>
    @endif  </ul>

</div><!-- /.navbar-collapse -->


<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

  <ul class="nav navbar-nav navbar-right secondnav" id="main-menu">
    @if(Auth::user()->role=='super')
    <li><a class="nopadding" href="/"><img class="ordernavlogo" src="/images/grillies-logo-white.png"></a></li>
    <li><a href="/super" <?php if ($active=='orders') {echo 'class="active-nav"';}?>>Orders</a></li>
    <li><a href="/super/pointsystem" <?php if ($active=='pointsystem') {echo 'class="active-nav"';}?>>Point System</a></li>
    <li><a href="/super/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
    <li><a href="/super/flash-msg" <?php if ($active=='flash') {echo 'class="active-nav"';}?>>Flash message</a></li>
    <li><a href="/super/deals" <?php if ($active=='deals') {echo 'class="active-nav"';}?>>Deals</a></li>
    <li class="dropdown">
      <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Management <span class="caret"></span></a>
      <ul class="dropdown-menu dark">
        <li><a href="/super/users" <?php if ($active=='manager') {echo 'class="active-nav"';}?>>Managers</a></li>
        <li><a href="{{route('locations.index')}}" <?php if ($active=='locations') {echo 'class="active-nav"';}?>>Restaurants</a></li>
        <li><a href="{{route('employees.index')}}" <?php if ($active=='employees') {echo 'class="active-nav"';}?>>Employees</a></li>
        <li><a href="/super/monthly-data" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Salary</a></li>
        <li><a href="{{route('schedules.index')}}" {{ $active=='schedules' ? 'class="active-nav"' : '' }} >Schedules</a></li>
        <li><a href="{{route('food_services.index')}}" <?php if ($active=='food_services') {echo 'class="active-nav"';}?>>Food Services</a></li>
        <li><a href="{{route('vendors.index')}}" <?php if ($active=='vendors') {echo 'class="active-nav"';}?>>Vendors</a></li>
      </ul>
    </li>
    @elseif(Auth::user()->role=='seniormanager')
      <li><a href="/senior-manager" {{ $active == 'orders' ? 'class="active-nav"' : '' }} >Orders</a></li>
      @if(strpos(Auth::user()->navigationlinks, 'Statement') !== false)
        <li><a href="/senior-manager/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
      @endif
      @if(Auth::user()->employeeDetail->notanemployee=='0')
      <li><a href="/senior-manager/shifts" class="{{request()->path()=='senior-manager/shifts'?'active-nav':null}}">Shifts</a></li>
      <li><a href="/senior-manager/shifts/week-shift" class="{{request()->path()=='senior-manager/shifts/week-shift'?'active-nav':null}}">Unavailability</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Flash message') !== false)
        <li><a href="/senior-manager/flash-msg" <?php if ($active=='flash') {echo 'class="active-nav"';}?>>Flash message</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Deals') !== false)
          <li><a href="/senior-manager/deals" <?php if ($active=='deals') {echo 'class="active-nav"';}?>>Deals</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Schedule') !== false)
        <li><a href="/senior-manager/schedules" {{ $active == 'schedules' ? 'class="active-nav"' : '' }} >Schedules</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Management') !== false)
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Management <span class="caret"></span></a>
          <ul class="dropdown-menu dark">
            @if(strpos(Auth::user()->managementlinks, 'Employees') !== false)
              <li><a href="{{route('employees.index')}}" <?php if ($active=='employees') {echo 'class="active-nav"';}?>>Employees</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Schedules') !== false)
              <li><a href="{{route('schedules.index')}}" {{ $active=='schedules' ? 'class="active-nav"' : '' }} >Schedules</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Food services') !== false)
              <li><a href="{{route('food_services.index')}}" <?php if ($active=='food_services') {echo 'class="active-nav"';}?>>Food Services</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Vendors') !== false)
              <li><a href="{{route('vendors.index')}}" <?php if ($active=='vendors') {echo 'class="active-nav"';}?>>Vendors</a></li>
            @endif
          </ul>
        </li>
      @endif
      
      
    @endif
  </ul>

</div><!-- /.navbar-collapse -->


<!-- Responsive Menu -->
<div class="dispnone mob-menu">
  <input type="hidden" id="menustatus" value="hidden">
<a id="menu-toggle" href="#" class="toggle"><i class="glyphicon glyphicon-menu-hamburger"></i></a>
<div id="sidebar-wrapper">
  <ul class="sidebar-nav">
    @if(Auth::user()->role=='super')
    <li><a href="/super" <?php if ($active=='orders') {echo 'class="active-nav"';}?>>Orders</a></li>
    <li><a href="/super/pointsystem" <?php if ($active=='pointsystem') {echo 'class="active-nav"';}?>>Point System</a></li>
    <li><a href="/super/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
    <li><a href="/super/flash-msg"<?php if ($active=='flash') {echo 'class="active-nav"';}?>>Flash message</a></li>
    <li><a href="/super/deals"<?php if ($active=='deals') {echo 'class="active-nav"';}?>>Deals</a></li>
    <li><a href="/super/users"<?php if ($active=='manager') {echo 'class="active-nav"';}?>>Managers</a></li>
    <li><a href="{{route('locations.index')}}" <?php if ($active=='locations') {echo 'class="active-nav"';}?>>Restaurants</a></li>
    <li><a href="{{route('employees.index')}}" <?php if ($active=='employees') {echo 'class="active-nav"';}?>>Employees</a></li>
    <li><a href="/super/monthly-data" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Salary</a></li>
    <li><a href="{{route('schedules.index')}}" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Schedules</a></li>
    <li><a href="{{route('food_services.index')}}" <?php if ($active=='food_services') {echo 'class="active-nav"';}?>>Food Services</a></li>
    <li><a href="{{route('vendors.index')}}" <?php if ($active=='vendors') {echo 'class="active-nav"';}?>>Vendors</a></li>
    <!-- <li class="test loginid"><a href="javascript:void(0)">
    super@grillies.ca&nbsp;&nbsp; <span class="glyphicon glyphicon-off"></span>
    </a></li> -->
    @elseif(Auth::user()->role=='seniormanager')
      <li><a href="/senior-manager" {{ $active == 'orders' ? 'class="active-nav"' : '' }} >Orders</a></li>
      @if(strpos(Auth::user()->navigationlinks, 'Statement') !== false)
        <li><a href="/senior-manager/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
      @endif
      <li><a href="/senior-manager/shifts" class="{{request()->path()=='senior-manager/shifts'?'active-nav':null}}">Shifts</a></li>
      <li><a href="/senior-manager/shifts/week-shift" class="{{request()->path()=='senior-manager/shifts/week-shift'?'active-nav':null}}">Unavailability</a></li>
      @if(strpos(Auth::user()->navigationlinks, 'Flash message') !== false)
        <li><a href="/senior-manager/flash-msg" <?php if ($active=='flash') {echo 'class="active-nav"';}?>>Flash message</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Deals') !== false)
          <li><a href="/senior-manager/deals" <?php if ($active=='deals') {echo 'class="active-nav"';}?>>Deals</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Schedule') !== false)
        <li><a href="/senior-manager/schedules" {{ $active == 'schedules' ? 'class="active-nav"' : '' }} >Schedules</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Management') !== false)
            @if(strpos(Auth::user()->managementlinks, 'Employees') !== false)
              <li><a href="{{route('employees.index')}}" <?php if ($active=='employees') {echo 'class="active-nav"';}?>>Employees</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Schedules') !== false)
              <li><a href="{{route('schedules.index')}}" {{ $active=='schedules' ? 'class="active-nav"' : '' }} >Schedules</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Food services') !== false)
              <li><a href="{{route('food_services.index')}}" <?php if ($active=='food_services') {echo 'class="active-nav"';}?>>Food Services</a></li>
            @endif
            @if(strpos(Auth::user()->managementlinks, 'Vendors') !== false)
              <li><a href="{{route('vendors.index')}}" <?php if ($active=='vendors') {echo 'class="active-nav"';}?>>Vendors</a></li>
            @endif
      @endif
    @endif
    @if(Auth::check())
      <li><a href="/user/{{Auth::user()->id}}"><span class=" displaynonemobonly glyphicon glyphicon-log-in"></span> &nbsp;My Account</a></li>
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
