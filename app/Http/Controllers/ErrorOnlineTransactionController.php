<?php
namespace App\Http\Controllers;
// include('/Classes/mspTransaction.php');
// include(app_path() . '\Classes\mpgTransaction.php');
use Illuminate\Http\Request;
// old transaction
use App\Classes\mpgTransaction;
use App\Classes\mpgRequest;
use App\Classes\mpgHttpsPost;
use App\Classes\PricesClass;
use App\Classes\httpsPost;
use App\Classes\mpgGlobals;
// old transaction
// use App\Classes\mpgGlobals;
// use App\Classes\httpsPost;
// use App\Classes\mpgHttpsPost;
// use App\Classes\mpgHttpsPostStatus;
// use App\Classes\mpgResponse;
// use App\Classes\mpgRequest;
// use App\Classes\mpgCustInfo;
// use App\Classes\mpgRecur;
// use App\Classes\mpgAvsInfo;
// use App\Classes\mpgCvdInfo;
// use App\Classes\mpgAchInfo;
// use App\Classes\mpgConvFeeInfo;
// use App\Classes\mpgTransaction;
// use App\Classes\MpiHttpsPost;
// use App\Classes\MpiResponse;
// use App\Classes\MpiRequest;
// use App\Classes\MpiTransaction;
// use App\Classes\riskHttpsPost;
// use App\Classes\riskResponse;
// use App\Classes\riskRequest;
// use App\Classes\mpgSessionAccountInfo;
// use App\Classes\mpgAttributeAccountInfo;
// use App\Classes\riskTransaction;
// use App\Classes\mpgAxLevel23;
// use App\Classes\axN1Loop;
// use App\Classes\axRef;
// use App\Classes\axIt1Loop;
// use App\Classes\axIt106s;
// use App\Classes\axTxi;
// use App\Classes\mpgAxRaLevel23;
// use App\Classes\mpgVsLevel23;
// use App\Classes\vsPurcha;
// use App\Classes\vsPurchl;
// use App\Classes\vsCorpai;
// use App\Classes\vsCorpas;
// use App\Classes\vsTripLegInfo;
// use App\Classes\mpgMcLevel23;
// use App\Classes\mcCorpac;
// use App\Classes\mcCorpai;
// use App\Classes\mcCorpas;
// use App\Classes\mcCorpal;
// use App\Classes\mcCorpar;
// use App\Classes\mcTax;

use App\ProductCategory;
use App\Item;
use App\Bun;
use App\Cheese;
use App\Veggies;
use App\Sauce;
use App\GrillSauce;
use App\Combo;
use App\Can;
use App\BurritoTortilla;
use App\Bean;
use App\Salsa;
use App\TacoTortilla;
use App\DippingSauce;
use App\FruitTopping;
use App\ProteinForSide;
use App\IceCream;
use Cookie;
use App\TempOrderLocation;
use App\GuestTempOrderdetail;
use App\Cookievalue;
use App\OrderSummary;
use App\OrderDetail;
use App\LocationCode;
use App\Extracheeses;
use App\LemonadeType;
use App\CurrentDeliveryTime;
use App\Transaction;
use Carbon\Carbon;
use App\RestaurantLocation;
use App\Offer;
use App\OfferItemLink;
use App\Dod;
use App\Mail\SendForPrint;
use App\Address;
use App\Itemprice_forreceipt;
use App\ItemSizePrice;
use App\ErrorOnlineTransaction;
use App\ErrorPaymentDetail;
use App\ErrorPaymentTransaction;
use Mail;
class ErrorOnlineTransactionController extends Controller
{
    //
    public function index($id, $phone)
    {
      // $fixeddate = '2018-05-28 23:59:59';
      $due_user=$id;
      $user_phone_no=ErrorPaymentDetail::where('user_id', '=', $due_user)->value('phone');
      if($user_phone_no==$phone)
      {
        $user_name=ErrorOnlineTransaction::where('user_id', '=', $id)->value('name');
        $transaction_details=ErrorOnlineTransaction::where('user_id', '=', $id)->get();
        $total_orders_amount=ErrorOnlineTransaction::where('user_id', '=', $id)->sum('actual_amount');
        $total_orders_count=ErrorOnlineTransaction::where('user_id', '=', $id)->count('id');
        $total_paid_amount=0.05 * $total_orders_count;
        $total_pending_amount=$total_orders_amount - $total_paid_amount;
        $total_orders_amount=decimal_limit($total_orders_amount);
        $total_paid_amount=decimal_limit($total_paid_amount);
        $total_pending_amount=decimal_limit($total_pending_amount);
        return view('dues-summary', compact('due_user','phone','transaction_details', 'total_orders_amount', 'total_orders_count', 'total_paid_amount', 'total_pending_amount', 'user_name'));
      }
      else{
          return view('/');
      }
  }
  public function proceed_payment(Request $request)
    {
      // $fixeddate = '2018-05-28 23:59:59';
      $due_user=$request->id;
      $phone=$request->phone;
      $amount_due=$request->amount_due;
      $year=$request->year;
      $month=$request->month;
      $ccnum=$request->ccnum;
      $exists=ErrorPaymentDetail::where('user_id', '=', $due_user)->where('amount_due', $amount_due)->where('phone', $phone)->exists();
      if($exists)
      {
        $paid=ErrorPaymentDetail::where('user_id', '=', $due_user)->where('payment_cleared', 1)->where('amount_due', $amount_due)->where('phone', $phone)->exists();
          if(!$paid){
                  $receiptId='ERR-'.$due_user.'-'.$phone.'-'.date('dmY-His');
                  $id=ErrorPaymentDetail::where('user_id', '=', $due_user)->where('payment_cleared', 0)->where('amount_due', $amount_due)->where('phone', $phone)->first()->id;
              // transaction start
                    $store_id='monca99406';
                    $api_token='hkBV4bBZFnw1fSPb2nKL';
                    $transaction_id=ErrorPaymentTransaction::create([
                      'error_payment_detail_id'=>$id,
                      'order_id'=>$receiptId,
                      'Complete'=>'false',
                    ])->id;
                    /************************* Transactional Variables ****************************/
                    $paymentmode='Online';
                     $type='purchase';
                     $cust_id=$due_user;
                     $amount=$amount_due;
                     $pan=$ccnum;
                     $expiry_date=$year.$month;
                     $crypt='8';
                     $dynamic_descriptor='123';
                     $status_check = 'false';
                    /*********************** Transactional Associative Array **********************/
                        $txnArray=array('type'=>$type,
                                    'order_id'=>$receiptId,
                                    'cust_id'=>$cust_id,
                                    'amount'=>$amount,
                                    'pan'=>$pan,
                                    'expdate'=>$expiry_date,
                                    'crypt_type'=>$crypt,
                                    'dynamic_descriptor'=>$dynamic_descriptor
                                     );
                        $mpgTxn = new mpgTransaction($txnArray);
                        $mpgRequest = new mpgRequest($mpgTxn);
                        $mpgRequest->setProcCountryCode("CA"); //"US" for sending transaction to US environment
                        $mpgRequest->setTestMode(false); //false or comment out this line for production transactions
                        $mpgHttpPost  =new mpgHttpsPost($store_id,$api_token,$mpgRequest);
                        $mpgResponse=$mpgHttpPost->getMpgResponse();
                        if($mpgResponse->getResponseCode()=="027"){
                         ErrorPaymentDetail::where('user_id', '=', $due_user)->where('phone', $phone)->update([
                          'error_payment_transaction_id'=>$transaction_id,
                          'payment_cleared'=>1,
                          'paymentmode'=>$paymentmode
                         ]);
                          $message= "<div class='payment_clear alert alert-info'>
                          <h4><b>Payment received</b></h4>
                          Thank you, we have received the payment. <br />We hope to see you soon at Grillies.
                          <table class='table table-responsive table-bordered'>
                          <tr><td> Mode of payment:</td><td> ".$paymentmode.
                           "</td> </tr><tr><td>".
                           "Receipt ID: </td><td>".$receiptId.
                           "</td> </tr><tr><td>".
                           'Amount payable: </td><td>$'.$amount.
                           "</td></tr></table></div><br />";
                        }
                        else{

                          $message= "<div class='payment_clear alert alert-warning'><h4>There was an error processing your transaction. Response code: ".$mpgResponse->getResponseCode()." </h4> <a class='btn btn-danger' href='/dues-summary/".$due_user."/".$phone."'>Retry</a></div><br />";
                        }
                         ErrorPaymentTransaction::where('id',$transaction_id)->update([
                            "Complete"=>"true",
                            'CardType'=>$mpgResponse->getCardType(),
                            'TransAmount'=>$mpgResponse->getTransAmount(),
                            'TxnNumber'=>$mpgResponse->getTxnNumber(),
                            'ReceiptId'=>$mpgResponse->getReceiptId(),
                            'TransType'=>$mpgResponse->getTransType(),
                            'ReferenceNum'=>$mpgResponse->getReferenceNum(),
                            'ResponseCode'=>$mpgResponse->getResponseCode(),
                            'ISO'=>$mpgResponse->getISO(),
                            'Message'=>$mpgResponse->getMessage(),
                            'IsVisaDebit'=>$mpgResponse->getIsVisaDebit(),
                            'AuthCode'=>$mpgResponse->getAuthCode(),
                            'Complete'=>$mpgResponse->getComplete(),
                            'TransDate'=>$mpgResponse->getTransDate(),
                            'TransTime'=>$mpgResponse->getTransTime(),
                            'Ticket'=>$mpgResponse->getTicket(),
                            'TimedOut'=>$mpgResponse->getTimedOut(),
                            'StatusCode'=>$mpgResponse->getStatusCode(),
                            'StatusMessage'=>$mpgResponse->getStatusMessage(),
                          ]);
                         return view('errortransactionsummary',compact('message','mpgResponse'));
                    // transaction ends
                    }
                    else{
                      //dd($mpgResponse);
                      $detail=ErrorPaymentDetail::where('user_id', '=', $due_user)->where('phone', $phone)->first();
                          $message= "<div class='payment_clear alert alert-info'>
                          <h4><b>Payment received</b></h4>
                          Thank you, we have received the payment. <br />We hope to see you soon at Grillies.
                          <table class='table table-responsive table-bordered'>
                          <tr><td> Mode of payment:</td><td> ".$detail->paymentmode.
                           "</td> </tr><tr><td>".
                           "Receipt ID: </td><td>".$detail->successtransaction->order_id.
                           "</td> </tr><tr><td>".
                           'Amount paid: </td><td>$'.$detail->successtransaction->TransAmount.
                           "</td></tr></table></div><br />";
                           return view('errortransactionsummary',compact('message'));
                    }
      }
      else{
          return view('/');
      }
  }

    public function schedulecash(Request $request)
    {
      $user_id=$request->user_id;
      $date=$request->suggested_date;
      $time=$request->suggested_time;
      ErrorPaymentDetail::where('user_id', '=', $user_id)->
      update([
        'cash_date'=>$date,
        'cash_time'=>$time
      ]);
      return back();
    }
}
