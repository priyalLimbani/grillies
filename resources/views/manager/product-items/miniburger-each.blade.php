@foreach(itemdetail(11) as $miniburger)
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="col-sm-4 col-md-4 mob-col">
      <div class="thumbnail eachproduct nopadding manager_thumb_border">
        @if(dodValid($miniburger->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
        @else

        @endif
        <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->

        <div class="caption">

            <!-- <h3>{{$miniburger->item_name}}</h3>
            <p class="description">{{$miniburger->description}}</p> -->
            <!-- @if(dodValid($miniburger->id)=='true')
              <p><span class="strike">${{decimal_limit($miniburger->base_price)}}</span>  <span class="price">${{dodofferprice($miniburger->id)}}</span></p>
            @else
              <p class="price">${{decimal_limit($miniburger->base_price)}}</p>
            @endif -->


            <input type='hidden' value='{{$miniburger->category_id}}' name='miniburger_category_id' class='miniburger_item_id'>
            <input type='hidden' value='{{$miniburger->id}}' name='miniburger_item_id' class='miniburger_id'>
             <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
            <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
              <h3 class="manager_thumb_heading">{{$miniburger->item_name}}</h3>
              @if(dodValid($miniburger->id,null,$restaurant_id)=='true')
                <p><span class="strike">${{$miniburger->base_price}}</span>  <span class="price manager_thumb_price">${{dodofferprice($miniburger->id,$restaurant_id)}}</span></p>
              @else
                <p class="price manager_thumb_price">${{$miniburger->base_price}}</p>
              @endif</button>

        </div>

      </div>
    </div>
@endforeach
