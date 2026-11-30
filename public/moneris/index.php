<?php
require "mpgClasses.php";
/************************ Request Variables **********************************/
$store_id='store5';
$api_token='yesguy';
// $store_id='monca99406';
// $api_token='hkBV4bBZFnw1fSPb2nKL';

$type='res_add_cc';
$cust_id='customer1';
$phone = '5555551234';
$email = 'bob@smith.com';
$note = 'this is my note';
// $pan='5454545454545454';
$pan="4012001038443335";
$expiry_date='1412';
$crypt_type='1';
$avs_street_number = '123';
$avs_street_name = 'lakeshore blvd';
$avs_zipcode = '90210';
/*********************** Transactional Associative Array **********************/
$txnArray=array('type'=>$type,
			'cust_id'=>$cust_id,
			'phone'=>$phone,
			'email'=>$email,
			'note'=>$note,
    		'pan'=>$pan,
   			'expdate'=>$expiry_date,
			'crypt_type'=>$crypt_type
		);
/********************** AVS Associative Array *********************************/
$avsTemplate = array(
			'avs_street_number' => $avs_street_number,
			'avs_street_name' => $avs_street_name,
			'avs_zipcode' => $avs_zipcode
		);
/************************** AVS Object ***************************************/
$mpgAvsInfo = new mpgAvsInfo ($avsTemplate);
/**************************** Transaction Object *****************************/
$mpgTxn = new mpgTransaction($txnArray);
$mpgTxn->setAvsInfo($mpgAvsInfo);
/****************************** Request Object *******************************/
$mpgRequest = new mpgRequest($mpgTxn);
$mpgRequest->setProcCountryCode("CA"); //"US" for sending transaction to US environment
$mpgRequest->setTestMode(true); //false or comment out this line for production transactions
/***************************** HTTPS Post Object *****************************/
$mpgHttpPost  =new mpgHttpsPost($store_id,$api_token,$mpgRequest);
/******************************* Response ************************************/
$mpgResponse=$mpgHttpPost->getMpgResponse();
print("\nDataKey = " . $mpgResponse->getDataKey());
echo "<br>";
print("\nCavvResultCode = " . $mpgResponse->getCavvResultCode());
echo "<br>";
print("\nResponseCode = " . $mpgResponse->getResponseCode());
echo "<br>";
print("\nMessage = " . $mpgResponse->getMessage());
echo "<br>";
print("\nTransDate = " . $mpgResponse->getTransDate());
echo "<br>";
print("\nTransTime = " . $mpgResponse->getTransTime());
echo "<br>";
print("\nComplete = " . $mpgResponse->getComplete());
echo "<br>";
print("\nTimedOut = " . $mpgResponse->getTimedOut());
echo "<br>";
print("\nResSuccess = " . $mpgResponse->getResSuccess());
echo "<br>";
print("\nPaymentType = " . $mpgResponse->getPaymentType());
echo "<br>";
//----------------- ResolveData ------------------------------
print("\n\nCust ID = " . $mpgResponse->getResDataCustId());
echo "<br>";
print("\nPhone = " . $mpgResponse->getResDataPhone());
echo "<br>";
print("\nEmail = " . $mpgResponse->getResDataEmail());
echo "<br>";
print("\nNote = " . $mpgResponse->getResDataNote());
echo "<br>";
print("\nMasked Pan = " . $mpgResponse->getResDataMaskedPan());
echo "<br>";
print("\nExp Date = " . $mpgResponse->getResDataExpDate());
echo "<br>";
print("\nCrypt Type = " . $mpgResponse->getResDataCryptType());
echo "<br>";
print("\nAvs Street Number = " . $mpgResponse->getResDataAvsStreetNumber());
echo "<br>";
print("\nAvs Street Name = " . $mpgResponse->getResDataAvsStreetName());
echo "<br>";
print("\nAvs Zipcode = " . $mpgResponse->getResDataAvsZipcode());
echo "<br>";

// after all that
/************************ Transaction Variables ******************************/
$data_key=$mpgResponse->getDataKey();
$amount='1.00';
$xid = sprintf("%'920d", rand());
$MD = $xid."mycardinfo".$amount;
$merchantUrl = "www.grillies.ca";
$accept = "true";
$userAgent = "Mozilla";
$expdate = "1712"; //For Temp Tokens only
/************************ Transaction Array **********************************/
$txnArray =array('type'=>'res_mpitxn',
         'data_key'=>$data_key,
         //expdate=>$expdate,
         'amount'=>$amount,
         'xid'=>$xid,
         'MD'=>$MD,
         'merchantUrl'=>$merchantUrl,
         'accept'=>$accept,
         'userAgent'=>$userAgent
         );
/************************ Transaction Object *******************************/
$mpgTxn = new mpgTransaction($txnArray);
/************************ Request Object **********************************/
$mpgRequest = new mpgRequest($mpgTxn);
$mpgRequest->setProcCountryCode("CA"); //"US" for sending transaction to US environment
$mpgRequest->setTestMode(true); //false or comment out this line for production transactions
/************************ mpgHttpsPost Object ******************************/
$mpgHttpPost = new mpgHttpsPost($store_id,$api_token,$mpgRequest);
/************************ Response Object **********************************/
echo "<br><br>";
$mpgResponse=$mpgHttpPost->getMpgResponse();
echo "<pre>".print_r($mpgHttpPost).'</pre>';
echo "<br><br>";
print("\nMpiSuccess = " . $mpgResponse->getMpiSuccess());
if($mpgResponse->getMpiSuccess() == "true")
{
  print($mpgResponse->getMpiInLineForm());
}
else
{
  print("\nMpiMessage = " . $mpgResponse->getMpiMessage());
}
?>
