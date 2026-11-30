@foreach(itemdetail(12) as $minirice)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <span class="text-danger glyphicon glyphicon-star offeritem" style="display: none;">offer</span>
    <div class="thumbnail eachproduct nopadding">

      <img src="{{$minirice->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($minirice->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$minirice->item_name}}</h3>
        <p class="description">{{$minirice->description}}</p>
        @if(dodValid($minirice->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($minirice->base_price)}}</span>  <span class="price">${{dodofferprice($minirice->id,$restaurant_id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($minirice->base_price)}}</p>
        @endif
        <p>
         <input type='hidden' value='{{$minirice->category_id}}' name='minirice_category_id' class='minirice_item_id'>
          <input type='hidden' value='{{$minirice->id}}' name='minirice_item_id' class='minirice_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='minirice_restaurant_id' class='minirice_restaurant_id'>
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
