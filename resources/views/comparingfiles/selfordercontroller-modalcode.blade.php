public function editsummariemodal()
{

//main code start
$name='temp_order_id';
$val = Cookie::get($name);
$temp_id= $val;
$itemid=request('item_id');
$item=Item::find($itemid);
$category_id=request('category_id');
$unique_id=request('unique_id');
$wholeproductsrow=ProductCategory::where('id', '=' ,$category_id)->where('id', '=', $category_id)->get();
$guesttemporderdetail=GuestTempOrderdetail::find($unique_id);
$ordertype=TempOrderLocation::where('temp_id', '=', $val)->orderby('id', 'desc')->value('order_type');
//dd($unique_id);
if($category_id==1){
$allbun=Bun::all();
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();
$dippingsauces=DippingSauce::orderby('id','desc')->get();
}

else if($category_id==2){

$allburritotortilla=BurritoTortilla::all();
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();

}

else if($category_id==3){
$alltacotortilla=TacoTortilla::all();
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();

}

else if($category_id==4){
//$allbun=TacoTortilla::all();
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();

}

else if($category_id==5){
//$allbun=TacoTortilla::all();
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$filling=GuestTempOrderdetail::where('id','=', $itemid)->value('filling');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();

}
else if($category_id==6){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
}

else if($category_id==7){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$proteins=ProteinForSide::all();
$grillsauces=GrillSauce::all();
}

else if($category_id==8){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$dippingsauces=DippingSauce::orderby('id','desc')->get();
}

else if($category_id==9){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$lemonadetype=Lemonadetype::all();
}

else if($category_id==10){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id', '=', $itemid)->value('base_price');
$fruittopping=FruitTopping::where('active', '=', 1)->get();
$icecream=IceCream::all();
}

else if($category_id==11){
$allbun=Bun::all();
$itemname=Item::find($itemid)->item_name;
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$proteins=ProteinForSide::all();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();
$dippingsauces=DippingSauce::orderby('id','desc')->get();
}

else if($category_id==12){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$proteins=ProteinForSide::all();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();
}

else if($category_id==13){
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$proteins=ProteinForSide::all();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();
}

else {
$itemname=Item::where('id', '=', $itemid)->value('item_name');
$baseprice=Item::where('id','=', $itemid)->value('base_price');
$fillingtwo=Item::where('id','=', $itemid)->value('2x');
$fillingthree=Item::where('id','=', $itemid)->value('3x');
$fillingfour=Item::where('id','=', $itemid)->value('4x');
$cheese=Cheese::orderby('id','desc')->get();
$veggies=Veggies::orderby('sequence')->where('active', '1')->get();

$sauces=Sauce::orderby('sequence')->get();
$beans=Bean::orderby('id','desc')->get();
$salsas=Salsa::orderby('id','desc')->where('active', '=', 1)->get();
$proteins=ProteinForSide::all();
$grillsauces=GrillSauce::all();
$combos=Combo::orderby('id','desc')->get();
$cans=Can::all();
}



//return view('manager.modal.edit-summarie-modal',compact('itemid'));
return view('modal.edit-summarie-modal',compact('itemid', 'category_id', 'wholeproductsrow', 'unique_id', 'allbun', 'allburritotortilla', 'alltacotortilla', 'baseprice', 'fillingtwo', 'fillingthree', 'fillingfour', 'filling', 'cheese', 'veggies', 'sauces', 'grillsauces', 'combos', 'cans', 'beans', 'salsas', 'dippingsauces', 'fruittoppings', 'itemname', 'proteins', 'fruittopping', 'icecream', 'lemonadetype', 'temp_id','guesttemporderdetail', 'item', 'ordertype'));
}
fghfghfg

}//edit summmarie modal end
