Here are the order details for: Restaurant {{$restaurant->shortname}}%0a
@foreach($order->details as $item)%0a{{$item->item->name}} {{$item->quantity}} {{$item->item->unit}}@endforeach
@if($restaurant->phone)%0a%0a{{$restaurant->phone}}@endif