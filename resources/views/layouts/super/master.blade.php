<!doctype html>
<html lang="{{ config('app.locale') }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
          Grillies 
          {{getPanelName()}}
        </title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,700" rel="stylesheet">
        <!-- Styles -->

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.css"/>
        <link rel="stylesheet" href="/css/app.css">
        <link rel="stylesheet" href="/css/style.css">
        <link href="/css/ScrollTabla.css" rel="stylesheet" media="screen" />
        @yield('styles')
    </head>
    <body>
<div class="loading">
      <img src="/images/loading.gif" class="loading">
</div>
              @yield ('bannerclass')

                <div class="container-fluid">
                  <div class="main-container">
                    @if (Auth::user()->role=='manager' || request()->segment(1) == 'manager')
                      @include('layouts.manager.nav') 
                    @elseif(Auth::user()->role=='super' || Auth::user()->role=='seniormanager')
                      @include('layouts.super.nav')
                    @endif

                    @yield ('bannercontent')

                  </div><!-- /.main-container-->
                </div><!-- /.container-fluid -->
              </div><!-- /.home-banner -->

              @yield ('maincontent')

<!--================Footer start===============-->


<div class="loading-overlay" style="background-color: rgba(0,0,0,0.2); z-index:100000000000 !important; width:100%; position:fixed;  height:100%; display:none;"></div>
    <div id="cal1" class="dispnone"></div>
    <div id="cal2" class="dispnone"></div>
</body>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="https://unpkg.com/flatted@3.0.2/min.js"></script>
<link href='/packages/core/main.css' rel='stylesheet' />
<link href='/packages/daygrid/main.css' rel='stylesheet' />
<link href='/packages/timegrid/main.css' rel='stylesheet' />
<script src='/packages/core/main.js'></script>
<script src='/packages/interaction/main.js'></script>
<script src='/packages/daygrid/main.js'></script>
<script src='/packages/timegrid/main.js'></script>
    <script src="/js/main.js?v=08082021"></script>
    <script src="/js/exportcsv.js"></script>

    <script type="text/javascript"  src="/js/app.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.standalone.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.standalone.min.css.map" />
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/locales/bootstrap-datepicker.en-GB.min.js"></script>

    @yield('scripts')

</html>
