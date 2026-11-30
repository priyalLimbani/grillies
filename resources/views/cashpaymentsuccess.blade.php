<?php
\App\OrderSummary::where("id",$order_id)->update([
   'payment_status' => 'paid',
]);
$order_summarie_detail=\App\OrderSummary::find($order_id);
$phonenumer=\App\OrderSummary::find($order_id)->phone_no;
$is_points_credited=\App\OrderSummary::find($order_id)->is_points_credited;
pointsonnumber($phonenumer);
$applied_points=\App\UserPoint::where('phone',$phonenumer)->first()->lastredeemed_pts;
$sub_total=\App\OrderSummary::find($order_id)->orders_amount_total;
$applied_ptsamount=\App\OrderSummary::find($order_id)->applied_ptsamount;
if($applied_points>0){
   deductpoints($phonenumer,$applied_points);
   \App\OrderSummary::whereId($order_id)->update([
      'points_debit'=>$applied_points
   ]);
}
if($is_points_credited==0){
   if(\Auth::check()){
      if(\Auth::user()->role!='manager'){
         if($applied_ptsamount==0){
            $pointstoallot=calculatepoints($sub_total);
            setPoints($phonenumer,$pointstoallot);
            // add points
            \App\OrderSummary::whereId($order_id)->update([
               'points_credit'=>$pointstoallot
            ]);
         }
      }
   }
   else{
      if($applied_ptsamount==0){
         $pointstoallot=calculatepoints($sub_total);
         setPoints($phonenumer,$pointstoallot);
         // add points
         \App\OrderSummary::whereId($order_id)->update([
            'points_credit'=>$pointstoallot
         ]);
      }
   }
}
setCredit($order_id);
\App\Transaction::where("order_id",$order_id)->where("ReceiptId",$receiptId)->update([
   "Complete"=>"true",
   ]);
$order_detail=\App\OrderDetail::where('order_id', '=', $order_id)->get();
?>
 @php(sendMailFunc($order_id, $order_summarie_detail, $order_detail, $yourname)) 
