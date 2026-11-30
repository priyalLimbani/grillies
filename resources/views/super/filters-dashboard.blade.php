 <?php
      $current_time = \Carbon\Carbon::now()->toTimeString();
      $current_start_date= \Carbon\Carbon::now()->todateString(). " 00:00:00";
      $current_end_date= \Carbon\Carbon::now()->todateString(). " 23:59:59";
    ?>
 @foreach($orderdetails as $detail)
              @if(orderdeliveryon($detail->id) < $current_time && $detail->created_at >= $current_start_date && $detail->created_at >= $current_end_date )
                 <tr class="rows danger">
              @else
                  <tr class="rows">
              @endif
               <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                {{  customer_name($detail->id)}}
              </td>
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                @if($detail->order_type_id==1)
                  @if($detail->address!=null && $detail->user_id!=null)
                    <a href="/user/{{$detail->user_id}}">{{$detail->address->mobile_no}}</a>
                  @elseif($detail->address!=null && $detail->user_id==null)
                    {{$detail->address->mobile_no}}
                  @endif
                @else
                  @if($detail->user_id!=0 || $detail->user_id!=null)
                    @if($detail->phone_no!=0 || $detail->phone_no!='' || $detail->phone_no!=null)
                      <a href="/user/{{$detail->user_id}}">{{$detail->phone_no}}</a>
                    @else
                      <a href="/user/{{$detail->user_id}}">{{phonebyid($detail->user_id)}}</a>
                    @endif
                  @else
                    {{$detail->phone_no}}
                  @endif
                @endif
              </td>
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                  {{-- <a href="/order/{{$detail->id}}"target="_blank" >{{($detail->transaction!='')?$detail->transaction->ReceiptId:null}}</a> --}}
                  <input type="hidden" value="{{$detail->id}}" />
                  <a href='javascript:void(0)' class="orderreciept" data-toggle="modal" data-target="#orderreciept">
                    {{($detail->transaction!='')?$detail->transaction->ReceiptId:null}}
                  </a>
                @if($detail->is_orderby_manager==1)
                    <span class="label label-primary">M</span>
                @endif
                </td>


                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                  @if($detail->order_type_id==1)
                    Delivery:
                  @elseif($detail->order_type_id==2)
                    Pickup:
                  @elseif($detail->order_type_id==3)
                    Dine-in:
                 @elseif($detail->order_type_id==4)
                    Takeaway:
                  @else
                  @endif {{Carbon::parse($detail->delivery_time)->format("h:iA")}}</td>
                <td class="orderstatus"> <input type="hidden" value="{{$detail->id}}"> <input type="hidden" value="{{$detail->order_status}}" class="status_value">
                    @if($detail->order_status=='pending')
                      <span class="label label-warning pointer order-status pending" data-toggle="tooltip" data-placement="top" title="Click to change status to delivered">Placed</span>
                    @elseif($detail->order_status=='delivered')
                      <span class="label label-success pointer order-status delivered" data-toggle="tooltip" data-placement="top" title="Click to change status to pending">Delivered</span>
                    @else
                      <span class="label label-danger pointer cancelled" data-toggle="tooltip" data-placement="top" title="{{$detail->cancellation_reason}}">Cancelled</span>
                    @endif
                  </td>
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">{{$detail->payment_mode}}</td>
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">${{$detail->payableamount}}</td>
                @if($detail->applied_pts==0)
                  <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                    +{{$detail->points_credit}}
                  </td>
                  <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                    {{ $detail->available_pts+$detail->points_credit }}
                  </td>
                @else
                  <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                    -{{$detail->points_debit}}
                  </td>
                  <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                    {{ $detail->available_pts-$detail->points_debit }}
                  </td>
                @endif
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">{{$detail->created_at->toDayDateTimeString()}}</td>
                <td>
                    <span class="label label-primary">{{$detail->restaurant->shortname}}</span>
                </td>
                {{-- <td class="{{$detail->order_status=='cancelled'?'strike':null}}">jack@grillies.ca</td> --}}
                <td class="{{$detail->order_status=='cancelled'?'strike':null}}">
                  @if($detail->order_status=='pending')<span class="glyphicon glyphicon-remove-circle deleteicon pointer" data-toggle="modal"data-target="#cancelModal{{$detail->id}}"></span>
                  @endif
                   @include ('manager.modal.cancellation')
                </td>
              </tr>
          @endforeach
          <!-- Modal -->
          <div class="modal fade" id="orderreciept" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
              <div class="modal-content" >
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  <h4 class="modal-title" id="myModalLabel">Order Reciept</h4>
                </div>
                <div class="modal-body">
                  <div class="orderrecieptdetail">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
          <!-- Modal -->
