@foreach(itemdetail(2) as $burritos)

  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">

      @if(dodValid($burritos->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif

      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$burritos->item_name}}</h3>
        <p class="description">{{$burritos->description}}</p>
        @if(dodValid($burritos->id)=='true')
          <p><span class="strike">${{decimal_limit($burritos->base_price)}}</span>  <span class="price">${{dodofferprice($burritos->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($burritos->base_price)}}</p>
        @endif -->



            <input type='hidden' value='{{$burritos->category_id}}' name='burritos_category_id' class='burritos_item_id'>
            <input type='hidden' value='{{$burritos->id}}' name='burritos_item_id' class='burritos_id'>
             <input type='hidden' value='{{$restaurant_id}}' name='burritos_restaurant_id' class='burritos_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$burritos->item_name}}</h3>
            @if(dodValid($burritos->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($burritos->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($burritos->id,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($burritos->base_price)}}</p>
            @endif
            </button>

      </div>
    </div>
  </div>
@endforeach
