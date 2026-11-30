<!doctype html>

<html lang="{{ config('app.locale') }}">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">



        <title>Grillies Manager Panel</title>



        <!-- Fonts -->

        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,700" rel="stylesheet">



        <!-- Styles -->

        <link rel="stylesheet" href="/css/app.css">

        <link rel="stylesheet" href="/css/style.css">







    </head>

    <body>

        <div class="loader"></div>



<!--================Navigation start===============-->





              @yield ('bannerclass')



                <div class="container-fluid">

                  <div class="main-container">



                    @yield ('bannercontent')



                  </div><!-- /.main-container-->

                </div><!-- /.container-fluid -->

              </div><!-- /.home-banner -->



              @yield ('maincontent')



<!--================Footer start===============-->







    </body>

     <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>



     <script src="/js/main.js?v=13112020"></script>

     <script src="/js/exportcsv.js"></script>



    <script type="text/javascript"  src="/js/app.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.standalone.min.css" />

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.standalone.min.css.map" />

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.min.js"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/locales/bootstrap-datepicker.en-GB.min.js"></script>

</html>

