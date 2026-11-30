@extends('layouts.manager.master')
<?php
  use Carbon\Carbon;
?>
@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Cash register: <span>{{$restaurant_data->shortname}}</span></h2>
      <small>{{$restaurant_data->fullname}}</small>
    @endsection

    @section('maincontent')
      <div class="super-container">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <a href="{{route('cash-register.create', ['restaurant' => $restaurant_data->id])}}"
                 class="btn btn-primary">Today cash register</a>
            </div>
            <form action="{{route('cash-register.index', ['restaurant' => $restaurant_data->id])}}" id="formFilter">

              {{--<div class="form-group col-sm-3">--}}
                {{--<label>Search</label>--}}
                {{--<input type="text" class="form-control" name="search" value="{{$search}}"--}}
                       {{--placeholder="Search by vendor, invoice">--}}
              {{--</div>--}}
              <div class="form-group col-sm-3">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="">Filter by status</option>
                  <option value="Opening" @if($status == 'Opening') selected @endif>Opening</option>
                  <option value="Evening" @if($status == 'Evening') selected @endif>Evening</option>
                  <option value="Closing" @if($status == 'Closing') selected @endif>Closing</option>
                </select>
              </div>
              <div class="form-group col-sm-3">
                <label>From date</label>
                <input type="text" class="form-control datepicker" name="from_date" value="{{$from_date}}"
                       placeholder="yyyy-mm-dd">
              </div>
              <div class="form-group col-sm-3">
                <label>To date</label>
                <input type="text" class="form-control datepicker" name="to_date" value="{{$to_date}}"
                       placeholder="yyyy-mm-dd">
              </div>
              <div class="form-group col-sm-3">
                <button type="submit" class="btn btn-success" style="margin-top: 2.6em;">
                  <i class="glyphicon glyphicon-search"></i> Submit
                </button>
                <button type="button" class="btn btn-primary" style="margin-top: 2.6em;" id="btn-export">
                  <i class="glyphicon glyphicon-export"></i> Export
                </button>
              </div>
            </form>
            <div class="col-xs-12" style="margin-top: 1em">
              <table class="table table-responsive table-hover">
                <thead>
                <tr>
                  <th>Cash Date</th>
                  <th>Status</th>
                  <th>Total</th>
                  <th>Difference</th>
                  <th>In store</th>
                  <th>Web</th>
                  <th>Created at</th>
                  <th>Detail</th>
                </tr>
                </thead>
                <tbody>
                @foreach($registers as $register)
                  <?php $date = new Carbon($register->date)?>
                  <tr>
                    <td>{{$date->toFormattedDateString()}}</td>
                    <td>{{$register->status}}</td>
                    <td>{{$register->total}}</td>
                    <td>{{$register->difference}}</td>
                    <td>{{$register->cash_instore}}</td>
                    <td>{{$register->cash_web}}</td>
                    <td>{{$register->created_at}}</td>
                    {{--<td>{{$register->status}}</td>--}}
                    <td>
                      <a href="{{route('cash-register.show',['restaurant'=>$restaurant_data->id, 'date'=>$register->date])}}"
                           class="btn btn-primary btn-xs">Detail</a></td>
                  </tr>
                @endforeach
                </tbody>
              </table>
            </div>
            <div class="col-xs-12">
              {{ $registers->links() }}
            </div>
          </div>
        </div><!-- /.main-container-->
      </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@endsection
@section('scripts')
  <script>
    $(document).ready(function () {
      $('#btn-export').on('click', function (ev) {
        url = '{{route('cash-register.export-csv', ['restaurant' => $restaurant_data->id])}}?' + $('#formFilter').serialize();
        console.log(url);
        window.open(url, '_blank');
      });

      $('.datepicker').datepicker({
        format: "yyyy-mm-dd",
        autoclose: true,
        todayHighlight: true
      });
    })
  </script>
@endsection