
@foreach($alldeals as $alldeal)
  @if($alldeal->use_type!='autodestroy')
      <div class="col-sm-6 col-md-3">
      <div class="thumbnail eachproduct nopadding dealthumb">
        <img src="/images/icons/deal.png" alt="Deal icon" class="deal-icon">
        <div class="caption dealthumbweb">
          <h3 class="dealname">{{$alldeal->display_name}}</h3>
          <p>
            <b>Valid on:</b>
          @if($alldeal->valid_on_all_item!=1)
            <span class="btn btn-success btn-xs" data-toggle="modal"data-target="#selectedofferitems{{$alldeal->id}}">{{itemsCount($alldeal->id)}} items</span>
          @else
            All Items
          @endif
          </p>
          <p>
             <span class="dealcodedesign">Use code: <b>{{$alldeal->promo_code}}</b></span>
           </p>
            <p>
          @if($alldeal->restaurant_ids != null)
             <?php $data=getlocationNames($alldeal->restaurant_ids);
                    foreach ($data as $key => $value) {
                        echo  '<span class="label label-danger">'.$value->shortname .'</span> ';
                     } ?>
            @endif</b></span>
           </p>
           <p>
             <b>Valid till:</b> <br>{{date('d-M-Y',strtotime($alldeal->end_date))}}
           </p>
           <p><b>Only for:</b> <br>
             @if($alldeal->pickup==1 && $alldeal->delivery==1)
             {{$alldeal->pickup==1?'Pickup':null}} &amp; {{$alldeal->delivery==1?'Delivery':null}}
             @else
             {{$alldeal->pickup==1?'Pickup':null}}  {{$alldeal->delivery==1?'Delivery':null}}
             @endif
           </p>
        </div>
      </div>
    </div>
          @include('modal.showofferonitems')
    @else
    @endif
@endforeach

<br><br>
