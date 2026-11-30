@foreach(itemdetail(3) as $taco)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($taco->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$taco->item_name}}</h3>
        <p class="description">{{$taco->description}}</p>

        @if(dodValid($taco->id)=='true')
          <p><span class="strike">${{decimal_limit($taco->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($taco->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($taco->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$taco->category_id}}' name='taco_category_id' class='taco_item_id'>
          <input type='hidden' value='{{$taco->id}}' name='taco_item_id' class='taco_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manger_thumb_style manager_thumb_btn" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">
            <h3 class="manager_thumb_price">{{$taco->item_name}}</h3>
              @if(dodValid($taco->id,null,$restaurant_id)=='true')
                <p><span class="strike">${{decimal_limit($taco->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($taco->id,$restaurant_id)}}</span></p>
              @else
                <p class="price manager_thumb_price">${{decimal_limit($taco->base_price)}}</p>
              @endif
          </button>

      </div>
    </div>
  </div>
@endforeach
