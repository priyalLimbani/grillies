<?php
  if(\Auth::check()){
    if(\Auth::user()->role=='user'){
      $action="/order-add-to-cart";
    }
    if(\Auth::user()->role=='manager'){
      $restaurant_id=\Auth::user()->locations->first()->id;
      $action="/manager/$restaurant_id/manager-order-add-to-cart";
    }
    if(\Auth::user()->role=='selforder'){
      $action="/selforder/selforder-add-to-cart";
    }
  }
  else{
    $action="/order-add-to-cart";
  }
?>

<form action={{$action}} class="additemcustomization" method="post">
    {{csrf_field()}}
    <div class="modal-header productmodalheader">
              <input type="hidden" value='{{$category_id}}' name='category_id' class='cat_id'>
              <input type="hidden" value='{{$itemid}}' name='itemid' class='item_id'>
              <input type="hidden" value='{{$restaurant_id}}' name='restaurant_id' class='restaurant_id'>
              <input type="hidden" id="token" value="{{ csrf_token() }}">
@foreach($wholeproductsrow as $product)
<input type="hidden" value='{{$product->hasVeggies}}' class='item_veggie'>
<input type="hidden" value='{{$product->hasSauce}}' class='item_sauce'>
<input type="hidden" value='{{$product->hasFruitToppings}}' class='item_fruittop'>
            <div class="col-lg-10 nopadding">
              <h4 class="modal-title productname" id="myModalLabel">{{$itemname}}</h4>
                {{-- @if(lessDodPrice($itemid,$restaurant_id)==1)
                  <span><span class="strike">${{$baseprice}}</span> (${{dodofferprice($itemid,$restaurant_id)}})</span></h4>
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
              <input type="text" class="form-control" id="labelsticker" name="item_label" placeholder="Eg. Jackson">
            </div>
            <div class="col-lg-3 quantitybox">
              <label>Quantity</label>
              <div class="input-group margin-bot">
                <span class="input-group-btn less_itemcount">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-minus"></span></button>
                </span>
                <input type="number" min="1" class="form-control item_counter"  readonly="readonly" name='item_quantity' value="1">
                <span class="input-group-btn add_itemcount">
                  <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-plus"></span></button>
                </span>
              </div>
            </div>
              <div class="col-lg-6 col-md-6  nopadding addtocart">
                <label>&nbsp;</label>
                <div class="input-group pull-right">
                  <span class="input-group-addon fullwidth">Total: <strong>$ <span class='item_amount' name="item_price">
                     @if(dodValid($itemid,null,$restaurant_id)=='true')
                       {{dodofferprice($itemid,$restaurant_id)}}
                     @else
                       {{-- {{dd($baseprice)}} --}}
                       {{$baseprice}}
                     @endif
                  </span></strong></span>
                  <input type="hidden" value="
                  @if(dodValid($itemid,null,$restaurant_id)=='true')
                    {{dodofferprice($itemid,$restaurant_id)}}
                  @else
                    {{$baseprice}}
                  @endif
                  " class='item_amount' name="item_amount">
                  <span class="input-group-btn">
                    <input class="btn btn-success add_tocart" type="submit" value="Add to Cart">
                  </span>
                </div>
              </div>
      </div><!--modal header-->

      <div class="modal-body productmodalbody"><!--modal body start-->
<!--Each customization-->
@if($product->hasBun==1)
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Bun:</b></span>
              <span class="pull-right"> <span class="buncount">0</span> of 1</span>
            <div class="row">
            <?php
              $a=1;
            ?>
            @foreach($allbun as $bun)
                @if($a==0)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio"  aria-label="" value="{{$bun->id}}" class="modalradio bun_<?php echo"$a"?> bunchecked" name="item_bun" required>
                     <span class="pointer form-control bunbox_<?php echo"$a" ?> bunbox">{{$bun->name}}</span>
                  </div>
                @else
                  <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="{{$bun->id}}" class="modalradio bun_<?php echo"$a" ?> bunchecked" name="item_bun" required>
                   <span class="pointer form-control bunbox_<?php echo"$a" ?> bunbox">{{$bun->name}}</span>
                  </div>
                @endif
               <?php $a++; ?>
            @endforeach
            </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasBurritoTortilla==1)
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Burrito Tortilla:</b></span>
            <span class="pull-right"><span class="buncount">0</span> of 1</span>
          <div class="row">
            <?php
              $b=1;
            ?>
            @foreach($allburritotortilla as $burritotortila)
              @if($b==1)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="{{$burritotortila->id}}" name="item_burrito"  class="modalradio bun_<?php echo"$b"?> bunchecked" required>
                  <span class="pointer form-control bunbox_<?php echo"$b" ?> bunbox">{{$burritotortila->name}}</span>
                </div><!-- /col-lg-6 col-md-6  -->
              @else
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="{{$burritotortila->id}}" name="item_burrito"  class="modalradio bun_<?php echo"$b"?> bunchecked" required>
                  <span class="pointer form-control bunbox_<?php echo"$b" ?> bunbox">{{$burritotortila->name}}</span>
                </div><!-- /col-lg-6 col-md-6  -->
              @endif
                   <?php $b++; ?>
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasTacoTortilla==1)
        <div class="each-customization">
            <span class="selecthead"><b>Choose your Taco Tortilla:</b></span>
            <span class="pull-right"><span class="buncount">0</span> of 1</span>
          <div class="row">
            <?php
              $c=1;
             ?>
            @foreach($alltacotortilla as $tacotortila)
              @if($c==1)
                <div class="col-lg-6 col-md-6 ">
                  <input type="radio" aria-label="" value="{{$tacotortila->id}}" name="item_taco" class="modalradio modalradio bun_<?php echo"$c"?> bunchecked" required>
                  <span class="pointer form-control bunbox_<?php echo"$c" ?> bunbox">{{$tacotortila->name}}</span>
                </div>
              @else
                <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" value="{{$tacotortila->id}}" name="item_taco" class="modalradio bun_<?php echo"$c"?> bunchecked" required>
                  <span class="pointer form-control bunbox_<?php echo"$c" ?> bunbox">{{$tacotortila->name}}</span>
                </div>
              @endif
                <?php $c++; ?>
            @endforeach
          </div>
        </div> <!--Each customization end-->
@else
@endif
@if($product->hasSize==1)
      <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Choose your Item Size</b></span>
                <span class="pull-right"><span class="sizecount">0</span> of 1</span>
                <div class="row">
                  <div class="col-lg-6 col-md-6 ">
                        <input type="radio" aria-label="" value="Small" name="item_size" class="modalradio sizechecked" required>
                       <span class="pointer form-control sizebox">Small</span>
                       <input type="hidden" value="{{$baseprice}}">

                  </div><!-- /col-lg-6 col-md-6  -->
                  <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" value="Large" name="item_size" class="modalradio sizechecked" required>
                      <span class="pointer form-control  sizebox {{($item->price->large!='0')?'boldclass':null}}">Large <span class="price">(${{sizeprice($item->id)}}extra)</span></span>
                      <input type="hidden" id="large_price"  value="{{sizeprice($item->id)}}">
                      <input type="hidden" value="{{$baseprice}}">
                  </div><!-- /col-lg-6 col-md-6  -->
                  <input type="hidden" id="size_previous" name="size_previous" value="small">
              </div>
            </div> <!--Each customization end-->
@else
@endif
@if($product->hasProtein==1)
           <!--Each customization-->
          <div class="each-customization">
                <span class="selecthead"><b>Choose your Protein:</b></span>
                <span class="pull-right"><span class="proteincount">0</span> of 1</span>
            <div class="row">
             <?php
                $h=1;
              ?>
                @foreach($proteins as $allproteins)
                @if($h==1)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" name="item_protein" value='{{$allproteins->id}}' class="modalradio protein_<?php echo"$h"?> proteinchecked" required>
                    <span class="pointer form-control proteinbox_<?php echo"$h" ?> proteinbox">{{$allproteins->name}}</span>
                  </div><!-- /input-group -->
                @else
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" name="item_protein" value='{{$allproteins->id}}' class="modalradio protein_<?php echo"$h"?> proteinchecked" required>
                    <span class="pointer form-control proteinbox_<?php echo"$h" ?> proteinbox">{{$allproteins->name}}</span>
                  </div><!-- /input-group -->
                @endif
                <?php $h++; ?>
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
                <input type="radio" aria-label="" name="filling" class="modalradio filling"  value="base_price" checked>
                <span class="pointer selected form-control fillingbox">Regular meat</span>
              </div><!-- /col-lg-6 col-md-6  -->

              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="modalradio filling" value="2x">
                <span class="pointer form-control fillingbox boldclass">Double meat (${{$fillingtwo}} extra)</span>
              </div><!-- /col-lg-6 col-md-6  -->

              {{-- <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="modalradio filling" value="3x">
                <span class="pointer form-control fillingbox">3x (${{$fillingthree}} extra)</span>
              </div><!-- /col-lg-6 col-md-6  -->

              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="filling" class="modalradio filling" value="4x">
                <span class="pointer form-control fillingbox">4x (${{$fillingfour}} extra)</span>
              </div><!-- /col-lg-6 col-md-6  --> --}}
                  <input type="hidden" id="radio_previous" name="radio_previous" value="base_price">
            </div>
        </div> <!--Each customization end-->
@else
@endif

@if($product->hasBeans==1)
        <!--Each customization-->
          <div class="each-customization">
                <span class="selecthead"><b>Choose your Beans:</b></span>
                <span class="pull-right"><span class="beancount">0</span> of 1</span>
            <div class="row">
                <?php $d=1; ?>
              @foreach($beans as $allbean)
                @if($d==1)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" value="{{$allbean->id}}" name="item_bean" class="modalradio bean_<?php echo"$d"?> beanchecked" required>
                    <span class="pointer form-control beanbox_<?php echo"$d" ?> beanbox">{{$allbean->name}}</span>
                  </div><!-- /col-lg-6 col-md-6  -->
                @else
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" value="{{$allbean->id}}" name="item_bean" class="modalradio bean_<?php echo"$d"?> beanchecked" required>
                    <span class="pointer form-control beanbox_<?php echo"$d" ?> beanbox">{{$allbean->name}}</span>
                  </div><!-- /col-lg-6 col-md-6  -->
                @endif
                 <?php $d++ ?>
              @endforeach
            </div>
          </div> <!--Each customization end-->
@else
@endif
@if($product->hasSalsa==1)
              <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Choose your Salsa:</b></span>
                <span class="pull-right"><span class="salsacount">0</span> of 1</span>
              <div class="row">
                  <?php $e=1; ?>
                @foreach($salsas as $allsalsa)
                @if($e==1)
                  <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" value="{{$allsalsa->id}}" name="item_salsa" class="modalradio salasa_<?php echo"$e"?> salasachecked" required>
                      <span class="pointer form-control beanbox_<?php echo"$e" ?> salsabox">{{$allsalsa->name}}</span>
                    </div><!-- /input-group -->
                @else
                   <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" value="{{$allsalsa->id}}" name="item_salsa" class="modalradio salasa_<?php echo"$e"?> salasachecked" required>
                      <span class="pointer form-control beanbox_<?php echo"$e" ?> salsabox">{{$allsalsa->name}}</span>
                    </div><!-- /input-group -->
                @endif
                  <?php $e++; ?>
                @endforeach
              </div>
            </div> <!--Each customization end-->
@else
@endif

@if($product->hasCheese==1 && itemhascheese($itemid)!=1)
        <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Choose your Cheese:</b></span>
                <span class="pull-right"><span class="cheesecount">0</span> of 1</span>
              <div class="row">
                <?php $f=1; ?>
                @foreach($cheese as $allcheese)
                @if(itemhascheesetype($category_id, $allcheese->id)!=true)
                  @if($f==5)
                    <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="item_cheese" value='{{$allcheese->id}}' class="modalradio cheese_<?php echo"$f"?> cheesechecked" required>
                      <span class="pointer form-control cheesebox_<?php echo"$f" ?> cheesebox">{{$allcheese->name}}</span>
                    </div><!-- /col-lg-6 col-md-6  -->
                  @else
                    <div class="col-lg-6 col-md-6 ">
                        <input type="radio" aria-label="" name="item_cheese" value='{{$allcheese->id}}' class="modalradio cheese_<?php echo"$f"?> cheesechecked" required>
                        <span class="pointer form-control cheesebox_<?php echo"$f" ?> cheesebox">{{$allcheese->name}}</span>
                    </div><!-- /col-lg-6 col-md-6  -->
                 @endif
                @endif
                 <?php $f++; ?>
                @endforeach
              </div>
            </div> <!--Each customization end-->
                <!--Each customization-->
                <div class="each-customization extracheesediv" hidden="true">
                  <span class="selecthead"><b>Extra cheese:</b></span>
                  <span class="pull-right"><span class="extracheesecounter">0</span> of 1</span>
                <div class="row">
                  <div class="col-lg-6 col-md-6 ">
                    <input type="checkbox" class="extracheese modalradio" aria-label="" value="1" name="item_extracheese">
                    <span class="pointer form-control extracheesebox boldclass">Extra cheese (${{extracheeseamount()}} extra)</span>
                    <input type="hidden" value="0" id="cheese_previous" name="cheese_previous">
                  </div><!-- /col-lg-6 col-md-6  -->
                </div>
            </div><!--Each customization end-->
@else
@endif

@if($product->hasDippingSauce==1)
        <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead boldclass"><b>Choose your Dipping Sauces ($1 extra for dipping)
</b></span>
                <span class="pull-right"><span class="dipsaucecount">0</span> of 1</span>
              <div class="row">
                @foreach($dippingsauces as $alldippingsauces)
                    <div class="col-lg-6 col-md-6 ">
                        <input type="radio" aria-label="" name="item_dippingsauce" value='{{$alldippingsauces->id}}' class="modalradio {{($alldippingsauces->id!=5)?'dipsaucechecked':'nodipsauucechecked'}}" required>
                        <span class="pointer form-control dipsaucebox">{{$alldippingsauces->name}}</span>
                        <input type="hidden" value="{{$alldippingsauces->price}}">
                        <input type="hidden" value="{{dipsauceregularprice()}}">
                        <input type="hidden" value="0" id="prevdipsauce" name="prevdipsauce">
                    </div><!-- /col-lg-6 col-md-6  -->
                @endforeach
              </div>
            </div> <!--Each customization end-->
@else
@endif


@if($product->hasPieces==1)
        <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Pieces</b></span>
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

@if($product->hasType==1)
  @if($itemname!='Lemonade')
 @else
          <!--Each customization-->
            <div class="each-customization">
                <span class="selecthead"><b>Choose your Item Type</b></span>
                <span class="pull-right"><span class="typecount">0</span> of 1</span>
                <div class="row">
                <?php
                  $i=1;
                ?>
                 @foreach($lemonadetype as $lemtype)
                  @if($i==1)
                    <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="lemonade_type"  value='{{$lemtype->id}}' class="modalradio lemtype_{{$i}} lemtypechecked" required>
                      <span class="pointer form-control lemtypebox_{{$i}} ?> lemtypebox">{{$lemtype->name}}</span>
                      <input type="hidden" value="{{$lemtype->price}}">
                    </div><!-- /col-lg-6 col-md-6  -->
                  @else
                    <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="lemonade_type"  value='{{$lemtype->id}}' class="modalradio lemtype_{{$i}} lemtypechecked" required>
                      <span class="pointer form-control lemtypebox_{{$i}} lemtypebox boldclass">{{$lemtype->name}} <span>(${{decimal_limit($lemtype->price)}} extra)</span></span>
                      <input type="hidden" value="{{$lemtype->price}}">
                    </div><!-- /col-lg-6 col-md-6  -->
                  @endif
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
                    <span class="selecthead"><b>Choose your Fruit Topping (Max 2 toppings, for extra $ 1 Per topping)
                    </b></span>
                    <span class="pull-right"><span class="fruittopcounter">0</span> of {{$ft}}</span>
                <div class="row">
                @foreach($fruittopping as $allfruittopping)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="checkbox" aria-label="" name="item_fruittop[]" value='{{$allfruittopping->id}}' class="modalradio fruittopchecked">
                    <span class="pointer form-control fruittopbox">{{$allfruittopping->name}}</span>
                    <input type="hidden" value="{{$allfruittopping->price}}">
                    <input type="hidden" value="{{$itemid}}">
                  </div><!-- /col-lg-6 col-md-6  -->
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
                <span class="pull-right"><span class="icecreamcount">0</span> of 1</span>
                <div class="row">
                <?php
                  $k=1;
                ?>
                @foreach($icecream as $allicecream)
                @if($k==1)
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" name="item_icecream" value='{{$allicecream->id}}' class="modalradio icecream_{{$k}} icecreamchecked" required>
                    <span class="pointer form-control icecreambox_{{$k}} icecreambox">{{$allicecream->name}}</span>
                  </div><!-- /col-lg-6 col-md-6  -->
                @else
                  <div class="col-lg-6 col-md-6 ">
                    <input type="radio" aria-label="" name="item_icecream" value='{{$allicecream->id}}' class="modalradio icecream_{{$k}} icecreamchecked" required>
                    <span class="pointer form-control icecreambox_{{$k}} icecreambox">{{$allicecream->name}}</span>
                  </div><!-- /input-group -->
                @endif
                <?php $k++; ?>
                @endforeach
              </div>
            </div> <!--Each customization end-->
    @else
    @endif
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
                    <span class="pull-right"><span class="veggiecounter">0</span> of {{$vc-1}}</span>
                  <div class="row">
                    @foreach($veggies as $allveggies)
                     @if(itemhasveggietype($category_id, $allveggies->id)!=true)
                      <div class="col-lg-6 col-md-6 ">
                        <input type="checkbox" aria-label="" name="item_veggies[]" value="{{$allveggies->id}}" class="veggiechecked modalradio {{$allveggies->id==18?'noveggie':'allveggies'}} veggie">
                        <span class="pointer form-control veggiebox {{($allveggies->price!='0')?'boldclass':null}} {{$allveggies->id==18?'noveggiebox':'allveggiesbox'}}">{{$allveggies->name}}
                          @if($allveggies->price!='0')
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
          <span class="pull-right"><span class="saucecounter">0</span> of {{$sc-1}}</span>
        <div class="row">
          @foreach($sauces as $allsauce)
            @if(itemhassaucetype($category_id, $allsauce->id)!=true)
              <div class="col-lg-6 col-md-6 ">
                <input type="checkbox" aria-label="" name="item_sauce[]" value='{{$allsauce->id}}' class="saucechecked modalradio {{$allsauce->id==10?'nosauce':'allsauces'}}">
                <span class="pointer form-control saucebox {{$allsauce->sequence==1?'nosaucebox':'allsauces'}}">{{$allsauce->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endif
          @endforeach
        </div>
      </div><!--Each customization end-->
@else
@endif

@if($product->hasGrillSauce==1)
    <!--Each customization-->
        <div class="each-customization grillbox" {{($category_id=='16' || $category_id=='17')?'hidden': null}}>
            <span class="selecthead"><b>Choose your Grill sauce:</b></span>
            <span class="pull-right"><span class="grillsaucecount">0</span> of 1</span>
            <div class="row">
            <?php $x=0; ?>

            @foreach($grillsauces as $grillsaucename)
            @if($x==0)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="item_grillsauce" value="{{$grillsaucename->id}}" class="modalradio grillsauce_<?php echo"$x" ?> grillsaucechecked grillsauce" {{($category_id=='16' || $category_id=='17')?null:'required'}}>
                <span class="pointer form-control grillsaucebox_<?php echo"$x"?> grillsaucebox">{{$grillsaucename->name}}</span>
              </div><!-- /input-group -->
            @else
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label="" name="item_grillsauce" value="{{$grillsaucename->id}}" class="modalradio grillsauce_<?php echo"$x" ?> grillsaucechecked grillsauce" {{($category_id=='16' || $category_id=='17')?null:'required'}}>
                <span class="pointer form-control grillsaucebox_<?php echo"$x"?> grillsaucebox">{{$grillsaucename->name}}</span>
              </div><!-- /input-group -->
            @endif
            <?php $x++; ?>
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
                  <?php
                    $y=1;
                  ?>
                  @foreach($combos as $comboname)
                  @if($y==1)
                    <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="item_combo" value="{{$comboname->id}}" class="combo combo_<?php echo"$y" ?> combochecked modalradio" checked>
                      <span class="pointer form-control selected combobox_<?php echo"$y"?> combobox">{{$comboname->name}} </span>
                    </div><!-- /col-lg-6 col-md-6  -->
                  @else
                    <div class="col-lg-6 col-md-6 ">
                      <input type="radio" aria-label="" name="item_combo" value="{{$comboname->id}}" class="combo combo_<?php echo"$y" ?> combochecked modalradio">
                      <span class="pointer form-control combobox_<?php echo"$y"?> combobox {{($comboname->price!='0')?'boldclass':null}}">{{$comboname->name}} (${{$comboname->price}} extra)</span>
                    </div><!-- /input-group -->
                  @endif
                    <?php $y++; ?>
                  @endforeach
                  </div>
                         <input type="hidden" id="combo_previous" value="6" name="combo_previous">
                </div> <!--Each customization end-->

                <!--Each customization-->
                    <div class="each-customization can_div" hidden="true">
                        <span class="selecthead"><b>Choose your can:</b></span>
                        <span class="pull-right"><span class="cancount">0</span> of 1</span>
                          <div class="row">
                          <?php $z=1; ?>
                          @foreach($cans as $can)
                            @if($z==1)
                              <div class="col-lg-6 col-md-6 ">
                                <input type="radio" aria-label="" name="item_can" value="{{$can->id}}" class="modalradio can_<?php echo"$z" ?> canchecked">
                                <span class="pointer form-control canbox_<?php echo"$z"?> canbox">{{$can->name}}</span>
                              </div><!-- /input-group -->
                            @else
                              <div class="col-lg-6 col-md-6 ">
                                <input type="radio" aria-label="" name="item_can" value="{{$can->id}}" class="modalradio can_<?php echo"$z" ?> canchecked">
                                <span class="pointer form-control canbox_<?php echo"$z"?> canbox">{{$can->name}}</span>
                              </div><!-- /input-group -->
                            @endif
                            <?php $z++; ?>
                          @endforeach
                        </div>
                      </div> <!--Each customization end-->
@else
@endif
@if($itemid==31)
          <div class="each-customization can_div ">
          <span class="selecthead"><b>Select can:</b></span>
          <span class="pull-right"><span class="cancount">0</span> of 1</span>
          <div class="row">
          <?php $i=0; ?>
            @foreach(cans() as $can)
              <div class="col-lg-6 col-md-6 ">
                <input type="radio" aria-label=""  name="item_can" class="canchecked modalradio" value="{{$can->id}}" required>
                <span class="pointer form-control canbox">{{$can->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
              <?php $i++ ?>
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
                <input type="radio" aria-label=""  name="extra_item" class="extraitemchecked modalradio" value="{{$extraitem->id}}" required>
                <span class="pointer form-control extraitembox">{{$extraitem->name}}</span>
              </div><!-- /col-lg-6 col-md-6  -->
            @endforeach
          </div>
          </div>
  @endif
                      <!--Each customization-->
                              <div class="each-customization">
                            @if($itemid==58)
                             <span class="selecthead"><b>Choice of meat</b></span>
                              <textarea class="form-control" name="item_instruction"
                              required placeholder="Please enter choice of meat for your 3 taco deal here eg. 2 chicken and 1 beef." ></textarea>
                            @else
                              <span class="selecthead"><b>Special instructions</b></span>
                                <textarea class="form-control" name="item_instruction"
                              placeholder="Be careful not to request something that could result in extra charge."></textarea>
                            @endif
                          </div>
 </div><!--modal body end-->
       <div class="modal-footer">
          <div class="col-lg-3 nopadding quantitybox ">
            <div class="input-group margin-bot">
              <span class="input-group-btn less_itemcount">
                <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-minus "></span></button>
              </span>
              <input type="number" min="1" class="form-control item_counter" readonly="readonly" value="1">
              <span class="input-group-btn add_itemcount">
                <button class="btn btn-default" type="button"><span class="glyphicon glyphicon-plus "></span></button>
              </span>
            </div>
          </div>
          <div class="col-lg-6 col-md-6  nopadding leftpad">
            <div class="input-group pull-right">
              <span class="input-group-addon fullwidth">Total: <strong>$<span class='item_amount' name="item_price">
                @if(dodValid($itemid,null,$restaurant_id)=='true')
                  {{dodofferprice($itemid,$restaurant_id)}}
                @else
                  {{$baseprice}}
                @endif
             </span></strong></span>
             <input type="hidden" value="
             @if(dodValid($itemid,null,$restaurant_id)=='true')
               {{dodofferprice($itemid,$restaurant_id)}}
             @else
               {{$baseprice}}
             @endif
             " class='item_amount' name="item_amount">
              <span class="input-group-btn">
                <input class="btn btn-success add_tocart" type="submit" value="Add to Cart">
              </span>
            </div>
          </div>
          <button type="button" class="btn btn-default modal-close customize-modal-close" data-dismiss="modal">Close</button>
    </div> <!--footer end -->
@endforeach
</form>
<script type="text/javascript">
  $(function () {
    $('[data-toggle="tooltip"]').tooltip();
  })
</script>
