@foreach(itemdetail(11) as $miniburger)
      <input type="hidden" id="token" value="{{ csrf_token() }}">
      @if(geturlpath()=="phoneorder")
        <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
      @else
        <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
      @endif
    <div class='{{$newclass}}'>
       <span class="text-danger glyphicon glyphicon-star offeritem" style="display: none;">offer</span>
      <div class="thumbnail eachproduct nopadding">

        <img src="{{$miniburger->image_link}}" alt="Griller killer burger">
        <div class="caption">
          @if(dodValid($miniburger->id,null,$restaurant_id)=='true')
            <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
          @endif
            <h3>{{$miniburger->item_name}}</h3>
            <p class="description">{{$miniburger->description}}</p>
            @if(dodValid($miniburger->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($miniburger->base_price)}}</span>  <span class="price">${{dodofferprice($miniburger->id,$restaurant_id)}}</span></p>
            @else
              <p class="price">${{decimal_limit($miniburger->base_price)}}</p>
            @endif

          <p>
            <input type='hidden' value='{{$miniburger->category_id}}' name='miniburger_category_id' class='miniburger_item_id'>
            <input type='hidden' value='{{$miniburger->id}}' name='miniburger_item_id' class='miniburger_id'>
             <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
            @if(geturlpath()=="phoneorder")
              <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
            @else
              <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
            @endif
          </p>
        </div>
      </div>
    </div>
@endforeach
