@extends('layouts.super.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Flash message</h2>
@endsection

@section('maincontent')

      <div class="super-container settingscontainer">
        <div class="container-fluid">
        <div class="main-container">
                  <form method="POST" action="/flashmessage">
                    {{csrf_field()}}
                    <div class="deliverymethod">


                      <span class="deliverytoggle">Off</span>
                      <label class="switch">
                        <input type="checkbox" class="flash_status" name="flash_status"
                        @if($flashdetail!=null)
                            @if($flashdetail->active==1)
                              checked
                            @else
                              null
                            @endif
                        @else
                        @endif>
                        <div class="slider round"></div>
                      </label>
                      <span class="pickuptoggle">On</span>

                      <p class="smalltext" >This message will appear at the top of the website</p>

                      <textarea maxlength="200" class="form-control" class="flashmsg" name="flashmsg" placeholder="Enter flash message here (Max 200 characters)">{{($flashdetail!=null)?$flashdetail->message:null}}</textarea>

                      <br />
                      <button type="Submit" class="btn btn-success fullwidth">
                        Submit
                      </button>
                    </div>
                </form>

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@endsection
