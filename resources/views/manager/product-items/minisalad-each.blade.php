@foreach(itemdetail(13) as $minisalad)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($minisalad->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$minisalad->item_name}}</h3>
        <p class="description">{{$minisalad->description}}</p>

        @if(dodValid($minisalad->id)=='true')
          <p><span class="strike">${{decimal_limit($minisalad->base_price)}}</span>  <span class="price">${{dodofferprice($minisalad->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($minisalad->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$minisalad->category_id}}' name='minisalad_category_id' class='minisalad_item_id'>
          <input type='hidden' value='{{$minisalad->id}}' name='minisalad_item_id' class='minisalad_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$minisalad->item_name}}</h3>
            @if(dodValid($minisalad->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($minisalad->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($minisalad->id,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($minisalad->base_price)}}</p>
            @endif
          </button>

      </div>
    </div>
  </div>
@endforeach
