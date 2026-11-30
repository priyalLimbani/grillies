@extends('layouts.manager.master')
@section('bannerclass')

<div class="order-banner internalbanner">

@endsection
@section('bannercontent')

<h2>Change password</h2>
<a href="/manager/find-customer" class="bannerbutton scroll"> New order</a>

@endsection
@section('maincontent')
      <div class="super-container settingscontainer">
        <div class="container-fluid">
        <div class="main-container">
          <h2>Change password</h2>
          <div class="nopadding">
            <table class="table noborder">
              <tr>
                <td>
                  <label for="password">Enter current password</label></td>
                <td><div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                  <input type="password" class="form-control" id="password" placeholder="Enter current password" aria-describedby="basic-addon1">
                </div>
                </td>
              </tr>
              <tr>
                <td>
                  <label for="newpassword">New password</label></td>
                <td><div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                  <input type="password" class="form-control" id="newpassword" placeholder="New password" aria-describedby="basic-addon1">
                </div>
                </td>
              </tr>
              <tr>
                <td>
                  <label for="confirmpassword">Confirm new password</label></td>
                <td><div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                  <input type="password" class="form-control" id="confirmpassword" placeholder="Confirm new password" aria-describedby="basic-addon1">
                </div>
                </td>
              </tr>
            </table>
            <button type="submit" class="btn btn-success fullwidth">
                Submit
            </button>
          </div>
        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection

