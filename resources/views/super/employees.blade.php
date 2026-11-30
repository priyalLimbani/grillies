@extends('layouts.super.master')
@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection
    @section('bannercontent')
      <h2>Employees</h2>
    @endsection

    @section('maincontent')
      <input type="hidden" id="token" value="{{ csrf_token() }}">
      <div class="super-container">
        <div class="container-fluid">
          <div class="main-container">
            <button type="button" class="btn btn-success" id="addnewemployee">
              <span class="glyphicon glyphicon-plus"></span> Add new employee
            </button>
            <br><br>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="post" class="employee-form" action="{{route('employees.store')}}{{is_null(old('uniqueid'))?null:'/'.old('uniqueid')}}" data-action="{{route('employees.store')}}"
                  id="formEmployee" enctype="multipart/form-data">
              {{csrf_field()}}

              <div class="col-lg-8 nopadding addemployeeform {{is_null(old('employee_id'))?'dispnone':null}}">
                <div class="row">
                  <div class="col-md-12">
                    <div class="row">
                      <div class="form-group col-sm-12" id="firstelement">
                        <label>Employee id</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-barcode"></span></span>
                          <input type="text" name="employee_id" id="employee_id" class="form-control" placeholder="Employee id" value="{{old('employee_id')}}">
                          <input type="hidden" id="uniqueid" name="uniqueid">
                        </div>
                      </div>
                      <div class="form-group col-sm-6" >
                        <label>First name</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-user"></span></span>
                          <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First name" required value="{{old('first_name')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Last name</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-user"></span></span>
                          <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last name" required value="{{old('last_name')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Phone</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-phone"></span></span>
                          <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone number" value="{{old('phone')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Position</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-envelope"></span></span>
                          <select class="form-control" id="position" name="position" required>
                            <option value="">Select Position</option>
                            <option value="Senior manager">Senior manager</option>
                            <option value="Manager">Manager</option>
                            <option value="Supervisor">Supervisor</option>
                            <option value="Grill man">Grill man</option>
                            <option value="Employee">Employee</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Login Email</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-log-in"></span></span>
                          <input type="email" name="login_email" id="login_email" class="form-control" placeholder="Email" value="{{old('login_email')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Password</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-option-horizontal"></span></span>
                          <input type="text" name="password" id="password" class="form-control" placeholder="Password" value="{{old('password')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <label>Maximum Weekly hours</label>
                        <div class="input-group">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-time"></span></span>
                          <input type="num" name="hours" id="hours" class="form-control" placeholder="00:00" value="{{old('hours')}}">
                        </div>
                      </div>
                      <div class="form-group col-sm-6">
                        <div class="input-group">
                          <label>
                          <input type="checkbox" name="notanemployee" id="notanemployee" value="1"> Not an Employee</label>
                        </div>
                      </div>
                      <div class="form-group col-sm-6 dispnone" id="disable_employee_div">
                        <div class="input-group">
                          <label>
                          <input type="checkbox" name="disable_employee" id="disable_employee" value="1"> Disable Employee</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="panel panel-default">
                      <div class="panel-heading clearfix">
                        <i class="icon-calendar"></i>
                        <h3 class="panel-title">Salary</h3>
                      </div>
                      
                      <div class="panel-body">
                        <div class="row">
                          <div class="col-md-6">
                          <div class="col-lg-6 salary-nm">
                            <div class="input-group">
                              <span class="input-group-addon">$</span>
                              <input type="text" class="form-control" placeholder="000" name="per_hour_amount" id="per_hour_amount" value="{{old('per_hour_amount')}}">
                              <span class="input-group-addon">Per hour</span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="col-lg-5 salary-nm">
                            <div class="input-group">
                              <span class="input-group-addon">$</span>
                              <input type="text" class="form-control" placeholder="000" name="lumpsum_amount" id="lumpsum_amount" value="{{old('lumpsum_amount')}}">
                            </div>
                          </div>
                          <div class="col-lg-7 salary-tm">
                            <div class="input-group">
                              <span class="input-group-addon">for</span>
                              <input type="text" class="form-control" name="lumpsum_time" id="lumpsum_time" value="{{old('lumpsum_time')}}">
                              <span class="input-group-addon">hours</span>
                            </div>
                          </div>
                        </div>
                        </div>
                      </div>
                    </div>
                </div>

                  
                  <!-- <div class="col-md-12 text-right">
                      <button class="btn btn-success" type="button" style="margin-bottom: 20px" id="submitButton">Submit
                      </button>
                  </div> -->
                </div>
                <div class="">
                  <div class="panel panel-default">
                    <div class="panel-heading clearfix">
                      <i class="icon-calendar"></i>
                      <h3 class="panel-title">Restaurants</h3>
                    </div>
                    
                    <div class="panel-body res-emp-pan">
                      <div class="row">
                        @foreach ($locations as $location)
                          <!-- <div class=""> -->
                            <!-- <div class="col-sm-12"> -->
                              <input class="form-check-input locationcheckbox" type="checkbox" id="l-{{$location->id}}" data-id="{{$location->id}}">
                              <label class="form-check-label" for="inlineCheckbox1">{{$location->shortname}}</label>
                            <!-- </div> -->
                            <div id="il-{{$location->id}}" class="col-sm-9 hourly-rate dispnone"></div>
                          <!-- </div> -->
                        @endforeach
                      </div>
                    </div>
                  </div>
                      
                      <div class="invalid-feedback">
                        Please provide a valid city.
                      </div>
                  </div>
                <div class="employee-files">
                  <div class="row">
                        @for($k=1;$k< 6;$k++)
                        <div class="form-group col-sm-4 mt-0 mb-0">
                          <label>File {{$k}}</label>
                          <div class="input-group">
                            <span class="input-group-addon"><span class="glyphicon glyphicon-open-file"></span></span>
                            <input type="text" name="file_name_{{$k}}" id="file_name_{{$k}}" class="form-control" placeholder="File name">
                          </div>
                        </div>
                        <div class="form-group col-sm-4  mt-0 mb-0">
                          <label>&nbsp;</label>
                              <input type="file" name="file_{{$k}}" id="file_{{$k}}" >
                        </div>
                        <div class="form-group col-sm-1  mt-0 mb-0">
                          <label>&nbsp;</label>
                          <div class="input-group text-right down-end">
                            <a href="javascript:void(0);" name="download_file_{{$k}}" id="download_file_{{$k}}" class="btn btn-primary downloadbtn" value="Download" style="visibility:hidden;">
                              <span class="btn-label"><i class="glyphicon glyphicon-eye-open"></i></span> </a>
                          </div>
                        </div>
                        <div class="form-group col-sm-1  mt-0 mb-0 dispnone">
                          <label>&nbsp;</label>
                          <div class="input-group text-right down-end">
                            <a href="javascript:void(0);" class="btn btn-info downloadbtn dispnone" value="Download">
                              <span class="btn-label"><i class="glyphicon glyphicon-eye-open"></i></span> </a>
                          </div>
                        </div>
                        @endfor
                  </div>
                </div>
                <div class="text-right">
                    <button class="btn btn-success" type="button" style="margin-bottom: 20px" id="submitButton">Submit
                    </button>
                </div>
                
              </div>
              
            </form>

            <table class="table table-responsive table-hover">
              <tr>
                <th>Restaurants</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Role</th>
                <th>Employee id</th>
                <th>Unavailability</th>
                <th></th>
              </tr>

              @foreach($employees as $item)
                
                <tr>
                  <td>
                    @foreach ($item->restaurants as $restaurant)
                      <span class="badge badge-primary">{{$restaurant->shortname}}</span>
                    @endforeach
                  </td>
                  <td>{{$item->first_name}} {{$item->last_name}}</td>
                  <td>{{$item->phone}}</td>
                  <td>{{$item->email}}</td>
                  <td>{{$item->position}}</td>
                  <td>{{$item->employee_id}}</td>
                  <td><a href="/super/employee/week-shift/{{$item->id}}" class="btn btn-primary btn-sm">View</a></td>
                  <td><button class="btn btn-xs @if($item->disabled == 1) btn-success" >Disabled @else btn-danger" >Enabled @endif </button></td>
                  <td><input type="hidden" value="{{route('employees.destroy', ['id'=> $item->id])}}">
                    <span class="glyphicon glyphicon-edit text-primary pointer edit-employee edit_emp{{$item->id}}"
                          data-url="{{route('employees.destroy', ['id'=> $item->id])}}"
                          data-restaurant_id="{{$item->restaurant_id}}" data-first_name="{{$item->first_name}}"
                          data-last_name="{{$item->last_name}}" data-phone="{{$item->phone}}" data-position="{{$item->position}}"
                          data-employee_id="{{$item->employee_id}}"
                          data-empid="{{$item->id}}"
                          data-loginemail="{{$item->userdetail->email}}"
                          data-notanemployee="{{$item->notanemployee}}"
                          data-hours="{{$item->hours}}"
                          data-per_hour_amount="{{$item->per_hour_amount}}"
                          data-lumpsum_amount="{{$item->lumpsum_amount}}"
                          data-lumpsum_time="{{$item->lumpsum_time}}"
                          data-filename1="{{$item->getfile(1)[0]}}"
                          data-filepath1="{{$item->getfile(1)[1]}}"
                          data-filename2="{{$item->getfile(2)[0]}}"
                          data-filepath2="{{$item->getfile(2)[1]}}"
                          data-filename3="{{$item->getfile(3)[0]}}"
                          data-filepath3="{{$item->getfile(3)[1]}}"
                          data-filename4="{{$item->getfile(4)[0]}}"
                          data-filepath4="{{$item->getfile(4)[1]}}"
                          data-filename5="{{$item->getfile(5)[0]}}"
                          data-filepath5="{{$item->getfile(5)[1]}}"
                          data-locations="{{$item->getKeyLocations()}}"
                          data-disabled="{{$item->disabled}}"
                          style="margin-right: 3px"></span>
                    <!-- <form action="{{route('employees.destroy', ['id'=> $item->id])}}" method="post"
                          style="display: inline">
                      <input type="hidden" name="_method" value="DELETE">
                      <input type="hidden" name="_token" value="{{ csrf_token() }}">
                      <button type="submit" style="background: none; border: none">
                        <span class="glyphicon glyphicon-remove-circle deleteicon pointer deleteemployee"></span>
                      </button>
                    </form> -->
                  </td>
                </tr>
              @endforeach
            </table>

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
      /* min-height: 212px; */
      padding: 15px;
    }
    .invalid {
      border-color: #dc3545;
    }
    .invalid-feedback {
      display: none;
      color: #dc3545;
    }
    .rate,.hour{
      width:50%;
      display:inline;
    }
  </style>
@endsection
@section('scripts')
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script>
    var inputMask = Inputmask("currency", {
      groupSeparator: ',',
      placeholder: '0.00',
      numericInput: true,
      autoGroup: false
    })
    @if('{{old("uniqueid")}}'!==null || '{{old("uniqueid")}}'!==undefined)
      setTimeout(() => {
        // alert(".edit_emp"+'{{old("uniqueid")}}');
        $(".edit_emp"+'{{old("uniqueid")}}').click();      
      }, 10);
    @endif
    $('#addnewemployee').on('click', function () {
      $('#submitButton').html('Submit');
      $('#formEmployee')[0].reset();
      $('#formEmployee').attr('action', $('#formEmployee').attr('data-action'));
      $('.addemployeeform').toggle(400);
      // $('.downloadbtn').css("visibility",'hidden');
      $('.downloadbtn').css("visibility",'hidden').removeClass('dispnone');
      $('#disable_employee_div').hide();
      $("#cal3").hide();
      $('#method').remove();
      $('.hourly-rate').children().remove()
      $('.form-check-input').attr('checked', false)
      $('#employee_id').removeAttr('empid')
      $('#uniqueid').val('');
    });
    $(document).on('click', '.edit-employee',function(){
      $('.hourly-rate').children().remove()
      var locations = $(this).attr('data-locations')
      checkLocation(JSON.parse(locations))
      $('#submitButton').html('Save');
      $('#method').remove();
      // $('.downloadbtn').show(200);
      $('.downloadbtn').css("visibility",'visible').removeClass('dispnone');
      $('#disable_employee_div').show(200);
      $("#cal3").show();
      $(".fc-day-grid-container").removeAttr('style');
      $('#formEmployee')[0].reset();
      $('#formEmployee').append('<input type="hidden" name="_method" value="PUT" id="method" />')
      $('#formEmployee').attr('action', $(this).attr('data-url'));
      $('#first_name').val($(this).attr('data-first_name'));
      $('#last_name').val($(this).attr('data-last_name'));
      $('#phone').val($(this).attr('data-phone'));
      $('#position').val($(this).attr('data-position'));
      $('#disabled').val($(this).attr('data-disabled'));
      if($(this).attr('data-disabled')=='1'){
        $('#disable_employee').prop('checked',true);
      }

      $('#login_email').val($(this).attr('data-loginemail'));
      if($(this).attr('data-notanemployee')=='1'){
        $('#notanemployee').prop('checked',true);
      }
      $('#hours').val($(this).attr('data-hours'));
      $('#per_hour_amount').val($(this).attr('data-per_hour_amount'));
      $('#lumpsum_amount').val($(this).attr('data-lumpsum_amount'));
      $('#lumpsum_time').val($(this).attr('data-lumpsum_time'));
      
      $('#file_name_1').val($(this).attr('data-filename1'));
      if($(this).attr('data-filepath1')!=''){
        $('#download_file_1').attr('href','/empdocuments/'+$(this).attr('data-filepath1'));
      }
      else{
        $('#download_file_1').css("visibility",'hidden').removeClass('dispnone');
      }

      $('#file_name_2').val($(this).attr('data-filename2'));
      if($(this).attr('data-filepath2')!=''){
        $('#download_file_2').attr('href','/empdocuments/'+$(this).attr('data-filepath2'));
      }
      else{
        $('#download_file_2').css("visibility",'hidden').removeClass('dispnone');
      }

      $('#file_name_3').val($(this).attr('data-filename3'));
      if($(this).attr('data-filepath3')!=''){
        $('#download_file_3').attr('href','/empdocuments/'+$(this).attr('data-filepath3'));
      }
      else{
        $('#download_file_3').css("visibility",'hidden').removeClass('dispnone');
      }

      $('#file_name_4').val($(this).attr('data-filename4'));
      if($(this).attr('data-filepath4')!=''){
        $('#download_file_4').attr('href','/empdocuments/'+$(this).attr('data-filepath4'));
      }
      else{
        $('#download_file_4').css("visibility",'hidden').removeClass('dispnone');
      }

      $('#file_name_5').val($(this).attr('data-filename5'));
      if($(this).attr('data-filepath5')!=''){
        $('#download_file_5').attr('href','/empdocuments/'+$(this).attr('data-filepath5'));
      }
      else{
        $('#download_file_5').css("visibility",'hidden').removeClass('dispnone');
      }

      $('#employee_id').val($(this).attr('data-employee_id')).attr('empid',$(this).attr('data-empid'));
      $('#uniqueid').val($(this).attr('data-empid'));
      $('.addemployeeform').show(400);
        $('html, body').animate(
          {
            scrollTop: $("#firstelement").offset().top,
          },
          500,
          'linear'
        )
    });
    $('#submitButton').click(function() {
      var boo = true
      if ($('.locationcheckbox:checked').length == 0) {
        boo = false
        $('.locations').addClass('invalid')
        $('.invalid-feedback').css('display', 'block').html('The restaurant field is required.')
      } else
        $('.locations').removeClass('invalid')
      

      if (boo) 
        document.getElementById('formEmployee').submit()
      
    })

    $('.form-check-input').change(function() {
      var domId = $(this).attr('id')
      var id = $(this).data('id')
      if ($(this).prop('checked')) {
        renderInput(domId, id)
      } else {
        $('#i'+domId).children().remove()
      }
    })
    function renderInput(domId, id, value = false) {
      html = ''+
        '<input type="text" class="form-control currency rate" name="locations['+id+'][hourly_rate]" placeholder="Rate"'
      // if (value){
      //   html = html + ' value="'+value+'" ' 
      // }
      // if (value){
        html = html + ' value="'+1+'" ' 
      // }
      html = html + '>'
      html = html + '<input type="text" class="form-control hour" name="locations['+id+'][hour]" placeholder="hours" value=1>'
      $('#i'+domId).append(html)
      inputMask.mask('.currency')
    }
    function checkLocation(rows) {
      $.each(rows, function (k, v) {
        let domId = 'l-'+k
        $('#'+domId).attr('checked', true)
        renderInput(domId, k, v)
      })
    }
    
  </script>
@endsection
