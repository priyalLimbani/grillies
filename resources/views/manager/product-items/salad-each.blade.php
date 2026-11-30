@foreach(itemdetail(4) as $salad)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($salad->id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$salad->item_name}}</h3>
        <p class="description">{{$salad->description}}</p>

        @if(dodValid($salad->id)=='true')
          <p><span class="strike">${{decimal_limit($salad->base_price)}}</span>  <span class="price">${{dodofferprice($salad->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($salad->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$salad->category_id}}' name='salad_category_id' class='salad_item_id'>
          <input type='hidden' value='{{$salad->id}}' name='salad_item_id' class='salad_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_price">{{$salad->item_name}}</h3>
            @if(dodValid($salad->id)=='true')
              <p><span class="strike">${{decimal_limit($salad->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($salad->id,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($salad->base_price)}}</p>
            @endif
            </button>

      </div>
    </div>
  </div>
@endforeach
