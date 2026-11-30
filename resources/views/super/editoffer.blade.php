@if($editoffer->deal_type!='dod')
  <form action="/offeredit" method="post">
    {{csrf_field()}}
    <input type="hidden" value="{{$editoffer->id}}" name="editofferid">
       <span class="text-primary"><h3 style="color:#b90000; margin-top:-30px;">Edit Your Offer </h3></span>
              <div class="col-lg-6 nopadding edituserform">
                <table class="table table-bordered">
                  <tr>
                    <td><label for="name">Display Name</label></td>
                    <td>
                      <div class="input-group">
                      <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                      <input type="text" class="form-control" name="editoffername" value="{{$editoffer->display_name}}" placeholder="Display name" aria-describedby="basic-addon1" required>
                    </div>
                    </td>
                  </tr>

                  <tr>
                    <td><label for="email">Deal Type</label></td>
                    <td>
                      <div class="input-group">
                        <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-ice-lolly-tasted"></span></span>
                        <select class="form-control" id="dealtype" readonly name="editoffertype" required>
                          <option value="flatoff" {{$editoffer->deal_type=='flatoff'?'selected':null}}>Flat off on Subtotal</option>
                          <option value="percentoff"{{$editoffer->deal_type=='percentoff'?'selected':null}}>Percent off on subtotal</option>
                          <option value="freeitem"{{$editoffer->deal_type=='freeitem'?'selected':null}}>Free item</option>
                          <option value="freedelivery"{{$editoffer->deal_type=='freedelivery'?'selected':null}}>Free delivery</option>
                          <option value="flatcombo"{{$editoffer->deal_type=='flatcombo'?'selected':null}}>Flat off on subtotal if combo selected</option>
                          {{-- <option value="percentoncombo"{{$editoffer->deal_type=='percentoncombo'?'selected':null}}>Percent discount on combo</option> --}}
                          <option value="mealbundle"{{$editoffer->deal_type=='mealbundle'?'selected':null}}>Flat off on subtotal if meal bundle selected</option>
                        </select>
                      </div>
                    </td>
                </tr>
                <tr>
                  <td><label for="name">Offer details</label></td>
                  <td>

                    <div class="input-group flatoff offerdetail" @if($editoffer->deal_type!='flatoff') style="display:none" @endif>
                      <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                      <input type="number" min="0" step="any" class="form-control" name="editflatoff" value="{{$editoffer->offers_detail}}" placeholder="Flat off value" aria-describedby="basic-addon1">
                    </div>

                      <div class="input-group percentoff offerdetail" @if($editoffer->deal_type!='percentoff') style="display:none" @endif>
                        <input type="number" min="1" step="any"  class="form-control" name="editpercentoff" value="{{$editoffer->offers_detail}}" placeholder="Discount percentage" aria-describedby="basic-addon1">
                        <span class="input-group-addon" id="basic-addon1"><b>%</b></span>
                      </div>

                      <div class="freeitem offerdetail"   @if($editoffer->deal_type!='freeitem') style="display:none" @endif>
                        <select class="form-control"  name="editfreeitems">
                          @foreach(itemnames() as $itemname)
                            <option value="{{$itemname->id}}"
                              @if($editoffer->deal_type=='freeitem')
                              {{$editoffer->offers_detail==$itemname->id?'selected':null}}
                              @else
                              @endif
                              >{{$itemname->item_name}} &nbsp ({{categoryName($itemname->category_id)}})</option>
                          @endforeach
                        </select>
                      </div>

                      <div class="freedelivery offerdetail" name="editfreedelivery" @if($editoffer->deal_type!='freedelivery') style="display:none" @endif  >
                        Free delivery
                       </div>

                      <div class="input-group fixedoncombo offerdetail"   @if($editoffer->deal_type!='flatcombo') style="display:none" @endif >
                        <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                        <input type="number" min="0" step="any" class="form-control" name="editfixedoncombo" value="{{$editoffer->offers_detail}}" placeholder="Flat off on combo" aria-describedby="basic-addon1">
                      </div>

                      <div class="input-group percentoncombo offerdetail"   @if($editoffer->deal_type!='percentoncombo') style="display:none" @endif >
                        <input type="number" min="1" step="any" class="form-control" name="editpercentoncombo" value="{{$editoffer->offers_detail}}" placeholder="Percentage off on combo" aria-describedby="basic-addon1">
                        <span class="input-group-addon" id="basic-addon1"><b>%</b></span>
                      </div>

                      <div class="input-group fixedpriceforbundle offerdetail" @if($editoffer->deal_type!='mealbundle') style="display:none" @endif >
                        <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                        <input type="number" min="0" step="any" class="form-control" name="editfixedpriceforbundle" value="{{$editoffer->offers_detail}}" placeholder="Enter the flat price for bundle" aria-describedby="basic-addon1">
                      </div>

                  </td>
                </tr>
                <tr>
                  <td>
                    <label for="password">Minimum spend</label></td>
                  <td><div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                    <input type="number" min="0" step="any" class="form-control" id="password" name="editminimumspend" value="{{$editoffer->min_spend}}" placeholder="Min spend amount" aria-describedby="basic-addon1" value="0" required>
                  </div>
                  </td>
                </tr>
                <tr class="exceptdod">
                  <td>
                    <label for="zip">Coupon code</label></td>
                  <td><div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                    <input type="text" class="form-control" id="password" name="editcouponcode" value="{{$editoffer->promo_code}}" placeholder="Coupon code" aria-describedby="basic-addon1" required>
                  </div>
                  </td>
                </tr>
                <tr class="validordertype"
                 @if( $editoffer->deal_type=="freedelivery")
                  hidden="true"
                  @endif>
                  <td>
                    <label for="zip">Valid on</label></td>
                  <td class="label400">
                   <label><input type="checkbox" name="editvalidonpickup"  {{$editoffer->pickup ?'checked':null}} /> Pickup</label>&nbsp;
                   <label><input type="checkbox" name="editvalidondeliver" {{$editoffer->delivery ?'checked':null}} /> Delivery</label>
                     <p>All offers will be valid on Dine in and Takeaway.</p>
                  </td>
                </tr>
          <tr class="resid">
                <td>
                  <label for="zip">Restaurant</label></td>
                <td class="label400">
                   @foreach($locationlist as $itemname)
                   @php $resids=explode(',',$editoffer->restaurant_ids) @endphp
    <label><input type="checkbox" name="restaurant_array[]" value="{{$itemname->id}}" @if(in_array($itemname->id,$resids)) checked @endif /> {{$itemname->shortname}}</label>&nbsp; @endforeach              
                
                </td>
              </tr>
                <tr class="items"
                  @if($editoffer->deal_type=='flatoff' || $editoffer->deal_type=="percentoff"|| $editoffer->deal_type=="freedelivery" || $editoffer->deal_type=="flatcombo" || $editoffer->deal_type=="percentoncombo")
                    hidden="true"
                  @endif>
                  <td>
                    <label for="zip">Coupon valid if any of these item selected</label></td>
                  <td>

                    <div class="freeitem">
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editselectItemModal">
                        Select Item
                      </button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <label for="zip">End date</label></td>
                  <td><div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-calendar"></span></span>
                    <!-- <input type="date" class="form-control" id="password" name="editenddate" value="{{date('Y/m/d', strtotime($editoffer->end_date))}}" placeholder="Password" aria-describedby="basic-addon1" required> -->
                    <input type="text" class="input-sm form-control datepicker start" value="{{date('Y/m/d', strtotime($editoffer->end_date))}}" name="editenddate" required/>
                  </div>
                  </td>
                </tr>

                <tr>
                  <td><label for="email">Use type</label></td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-dashboard"></span></span>
                     <select class="form-control usetype" name="editusetype" required>
                         <option value="unlimited" {{$editoffer->use_type=='unlimited'?'selected':null}}>Unlimited</option>
                         <option value="autodestroy" {{$editoffer->use_type=='autodestroy'?'selected':null}}>Auto destroy after use</option>
                      </select>
                    </div>
                  <div class="dispnone">
                    <br />
                    <div class="input-group">
                      <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-hourglass"></span></span>
                      <input type="number" class="form-control" min="1" id="password" name="editlimitperuser" placeholder="Limit eg. 2" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  </td>
                </tr>
              </table>
              <button class="btn btn-success dealaddbtn" type="submit">Submit</button>
              <span class="btn btn-warning cancelofferedit">Cancel</span>
        <br>
        <br>
        <br>
            </div>
              @include('super.modal.editselectitemmodal')
  </form>
  <!-- deal of the day start -->
@else
      <form action="/editdodcreate" method="post">
          {{csrf_field()}}
            <input type="hidden" value="{{$editoffer->id}}" name="editofferid">
            <div class="col-lg-6 editdealofday nopadding">
              <span class="text-primary"><h3 style="color:#b90000; margin-top:-30px;">Edit Deal of the Day </h3></span>
                <table class="table table-bordered">
                    <tr>
                      <td><label for="name">Display Name</label></td>
                      <td>
                        <div class="input-group">
                            <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                            <input type="text" class="form-control" name="editdodname" value="{{$editdod->display_name}}" placeholder="Display name" aria-describedby="basic-addon1" required>
                        </div>
                      </td>
                     </tr>
                     <tr>
                       <td><label for="name">Select Day </label></td>
                       <td>
                        <?php $day_array=json_decode($doddetail->day); 
                        if($day_array == null){
                          $day_array =array();
                          array_push($day_array,$doddetail->day);
                       // echo "dd";dd($day_array);
                        }
                       // dd($day_array);
                        ?>
                          <div class="input-group">
 <label><input type="checkbox" name="editday[]" value="Mon" {{in_array('Mon', $day_array)?'checked':null}} /> Mon</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Tue" {{in_array('Tue', $day_array)?'checked':null}}/> Tue</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Wed" {{in_array('Wed', $day_array)?'checked':null}}/> Wed</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Thu" {{in_array('Thu', $day_array)?'checked':null}}/> Thu</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Fri" {{in_array('Fri', $day_array)?'checked':null}}/> Fri</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Sat" {{in_array('Sat', $day_array)?'checked':null}}/> Sat</label> &nbsp;
                            <label><input type="checkbox" name="editday[]" value="Sun" {{in_array('Sun', $day_array)?'checked':null}}/> Sun</label> &nbsp;
                          </div>
                        </td>
                     </tr>
                    <tr>
                        <td><label for="name" required>Valid on Items</label></td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                            <select class="form-control dod_on_items" name="editdod_on_item" required>
                              @foreach(itemnames() as $itemname)
                                <option value="{{$itemname->id}}" {{($doddetail->
                                  itemid==$itemname->id)?'selected':null}}>{{$itemname->item_name}} &nbsp ({{categoryName($itemname->category_id)}})</option>
                              @endforeach
                            </select>
                          </div>
                        </td>
                    </tr>
                    <tr>
                       <td>
                          <label for="password">Price</label>
                       </td>
                       <td>
                          <div class="input-group">
                            <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                            <input type="number" min="0" step="any" class="form-control" value="{{$doddetail->price}}" step="any" name="editdodprice" placeholder="Min spend amount" aria-describedby="basic-addon1" value="0" required>
                          </div>
                        </td>
                      </tr>
      <tr class="resid">
                <td>
                  <label for="zip">Restaurant</label></td>
                <td class="label400">
                   @foreach($locationlist as $itemname)
                   @php $resids=explode(',',$editoffer->restaurant_ids) @endphp
    <label><input type="checkbox" name="restaurant_array[]" value="{{$itemname->id}}" @if(in_array($itemname->id,$resids)) checked @endif /> {{$itemname->shortname}}</label>&nbsp; @endforeach              
                
                </td>
              </tr>
                </table>
                <button class="btn btn-success" type="submit">Submit</button>
                <span class="btn btn-warning cancelofferedit">Cancel</span>
                <br>
                <br>
                <br>
            </div>
        </form>
  @endif
              <!-- deal of the day end -->
