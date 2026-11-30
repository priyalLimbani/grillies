<!-- Brand and toggle get grouped for better mobile display -->
<?php $urlpath=getUrlPath();

if ($urlpath=='/'){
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
  <a class="navbar-brand nopadding" href="/"><img src="/images/grillies-logo.png"  class="logo" alt="Grillies logo"></a>
</div>
<!-- Collect the nav links, forms, and other content for toggling -->
<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
  <ul class="nav navbar-nav navbar-right firstnav">
    <li><a href="feedback" <?php if ($active=='feedback') {echo 'class="active-nav"';}?>>
     <!--  <span class="glyphicon glyphicon-transfer"></span> -->
       &nbsp;Contact us </a></li>
  <!--   <li><a href="tel:+16477481235"><span class="glyphicon glyphicon-phone"></span> &nbsp;+1-6477481235</a></li> -->
      @if(Auth::check())
      @if(Auth::user()->role=='manager')
      <li><a href="/manager/{{Auth::user()->restaurant_id}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;My Account</a></li>
      @elseif(Auth::user()->role=='super')
        <li><a href="/super"><span class="glyphicon glyphicon-log-in"></span> &nbsp;My Account</a></li>
      @else
      <li><a href="/user/{{Auth::user()->id}}"><span class="glyphicon glyphicon-log-in"></span> &nbsp;My Account</a></li>
      @endif
        <li>
          <a href="/logout">
            <span class="glyphicon glyphicon-off"> </span>   Logout
          </a>
          <form id="logout-form" action="logout" method="POST" style="display: none;">
           {{ csrf_field() }}
           </form>
        </li>
      @else
        <li><a href="/login"><span class="glyphicon glyphicon-log-in"></span> &nbsp;Login</a></li>
      @endif
  </ul>
</div><!-- /.navbar-collapse -->

<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
  <ul class="nav navbar-nav navbar-right secondnav">
    <li><a href="/" <?php if ($active=='home') {echo 'class="active-nav"';}?>>Home</a></li>
    <li><a href="/phoneorder" <?php if ($active=='phoneorder') {echo 'class="active-nav"';}?>>Our Menu</a></li>
    <li><a href="/deals" <?php if ($active=='deals') {echo 'class="active-nav"';}?>>Deals</a></li>
    <li class="navbtn">
      <a href="javascript:void(0)">
        <button type="button" class="btn btn-danger navdeliverytypebtn" data-toggle="modal" data-target="#deliveryTypeModal" data-backdrop="static" data-keyboard="false" >Order online <span class="glyphicon glyphicon-fire"></span></button>
      </a>
    </li>
  </ul>
</div><!-- /.navbar-collapse -->
<!-- Responsive Menu -->
<div class="dispnone mob-menu">
  <input type="hidden" id="menustatus" value="hidden">
<a id="menu-toggle" href="#" class="toggle"><i class="glyphicon glyphicon-menu-hamburger"></i></a>
<div id="sidebar-wrapper">
  <ul class="sidebar-nav">
    <li class="sidebar-brand"><a href="/">Home</a></li>
    <li><a href="/phoneorder">Our Menu</a></li>
    <li><a href="/deals">Deals</a></li>
    <li><a href="feedback" <?php if ($active=='feedback') {echo 'class="active-nav"';}?>>&nbsp;Contact</a></li>
    
      @if(Auth::check())
        <li><a href="/user/{{Auth::user()->id}}"><span class="glyphicon displaynonemobonly glyphicon-log-in"></span> &nbsp;{{Auth::user()->email}}</a></li>
        <li>
          <a href="/logout">
            <span class="glyphicon glyphicon-off displaynonemobonly"> </span> Logout
          </a>
          <form id="logout-form" action="logout" method="POST" style="display: none;">
           {{ csrf_field() }}
           </form>
        </li>
      @else
        <li><a href="/login" ><span class="glyphicon displaynonemobonly glyphicon-log-in"></span> &nbsp;Login</a></li>
      @endif
      <li class="navbtn">
        <a href="javascript:void(0)">
          <button type="button" class="btn btn-danger navdeliverytypebtn" style="margin-top:20px;" data-toggle="modal" data-target="#deliveryTypeModal" data-backdrop="static" data-keyboard="false" >Order online <span class="glyphicon glyphicon-fire"></span></button>
        </a>
      </li>
  </ul>
</div>
</div>
