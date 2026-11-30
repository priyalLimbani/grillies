@foreach(itemdetail(6) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <span class="text-danger glyphicon glyphicon-star offeritem" style="display: none;">offer</span>
    <div class="thumbnail eachproduct nopadding">
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id,$restaurant_id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif
        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(7) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
        <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif
        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(8) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
@if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else
      @endif
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
                <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif

        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(15) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
@if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else
      @endif
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
                <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif

        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(16) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
@if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else
      @endif
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
                <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif

        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(17) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
@if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else
      @endif
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
                <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif

        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='side_restaurant_id' class='side_restaurant_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
@foreach(itemdetail(18) as $side)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <div class="thumbnail eachproduct nopadding">
@if(dodValid($side->id,null,$restaurant_id)=='true')
        <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
      @else
      @endif
      <img src="{{$side->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$side->item_name}}</h3>
                <p class="description">{{$side->description}}</p>
        @if(dodValid($side->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($side->base_price)}}</span>  <span class="price">${{dodofferprice($side->id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($side->base_price)}}</p>
        @endif

        <p>
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='restaurant_id' class='side_id'>
          @if(geturlpath()=="phoneorder")
            <button type="button" class="btn btn-danger phone_modal_open" data-backdrop='static' data-keyboard='false' data-toggle="modal" data-target="#phoneordermyModal">Check toppings</button>
          @else
            <button type="button" class="btn btn-danger modal_open" data-toggle="modal" data-backdrop='static' data-keyboard='false' data-target="#myModal">Order now</button>
          @endif
        </p>
      </div>
    </div>
  </div>
@endforeach
