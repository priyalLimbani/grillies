@extends('layouts.manager.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Settings</h2>


@endsection

@section('maincontent')
  <input type="hidden" id="token" value="{{csrf_token()}}">
      <div class="super-container settingscontainer">
        <div class="container-fluid">
        <div class="main-container">
        <form method="post" action="/manager/{{$restaurant_id}}/settings/delivertime">
          {{csrf_field()}}

          <div class="nopadding" id="deliverytime">
            <label for="basic-url">Current delivery time</label>
            <div class="input-group">
              <span class="input-group-addon" id="basic-addon3">Upto</span>
                  <select class="form-control" name="delivery_time">
                    <option value="20"{{$opentime=='20'?'SELECTED' : null}}>20 min</option>
                    <option value="30"{{$opentime=='30'?'SELECTED' : null}}>30 min</option>
                    <option value="40"{{$opentime=='40'?'SELECTED' : null}}>40 min</option>
                    <option value="50"{{$opentime=='50'?'SELECTED' : null}}>50 min</option>
                    <option value="60"{{$opentime=='60'?'SELECTED' : null}}>1 hour</option>
                    <option value="75"{{$opentime=='75'?'SELECTED' : null}}>1hour 15 min</option>
                    <option value="90"{{$opentime=='90'?'SELECTED' : null}}>1hour 30 min</option>
                    <option value="105"{{$opentime=='105'?'SELECTED' : null}}>1hour 45 min</option>
                    <option value="120"{{$opentime=='120'?'SELECTED' : null}}>2hours</option>
                  </select>
              <span class="input-group-btn">
                <button class="btn btn-success" type="submit">Update</button>
              </span>
            </div>

          </div>

          </form>

<br>
<br>
<br>
<br>
        <form method="post" action="/manager/{{$restaurant_id}}/settings">
          {{csrf_field()}}
          <input type="hidden" class="restaurantid" value="{{$restaurant_id}}">
          <div class="deliverymethod">
            <span class="deliverytoggle">Closed</span>
            <label class="switch">
              <input type="checkbox" value="{{$checkopen}}" class="settingcheckbox" name ="openclose" {{($checkopen==1)?"checked":null}}>
            <div class="slider round"></div>
            </label>
            <span class="pickuptoggle">Open</span>

            <br /><br />

            <div class="btn-group mb-3" data-toggle="buttons">
              <label class="btn status_lable {{(is_delivery_open($restaurant_id)==0 && is_pickup_open($restaurant_id)==0)?'btn-primary':'btn-default'}}">
                <input type="radio" name="status" id="option1" autocomplete="off" value="none" class="status_btn" {{(is_delivery_open($restaurant_id)==0 && is_pickup_open($restaurant_id)==0)?'checked':null}}> None
              </label>
              <label class="btn status_lable {{(is_pickup_open($restaurant_id)==1)?'btn-primary':'btn-default'}}">
                <input type="radio" name="status" id="option2" autocomplete="off" value="pickup" class="status_btn" {{(is_pickup_open($restaurant_id)==1)?'checked':null}} > Pickup Closed
              </label>
              <label class="btn status_lable {{(is_delivery_open($restaurant_id)==1)?'btn-primary':'btn-default'}}">
                <input type="radio" name="status" id="option3" autocomplete="off" value="delivery" class="status_btn" {{(is_delivery_open($restaurant_id)==1)?'checked':null}}> Delivery Closed
              </label>
            </div>


            <br /><br />

              <div class="closingreasondiv {{($checkopen == 1) ? 'dispnone' : null}}" >

              <label>Closing reason</label>
              <p class="smalltext">Please enter the reason for closing. <br />Eg. 'We are currently closed due to renovation'</p>
              <textarea name="closingreason" class="form-control" placeholder="We are currently closed due to...">{{$closeingreason}}</textarea>
              <br />

            </div>

            <button type="submit" class="btn btn-success fullwidth">
                  Submit
              </button>



          </div>
    </form>

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@endsection
