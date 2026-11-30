@foreach(itemdetail(14) as $nachosalad)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($nachosalad->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3>{{$nachosalad->item_name}}</h3>
        <p class="description">{{$nachosalad->description}}</p>

        @if(dodValid($nachosalad->id)=='true')
          <p><span class="strike">${{decimal_limit($nachosalad->base_price)}}</span>  <span class="price">${{dodofferprice($nachosalad->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($nachosalad->base_price)}}</p>
        @endif -->



         <input type='hidden' value='{{$nachosalad->category_id}}' name='nachosalad_category_id' class='nachosalad_item_id'>
          <input type='hidden' value='{{$nachosalad->id}}' name='nachosalad_item_id' class='nachosalad_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
              <h3 class="manager_thumb_heading">{{$nachosalad->item_name}}</h3>
              @if(dodValid($nachosalad->id,null,$restaurant_id)=='true')
                <p><span class="strike">${{decimal_limit($nachosalad->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($nachosalad->id,$restaurant_id)}}</span></p>
              @else
                <p class="price manager_thumb_price">${{decimal_limit($nachosalad->base_price)}}</p>
              @endif
            </button>

      </div>
    </div>
  </div>
@endforeach
