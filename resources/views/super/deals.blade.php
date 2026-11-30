@extends('layouts.super.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection
@section('bannercontent')
<h2>Manage Deals</h2>
@endsection
@section('maincontent')
      <div class="super-container">
        <div class="container-fluid">
        <div class="main-container">
          <button type="button" class="btn btn-success addnewoffer" id="addnewuser">
            <span class="glyphicon glyphicon-plus"></span> Add new deal
          </button>
          <button type="button" class="btn btn-success addnewdodoffer">
            <span class="glyphicon glyphicon-plus"></span> Add deal of the day
          </button>
          <br />
          <br />
      <div class="input-group col-lg-4 offer_filter_div">
        <span class="input-group-addon">Filter</span>
        <select class="form-control offer_filter_div" name="offerfilter" id="offerfilter">
          <option value="dealwithpromo" selected>Deals with promo code</option>
          <option value="dod">DODs</option>
          <option value="alldeal">All Deals</option>
        </select>
      </div>
      {{-- do not delete the below div (useful for updating the offers)--}}
          <div class="editofferdiv" hidden="true">
          </div>
<form action="/offercreate" method="post">
     {{csrf_field()}}
            <div class="col-lg-6 nopadding adduserform dispnone">
              <table class="table table-bordered">
                <tr>
                  <td><label for="name">Display Name</label></td>
                  <td>
                    <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                    <input type="text" class="form-control" name="offername" placeholder="Display name" aria-describedby="basic-addon1" required>
                  </div>
                  </td>
                </tr>
                <tr>
                  <td><label for="email">Deal Type</label></td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-ice-lolly-tasted"></span></span>
                      <select class="form-control" id="dealtype" name="offertype" required>
                        <option value="flatoff">Flat off on Subtotal</option>
                        <option value="percentoff">Percent off on subtotal</option>
                        <option value="freeitem">Free item</option>
                        <option value="freedelivery">Free delivery</option>
                        <option value="flatcombo">Flat off on subtotal if combo selected</option>
                        {{-- <option value="percentoncombo">Percent discount on combo</option> --}}
                        <option value="mealbundle">Flat off on subtotal if meal bundle selected</option>
                      </select>
                    </div>
                  </td>
              </tr>
              <tr>
                <td><label for="name">Offer details</label></td>
                <td>
                  <div class="input-group flatoff offerdetail">
                    <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                    <input type="number" min="0" step="any" class="form-control" name="flatoff" placeholder="Flat off value" aria-describedby="basic-addon1">
                  </div>
                  <div class="hidden-offer-details">
                    <div class="input-group percentoff offerdetail">
                      <input type="number" min="1" step="any" class="form-control" name="percentoff" placeholder="Discount percentage" aria-describedby="basic-addon1">
                      <span class="input-group-addon" id="basic-addon1"><b>%</b></span>
                    </div>
                    <div class="freeitem offerdetail">
                      <select class="form-control"  name="freeitems">
                        @foreach(itemnames() as $itemname)
                          <option value="{{$itemname->id}}">{{$itemname->item_name}} &nbsp ({{categoryName($itemname->category_id)}})</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="freedelivery offerdetail" name="freedelivery">
                      Free delivery
                     </div>
                    <div class="input-group fixedoncombo offerdetail">
                      <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                      <input type="number" step="any" min="0" class="form-control" name="fixedoncombo" placeholder="Flat off on combo" aria-describedby="basic-addon1">
                    </div>
                    <div class="input-group percentoncombo offerdetail">
                      <input type="number" min="1" step="any" class="form-control" name="percentoncombo" placeholder="Percentage off on combo" aria-describedby="basic-addon1">
                      <span class="input-group-addon" id="basic-addon1"><b>%</b></span>
                    </div>
                    <div class="input-group fixedpriceforbundle offerdetail">
                      <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                      <input type="number" min="0" step="any" class="form-control" name="fixedpriceforbundle"  placeholder="Enter the flat price for bundle" aria-describedby="basic-addon1">
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <td>
                  <label for="password">Minimum spend</label></td>
                <td><div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><b><span class="glyphicon glyphicon-usd"></span></b></span>
                  <input type="number" min="0" step="any" class="form-control" id="password" name="minimumspend" placeholder="Min spend amount" aria-describedby="basic-addon1" value="0" required>
                </div>
                </td>
              </tr>
              <tr class="exceptdod">
                <td>
                  <label for="zip">Coupon code</label></td>
                <td><div class="input-group">
                  <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-th"></span></span>
                  <input type="text" class="form-control" id="password" name="couponcode" placeholder="Coupon code" aria-describedby="basic-addon1" required>
                </div>
                </td>
              </tr>
              <tr class="validordertype">
                <td>
                  <label for="zip">Valid on</label></td>
                <td class="label400">
                 <label><input type="checkbox" name="validonpickup" checked /> Pickup</label>&nbsp;
                 <label><input type="checkbox" name="validondeliver" checked /> Delivery</label>
                  <p>All offers will be valid on Dine in and Takeaway.</p>
                </td>
              </tr>
               <tr class="resid">
                <td>
                  <label for="zip">Restaurant</label></td>
                <td class="label400">
                   @foreach($locationlist as $itemname)
                       <label><input type="checkbox" name="restaurant_array[]" value="{{$itemname->id}}" checked /> {{$itemname->shortname}}</label>&nbsp; @endforeach
               
                
                </td>
              </tr>
              <tr class="items" hidden="true">
                <td>
                  <label for="zip">Coupon valid if any of these item selected</label></td>
                <td>
                  <div class="freeitem">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#selectItemModal">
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
                <!--  <input type="date" class="form-control" id="password" name="enddate" placeholder="Password" aria-describedby="basic-addon1" required>-->
                <input type="text" class="input-sm form-control datepicker start" name="enddate" required/>
                </div>
                </td>
              </tr>
              <tr>
                <td><label for="email">Use type</label></td>
                <td>
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-dashboard"></span></span>
                   <select class="form-control usetype" name="usetype" required>
                       <option value="unlimited">Unlimited</option>
                       <option value="autodestroy">Auto destroy after use</option>
                    </select>
                  </div>
                <div class="dispnone">
                  <br />
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-hourglass"></span></span>
                    <input type="number" class="form-control" min="1" id="password" name="limitperuser" placeholder="Limit eg. 2" aria-describedby="basic-addon1">
                  </div>
                </div>
                </td>
              </tr>
            </table>
            <button class="btn btn-success dealaddbtn" type="submit">Submit</button>
      <br>
      <br>
      <br>
          </div>
            @include ('super.modal.selectitem')
            {{-- @include ('super.modal.selectfreeitem') --}}
</form>

<!-- deal of the day start -->
    <form action="/dodcreate" method="post">
        {{csrf_field()}}
          <div class="col-lg-6 dealofday nopadding" hidden="true">
              <b><h4>Deal Of the Day</h4></b>
              <table class="table table-bordered">
                  <tr>
                    <td><label for="name">Display Name</label></td>
                    <td>
                      <div class="input-group">
                          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                          <input type="text" class="form-control" name="dodname" placeholder="Display name" aria-describedby="basic-addon1" required>
                      </div>
                    </td>
                   </tr>
                   <tr>
                     <td><label for="name">Select Day </label></td>
                     <td>
                        <div class="input-group">
                          <label><input type="checkbox" name="day[]" value="Mon" /> Mon</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Tue"/> Tue</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Wed"/> Wed</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Thu"/> Thu</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Fri"/> Fri</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Sat"/> Sat</label> &nbsp;
                          <label><input type="checkbox" name="day[]" value="Sun"/> Sun</label> &nbsp;
                        </div>
                      </td>
                   </tr>
                  <tr>
                      <td><label for="name" required>Valid on Items</label></td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-gift"></span></span>
                          <select class="form-control dod_on_items" name="dod_on_item" required>
                            @foreach(itemnames() as $itemname)
                              <option value="{{$itemname->id}}">{{$itemname->item_name}} &nbsp ({{categoryName($itemname->category_id)}})</option>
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
                          <input type="number" step="any" min="0" class="form-control" name="dodprice" placeholder="Min spend amount" aria-describedby="basic-addon1" value="0" required>
                        </div>
                      </td>
                    </tr>
                     <tr class="resid">
                <td>
                  <label for="zip">Restaurant</label></td>
                <td class="label400">
                   @foreach($locationlist as $itemname)
                       <label><input type="checkbox" name="restaurant_array[]" value="{{$itemname->id}}" checked /> {{$itemname->shortname}}</label>&nbsp; @endforeach
               
                
                </td>
              </tr>
              </table>
              <button class="btn btn-success" type="submit">Submit</button>
              <br>
              <br>
              <br>
          </div>
      </form>
            <!-- deal of the day end -->
<br/>

    @if( Session::has( 'success' ))
      <div class="alert alert-success alert-block flashmsg">
        {{ Session::get( 'success' ) }}
      </div>
    @endif
    @if( Session::has( 'warning' ))
      <div class="alert alert-warning alert-block flashmsg">
        {{ Session::get( 'warning' ) }}
      </div>
    @endif
        <div class="col-lg-8 nopadding"></div>
          <table class="table table-responsive table-hover offertable">
            <tr>
              <th>Display name</th>
              <th>Type</th>
              <th>Offer details</th>
              <th>Min spend</th>
              <th>Code</th>
              <th>Valid on</th>
              <th>Items</th>
              <th>End date</th>
              <th>Use type</th>
              <th></th>
              <th></th>
            </tr>
            <input type="hidden" id="token" name="token" value="{{ csrf_token() }}">
@foreach($alloffers as $alloffer)
    @if($alloffer->active!=0)
            <tr class="alloffer {{$alloffer->deal_type=='dod'?'offer_dod':'offer_promo'}}">
              <td class="anchorlink"><input type="hidden" value="{{$alloffer->id}}"><span class="offername">{{$alloffer->display_name}}</span></td>
              <td>{{displaynamefordeal($alloffer->id)}}</td>
              <td>@if($alloffer->deal_type=='freeitem')
                    Free item: {{itemName($alloffer->offers_detail)}}
                  @elseif($alloffer->deal_type=='dod')
                    ${{$alloffer->dodItem->price}}
                  @elseif($alloffer->deal_type=='flatoff')
                    ${{$alloffer->offers_detail}} Off
                  @elseif($alloffer->deal_type=='percentoff')
                    {{$alloffer->offers_detail}}% Off
                  @elseif($alloffer->deal_type=='freedelivery')
                    Free delivery
                  @elseif($alloffer->deal_type=='flatcombo')
                    ${{$alloffer->offers_detail}} Off
                  @else
                    ${{$alloffer->offers_detail}} Flat
                  @endif
                </td>
              <td>{{$alloffer->deal_type=='dod'?'--':'$'.$alloffer->min_spend}}</td>
              <td>{{$alloffer->deal_type=='dod'?'--':$alloffer->promo_code}}</td>
              <td>
                @if($alloffer->deal_type=='dod')
                  --
                @else
                <span class='label label-success'>{{$alloffer->pickup==1?"Pickup":""}}</span>
                @endif
                @if($alloffer->deal_type=='dod')
                  --
                @else
                <span class='label label-success'>{{$alloffer->delivery==1?"Delivery":""}}</span>
                @endif
              </td>
              {{-- <td>
                  @if($alloffer->deal_type=='dod')
                    --
                  @else
                    <span class="validcategory" data-toggle="modal" data-target="#selectedfreecategoryModal{{$alloffer->id}}">
                      {{$alloffer->valid_on_category==1?'All Categories':$alloffer->valid_on_category}}
                    </span>
                  @endif
              </td> --}}
                  <input type="hidden" value="{{$alloffer->id}}">
              <td>
                @if($alloffer->deal_type=='dod')
                    {{$alloffer->dodItem->itemName->item_name}} ({{$alloffer->dodItem->itemName->categoryName->category_name}})
                @else
                  @if($alloffer->valid_on_product==1)
                      All Items
                  @else
                   <span class="validproduct text-primary btn btn-primary btn-xs" data-toggle="modal" data-target="#selectedfreecategoryModal{{$alloffer->id}}">{{$alloffer->valid_on_product. ' items'}}</span>
                  @endif
                @endif
            </td>
              <td>{{$alloffer->deal_type=='dod'?'--':date('d-M-Y',strtotime($alloffer->end_date))}}</td>
              <td>{{$alloffer->deal_type=='dod'?'--':$alloffer->use_type}}</td>
              <td>
                @if($alloffer->use_type=='autodestroy')
                @else
                  <span class="btn btn-xs {{$alloffer->featured==0?'btn-danger':'btn-success'}} featured {{$alloffer->id}}">{{$alloffer->featured==0?'Make Featured':'Featured'}}</span>
                  <input type="hidden" value="{{$alloffer->id}}">
                  <input type="hidden" value="{{$alloffer->featured}}" class="featuredvalue">
               @endif
              </td>
              <td><span class="glyphicon glyphicon-remove-circle deleteicon pointer deleteoffer"></span><input type="hidden" value="{{$alloffer->id}}"/></td>
            </tr>
             @include('super.modal.itemandproduct')
    @else
    @endif
@endforeach
          </table>



        </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
@endsection
<script type="text/javascript">
  $(function(){
    var requiredCheckboxes = $('.browsers :checkbox[required]');
    requiredCheckboxes.change(function(){
        if(requiredCheckboxes.is(':checked')) {
            requiredCheckboxes.removeAttr('required');
        } else {
            requiredCheckboxes.attr('required', 'required');
        }
    });
});
</script>