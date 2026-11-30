@foreach(itemdetail(6) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_price">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id,null,$restaurant_id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif
          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(7) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon managerdealicon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
          <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif
            </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(8) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>

          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif

          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(15) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='miniburger_restaurant_id' class='miniburger_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif

          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(16) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif

          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(17) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif

          </button>

      </div>
    </div>
  </div>
@endforeach

@foreach(itemdetail(18) as $side)
  <div class="col-sm-4 col-md-4 mob-col">
    <div class="thumbnail eachproduct nopadding manager_thumb_border">
      @if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else

      @endif
      <!-- <img src="/images/items/burgers/killergriller.jpg" alt="Griller killer burger"> -->
      <div class="caption">
        <!-- <h3 manager_thumb_price>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>

        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
        @endif -->


         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          <button type="button" class="btn btn-danger manager_modal_open manager_thumb_btn" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#myModal">
            <h3 class="manager_thumb_heading">{{$side->item_name}}</h3>
            @if(dodValid($side->id,null,$restaurant_id)=='true')
              <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price manager_thumb_price">${{dodofferprice($side->id)}}</span></p>
            @else
              <p class="price manager_thumb_price">${{decimal_limit($side->base_price)}}</p>
            @endif

          </button>

      </div>
    </div>
  </div>
@endforeach
