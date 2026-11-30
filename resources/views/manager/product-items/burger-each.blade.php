 @foreach(itemdetail(1) as $burger)
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="col-sm-4 col-md-4 mob-col">
      <div class="thumbnail eachproduct nopadding manager_thumb_border">
        @if(dodValid($burger->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
        @else

        @endif
        <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->

        <div class="caption">

            <!-- <h3>{{$burger->item_name}}</h3>
            <p class="description">{{$burger->description}}</p> -->
            <!-- @if(dodValid($burger->id)=='true')
              <p><span class="strike">${{decimal_limit($burger->base_price)}}</span>  <span class="price">${{dodofferprice($burger->id)}}</span></p>
            @else
              <p class="price">${{decimal_limit($burger->base_price)}}</p>
            @endif -->



            <input type='hidden' value='{{$burger->category_id}}' name='burger_category_id' class='burger_item_id'>
            <input type='hidden' value='{{$burger->id}}' name='burger_item_id' class='burger_id'>
             <input type='hidden' value='{{$restaurant_id}}' name='burger_restaurant_id' class='burger_restaurant_id'>
            <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
              <h3 class="manager_thumb_heading">{{$burger->item_name}}</h3>
              @if(dodValid($burger->id,null,$restaurant_id)=='true')
                <p><span class="strike">${{decimal_limit($burger->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($burger->id,$restaurant_id)}}</span></p>
              @else
                <p class="price manager_thumb_price">${{decimal_limit($burger->base_price)}}</p>
              @endif
            </button>

        </div>

      </div>
    </div>
@endforeach
