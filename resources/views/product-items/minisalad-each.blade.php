@foreach(itemdetail(13) as $minisalad)
  @if(geturlpath()=="phoneorder")
    <?php $newclass="col-sm-3 col-md-3 mob-col" ?>
  @else
    <?php $newclass="col-sm-4 col-md-4 mob-col" ?>
  @endif
<div class='{{$newclass}}'>
    <span class="text-danger glyphicon glyphicon-star offeritem" style="display: none;">offer</span>
    <div class="thumbnail eachproduct nopadding">

      <img src="{{$minisalad->image_link}}" alt="Griller killer burger">
      <div class="caption">
        @if(dodValid($minisalad->id,null,$restaurant_id)=='true')
          <img src="/images/icons/dod.png" alt="Deal icon" class="deal-icon">
        @endif
        <h3>{{$minisalad->item_name}}</h3>
        <p class="description">{{$minisalad->description}}</p>
        @if(dodValid($minisalad->id,null,$restaurant_id)=='true')
          <p><span class="strike">${{decimal_limit($minisalad->base_price)}}</span>  <span class="price">${{dodofferprice($minisalad->id,$restaurant_id)}}</span></p>
        @else
          <p class="price">${{decimal_limit($minisalad->base_price)}}</p>
        @endif
        <p>
         <input type='hidden' value='{{$minisalad->category_id}}' name='minisalad_category_id' class='minisalad_item_id'>
          <input type='hidden' value='{{$minisalad->id}}' name='minisalad_item_id' class='minisalad_id'>
           <input type='hidden' value='{{$restaurant_id}}' name='minisalad_restaurant_id' class='minisalad_restaurant_id'>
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
