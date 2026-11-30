<!--modal start-->

<div id="summariemodal" class="modal fade deliverytypemodal" role="dialog">

 <div class="modal-dialog deliverytypemodaldialog" role="document">

    <div class="modal-content deliverytypemodalcontent">



      <div class="modal-body deliverytypemodalbody">

        <button type="button" class="close {{Request()->path()=='order-online' && \Cookie::get('temp_order_id')==null ? 'dispnone' : null}}" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>





         {{-- <div class="storeopenclose" hidden="true"><br /><h4><div>{{closereason()}}</div></h4><br><input type="button" class="btn btn-warning deliverytypemodalbtn" value="Go Back"> </div> --}}

           <div class="storeopenclose" hidden="true"><br><h4><div class="closingmsg">{{closereason()}}</div></h4><br> <input type="button" class="btn btn-warning deliverytypemodalbtn" value="Go Back"> </div>





        <div class="selector-container">



            <div class="selector selector-delivery active deliver_order">

                <span class="glyphicon glyphicon-send "></span><br>

                  <span>Delivery</span>

            </div>



            <div class="selector selector-pickup pickup_order">

                <span class="glyphicon glyphicon-shopping-cart "></span><br>

                  <span>Pick up</span>

            </div>



        </div>



    <form action="/editdeliverylocationmodal" id="deliveryform" class="setordertype disableenterbtn" method="post">

        {{csrf_field()}}

      <input type="hidden" id="token" value="{{ csrf_token() }}">



       <input type="hidden" id="checkdeliverytype" name="checkdeliverytype" value="1">

        <div class="delivery-details">

          <b>Enter postal code</b>

            <div class="input-group">

              <span class="input-group-addon">

                <span class="glyphicon glyphicon-map-marker"></span>

              </span>

              <input type="text" class="form-control locationcode" name="locationcode" placeholder="Postal code - Eg. M1J1L6" required="required" maxlength="6" autocomplete="off">

              <div class="input-group-btn">

                 <input type="button" class="btn btn-success updateordertypecontinue" disabled="disabled" value="Continue">



              </div>

            </div>

              <ul class="dispnone">

                @foreach(locationdetail() as $locationcode)

                  <li class="uniquecode rows">{{$locationcode->codes}}</li>

                @endforeach

              </ul>

              <div class="notdeliverhere dispnone"><span class="dangertext">Sorry, we do not deliver at this location</span></div>

        </div>



        <div class="pickup-details">

          <b>Select restaurant location</b>



          <div class="input-group">

            <span class="input-group-addon">

              <span class="glyphicon glyphicon-map-marker"></span>

            </span>

            <select class="form-control orderlocation" name='orderlocation' id="orderlocation">



            <option value="0"> Select Location</option>

            @foreach(restaurantlocation() as $location)

              <option value="{{$location->id}}">{{$location->fullname}}</option>

            @endforeach

            </select>

            <div class="input-group-btn">

              <input type="button" class="btn btn-success updatedeliverymodalbutton" value="Continue">

            </div>

          </div>

      </div>

   </form>







    </div>

  </div>

</div>

<!--modal end-->

