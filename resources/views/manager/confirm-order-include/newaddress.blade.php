<!-- <form action="/manager/{{$restaurant_id}}/address" method="post">
 {{csrf_field()}}
    <div class="col-lg-8 nopadding newaddress">
    <table class="table noborder">
    <tr>
      <td><label for="name">Name <span class="redtext">*</span></label></td>
      <td>
        <div class="input-group">
        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-user"></span></span>
        <input type="text" class="form-control" name="name" id="name" placeholder="Name" aria-describedby="basic-addon1" required>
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
        <input type="text" class="form-control" id="street" name="street_address"  placeholder="Street" aria-describedby="basic-addon1" required>
      </div>
      </td>
    </tr>

    <tr>
      <td>
        <label for="zip">Postal code <span class="redtext">*</span></label></td>
      <td>
        <div class="input-group">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-map-marker"></span></span>
          <input type="text" maxlength="6" class="form-control addpincode" id="zip" placeholder="Postal code" name="postal_code"  aria-describedby="basic-addon1" value="{{haspostalcode()}}" required>
        </div>
        <ul class="dispnone">
          @foreach(locationdetail() as $locationcode)
            <li class="uniquecode rows">{{$locationcode->codes}}</li>
            <input type="hidden" value="{{$locationcode->restaurant_id}}" class="restaurantid">
          @endforeach
        </ul>
          <div class="notdeliverhere dispnone"><span class="dangertext">Sorry, we do not deliver at this location</span></div>
      </td>
    </tr>
    <tr>
      <td><label for="city">City, Province <span class="redtext">*</span></label></td>
      <td>
        <div class="input-group">
        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-globe"></span></span>
        <input type="text" class="form-control" id="city" value="Toronto, Ontario" name="city_provience"   readonly aria-describedby="basic-addon1" required>
      </div>
      </td>
    </tr>

    <tr>
      <td><label for="buzzer">Buzzer code</label></td>
      <td>
        <div class="input-group">
        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
        <input type="text" class="form-control" id="buzzer" placeholder="Buzzer code" name="buzzer_code"   aria-describedby="basic-addon1">
        </div>
      </td>
    </tr>

    <tr>
      <td><label for="phone">Mobile number <span class="redtext">*</span></label></td>
      <td>
        <div class="input-group">
        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-phone"></span></span>
        <input type="tel" class="form-control" id="phone" placeholder="Mobile number" readonly name="mobile_no" aria-describedby="basic-addon1" required>
      </div>
      <span class="smalltext">Your number will not be used for any marketing calls or SMS</span>
    </td>
    </tr>

    <tr>
      <td><label for="instructions">Delivery instructions</label></td>
      <td>
        <textarea class="form-control" id="instructions" placeholder="Optional delivery instructions" name="delivery_instrcution"></textarea>
    </td>
    </tr>
    </table>

    <div>
            <button type="submit"  class="btn btn-primary">Add Address</button>
            <span id="canceladdress" class="btn btn-warning">Cancel</button></span>
    </div>


    </div>
</form> -->

<input type="hidden" id="token" value="{{ csrf_token() }}">
<form action="/managerguestnewaddress" method="post">
    {{csrf_field()}}
    <?php $val=Cookie::get('temp_order_id') ?>
    <input type="hidden" value="{{$val}}" class="temp_val" name="temp_val"/>
<table class="table noborder">
<tr>
  <td><label for="name">Name <span class="redtext">*</span></label></td>
  <td>
    <div class="input-group">
    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-user"></span></span>
    <input type="text" class="form-control" id="name" placeholder="Name" name="name" aria-describedby="basic-addon1" required ="required">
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
    <input type="text" class="form-control" id="street" placeholder="Street" name="street_address" aria-describedby="basic-addon1" required>
  </div>
  </td>
</tr>

<tr>
  <td>
    <label for="zip">Postal code <span class="redtext">*</span></label></td>
  <td>
    <div class="input-group">
      <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-map-marker"></span></span>
      <input type="text"maxlength="6" class="form-control addpincode" id="zip" placeholder="Postal code" name="postal_code"  aria-describedby="basic-addon1" value="{{haspostalcode()}}" required>
    </div>
    <ul class="dispnone">
      @foreach(locationdetail() as $locationcode)
        <li class="uniquecode rows">{{$locationcode->codes}}</li>
        <input type="hidden" value="{{$locationcode->restaurant_id}}" class="restaurantid">
      @endforeach
    </ul>
      <div class="notdeliverhere dispnone"><span class="dangertext">Sorry, we do not deliver at this location</span></div>
  </td>
</tr>
<tr>
  <td><label for="city">City, Province <span class="redtext">*</span></label></td>
  <td>
    <div class="input-group">
    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-globe"></span></span>
    <input type="text" class="form-control" id="city" value="Toronto,Ontario" name="city_provience"  readonly aria-describedby="basic-addon1" required>
    <input type="hidden"  {{(Auth::check()) ? "value=" : "name=email_id"}}>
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
    <input type="number" class="form-control" id="phone" placeholder="Mobile number" name="mobile_no"  aria-describedby="basic-addon1" required>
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
    <button type="button"  class="btn btn-primary addaddress" id="managerguestnewaddress" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Add Address</button>
    <span id="canceladdress" class="btn btn-warning">Cancel</button>

</div>
</form>
