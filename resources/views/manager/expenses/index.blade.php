@extends('layouts.manager.master')
<?php
use Carbon\Carbon;
?>
@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Expenses Management: <span>{{$restaurant_data->shortname}}</span></h2>
      <small>{{$restaurant_data->fullname}}</small>
    @endsection

    @section('maincontent')
      <div class="super-container">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <a href="{{route('expenses.create', ['restaurant' => $restaurant_data->id])}}"
                 class="btn btn-primary">Create order</a>
            </div>
            <form action="{{route('expenses.index', ['restaurant' => $restaurant_data->id])}}" id="formFilter">

              <div class="form-group col-sm-3">
                <label>Search</label>
                <input type="text" class="form-control" name="search" value="{{$search}}"
                       placeholder="Search by vendor, invoice">
              </div>
              <div class="form-group col-sm-3">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="">Filter by status</option>
                  <option value="Pending" @if($status=='Pending') selected @endif>Pending</option>
                  <option value="Received" @if($status=='Received') selected @endif>Received</option>
                  <option value="Canceled" @if($status=='Canceled') selected @endif>Canceled</option>
                </select>
              </div>
              <div class="form-group col-sm-3">
                <label>Cheque date</label>
                <input type="text" class="form-control datepicker" name="cheque_date" value="{{$cheque_date}}"
                       placeholder="yyyy-mm-dd">
              </div>
              <div class="form-group col-sm-3">
                <button type="submit" class="btn btn-success" style="margin-top: 2.6em;">
                  <i class="glyphicon glyphicon-search"></i> Search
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
                  <th>Vendor</th>
                  <th>Status</th>
                  <th>Amount</th>
                  <th>Invoice</th>
                  <th>Type</th>
                  <th>Shipping</th>
                  <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($expenses as $order)
                  <tr @if($order->status === 'Pending') class="warning"
                      @elseif($order->status === 'Received') class="success"
                      @elseif($order->status === 'Canceled') class="danger"
                    @endif>
                    <td>@if($order->vendor){{$order->vendor->name}}@endif</td>
                    <td>@if($order->status === 'Pending')
                        <span class="label label-warning">{{$order->status}}</span>
                      @elseif($order->status === 'Received')
                        <span class="label label-success">{{$order->status}}</span>
                      @elseif($order->status === 'Canceled')
                        <span class="label label-danger">{{$order->status}}</span>
                      @endif
                    </td>
                    <td>
                      @if ($order->status == 'Pending')
                        {{$order->total_estimated}}
                      @else
                        {{$order->amount}}
                      @endif
                    </td>
                    <td>{{$order->invoice}}</td>
                    <td>{{$order->type}}</td>
                    <td>{{$order->shipping_date}}</td>
                    {{--<td>{{$register->status}}</td>--}}
                    <td>
                      <a href="{{route('expenses.show',['restaurant'=>$restaurant_data->id, 'id'=>$order->id])}}"
                         class="btn btn-primary btn-xs">Detail</a>
                      @if($order->status !== 'Canceled')
                        <a href="{{route('expenses.cancel',['restaurant'=>$restaurant_data->id, 'id'=>$order->id])}}"
                           class="btn btn-danger btn-xs">Cancel</a> @endif
                    </td>
                  </tr>
                @endforeach
                </tbody>
              </table>
            </div>
            <div class="col-xs-12">
              {{ $expenses->links() }}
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
        url = '{{route('expenses.export-csv', ['restaurant' => $restaurant_data->id])}}?' + $('#formFilter').serialize();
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