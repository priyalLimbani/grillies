<!-- Brand and toggle get grouped for better mobile display -->
<?php

$urlpath=getUrlPath();

if ($urlpath==''){
  $active='home';
}
elseif ($urlpath=='phoneorder'){
  $active='phoneorder';
}
elseif ($urlpath=='deals'){
  $active='deals';
}
elseif ($urlpath=='order'){
  $active='order';
}
elseif ($urlpath=='feedback'){
  $active='feedback';
}
elseif (preg_match('/manager\/\d+$/', $urlpath) || preg_match('/manager\/\d+\/managercheckout/', $urlpath)
  || preg_match('/manager\/\d+\/new-order$/', $urlpath)){
  $active='order';
}
elseif (preg_match('/manager\/\d+\/statements/', $urlpath)){
  $active='statements';
}
elseif (preg_match('/manager\/\d+\/expenses/', $urlpath)){
  $active='expenses';
}
elseif (preg_match('/manager\/\d+\/settings/', $urlpath)){
  $active='setting';
}
elseif (preg_match('/manager\/\d+\/uploadalbum/', $urlpath)){
  $active='album';
}
elseif (preg_match('/manager\/\d+\/editmanagerprofile/', $urlpath)){
  $active='password';
}
elseif (preg_match('/manager\/\d+\/cash-register/', $urlpath)){
  $active='cash-register';
}
else {
    $active='';
}



if (Auth::user()->role=="manager") {
  $managerid=\Auth::user()->locations->first()->id;
}
else{
  $managerid=Request::segment(2);
}
?>
<div class="navbar-header">
  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
    <span class="sr-only">Toggle navigation</span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
  </button>
  <a class="navbar-brand nopadding" href="/manager/{{$managerid}}"><img src="/images/grillies-logo.png" class="logo" alt="Grillies logo"></a>
</div>

<!-- Collect the nav links, forms, and other content for toggling -->
<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

  <ul class="nav navbar-nav navbar-right firstnav">
    <!-- <li class="pull-right test loginid"><a href="javascript:void(0)">
      Danforth | johndoe@grillies.ca&nbsp;&nbsp; <span class="glyphicon glyphicon-off"></span>
    </a></li> -->
    @if(Auth::check())
        <?php
          if(Auth::user()->role=="super") {
            echo"
              <li><a href='/super'>Back to Super Panel</a></li>";
          }
        ?>
          @if(Auth::user()->role=='manager')
          <li><a href="/manager/{{$managerid}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
          @elseif(Auth::user()->role=='super')
            <li><a href="/super"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
          @elseif(Auth::user()->role=='seniormanager')
            <li><a href="/senior-manager"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
          @else
          <li><a href="/user/{{Auth::user()->id}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;{{getPanelName()}}</a></li>
          @endif
      <li>
        
      @if(strpos(Auth::user()->navigationlinks, 'Change password') !== false)
      <li ><a href="/manager/{{$managerid}}/editmanagerprofile" <?php if ($active=='password') {echo 'class="active-nav"';}?>>Change Password</a></li>
    @endif
        @if(strpos(Auth::user()->navigationlinks, 'Settings') !== false)
        <li><a href="/manager/{{$managerid}}/settings" <?php if ($active=='setting') {echo 'class="active-nav"';}?>>Settings</a></li>
      @endif
        <li><a href="/logout">
            Logout
        </a></li>
        <form id="logout-form" action="logout" method="POST" style="display: none;">
         {{ csrf_field() }}
         </form>
      </li>
    @endif


</div><!-- /.navbar-collapse -->


<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

  <ul class="nav navbar-nav navbar-right secondnav">
    <li><a class="nopadding" href="/manager/{{$managerid}}"><img class="ordernavlogo" src="/images/grillies-logo-white.png"></a></li>
    <li ><a href="/manager/{{$managerid}}" <?php if ($active=='order') {echo 'class="active-nav"';}?>>Orders</a></li>
    <li ><a href="/manager/{{$managerid}}/uploadalbum" <?php if ($active=='album') {echo 'class="active-nav"';}?>>Upload Photos</a></li>
      @if(Auth::user()->role=='manager')
        @if(Auth::user()->employeeDetail->notanemployee=='0')
        <li><a href="/manager/shifts" class="{{request()->path()=='manager/shifts'?'active-nav':null}}">Shifts</a></li>
        <li><a href="/manager/shifts/week-shift" class="{{request()->path()=='manager/shifts/week-shift'?'active-nav':null}}">Unavailability</a></li>
        @endif
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Statement') !== false)
        <li ><a href="/manager/{{$managerid}}/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Expenses') !== false)
        <li ><a href="/manager/{{$managerid}}/expenses" <?php if ($active=='expenses') {echo 'class="active-nav"';}?>>Expenses</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Cash register') !== false)
        <li ><a href="/manager/{{$managerid}}/cash-register" <?php if ($active=='cash-register') {echo 'class="active-nav"';}?>>Cash register</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Schedule') !== false)
        <li ><a href="/manager/{{$managerid}}/schedules" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Schedules</a></li>
      @endif
  </ul>

</div><!-- /.navbar-collapse -->

<!-- Responsive Menu -->
<div class="dispnone mob-menu">
  <input type="hidden" id="menustatus" value="hidden">
<a id="menu-toggle" href="#" class="toggle"><i class="glyphicon glyphicon-menu-hamburger"></i></a>
<div id="sidebar-wrapper">
  <ul class="sidebar-nav">
    <li><a href="/manager/{{$managerid}}"<?php if ($active=='order') {echo 'class="active-nav"';}?>>Orders</a></li>
    <!-- <li><a href="/manager/{{$managerid}}/statements"<?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
    <li ><a href="/manager/{{$managerid}}/expenses" <?php if ($active=='expenses') {echo 'class="active-nav"';}?>>Expenses</a></li>
    <li ><a href="/manager/{{$managerid}}/cash-register" <?php if ($active=='cash-register') {echo 'class="active-nav"';}?>>Cash register</a></li>
    <li ><a href="/manager/{{$managerid}}/uploadalbum" <?php if ($active=='album') {echo 'class="active-nav"';}?>>Upload Photos</a></li>
    <li><a href="/manager/{{$managerid}}/schedules" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Schedules</a></li> -->
      @if(Auth::user()->role=='manager')
        @if(Auth::user()->employeeDetail->notanemployee=='0')
        <li><a href="/manager/shifts" class="{{request()->path()=='manager/shifts'?'active-nav':null}}">Shifts</a></li>
        <li><a href="/manager/shifts/week-shift" class="{{request()->path()=='manager/shifts/week-shift'?'active-nav':null}}">Unavailability</a></li>
        @endif
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Statement') !== false)
        <li ><a href="/manager/{{$managerid}}/statements" <?php if ($active=='statements') {echo 'class="active-nav"';}?>>Statements</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Expenses') !== false)
        <li ><a href="/manager/{{$managerid}}/expenses" <?php if ($active=='expenses') {echo 'class="active-nav"';}?>>Expenses</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Cash register') !== false)
        <li ><a href="/manager/{{$managerid}}/cash-register" <?php if ($active=='cash-register') {echo 'class="active-nav"';}?>>Cash register</a></li>
      @endif
      @if(strpos(Auth::user()->navigationlinks, 'Schedule') !== false)
        <li ><a href="/manager/{{$managerid}}/schedules" <?php if ($active=='schedules') {echo 'class="active-nav"';}?>>Schedules</a></li>
      @endif
    @if(strpos(Auth::user()->navigationlinks, 'Change password') !== false)
      <li ><a href="/manager/{{$managerid}}/editmanagerprofile" <?php if ($active=='password') {echo 'class="active-nav"';}?>>Change Password</a></li>
    @endif
    @if(strpos(Auth::user()->navigationlinks, 'Settings') !== false)
      <li><a href="/manager/{{$managerid}}/settings" <?php if ($active=='setting') {echo 'class="active-nav"';}?>>Settings</a></li>
    @endif
    @if(Auth::check())
      <li><a href="/manager/{{$managerid}}"><span class="glyphicon displaynonemobonly glyphicon-log-in"></span> &nbsp;My Account</a></li>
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
