<?php
  if(\Auth::check()){
    if(\Auth::user()->role=='user'){
      $action="/updatesummariemodal";
    }
    if(\Auth::user()->role=='manager'){
      $restaurant_id=\Auth::user()->locations->first()->id;
      $action="/manager/$restaurant_id/updatesummariemodal";
    }
    if(\Auth::user()->role=='selforder'){
      $action="/selforder/updatesummariemodal";
    }
  }
  else{
    $action="/updatesummariemodal";
  }
?>

<form action={{$action}} class="additemcustomization updatemodal" method="post">
    {{csrf_field()}}
 <div class="modal-header productmodalheader">
              <input type="hidden" value='{{$category_id}}' name='category_id' class="cat_id">
              <input type="hidden"  value='{{$itemid}}' class='item_id' name='itemid'>
              <input type="hidden" value='{{$unique_id}}' name='unique_id'>
              <input type="hidden" value='{{$temp_id}}' name='temp_id'>
              <input type="hidden" value="{{$ordertype}}" name='ordertype'>
@foreach($wholeproductsrow as $product)
<input type="hidden" value='{{$product->hasVeggies}}' class='item_veggie'>
<input type="hidden" value='{{$product->hasSauce}}' class='item_sauce'>
<input type="hidden" value='{{$product->hasFruitToppings}}' class='item_fruittop'>
            <div class="col-lg-10 nopadding">
              <h4 class="modal-title productname" id="myModalLabel">{{$itemname}}</h4>
                {{-- @if(lessDodPrice($itemid)==1)
                  <span><span class="strike">${{$baseprice}}</span> (${{dodofferprice($itemid)}})</span></h4>
                @else
                  (${{$baseprice}})</h4>
                @endif --}}
              <span class="description">Customize your order.</span>
            </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <br class="displaynonemobonly displaynonelgmob"> <br class="displaynonemobonly displaynonelgmob">
            <div class="col-lg-3 nopadding">
              <label for="labelsticker">Label sticker
                <span class="tool-links" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Ordering more than one item? We will put a sticker on this item with the text you want.">?</span>

              </label>
              @if(label($unique_id)!='Free item')
                <input type="text" class="form-control" id="labelsticker" name="item_label"  value="{{label($unique_id)}}" placeholder="Eg. Jackson"  >
              @else
                <input type="text" class="form-control" id="labelsticker" readonly name="item_label"  value="{{label($unique_id)}}" placeholder="Eg. Jackson"  >
              @endif
            </div>

            <div class="col-lg-3 quantitybox">
              <label>Quantity</label>
              <div class="input-group margin-bot">
              @if(label($unique_id)!='Free item')
                <span class="input-group-btn less_itemcount">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-minus "></span></button>
                </span>
              @else
              @endif
                <input type="text" min="1" class="form-control item_counter" readonly="readonly" name='item_quantity'
                 value="{{quantity($unique_id)}}">
              @if(label($unique_id)!='Free item')
                <span class="input-group-btn add_itemcount">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-plus "></span></button>
                </span>
              @else
              @endif
              </div>
            </div>

              <div class="col-lg-6 col-md-6  nopadding leftpad">
                <label>&nbsp;</label>
                <div class="input-group pull-right">
                  <span class="input-group-addon fullwidth">Total: <strong>$ <span class='item_amount' name="item_price">{{amount($unique_id)}} </span></strong></span>
                  <input type="hidden" value="{{amount($unique_id)}}" class='item_amount' name="item_amount">
                  <span class="input-group-btn">
                    <input class="btn btn-success add_tocart" type="submit" value="Update cart">
                  </span>
                </div>
              </div>
    </div><!--modal header-->

    <div class="modal-body productmodalbody"><!--moal body start-->
<!--Each customization-->

@if($product->hasBun==1)
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Bun:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($allbun as $bun)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" class="bunchecked modalradio" value="{{$bun->id}}" name="item_bun" {{bunexist($bun->id, $unique_id)? "checked" : null}}>
                <span class="pointer form-control bunbox {{bunexist($bun->id, $unique_id)? 'selected':null}}">{{$bun->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasBurritoTortilla==1)
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Burrito Tortilla:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($allburritotortilla as $burritotortila)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" class="bunchecked modalradio" value="{{$burritotortila->id}}" name="item_burrito"{{tortillaexist($burritotortila->id, $unique_id)? "checked" : null}}>
                  <span class="pointer form-control bunbox {{tortillaexist($burritotortila->id, $unique_id)? 'selected' : null}}">{{$burritotortila->name}}</span>
                </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
 @else
@endif
@if($product->hasTacoTortilla==1)
        <div class="each-customization">
          <span class="selecthead"><b>Choose your Taco Tortilla:</b></span>
          <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($alltacotortilla as $tacotortila)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" class="bunchecked modalradio" value="{{$tacotortila->id}}" name="item_taco" {{tortillaexist($tacotortila->id, $unique_id)? "checked" : null}}  >
                <span class="pointer form-control bunbox {{tortillaexist($tacotortila->id, $unique_id)? 'selected' : null}}">{{$tacotortila->name}}</span>
              </div><!-- /col-lg-6 col-md-6 -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
 @else
@endif

  <!-- @if($category_id==4)
        <div class="each-customization">
            <span class="selecthead"><b>Salad</b></span>
            <span class="pull-right">1 of 1</span>
            <div class="row">

              @foreach(salads() as $salad)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="{{$salad->id}}" name="item_salad" class="modalradio saladcheck" {{$guesttemporderdetail->salad_id==$salad->id ? 'checked' : null}}>
                  <span class="pointer form-control {{$guesttemporderdetail->salad_id==$salad->id ? 'selected' : null}} saladbox">{{$salad->name}}</span>
                </div>
              @endforeach
            </div>
          </div> Each customization end
 @else
@endif -->

{{-- @if($category_id==5)
         <div class="each-customization">
            <span class="selecthead"><b>Choose your Rice</b></span>
            <span class="pull-right">1 of 1</span>
            <div class="row">
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="Rice" name="item_rice" class="modalradio ricechecked" {{$guesttemporderdetail->rice=='Rice' ? 'checked' : null}}>
                  </span>
                  <span class="pointer {{$guesttemporderdetail->rice=='Rice' ? 'selected' : null}} form-control ricebox">Rice</span>
                </div><!-- /col-lg-6 col-md-6  -->
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="Mini Rice" {{$guesttemporderdetail->rice=='Mini Rice' ? 'checked' : null}} name="item_rice" class="modalradio ricechecked">
                  <span class="pointer form-control ricebox {{$guesttemporderdetail->rice=='Mini Rice' ? 'selected' : null}}">Mini Rice</span>
                </div><!-- /input-group -->
            </div>
          </div> <!--Each customization end-->
 @else
@endif --}}
@if($product->hasSize==1)
      <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Choose your Item Size</b></span>
                <span class="pull-right">1 of 1</span>
                <div class="row">
                  <div class="col-lg-6 col-md-6 ">
                        <input type="radio" aria-label="" value="Small" name="item_size" class="modalradio sizechecked" {{$guesttemporderdetail->itemsize=='Small' ? 'checked' : null}}>
                       <span class="pointer form-control {{$guesttemporderdetail->itemsize=='Small' ? 'selected' : null}} sizebox">Small</span>
                       <input type="hidden" value="{{$baseprice}}">
                  </div><!-- /col-lg-6 col-md-6  -->
                  <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" value="Large" name="item_size" class="modalradio sizechecked" {{$guesttemporderdetail->itemsize=='Large' ? 'checked' : null}} >
                      <span class="pointer form-control boldclass {{$guesttemporderdetail->itemsize=='Large' ? 'selected' : null}} sizebox">Large <span class="price">(${{sizeprice($item->id)}} extra)</span></span>
                      <input type="hidden" id="large_price"  value="{{sizeprice($item->id)}}">
                      <input type="hidden" value="{{$baseprice}}">
                      <input type="hidden" id="size_previous" name="size_previous" value="{{$guesttemporderdetail->itemsize}}">
                  </div><!-- /col-lg-6 col-md-6  -->
                </div>
            </div> <!--Each customization end-->
@else
@endif
@if($product->hasProtein==1)
           <!--Each customization-->
          <div class="each-customization">
            <span class="selecthead"><b>Choose your Protein:</b></span>
            <span class="pull-right">1 of 1</span>
            <div class="row">
              @foreach($proteins as $allproteins)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" name="item_protein" class="proteinchecked modalradio" value='{{$allproteins->id}}' {{proteinexist($allproteins->id, $unique_id) ? "checked" : null }}>
                  <span class="pointer form-control proteinbox {{proteinexist($allproteins->id, $unique_id) ? 'selected' : null }}">{{$allproteins->name}}</span>
                </div><!-- /input-group -->
              @endforeach
            </div>
          </div> <!--Each customization end-->
@else
@endif

@if($product->hasFilling==1 && itemhasfilling($itemid)!= 1)
    <!--Each customization-->
        <div class="each-customization">
          <span class="selecthead"><b>Choose your protein quantity:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            <div class="col-lg-6 col-md-6 ">
              <input type="radio" aria-label="" name="filling" class="filling modalradio"  value="base_price" {{selectedfilling($unique_id)=='base_price'? "checked" : null}}>
              <span class="pointer form-control fillingbox {{selectedfilling($unique_id)=='base_price'? 'selected' : null}}">Regular meat</span>
            </div><!-- /cl-lg-6 -->

            <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="filling modalradio"  value="2x" {{selectedfilling($unique_id)=='2x'? "checked" : null}}>
                <span class="pointer form-control fillingbox boldclass {{selectedfilling($unique_id)=='2x'? 'selected' : null}}">Double meat  (${{$fillingtwo}} extra)</span>
            </div><!-- /input-group -->

              {{-- <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="filling modalradio"  value="3x" {{selectedfilling($unique_id)=='3x'? "checked" : null}}>
                <span class="pointer form-control fillingbox {{selectedfilling($unique_id)=='3x'? 'selected' : null}}">3x (${{$fillingthree}} extra)</span>
                </div><!-- /input-group -->

              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="filling modalradio"  value="4x" {{selectedfilling($unique_id)=='4x'? "checked" : null}}>
                <span class="pointer form-control fillingbox {{selectedfilling($unique_id)=='4x'? 'selected' : null}}">4x (${{$fillingfour}} extra)</span>
                </div><!-- /input-group --> --}}
                  <input type="hidden" id="radio_previous" name="radio_previous" value="{{selectedfilling($unique_id)}}">
            </div>
        </div> <!--Each customization end-->
@else
@endif


@if($product->hasBeans==1)
        <!--Each customization-->
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Beans:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($beans as $allbean)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" class="beanchecked modalradio" value="{{$allbean->id}}" name="item_bean"  {{beansexist($allbean->id, $unique_id) ? "checked" : null }}>
                <span class="pointer form-control beanbox {{beansexist($allbean->id, $unique_id) ? 'selected' : null }}">{{$allbean->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasSalsa==1)
              <!--Each customization-->
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Salsa:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($salsas as $allsalsa)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" class="salsachecked modalradio" value="{{$allsalsa->id}}" name="item_salsa"  {{salsaexist($allsalsa->id, $unique_id) ? "checked" : null }}>
                <span class="pointer form-control salsabox {{salsaexist($allsalsa->id, $unique_id) ? 'selected' : null }}">{{$allsalsa->name}}</span>
              </div><!-- /input-group -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif

@if($product->hasCheese==1 && itemhascheese($itemid)!=1)
      <div class="each-customization"> <!--Each customization-->
        <span class="selecthead"><b>Choose your Cheese:</b></span>
        <span class="pull-right">1 of 1</span>
        <div class="row">
          @foreach($cheese as $allcheese)
            @if(itemhascheesetype($category_id, $allcheese->id)!=true)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="item_cheese" class="cheesechecked modalradio" value='{{$allcheese->id}}' {{cheeseexist($allcheese->id, $unique_id) ? "checked" : null }}>
                <span class="pointer form-control cheesebox {{cheeseexist($allcheese->id, $unique_id) ? 'selected' : null }}">{{$allcheese->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endif
          @endforeach
        </div>
      </div> <!--Each customization end-->

        <!--Each customization-->
        <div class="each-customization extracheesediv"
        @if(hascheesebox($unique_id)==5 || hascheesebox($unique_id)==null){
          hidden="true"
        }
        @else
        @endif
        >
          <span class="selecthead"><b>Choose your Extra cheese:</b></span>
          <span class="pull-right">0 of 1</span>
          <div class="row">
            <div class="col-lg-6 col-md-6 ">
              <input type="checkbox" class="extracheese modalradio"  aria-label="" value="1" name="item_extracheese" {{excheeseexist($unique_id)? "checked" : null}}>
              <span class="pointer form-control extracheesebox boldclass {{excheeseexist($unique_id)? 'selected' : null}}">Extra cheese (${{extracheeseamount()}} extra)</span>
              <input type="hidden" value="{{excheeseexist($unique_id)? 1 : 0}}" id="cheese_previous" name="cheese_previous">
            </div><!-- /input-group -->
          </div>
        </div><!--Each customization end-->
@else
@endif
@if($product->hasDippingSauce==1)
        <!--Each customization-->
        <div class="each-customization">
          <span class="selecthead"><b>Choose your Dipping Saucs ($1 extra for dipping)
          </b></span>
          <span class="pull-right">1 of 1</span>
            <div class="row">
              @foreach($dippingsauces as $alldippingsauces)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" name="item_dippingsauce" class="modalradio {{($alldippingsauces->id!=5)?'dipsaucechecked':'nodipsauucechecked'}}" value='{{$alldippingsauces->id}}'{{dippingsauceexist($alldippingsauces->id, $unique_id) ? "checked" : null }}>
                  <span class="pointer form-control dipsaucebox {{dippingsauceexist($alldippingsauces->id, $unique_id) ? 'selected' : null }}">{{$alldippingsauces->name}}</span>
                  <input type="hidden" value="{{$alldippingsauces->price}}">
                  <input type="hidden" value="{{dipsauceregularprice()}}">
                  <input type="hidden" value="0" id="prevdipsauce" name="prevdipsauce">
                </div><!-- /input-group -->
              @endforeach
            </div>
          </div> <!--Each customization end-->
@else
@endif

@if($product->hasType==1)
@if($itemname!='Lemonade')
@else
     <!--Each customization-->
    <div class="each-customization">
        <span class="selecthead"><b>Choose your Item Type</b></span>
        <span class="pull-right">1 of 1</span>
      <div class="row">
            <?php
              $i=1;
            ?>
          @foreach($lemonadetype as $lemtype)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="lemonade_type"  value='{{$lemtype->id}}' class="modalradio lemtype_{{$i}} lemtypechecked dispnone" {{$guesttemporderdetail->lemonade_id==$lemtype->id ? 'checked' : null}}>
                <span class="pointer form-control lemtypebox_{{$i}} lemtypebox {{$guesttemporderdetail->lemonade_id==$lemtype->id ? 'selected' : null}}">{{$lemtype->name}} {{($lemtype->name!='Soda')?null:'($'.decimal_limit($lemtype->price).'extra)'}}
                </span>
                 <input type="hidden" value="{{$lemtype->price}}">
              </div><!-- /col-lg-6 col-md-6  -->
            <?php $i++; ?>
          @endforeach
      </div>
    </div> <!--Each customization end-->
@endif

@else
@endif

@if($product->hasFruitToppings==1)
    @if($itemid!=34)
        <!--Each customization-->
      <div class="each-customization">
         <?php $ft=0; ?>
          @foreach($fruittopping as $allfruittopping)
            <?php $ft++; ?>
          @endforeach
          <span class="selecthead"><b>Choose Your Fruit Topping (Max 2 toppings, for extra $ 1 Per topping)</b></span>
          <span class="pull-right"><span class="fruittopcounter">
          <?php
            $fruittop = $guesttemporderdetail->fruit_topping;
            $fruittopexplode=explode(',', $fruittop);
            $fruitcount= count($fruittopexplode);
          ?>
          {{$fruitcount}}
          </span> of {{$ft}}</span>

        <div class="row">
          @foreach($fruittopping as $allfruittopping)
            <div class="col-lg-6 col-md-6 ">
              <input type="checkbox" aria-label="" name="item_fruittop[]" class="fruittopchecked modalradio" value='{{$allfruittopping->id}}' {{fruittoppingexist($unique_id, $allfruittopping->id)? "checked" : null}}>
              <span class="pointer form-control fruittopbox {{fruittoppingexist($unique_id, $allfruittopping->id)? 'selected' : null}}">{{$allfruittopping->name}}</span>
              <input type="hidden" value="{{$allfruittopping->price}}">
              <input type="hidden" value="{{$itemid}}">
            </div><!-- /col-=lg-6 -->
          @endforeach
        </div>
      </div> <!--Each customization end-->
    @else
    @endif
@else
@endif

@if($product->hasIceCream==1)
   @if($itemid!=33 && $itemid!=35)
        <!--Each customization-->
      <div class="each-customization">
          <span class="selecthead"><b>Choose your Ice Cream</b></span>
          <span class="pull-right">1 of 1</span>
        <div class="row">
          @foreach($icecream as $allicecream)
            <div class="col-lg-6 col-md-6 ">
              <input type="radio" aria-label="" name="item_icecream" value='{{$allicecream->id}}' class="modalradio icecreamchecked" {{$guesttemporderdetail->icecream==$allicecream->id ? 'checked' : null}}>
              <span class="pointer form-control icecreambox {{$guesttemporderdetail->icecream==$allicecream->id ? 'selected' : null}}">{{$allicecream->name}}</span>
            </div><!-- /col-lg-6 col-md-6  -->
          @endforeach
        </div>
      </div> <!--Each customization end-->
    @else
    @endif
@else
@endif

@if($product->hasPieces==1)
        <!--Each customization-->
             <div class="each-customization">
                <span class="selecthead"><b>Choose your Pieces</b></span>
                <span class="pull-right">1 of 1</span>
                <div class="row">
                  <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="item_pieces" class="modalradio" checked>
                      <input type="text" class="form-control selected" readonly value="5 pieces" >
                  </div><!-- /col-lg-6 col-md-6  -->
              </div>
            </div> <!--Each customization end-->
@else
@endif

@if($product->hasVeggies==1)
    <!--Each customization-->
    <div class="each-customization">
        <?php $vc=0; ?>
        @foreach($veggies as $allveggies)
          @if(itemhasveggietype($category_id, $allveggies->id)!=true)
            <?php $vc++; ?>
          @endif
        @endforeach
          <span class="selecthead"><b>Choose your Toppings:</b></span>
          <span class="pull-right"><span class="veggiecounter">
          <?php
            $veggietop = $guesttemporderdetail->veggies;
            $veggietopexplode=explode(',', $veggietop);
            $veggiecount= count($veggietopexplode);
          ?>
          {{$veggiecount}}

        </span> of {{$vc-1}}</span>
        <div class="row">
          @foreach($veggies as $allveggies)
            @if(itemhasveggietype($category_id, $allveggies->id)!=true)
            <div class="col-lg-6 col-md-6 ">
              <input type="checkbox" aria-label="" name="item_veggies[]" class="veggiechecked modalradio {{$allveggies->id==18?'noveggie':'allveggies'}} veggie" value="{{$allveggies->id}}"  {{veggieexist($unique_id,$allveggies->id ) ? "checked" : null }}>
              <span class="pointer form-control veggiebox {{($allveggies->price!='0')?'boldclass':null}} {{$allveggies->id==18?'noveggiebox':'allveggiesbox'}} {{veggieexist($unique_id,$allveggies->id ) ? 'selected' : null }}">{{$allveggies->name}}
               @if($allveggies->price!=0)
                (${{$allveggies->price}} extra)
                @else
               @endif
             </span>
                <input type="hidden" class="veggieprice" value="{{$allveggies->price}}">
            </div><!-- /input-group -->
            @endif
          @endforeach
        </div>
    </div><!--Each customization end-->
@else
@endif
@if($product->hasSauce==1)
        <!--Each customization-->
      <div class="each-customization">
          <?php $sc=0; ?>
          @foreach($sauces as $allsauces)
            @if(itemhassaucetype($category_id, $allsauces->id)!=true)
              <?php $sc++; ?>
            @endif
          @endforeach
          <span class="selecthead"><b>Choose your Sauce:</b></span>
          <span class="pull-right"><span class="saucecounter">
          <?php
            $saucetop = $guesttemporderdetail->sauce;
            $sauceexplode=explode(',', $saucetop);
            $saucecount= count($sauceexplode);
          ?>
          {{$saucecount}}

        </span> of {{$sc-1}}</span>
            <div class="row">
              @foreach($sauces as $allsauce)
                @if(itemhassaucetype($category_id, $allsauce->id)!=true)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="checkbox" aria-label="" class="saucechecked modalradio {{$allsauce->id==10?'nosauce':'allsauces'}}" name="item_sauce[]" value='{{$allsauce->id}}' {{sauceexist($unique_id,$allsauce->id)? "checked": null}}>
                    <span class="pointer form-control saucebox {{$allsauce->sequence==1?'nosaucebox':'allsauces'}} {{sauceexist($unique_id,$allsauce->id)? 'selected': null}}">{{$allsauce->name}}</span>
                  </div><!-- /input-group -->
                @endif
              @endforeach
            </div>
        </div><!--Each customization end-->
@else
@endif
@if($product->hasGrillSauce==1)
    <!--Each customization-->
        <div class="each-customization grillbox {{grillsauceexist(1, $unique_id)==true || grillsauceexist(2, $unique_id)==true || grillsauceexist(3, $unique_id)==true || grillsauceexist(4, $unique_id)==true? : 'dispnone'}}">
            <span class="selecthead"><b>Choose your Grill sauce:</b></span>
            <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($grillsauces as $grillsaucename)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="item_grillsauce" class="grillsaucechecked modalradio grillsauce" value="{{$grillsaucename->id}}" {{grillsauceexist($grillsaucename->id, $unique_id)? "checked" : null }}>
                <span class="pointer form-control grillsaucebox {{grillsauceexist($grillsaucename->id, $unique_id)? 'selected' : null }}">{{$grillsaucename->name}}</span>
              </div><!-- /col-lg-6 col-md-6 -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasCombo==1)
          <!--Each customization-->
      <div class="each-customization">
          <span class="selecthead"><b>Make a combo:</b></span>
          <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($combos as $comboname)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="item_combo" class="combo combochecked modalradio" value="{{$comboname->id}}" {{comboexist($comboname->id, $unique_id)? "checked" : null }}>
                <span class="pointer form-control combobox {{($comboname->price!='0')?'boldclass':null}} {{comboexist($comboname->id, $unique_id)? 'selected' : null }}">{{$comboname->name}}
                  @if($comboname->price!=0)
                    (${{$comboname->price}} extra)
                  @endif
                </span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
              <input type="hidden" id="combo_previous" name="combo_previous" value="{{comboID($unique_id)}}">
      </div> <!--Each customization end-->

        <!--Each customization-->
        <div class="each-customization can_div {{comboexist(1, $unique_id)==true || comboexist(2, $unique_id)==true || comboexist(3, $unique_id)==true ? : 'dispnone'}}">
          <span class="selecthead"><b>Choose Your can:</b></span>
          <span class="pull-right">1 of 1</span>
          <div class="row">
            @foreach($cans as $can)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label=""  name="item_can" class="canchecked modalradio" value="{{$can->id}}" {{canexist($can->id, $unique_id)? "checked" : null }}>
                <span class="pointer form-control canbox {{canexist($can->id, $unique_id)? 'selected' : null }}">{{$can->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($itemid==31)
          <div class="each-customization can_div ">
          <span class="selecthead"><b>Select can:</b></span>
          <span class="pull-right">0 of 1</span>
          <div class="row">
            @foreach(cans() as $can)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label=""  name="item_can" class="canchecked modalradio" value="{{$can->id}}" {{canexist($can->id, $unique_id)? "checked" : null }}>
                <span class="pointer form-control canbox {{canexist($can->id, $unique_id)? 'selected' : null }}">{{$can->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
        </div>
@endif
@if($category_id==18)
          <div class="each-customization extraitem_div ">
          <span class="selecthead"><b>Select Extra:</b></span>
          <span class="pull-right"><span class="extraitemcount">0</span> of 1</span>
          <div class="row">
          @foreach(extraitems() as $extraitem)
            <div class="col-lg-6 col-md-6 ">
              <input type="radio" aria-label=""  name="extra_item" class="extraitemchecked modalradio" value="{{$extraitem->id}}" {{extraitemexist($extraitem->id, $unique_id)? "checked" : null }} required>
              <span class="pointer form-control extraitembox {{extraitemexist($extraitem->id, $unique_id)? 'selected' : null }}">{{$extraitem->name}}</span>
            </div><!-- /col-lg-6 col-md-6  -->
          @endforeach
        </div>
        </div>
@endif
                      <!--Each customization-->
                          <div class="each-customization">
                             @if($itemid==58)
                               <span class="selecthead"><b>Choice of meat</b></span>
                                <textarea class="form-control" name="item_instruction" required placeholder="Please enter choice of meat for your 3 taco deal here eg. 2 chicken and 1 beef." >{{instrcution($unique_id)}}</textarea>
                             @else
                              <span class="selecthead"><b>Special instructions</b></span>
                              <textarea class="form-control" name="item_instruction" placeholder="Be careful not to request something that could result in extra charge." >{{instrcution($unique_id)}}</textarea>
                             @endif
                          </div>
 </div><!--modal body end-->
       <div class="modal-footer">
          <div class="col-lg-3 nopadding quantitybox">
            <div class="input-group margin-bot">
              @if(label($unique_id)!='Free item')
              <span class="input-group-btn less_itemcount">
                <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-minus "></span></button>
              </span>
            @else
            @endif
              <input type="number" min="1" class="form-control item_counter" readonly="readonly" value={{quantity($unique_id)}}>
              @if(label($unique_id)!='Free item')
                <span class="input-group-btn add_itemcount">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-plus "></span></button>
                </span>
              @else
              @endif
            </div>
          </div>
          <div class="col-lg-3 nopadding"></div>
          <div class="col-lg-6 col-md-6  nopadding leftpad">
            <div class="input-group pull-right">
                <span class="input-group-addon fullwidth">Total: <strong>$ <span class='item_amount' name="item_price">{{amount($unique_id)}} </span></strong></span>
              <span class="input-group-btn">
                <input class="btn btn-success add_tocart" type="submit" value="Update cart">
              </span>
            </div>
          </div>
          <hr>
          <button type="button" class="btn btn-default modal-close customize-modal-close" data-dismiss="modal">Close</button>
    </div> <!--footer end -->
  @endforeach
</form>
