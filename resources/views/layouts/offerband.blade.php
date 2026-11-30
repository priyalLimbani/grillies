@foreach(featuredOffer() as $featuredofferitem)

@if($featuredofferitem->featured!=0)
  <div class="offerband">
    <div class="container-fluid">
    <div class="main-container">

        @if($featuredofferitem->deal_type=='dod')
          Deal of the day: {{$featuredofferitem->display_name}}
        @else
          {{$featuredofferitem->display_name}}. Offer Valid till {{date('d-M-Y',strtotime($featuredofferitem->end_date))}}.
          Use Coupon code: <span class="offercode">{{$featuredofferitem->promo_code}}</span>
        @endif

    </div><!-- /.main-container-->
    </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@else
@endif

@endforeach
