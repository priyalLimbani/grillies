@if(Auth::check())
yes
@else
no
@endif

@foreach($order_summarie_detail as $detail)
              <tr class="rows">
                <td><a href="/pending-order/{{$detail->id}}"target="_blank">{{$detail->id}}</a></td>
                <td>{{$detail->order_name}}</td>
                <td>
                  @if($detail->order_type_id==1)
                        Delivery
                  @else
                        Pickup
                  @endif
                    : {{$detail->delivery_time}}</td>
                <td>
                    <input type="hidden" value="{{$detail->id}}">
                    <input type="hidden" value="{{$detail->order_status}}" class="status_value">
                    @if($detail->order_status=='pending')
                        <span class="label label-warning pointer order-status" data-toggle="tooltip" data-placement="top" title="Click to change status to delivered">Pending</span>
                    @elseif($detail->order_status=='delivered')
                        <span class="label label-success pointer order-status">Delivered</span>
                    @else
                        <span class="label label-danger pointer order-status" id="test" data-toggle="tooltip" data-placement="top" title="Reason:{{$detail->cancellation_reason}}">Cancelled</span>
                    @endif
                </td>
                <td>Cash on delivery</td>
                <td>${{decimal_limit($detail->grand_total)}}</td>
                <td>
                  {{$detail->created_at}}
                </td>
              </tr>
@endforeach
