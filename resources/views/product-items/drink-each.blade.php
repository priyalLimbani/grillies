@foreach(itemdetail(9) as $drink)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <span class="text-danger glyphicon glyphicon-star offeritem" style="display: none;">offer</span>
    <div class="thumbnail eachproduct nopadding">
      <img src="{{$drink->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($drink->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$drink->item_name}}</h3>
        <p class="description">{{$drink->description}}</p>
        @if(dodValid($drink->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($drink->base_price)}}</span>  <span class="price">${{dodofferprice($drink->id,$restaurant_id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($drink->base_price)}}</p>
        @endif
        <p>
          <input type='hidden' value='{{$drink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$drink->id}}' name='drink_item_id' class='drink_id'>
            <input type='hidden' value='{{$restaurant_id}}' name='drink_restaurant_id' class='drink_restaurant_id'>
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
@foreach(itemdetail(10) as $drink)
  @if(getpathfirst()=='phoneorder')
    <div class="col-sm-3 col-md-3 mob-col">
  @else
    <div class="col-sm-4 col-md-4 mob-col">
  @endif
    <div class="thumbnail eachproduct nopadding">

      <img src="{{$drink->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($drink->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$drink->item_name}}</h3>
        <p class="description">{{$drink->description}}</p>
        @if(dodValid($drink->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{$drink->base_price}}</span>  <span class="price">${{dodofferprice($drink->id)}}</span></p>
        @else
          <p class="price">${{$drink->base_price}}</p>
        @endif
        <p>
          <input type='hidden' value='{{$drink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$drink->id}}' name='drink_item_id' class='drink_id'>
          <input type='hidden' value='{{$restaurant_id}}' name='restaurant_id' class='restaurant_id'>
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
