@if(auth::check())

  @if(Auth::user()->role=='user')
    <?php $userid=Auth::user()->id ?>
  @else
    <?php
      $x=explode("/",Request()->path());

     $userid=$x[2];
     if(Request()->path()=='checkout'){
       $userid=Auth::user()->id;
     }
     ?>
  @endif

 <input type="hidden" id="token" value="{{ csrf_token() }}">
@foreach(customer_existing_address($userid) as $existing_address)

<div class="col-lg-3">
  <div class="thumbnail addressthumb nopadding">

  <div class="addressdetails">
          <span class="label label-default">{{$existing_address->name}}</span>
          <br><br>
            {{$existing_address->postal_code}}, {{$existing_address->street}} <br>
            {{$existing_address->buzzer_code}}, {{$existing_address->company_apartment}}<br>
            {{$existing_address->city_provience}}
          <div class="mobileno greytext">Mobile:</span> {{$existing_address->mobile_no}}</div>
        <input type="hidden" id="token" value="{{ csrf_token() }}">

        <input type="hidden" value="{{$existing_address->id}}" id="address_id">
        <input type="hidden" value="{{$existing_address->user_id}}" id="address_id_email">

        @if(Request()->path()=='checkout')
        <button class="btn btn-success fullwidth uppercase deliverhere deliver_address" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Deliver here <span class="glyphicon glyphicon-forward"></span>
        @endif
        </button>
        </div>

        <div class="caption">
           <button type="button" class="btn btn-default edit-modal" data-toggle="modal" data-target="#editaddress">Edit</button>
           <input type="hidden" value="{{$existing_address->id}}">

          <input type="button" class="btn btn-danger pull-right addressdelete" value="Delete">
          <input type="hidden" value="{{$existing_address->id}}">
        </div>
     </div>
  </div>
@endforeach
  <div class="col-lg-3">
    <div class="thumbnail addressthumb nopadding addnewaddress pointer" id="addnewaddress">
      <div class="addressdetails">
        <span class="glyphicon glyphicon-plus"> </span><br>
        Add new address
      </div>
    </div>
  </div>





<!--modal start-->
        <div id="editaddress" class="modal fade" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content edit-address">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Edit Your Address</h4>
              </div>
              <div class="modal-body">
                <form action="/deliveraddressedit" method="post">
                    {{csrf_field()}}
                    <input type="hidden" id="editid" name="edit_id">
                <table class="table noborder">
                <tr>
                  <td><label for="name">Name <span class="redtext">*</span></label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-user"></span></span>
                    <input type="text" class="form-control" id="name" placeholder="Name" name="name" aria-describedby="basic-addon1" required="required">
                  </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <label for="apartment">Apartment / Company</label></td>
                  <td><div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-home"></span></span>
                    <input type="text" class="form-control" id="apartment" name="company_apartment" placeholder="Apartment / Company" aria-describedby="basic-addon1">
                  </div>
                  </td>
                </tr>

                <tr>
                  <td><label for="street">Street address <span class="redtext">*</span></label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-road"></span></span>
                    <input type="text" class="form-control" id="street" placeholder="Street" name="street_address" aria-describedby="basic-addon1" required="required">
                  </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <label for="zip">Postal code <span class="redtext">*</span></label></td>
                  <td><div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-map-marker"></span></span>
                    <input type="text" class="form-control" id="zip" placeholder="Postal code" name="postal_code"  aria-describedby="basic-addon1" required="required">
                  </div>
                  </td>
                </tr>
                <tr>
                 <td><label for="city">City, Province <span class="redtext">*</span></label></td>
                 <td>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-globe"></span></span>
                    <input type="text" class="form-control" id="city" value="Toronto,Ontario" name="city_provience"  readonly aria-describedby="basic-addon1" required="required">
                    <input type="hidden"  @if(Auth::check()) value="{{$userid}}" @endif name="email_id">
                  </div>
                 </td>
                </tr>

                <tr>
                  <td><label for="buzzer">Buzzer code</label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                    <input type="text" class="form-control" id="buzzer" placeholder="Buzzer code" name="buzzer_code"  aria-describedby="basic-addon1">
                    </div>
                  </td>
                </tr>

                <tr>
                  <td><label for="phone">Mobile number <span class="redtext">*</span></label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-phone"></span></span>
                    <input type="tel" class="form-control" id="phone" placeholder="Mobile number" name="mobile_no"  aria-describedby="basic-addon1" required="required">
                  </div>
                  <span class="smalltext">Your number will not be used for any marketing calls or SMS</span>
                </td>
                </tr>

                <tr>
                  <td><label for="instructions">Delivery instructions</label></td>
                  <td>
                    <textarea class="form-control" id="instructions" placeholder="Optional delivery instructions" name="delivery_instrcution" ></textarea>
                </td>
                </tr>
                </table>

                <div>
                    <button type="submit"  class="btn btn-primary">Update Address</button>
                </div>

                </form>
              </div>
            </div>
          </div>
        </div>

<!--modal end-->




@else
<div class="col-lg-3 {{auth::check() ? null : 'dispnone'}}">
  <div class="thumbnail addressthumb nopadding addnewaddress pointer" id="addnewaddress">

    <div class="addressdetails">
      <span class="glyphicon glyphicon-plus"> </span><br>
      Add new address
    </div>
  </div>
</div>

@endif
