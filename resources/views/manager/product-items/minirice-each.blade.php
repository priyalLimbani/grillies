@foreach(itemdetail(12) as $minirice)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($minirice->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$minirice->item_name}}</h3>
        <p class="description">{{$minirice->description}}</p>

        @if(dodValid($minirice->id)=='true')
          <p><span class="strike">${{decimal_limit($minirice->base_price)}}</span>  <span class="price">${{dodofferprice($minirice->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($minirice->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$minirice->category_id}}' name='minirice_category_id' class='minirice_item_id'>
          <input type='hidden' value='{{$minirice->id}}' name='minirice_item_id' class='minirice_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$minirice->item_name}}</h3>
            @if(dodValid($minirice->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($minirice->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($minirice->id,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($minirice->base_price)}}</p>
            @endif
            </button>

      </div>
    </div>
  </div>
@endforeach
