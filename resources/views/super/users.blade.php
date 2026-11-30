@extends('layouts.super.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Store managers</h2>
@endsection

@section('maincontent')
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container">

        <div class="container">
          <div class="row">
            <div class="col-xs-12 dispnone">
              <button type="button" class="btn btn-success" id="add-manager">
                <span class="glyphicon glyphicon-plus"></span> Add new manager
              </button>
            </div>

            <form method="post" action="/super/userdetail" id="form-manager">
              {{csrf_field()}}
              <div class="col-lg-12 manager-form dispnone" style="margin-top: 1em">
                <div class="row">
                <div class="col-md-12">
                  <div class="panel panel-default">
                    <div class="panel-heading clearfix">
                      <h3 class="panel-title">Details</h3>
                    </div>
                    
                    <div class="panel-body">
                      <div class="row">
                        <div class="form-group col-sm-4">
                          <label>Type</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-map-marker"></span></span>
                            <select class="form-control" name="type" id="type_role" >
                              <option value="manager">Standard Manager</option>
                              <option value="seniormanager">Senior Manager</option>
                            </select>
                          </div>
                        </div>
    
                        <div class="form-group col-sm-4">
                          <label>Name</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-user"></span></span>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Name" required>
                          </div>
                        </div>
                        <div class="form-group col-sm-4">
                          <label>Phone</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-phone"></span></span>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone number">
                          </div>
                        </div>
                        <div class="form-group col-sm-4">
                          <label>Email</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-envelope"></span></span>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                          </div>
                        </div>
                        
                        <div class="form-group col-sm-4">
                          <label>Password</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="panel panel-default">
                      <div class="panel-heading clearfix">
                        <h3 class="panel-title">Restaurants</h3>
                      </div>
                      
                      <div class="panel-body">
                        <div class="">
                          <div class="row">
                            @foreach ($locations as $location)
                            <div class="col-sm-4">
                              <input class="form-check-input" 
                                  name="location[{{$location->id}}]"
                                  type="checkbox" 
                                  id="l-{{$location->id}}"
                                  data-id="{{$location->id}}"
                                  value="1">
                              <label class="form-check-label" for="l-{{$location->id}}">{{$location->shortname}}</label>
                            </div>
                            @endforeach
                          </div>
                      </div>
                      </div>
                    </div>
                      <div class="invalid-feedback">
                        Please provide a valid city.
                      </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="panel panel-default">
                      <div class="panel-heading clearfix">
                        <h3 class="panel-title">Applicable navigation links</h3>
                      </div>
                      
                      <div class="panel-body">
                        <div class="row">
                          @php($navid=1)
                          @foreach (navigationlinks() as $mainnavlink)
                            @if($mainnavlink!="Management")
                            <div class="col-sm-4">
                              <input class="navigationlinks" 
                                  name="navigationlinks[]"
                                  type="checkbox" 
                                  id="navid_{{$navid}}"
                                  value="{{$mainnavlink}}">
                              <label class="form-check-label" for="navid_{{$navid}}">{{$mainnavlink}}</label>
                            </div>
                            @php($navid++)
                            @else
                            
                            <div class="col-sm-4">
                              <input class="navigationlinks" 
                                  name="navigationlinks[]"
                                  type="checkbox" 
                                  id="navid_{{$navid}}"
                                  value="{{$mainnavlink}}">
                              <label class="form-check-label" for="navid_{{$navid}}">{{$mainnavlink}}</label>
                              <br>
                              @php($navid++)
                              @foreach (managementlinks() as $managementlink)
                              @if($managementlink != "Schedules")
                              <div class="ml-2">
                                <input class="managementlinks" 
                                    name="managementlinks[]"
                                    type="checkbox" 
                                    id="navid_{{$navid}}"
                                    value="{{$managementlink}}">
                                <label class="form-check-label" for="navid_{{$navid}}">{{$managementlink}}</label>
                              </div>
                              @php($navid++)
                              @endif
                              @endforeach
                            </div>
                            @endif
                            
                          @endforeach
                        </div>
                      </div>
                    </div>
                      
                      </div>
                      <div class="invalid-feedback">
                        Please provide a valid link.
                      </div>
                  </div>

                  <div class="col-md-12 text-left">
                      <button class="btn btn-success" type="button" style="margin-bottom: 20px;margin-top: 10px" id="submitButton">Submit
                      </button>
                  </div>
                </div>
              </div>
            </form>

            <div class="col-lg-12" style="margin-top: 3em">
              <table class="table table-responsive table-hover">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Role</th>
                  <th>Location</th>
                  <th></th>
                </tr>
                @foreach($users as $user)
                  <tr>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->phone}}</td>
                    <td>{{$user->role}}</td>
                    <td>
                      @foreach ($user->locations as $location)
                        <span class="label label-primary">{{$location->shortname}}</span>
                      @endforeach
                    </td>
                    <td><input type="hidden" value="{{$user->id}}">
                      <span class="glyphicon glyphicon-edit text-primary pointer edit-manager"
                            data-id="{{$user->id}}"
                            data-name="{{$user->name}}"
                            data-email="{{$user->email}}"
                            data-phone="{{$user->phone}}"
                            data-role="{{$user->role}}"
                            data-locations="{{$user->getKeyLocations()->toJson()}}"
                            data-navigationlinks="{{$user->navigationlinks}}"
                            data-managementlinks="{{$user->managementlinks}}"
                            style="margin-right: 3px"></span>
                      <span class="glyphicon glyphicon-remove-circle deleteicon pointer delete-manager"
                        data-id="{{$user->id}}">
                      </span>
                    </td>
                  </tr>
                @endforeach

              </table>

            </div>
            <div class="col-xs-12">
              {{ $users->links() }}
            </div>
          </div>

        </div>

        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection

@section('styles')
  @parent

  <style>
    .locations {
      background-color: #eee;
      border: 1px solid #ccd0d2;
      border-radius: 2px;
      min-height: 212px;
      padding: 10px;
      margin-left: 0px;
    }

    .invalid {
      border-color: #dc3545;
    }

    .invalid-feedback {
      display: none;
      color: #dc3545;
    }
    .ml-2{
      margin-left:2em;
    }
  </style>
@endsection

@section('scripts')
  <script>

    $('#add-manager').on('click', function () {
      let url = '/super/userdetail'
      $('#submitButton').html('Submit');
      $('#form-manager')[0].reset();
      $('#password').attr('disabled', false);
      $('#tr_password').show();
      $('#form-manager').attr('action', url);
      $('.manager-form').toggle(400);
    });

    
    $('.edit-manager').on('click', function () {
      let url = '/super/users/update/{id}'
      url = url.replace('{id}', $(this).data('id'))

      $('#submitButton').html('Edit');
      $('#form-manager')[0].reset();
      $('#form-manager').attr('action', url);
      $('.form-check-input').removeAttr('disabled')
      $('.form-check-input').prop('checked', false)
      $('#password').attr('disabled', true);
      $('#tr_password').hide();
      $('#name').val($(this).attr('data-name'));
      $('#email').val($(this).attr('data-email'));
      $('#phone').val($(this).attr('data-phone'));
      $('#type_role').val($(this).attr('data-role'));
      var locations = $(this).attr('data-locations')
      checkLocation(JSON.parse(locations))
      var navigationlink = $(this).attr('data-navigationlinks')
      checkNavigationlink(navigationlink)
      var managementlinks = $(this).attr('data-managementlinks')
      checkManagementlinks(managementlinks)
      $('.manager-form').show(400);
      var role=$("#type_role").val();
      //alert(role);
         $("#type_role").attr('disabled',true);      
         $('.form-check-input').attr('disabled', true);
     
    });

    $('.form-check-input').click(function() {
      $('.invalid-feedback').css('display', 'none')
      $('.locations').removeClass('invalid')
      if ($('#type_role').val() == 'manager') {

        if ($('.form-check-input:checked').length == 1)
          managerChecked()
        else
          $('.form-check-input').removeAttr('disabled')
      } 
    })

    $('#type_role').change(function() {
      if ($(this).val() != 'manager')

        $('.form-check-input').removeAttr('disabled')
      else
        $('.form-check-input:checked').prop('checked', false)
    })
    $('#navid_9').change(function() {
      if ($(this). is(":checked"))
          $('.managementlinks').prop('checked', true)
      else
          $('.managementlinks').prop('checked', false)
    })
    $("input[name='managementlinks[]']").change(function() {
      tick=false;
      $("input[name='managementlinks[]']").each(function(){
        if ($(this). is(":checked"))
          tick=true
      });
      if (tick)
          $('#navid_9').prop('checked', true)
      else
          $('#navid_9').prop('checked', false)
    })

    function managerChecked() {
      $.each($('.form-check-input'), function(i, row) {
        if (!$(row).prop('checked'))
          $(row).prop('disabled', true)
      })
    }

    $('#submitButton').click(function() {
      var boo = true
      $('.form-check-input').removeAttr('disabled')
       $("#type_role").removeAttr('disabled');    
      if ($('.form-check-input:checked').length == 0) {
        boo = false
        $('.locations').addClass('invalid')
        $('.invalid-feedback').css('display', 'block').html('The restaurant field is required.')
      } else {
        $('.invalid-feedback').css('display', 'none')
        $('.locations').removeClass('invalid')
      }
      
      if (boo) 
        document.getElementById('form-manager').submit()
    })

    function checkLocation(rows) {
      if (rows.length > 0) {
        $.each(rows, function (k, v) {
          let domId = 'l-'+v
          $('#'+domId).prop('checked', true)
        })
        if ($('#type_role').val() == 'manager') {
          managerChecked()
        }
      }
    }
    function checkNavigationlink(links) {
      if (links!='') {
        $(".navigationlinks").each(function(){
            var str = this.value; 
            var n = links.search(str);
            if(n!=-1){
              $(this).prop('checked', true)
            }
        })
      }
    }
    function checkManagementlinks(links) {
      if (links!='') {
        $(".managementlinks").each(function(){
            var str = this.value; 
            var n = links.search(str);
            if(n!=-1){
              $(this).prop('checked', true)
            }
        })
      }
    }

    $('.delete-manager').click(function() {
      var id = $(this).data('id');
      var token = $('#token').val();

      $.ajax({
        type:'post',
        data:{ '_token':token, 'deleteid':id },
        url: '/super/deleteuser',
        success:function(data)
        {
          location.reload();
        },error:function()
        {
          alert('There was an error while processing this request. We apologise for the inconvenience caused');
        }
      })
    });
    
  </script>
@endsection

