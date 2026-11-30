@foreach(itemdetail(9) as $drink)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($drink->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$drink->item_name}}</h3>
        <p class="description">{{$drink->description}}</p>

        @if(dodValid($drink->id)=='true')
          <p><span class="strike">${{decimal_limit($drink->base_price)}}</span>  <span class="price">${{dodofferprice($drink->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($drink->base_price)}}</p>
        @endif -->


          <input type='hidden' value='{{$drink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$drink->id}}' name='drink_item_id' class='drink_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='drink_restaurant_id' class='drink_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$drink->item_name}}</h3>
            @if(dodValid($drink->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($drink->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($drink->id,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($drink->base_price)}}</p>
            @endif
          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(10) as $drink)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($drink->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$drink->item_name}}</h3>
        <p class="description">{{$drink->description}}</p>

        @if(dodValid($drink->id)=='true')
          <p><span class="strike">${{decimal_limit($drink->base_price)}}</span>  <span class="price">${{dodofferprice($drink->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($drink->base_price)}}</p>
        @endif -->


          <input type='hidden' value='{{$drink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$drink->id}}' name='drink_item_id' class='drink_id'>
          <input type='hidden' value='{{$restaurant_id}}' name='drink_restaurant_id' class='drink_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$drink->item_name}}</h3>
            @if(dodValid($drink->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($drink->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($drink->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($drink->base_price)}}</p>
            @endif
            </button>

      </div>
    </div>
  </div>
@endforeach
