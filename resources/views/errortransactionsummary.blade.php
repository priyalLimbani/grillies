@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner" style="height:345px;">
@endsection

@section('bannercontent')
<h2 style="margin-top:76px;"><span class="brightredtext">Transaction</span> status</h2>
{{-- <a href="#dues-details" class="bannerbutton scroll">Transaction status</a> --}}
@endsection

@section('maincontent')
<div class="main-container" style="padding:0px 10px;" >
 <div class="sorrymessage" style="padding-top:40px; max-width:700px; margin:auto; text-align:center;">
  {!!$message!!}
  </div>
</div>
@endsection
