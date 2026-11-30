@extends('layouts.super.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
@endsection

@section('bannercontent')
  <h2>Restaurants</h2>
@endsection


@section('maincontent')

      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container">

        <div class="container-fluid">

          <div class="main-container">

            <button type="button" class="btn btn-success" id="addnewlocation">

              <span class="glyphicon glyphicon-plus"></span> Add new restaurant

            </button>

            <br><br>

            <form method="post" action="{{route('locations.store')}}" data-action="{{route('locations.store')}}" id="formLocation">

              {{csrf_field()}}


              <div class="col-lg-4 nopadding addlocationform dispnone">


                <table class="table noborder table-responsive">

                  <tr>

                    <td><label for="name">Name</label></td>

                    <td>

                      <div class="input-group">

                        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-home"></span></span>

                        <input type="text" class="form-control" id="shortname" name="shortname" placeholder="Name"
                               aria-describedby="basic-addon1" required>

                      </div>

                    </td>

                  </tr>

                  <tr>

                    <td>

                      <label for="fullname">Location</label></td>

                    <td>
                      <div class="input-group">

                      <span class="input-group-addon" id="basic-addon1"><span
                          class="glyphicon glyphicon-map-marker"></span></span>

                        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Location"
                               aria-describedby="basic-addon1" required>

                      </div>

                    </td>

                  </tr>

                  <tr>

                    <td><label for="email">Email</label></td>

                    <td>

                      <div class="input-group">

                      <span class="input-group-addon" id="basic-addon1"><span
                          class="glyphicon glyphicon-envelope"></span></span>

                        <input type="email" class="form-control" id="email" name="email" placeholder="e-mail"
                               aria-describedby="basic-addon1" required>

                      </div>

                    </td>

                  </tr>
                  <tr>

                    <td><label for="phone">Cellphone</label></td>

                    <td>

                      <div class="input-group">

                      <span class="input-group-addon" id="basic-addon1"><span
                          class="glyphicon glyphicon-envelope"></span></span>

                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Cellphone number"
                               aria-describedby="basic-addon1">

                      </div>

                    </td>

                  </tr>
                  <tr>

                    <td><label for="ctip">SHORT/CTIP</label></td>

                    <td>

                      <div class="input-group">

                      <span class="input-group-addon" id="basic-addon1"><span
                          class="glyphicon glyphicon-compressed"></span></span>

                        <input type="number" class="form-control" id="ctip" name="ctip" placeholder="SHORT/CTIP amount"
                               aria-describedby="basic-addon1">

                      </div>

                    </td>

                  </tr>

                </table>

                <button class="btn btn-success" type="Submit" style="margin-bottom: 20px" id="submitButton">Submit</button>
              </div>

            </form>

          <div class="col-lg-8 nopadding" style="margin-top: 20px"></div>


          <table class="table table-responsive table-hover">

            <tr>

              <th>Name</th>
              <th>Location</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Short/CTIP</th>
              <th></th>

            </tr>


            @foreach($locations as $detail)

              <tr>

                <td>{{$detail->shortname}}</td>
                <td>{{$detail->fullname}}</td>

                <td>{{$detail->email}}</td>
                <td>{{$detail->phone}}</td>
                <td>{{$detail->ctip}}</td>

                <td><input type="hidden" value="{{route('locations.destroy', ['id'=> $detail->id])}}">

                  <span class="glyphicon glyphicon-edit text-primary pointer edit-location"
                  data-url="{{route('locations.destroy', ['id'=> $detail->id])}}"
                  data-shortname="{{$detail->shortname}}" data-fullname="{{$detail->fullname}}"
                  data-email="{{$detail->email}}" data-phone="{{$detail->phone}}" data-ctip="{{$detail->ctip}}" style="margin-right: 3px"></span>

                  <form action="{{route('locations.destroy', ['id'=> $detail->id])}}" method="post" style="display: inline">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" style="background: none; border: none">
                      <span class="glyphicon glyphicon-remove-circle deleteicon pointer deletelocation"></span>
                    </button>
                  </form>
                </td>

              </tr>

            @endforeach

          </table>


        </div><!-- /.main-container-->

      </div><!-- /.container-fluid -->

  </div><!-- /.second-banner -->



@endsection

