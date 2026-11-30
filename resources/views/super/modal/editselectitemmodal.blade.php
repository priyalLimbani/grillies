<div class="modal fade" id="editselectItemModal" tabindex="-1" role="dialog" aria-labelledby="selectItemModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        Select items
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

      </div>

      <div class="modal-body label400">

        <input type="checkbox" class="selectallproduct" name="selectall" value='1'>
        <label for="selectallproduct">Select all</label>

<!-- for burgers -->
  <div id="burger">
      <label>
      {{-- <input type="checkbox"   class="allproduct allburgers" name="category[]" value="1"/> --}}
        <b> Burger</b>
      </label><br>
     @foreach(itemdetail(1) as $burger)
        <label><input type="checkbox" class="allproduct burgers" {{editofferproducts($editoffer->id, $burger->id)=='true'?'checked':null}} id="{{$burger->id}}" name="product[]" value="{{$burger->id}}"/> {{$burger->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$burger->category_id}}' name='burger_category_id' class='burger_item_id'>
        <input type='hidden' value='{{$burger->id}}' name='burger_item_id' class='burger_id'>
     @endforeach
     @foreach(itemdetail(11) as $miniburger)
        <label><input type="checkbox" class="allproduct burgers" {{editofferproducts($editoffer->id, $miniburger->id)=='true'?'checked':null}} id="{{$miniburger->id}}" name="product[]" value="{{$miniburger->id}}"/> {{$miniburger->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$miniburger->category_id}}' name='miniburger_category_id' class='miniburger_item_id'>
        <input type='hidden' value='{{$miniburger->id}}' name='miniburger_item_id' class='miniburger_id'>
     @endforeach
  </div>
<br>



<!-- for burritos -->
  <div id="burrito">
    <label>
      {{-- <input type="checkbox" class="allproduct allburritos" name="category[]" value="2"/> --}}
      <b> Burrito </b>
    </label><br>
     @foreach(itemdetail(2) as $burritos)
        <label><input type="checkbox" class="allproduct burritos" id="{{$burritos->id}}" name="product[]" {{editofferproducts($editoffer->id, $burritos->id)=='true'?'checked':null}} value="{{$burritos->id}}"/> {{$burritos->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$burritos->category_id}}' name='burritos_category_id' class='burritos_item_id'>
        <input type='hidden' value='{{$burritos->id}}' name='burritos_item_id' class='burritos_id'>
     @endforeach
  </div>
<br>



<!-- for taco -->
 <div id="taco">
  <label>
    {{-- <input type="checkbox" class="allproduct alltacos" name="category[]" value="3"/> --}}
    <b>Taco</b>
  </label><br>
     @foreach(itemdetail(3) as $taco)
        <label><input type="checkbox" class="allproduct tacos" {{editofferproducts($editoffer->id, $taco->id)=='true'?'checked':null}} id="{{$taco->id}}" name="product[]" value="{{$taco->id}}"/> {{$taco->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$taco->category_id}}' name='taco_category_id' class='taco_item_id'>
        <input type='hidden' value='{{$taco->id}}' name='taco_item_id' class='taco_id'>
     @endforeach
 </div>
<br>



<!-- for salad -->
  <div id="salad">
   <label>
      {{-- <input type="checkbox" disabled class="allproduct allsalads" name="category[]" value="4"/> --}}
     <b>Salad</b>
   </label><br>
     @foreach(itemdetail(4) as $salad)
        <label><input type="checkbox" class="allproduct salads" {{editofferproducts($editoffer->id, $salad->id)=='true'?'checked':null}} id="{{$salad->id}}" name="product[]" value="{{$salad->id}}"/> {{$salad->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$salad->category_id}}' name='salad_category_id' class='salad_item_id'>
        <input type='hidden' value='{{$salad->id}}' name='salad_item_id' class='salad_id'>
     @endforeach
     @foreach(itemdetail(13) as $minisalad)
        <label><input type="checkbox" class="allproduct salads" {{editofferproducts($editoffer->id, $minisalad->id)=='true'?'checked':null}} id="{{$minisalad->id}}" name="product[]" value="{{$minisalad->id}}"/> {{$minisalad->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$minisalad->category_id}}' name='minisalad_category_id' class='minisalad_item_id'>
        <input type='hidden' value='{{$minisalad->id}}' name='minisalad_item_id' class='minisalad_id'>
     @endforeach
     @foreach(itemdetail(14) as $nachosalad)
        <label><input type="checkbox" class="allproduct salads" {{editofferproducts($editoffer->id, $nachosalad->id)=='true'?'checked':null}} id="{{$nachosalad->id}}" name="product[]" value="{{$nachosalad->id}}"/> {{$nachosalad->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$nachosalad->category_id}}' name='nachosalad_category_id' class='nachosalad_item_id'>
        <input type='hidden' value='{{$nachosalad->id}}' name='nachosalad_item_id' class='nachosalad_id'>
     @endforeach
  </div>
<br>



<!-- for rice -->
 <div id="rice">
   <label>
     {{-- <input type="checkbox" disabled class="allproduct allrice" name="category[]" value="5"/> --}}
     <b>Rice</b>
   </label><br>
     @foreach(itemdetail(5) as $rice)
         <label><input type="checkbox" class="allproduct rice" {{editofferproducts($editoffer->id, $rice->id)=='true'?'checked':null}}  id="{{$rice->id}}" name="product[]" value="{{$rice->id}}"/> {{$rice->item_name}}</label> &nbsp;
         <input type='hidden' value='{{$rice->category_id}}' name='rice_category_id' class='rice_item_id'>
         <input type='hidden' value='{{$rice->id}}' name='rice_item_id' class='rice_id'>
      @endforeach
      @foreach(itemdetail(12) as $minirice)
        <label><input type="checkbox" class="allproduct rice" id="{{$minirice->id}}" {{editofferproducts($editoffer->id, $minirice->id)=='true'?'checked':null}} name="product[]" value="{{$minirice->id}}"/> {{$minirice->item_name}}</label> &nbsp;
        <input type='hidden' value='{{$minirice->category_id}}' name='minirice_category_id' class='minirice_item_id'>
        <input type='hidden' value='{{$minirice->id}}' name='minirice_item_id' class='minirice_id'>
      @endforeach
  </div>
<br>



<!-- for sides -->
  <div id="side">
   <label>
     {{-- <input type="checkbox" disabled class="allproduct allsides" name="category[]" value="6"/> --}}
     <b>Side</b>
   </label><br>
      @foreach(itemdetail(6) as $side)
         <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $side->id)=='true'?'checked':null}} id="{{$side->id}}" name="product[]" value="{{$side->id}}"/> {{$side->item_name}}</label> &nbsp;
         <input type='hidden' value='{{$side->category_id}}' name='side_category_id' class='side_item_id'>
         <input type='hidden' value='{{$side->id}}' name='side_item_id' class='side_id'>
      @endforeach
      {{-- @foreach(itemdetail(7) as $oneside)
          <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $oneside->id)=='true'?'checked':null}} id="{{$oneside->id}}" name="product[]" value="{{$oneside->id}}"/> {{$oneside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$oneside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$oneside->id}}' name='side_item_id' class='side_id'>
      @endforeach --}}
      @foreach(itemdetail(8) as $twoside)
          <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $twoside->id)=='true'?'checked':null}} id="{{$twoside->id}}" name="product[]" value="{{$twoside->id}}"/> {{$twoside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$twoside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$twoside->id}}' name='side_item_id' class='side_id'>
      @endforeach
      @foreach(itemdetail(15) as $threeside)
          <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $threeside->id)=='true'?'checked':null}} id="{{$threeside->id}}" name="product[]" value="{{$threeside->id}}"/> {{$threeside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$threeside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$threeside->id}}' name='side_item_id' class='side_id'>
      @endforeach
      @foreach(itemdetail(16) as $fourside)
          <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $fourside->id)=='true'?'checked':null}} id="{{$fourside->id}}" name="product[]" value="{{$fourside->id}}"/> {{$fourside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$fourside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$fourside->id}}' name='side_item_id' class='side_id'>
      @endforeach
      @foreach(itemdetail(17) as $fiveside)
          <label><input type="checkbox" class="allproduct sides" {{editofferproducts($editoffer->id, $fiveside->id)=='true'?'checked':null}} id="{{$fiveside->id}}" name="product[]" value="{{$fiveside->id}}"/> {{$fiveside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$fiveside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$fiveside->id}}' name='side_item_id' class='side_id'>
      @endforeach
      @foreach(itemdetail(18) as $sixside)
          <label><input type="checkbox" class="allproduct sides" id="{{$sixside->id}}" name="product[]" value="{{$sixside->id}}"/> {{$sixside->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$sixside->category_id}}' name='side_category_id' class='side_item_id'>
          <input type='hidden' value='{{$sixside->id}}' name='side_item_id' class='side_id'>
      @endforeach
  </div>
<br>



<!-- for drinks -->
<div id="drink">
  <label>
    {{-- <input type="checkbox" disabled class="allproduct alldrinks" name="category[]" value="7"/> --}}
    <b> Drink</b>
  </label><br>
      @foreach(itemdetail(9) as $drink)
          <label><input type="checkbox" class="allproduct drinks" {{editofferproducts($editoffer->id, $burger->id)=='true'?'checked':null}} id="{{$drink->id}}" name="product[]" value="{{$drink->id}}"/> {{$drink->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$drink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$drink->id}}' name='drink_item_id' class='drink_id'>
      @endforeach

      @foreach(itemdetail(10) as $onedrink)
          <label><input type="checkbox" class="allproduct drinks" {{editofferproducts($editoffer->id, $onedrink->id)=='true'?'checked':null}} id="{{$onedrink->id}}" name="product[]" value="{{$onedrink->id}}"/> {{$onedrink->item_name}}</label> &nbsp;
          <input type='hidden' value='{{$onedrink->category_id}}' name='drink_category_id' class='drink_item_id'>
          <input type='hidden' value='{{$onedrink->id}}' name='drink_item_id' class='drink_id'>
      @endforeach
</div>


























        <!-- <b><label><input type="checkbox"/> Burgers</label></b><br />
         <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
         <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
         <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
         <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
         <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
         <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
         <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
         <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
         <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;

         <br />
         <br />
         <b><label><input type="checkbox"/> Burritos</label></b><br />
          <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
          <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
          <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
          <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
          <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
          <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
          <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
          <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
          <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
<br />
<br />
          <b><label><input type="checkbox"/> Taco</label></b><br />
           <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
           <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
           <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
           <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
           <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
           <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
           <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
           <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
           <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
<br />
<br />
           <b><label><input type="checkbox"/> Salads</label></b><br />
            <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
            <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
            <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
            <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
            <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
            <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
            <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp;
            <label><input type="checkbox"/> Bouncy Fish Burger</label> &nbsp;
            <label><input type="checkbox"/> Grilled Killier Burger</label> &nbsp; -->

      </div> <!--Modal body end-->

      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
