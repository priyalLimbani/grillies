@extends('layouts.super.master')
<?php
  use Carbon\Carbon;
?>
@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Vendors Management</h2>
    @endsection

    @section('maincontent')
      <div class="super-container">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <a href="{{route('vendors.create')}}"
                 class="btn btn-primary">Add vendor</a>
            </div>
            <div class="col-xs-12" style="margin-top: 1em">
              <table class="table table-responsive table-hover">
                <thead>
                <tr>
                  <th>Name</th>
                  <th>Phone</th>
                  <th>Email</th>
                  <th>Address</th>
                  <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($vendors as $vendor)
                  <tr>
                    <td>{{$vendor->name}}</td>
                    <td>{{$vendor->phone}}</td>
                    <td>{{$vendor->email}}</td>
                    <td>{{$vendor->address}}</td>
                    <td>
                      <a href="{{route('vendors.show', ['id'=> $vendor->id])}}"
                           class="btn btn-xs"> <span class="glyphicon glyphicon-edit text-primary pointer edit-location"></span></a>

                      <form action="{{route('vendors.destroy', ['id'=> $vendor->id])}}" method="post"
                            style="display: inline">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" style="background: none; border: none">
                          <span class="glyphicon glyphicon-remove-circle deleteicon pointer"></span>
                        </button>
                      </form>
{{--
                      <a href="{{route('vendors.show', ['id'=> $vendor->id])}}"
                           class="btn btn-danger btn-xs">Delete</a>
--}}
                    </td>
                  </tr>
                @endforeach
                </tbody>
              </table>
            </div>
            <div class="col-xs-12">
              {{ $vendors->links() }}
            </div>
          </div>
        </div><!-- /.main-container-->
      </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@endsection

