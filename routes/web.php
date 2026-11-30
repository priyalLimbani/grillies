<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', 'ItemController@index');

Route::get('/order-online', 'ItemController@allproducts');
Route::post('/order-online', 'ItemController@tempstore');//temp_order_location_table
Route::post('/restaurant-status', 'ItemController@restaurantstatus');
Route::post('/updaterestaurant-status', 'ItemController@updaterestaurantstatus');
//Route::post('/location', 'ItemController@locationcode');
Route::post('/order', 'ItemController@modalcustomize');
Route::post('/order-add-to-cart', 'ItemController@guesttemporderdetail');
Route::post('/productdelete', 'ItemController@destroy');//delete product's item
Route::post('/editdeliverylocationmodal', 'ItemController@deliverylocationmodal');//location modal on summarie page
Route::post('/payment', 'ItemController@paymentprocess');
//phone Order start
Route::post('/phoneorder', 'PhoneOrderController@modalcustomize');
//phone order end
Route::get('/ordersummaries', 'ItemController@editsummariemodal');
Route::post('/updatesummariemodal', 'ItemController@updatemodal');
Route::post('/summaryminusbutton', 'ItemController@summaryminusbtn');
Route::post('/summaryplusbutton', 'ItemController@summaryplusbtn');
Route::get('/confirmmodal', 'ItemController@editconfirmmodal');
Route::post('/updateconfirmmodal', 'ItemController@updateconfirmmodal');
Route::post('/checkemail', 'CustomerController@create');//for checking email exist or not
Route::post('/newaddress', 'AddressController@store');
Route::post('/guestnewaddress', 'AddressController@gueststore');
Route::post('/addressdelete', 'AddressController@destroy');
Route::get('/delivereditaddress', 'AddressController@editdeliveraddress');
Route::post('/deliveraddressedit', 'AddressController@editaddress');
Route::post('/deliveraddress', 'AddressController@deliveraddressdetail');
Route::post('/finalsubmit', 'ItemController@finalsubmit');
Route::post('/guestfinalsubmit', 'ItemController@guestfinalsubmit');
Route::get('/checkout', 'ItemController@checkoutdetail');
Route::post('/sendotp', 'ItemController@sendotp');
Route::post('/redeempoints', 'ItemController@redeempoints');
Route::post('/removeredeemedpoints', 'ItemController@removeredeemedpoints');
Route::post('/extracheese', 'ItemController@extracheese');
Route::post('/extraveggie', 'ItemController@extraveggie');
Route::post('/noveggie', 'ItemController@noveggie');

Route::post('/confirmminusbutton', 'ItemController@confirmminusbutton');
Route::post('/confirmplusbutton', 'ItemController@confirmplusbutton');
Route::post('/tip', 'ItemController@tipvalue');
Route::post('/fillingprice', 'ItemController@fillingprice');
Route::post('/comboprice', 'ItemController@comboprice');
Route::post('/guestaddress', 'AddressController@guestaddress');
Route::get('/changepassword', 'AddressController@changepassword');

Route::get('/feedback', function () {
  return view('feedback');
});
Route::get('/faq', function () {
  return view('faq');
});

Route::get('/deals', 'DealsController@showdeals');
Route::get('dues-summary/{id}/{phone}', 'ErrorOnlineTransactionController@index');
Route::post('/error_transaction_scheduletime', 'ErrorOnlineTransactionController@schedulecash');
Route::post('/proceedtopaymentgateway', 'ErrorOnlineTransactionController@proceed_payment');
Route::get('/user/edit/{id}', 'UserController@editview');
Route::post('/editoffer', 'DealsController@editoffer');
Route::get('/user/{id}', 'UserController@index');
Route::post('/managerreorder', 'UserController@managerreorder');
Route::get('/reorder/{id}/{orderid}', 'UserController@reorder');
Route::get('/reordertwo/{id}/{orderid}', 'UserController@reordertwo');
Route::post('/pickupforpromo', 'ItemController@promopageload');

// shift and unavilability
Route::group(['middleware' => 'isemployee'], function () {
  Route::get('/employee/shifts', 'EmployeeController@shifts');
  Route::get('/employee/shifts/week-shift', 'EmployeeController@weekshifts');
});
Route::post('/employee/saveleaves', 'EmployeeController@saveleaves');
Route::post('/employee/saveavailability', 'EmployeeController@saveavailability');
Route::group(['middleware' => 'ismanager'], function () {
  Route::get('/manager/shifts', 'EmployeeController@shifts');
  Route::get('/manager/shifts/week-shift', 'EmployeeController@weekshifts');
});
Route::group(['middleware' => 'ismanager'], function () {
  Route::get('/senior-manager/shifts', 'EmployeeController@shifts');
  Route::get('/senior-manager/shifts/week-shift', 'EmployeeController@weekshifts');
});


///////////////////////////manager update start//////////////////////////
Route::resource('/manager/vendor-item', 'VendorItemController', ['only' => ['index']]);
Route::post('/manager/{id}/managerfilter', 'AdminLoginController@managerfilter');
Route::post('/manager/{id}/managerthumbvalue', 'AdminLoginController@managerthumbvalues');
Route::get('/manager/{id}/settings', 'OpenCloseController@index');
Route::post('/manager/{id}/settings/delivertime', 'OpenCloseController@delivertime');
Route::post('/manager/{id}/settings', 'OpenCloseController@openclose');
Route::get('/manager/{id}/editmanagerprofile', 'OpenCloseController@editmanagerprofile');
Route::post('/manager/{id}/changepassword', 'OpenCloseController@changepassword');
Route::get('/manager/{id}/uploadalbum', 'AlbumsController@index');
Route::post('/manager/{id}/uploadalbum', 'AlbumsController@uploadalbum');
Route::post('/manager/{id}/deleteimage', 'AlbumsController@deleteimage');
Route::get('/orderreciept', 'AdminLoginController@orderreciept');
Route::get('/cancel-pending-order/{cancelpendorder}', 'AdminLoginController@cancelpendingorder');
Route::get('/customers-order/{customer}', 'AdminLoginController@customerspendingorder');
Route::get('/customers-cancel-orders/{customercancel}', 'AdminLoginController@customercancelpendingorder');
Route::post('/userprofilefilter', 'AdminLoginController@userfilter');

//////////////////////////manager update end////////////////////////////

///////////////////////////manager update start//////////////////////////
// Route::get('/pending-order/{pendorder}', 'AdminLoginController@pendingorder');
// Route::get('/cancel-pending-order/{cancelpendorder}', 'AdminLoginController@cancelpendingorder');
// Route::get('/customers-order/{customer}', 'AdminLoginController@customerspendingorder');
// Route::get('/customers-cancel-orders/{customercancel}', 'AdminLoginController@customercancelpendingorder');
// Route::post('/userprofilefilter', 'AdminLoginController@userfilter');
// Route::post('/managerfilter', 'AdminLoginController@managerfilter');
//////////////////////////manager update end////////////////////////////

Route::get('/manager/change-password', function () {
  return view('manager.change-password');
});
Route::get('/manager/delivered-order', function () {
  return view('manager.delivered-order-details');
});
//self order start
//Route::get('/selforder/{id}','SelfOrderController@index');
Route::get('/selforder', 'SelfOrderController@index');
Route::get('/selforder/neworderdine', 'SelfOrderController@neworderdine');
Route::post('/selforder/neworderdine', 'SelfOrderController@dinein');
Route::get('/selforder/newordertakeout', 'SelfOrderController@newordertakeout');
Route::post('/selforder/newordertakeout', 'SelfOrderController@takeout');
Route::get('/selforder/modalopen', 'SelfOrderController@modalcustomize');
Route::post('/selforder/selforder-add-to-cart', 'SelfOrderController@guesttemporderdetail');
Route::get('/selforder/selfordersummaries', 'SelfOrderController@editsummariemodal');
Route::post('/selforder/updatesummariemodal', 'SelfOrderController@updatemodal');
Route::get('/selforder/selfordercheckout', 'SelfOrderController@checkoutdetail');
Route::post('/selforder/payment', 'SelfOrderController@paymentprocess');
//self order end
///////////manager start
Route::group(['middleware' => 'ismanager'], function () {
  Route::get('/manager/{id}', 'ManagerController@manager');
});
Route::get('/manager/{id}/new-order', 'ManagerController@neworder');
Route::post('/manager/{id}/new-order', 'ManagerController@tempstore');//temp_order_location_table
Route::post('/manager/{id}/managerorder', 'ManagerController@modalcustomize');
Route::post('/manager/{id}/manager-order-add-to-cart', 'ManagerController@guesttemporderdetail');
Route::post('/manager/{id}/editdeliverylocationmodal', 'ManagerController@deliverylocationmodal');//location modal on summarie page
Route::post('/manager/{id}/managerordersummaries', 'ManagerController@editsummariemodal');
Route::post('/manager/{id}/updatesummariemodal', 'ManagerController@updatemodal');
Route::get('/manager/{id}/managercheckout', 'ManagerController@checkoutdetail');
Route::get('/manager/{id}/findmobile', 'ManagerController@findmobile');
// Route::post('/manager/{id}/address', 'ManagerController@addaddress');
Route::post('/managerguestnewaddress', 'AddressController@managergueststore');
Route::get('/manager/{id}/managerconfirmmodal', 'ManagerController@editconfirmmodal');
Route::post('/manager/{id}/managerupdateconfirmmodal', 'ManagerController@updateconfirmmodal');
Route::get('/manager/{id}/schedules', 'ScheduleController@index')->name('manager.schedules.index');

Route::post('/manager/schedules/updateApproval', 'ScheduleController@updateApproval')->name('manager.schedules.updateApproval');
Route::get('/manager/{id}/schedules/create', 'ScheduleController@create')->name('manager.schedules.create');
//////manager end

// Route::get('/manager/new-order', function () {
//     return view('manager.new-order');
// });
Route::group(['middleware' => 'auth'], function () {
  Route::get('schedules/get', 'ScheduleController@get')->name('schedules.get');
  Route::get('schedules/template/get', 'ScheduleController@template')->name('schedules.template');
  //Route::get('schedules/create', 'ScheduleController@create')->name('schedules.create');
  Route::post('schedules/{id}/sync', 'ScheduleController@sync')->name('schedules.sync');
  Route::post('schedules/template/copy', 'ScheduleController@templateCopy')->name('schedules.template.copy');
  Route::post('schedules/sms/send', 'ScheduleController@smsSend')->name('schedules.sms.send'); 
  Route::post('schedules/approved', 'ScheduleController@approved')->name('schedules.approved');
});
Route::get('/manager/checkout', function () {
  return view('manager.confirm-order');
});
Route::get('/manager/user-profile', function () {
  return view('manager.user-profile');
});
Route::get('/manager/user/edit', function () {
  return view('manager.useredit');
});
////////////////////// super admin start /////////////////////////

Route::post('/deletestatement', 'StatementController@deletestatement');
Route::group(['middleware' => 'isseniormanager'], function () {
  Route::get('/senior-manager/statements', 'StatementController@super');
  Route::get('/senior-manager/flash-msg', 'AdminLoginController@flashmsgdetailpage');
  Route::get('/senior-manager/deals', 'DealsController@index');

});
Route::resource('/super/food_services', 'FoodServiceController', ['except' => ['create', 'show', 'edit']]);
Route::resource('/super/employees', 'EmployeeController', ['except' => ['create', 'show', 'edit']]);
Route::resource('/super/vendors', 'VendorController', ['except' => ['edit']]);
Route::resource('/super/vendor-item', 'VendorItemController', ['except' => ['edit', 'create']]);
Route::post('/flashmessage', 'AdminLoginController@flashmsgdetail');
Route::post('/supersfilter', 'AdminLoginController@supersfilter');
Route::post('/superthumbvalue', 'AdminLoginController@superthumbvalue');
Route::post('/orderstatuschange', 'AdminLoginController@orderstatuschange');
Route::group(['middleware' => 'issuper'], function () {
  Route::get('/super', 'AdminLoginController@index');
  Route::get('/super/pointsystem', 'AdminLoginController@pointsystem');
  Route::post('/super/setminimumredemption', 'AdminLoginController@setminimumredemption');
  Route::post('/super/saveslab1', 'AdminLoginController@saveslab1');
  Route::post('/super/saveslab2', 'AdminLoginController@saveslab2');
//Route::post('/statusfilter', 'AdminLoginController@statusfilter');
  Route::get('/super/statements', 'StatementController@super');
  Route::post('/cancelorder', 'AdminLoginController@cancelproduct');
  Route::get('/super/flash-msg', 'AdminLoginController@flashmsgdetailpage');
  Route::post('/super/users/update/{id}', 'AdminLoginController@update');
  Route::get('/super/users', 'AdminLoginController@userinfo');
  Route::post('/super/userdetail', 'AdminLoginController@adduser');
  Route::post('/super/deleteuser', 'AdminLoginController@destroy');
  Route::get('/super/error-transaction-detail', 'AdminLoginController@errortransaction');
  Route::post('/super/error-status', 'AdminLoginController@errorstatus');
  Route::resource('/super/locations', 'LocationController', ['except' => ['create', 'show', 'edit']]);
  // Route::resource('/super/food_services', 'FoodServiceController', ['except' => ['create', 'show', 'edit']]);
  // Route::resource('/super/employees', 'EmployeeController', ['except' => ['create', 'show', 'edit']]);
  // Route::resource('/super/vendors', 'VendorController', ['except' => ['edit']]);
  // Route::resource('/super/vendor-item', 'VendorItemController', ['except' => ['edit', 'create']]);
});
    Route::group(['prefix' => 'super', 'as' => 'schedules.'], function() {
      Route::get('schedules', 'ScheduleController@index')->name('index');
      Route::get('mobileschedules', 'ScheduleController@mobileindex');
      Route::get('monthly-data', 'ScheduleController@monthlydata');
      // Route::get('schedules/create', 'ScheduleController@create')->name('create');
      Route::post('schedules/create', 'ScheduleController@create')->name('create');
      Route::post('mobileschedules/create', 'ScheduleController@mobilecreate')->name('mobilecreate');
      Route::post('schedules/search', 'ScheduleController@search');
      Route::get('schedules/approved', 'ScheduleController@showChangeSchedules')->name('approved.view');
    });
////////////////////// super admin end //////////////////////////
////////////////////// senior manager start /////////////////////////
Route::group([
  'prefix' => 'senior-manager', 
  'middleware' => 'isseniormanager'
], function () {
  Route::get('/', 'AdminLoginController@index');
  Route::group(['as' => 'senior.schedules.'], function() {
    Route::get('schedules', 'ScheduleController@index')->name('index'); 
    Route::get('schedules/create', 'ScheduleController@create')->name('create');
    Route::get('schedules/approved', 'ScheduleController@showChangeSchedules')->name('approved.view');
  });
    
});
////////////////////// senior manager end //////////////////////////
/*--------------------- Start Manager routes with middleware -----------------------------*/
Route::group(['middleware' => 'ismanager'], function () {
  Route::get('/manager/statements/filter', 'StatementController@filter');
  Route::get('/manager/{restaurant}/expenses/export-csv', 'ExpenseController@exportCsv')->name('expenses.export-csv');
  Route::get('/manager/{restaurant}/cash-register/export-csv', 'CashResgisterController@exportCsv')->name('cash-register.export-csv');
  Route::get('/manager/{restaurant}/statements/export-csv', 'StatementController@exportCsv')->name('statements.export-csv');
  Route::post('/manager/{restaurant}/expenses/{id}/send-email', 'ExpenseController@sendPreOrderEmail');
  Route::post('/manager/{restaurant}/expenses/{id}/send-sms', 'ExpenseController@sendPreOrderSMS');
  Route::get('/manager/{restaurant}/expenses/{id}/cancel', 'ExpenseController@cancelOrder')->name('expenses.cancel');
  Route::resource('/manager/{restaurant}/statements', 'StatementController', ['except' => ['create', 'show', 'edit']]);
  Route::resource('/manager/{restaurant}/cash-register', 'CashResgisterController', ['except' => ['edit']]);
  Route::resource('/manager/{restaurant}/expenses', 'ExpenseController', ['except' => ['edit']]);
});
/*--------------------- End Manager routes with middleware -----------------------------*/
//deals//
Route::get('/super/deals', 'DealsController@index');
Route::post('/offercreate', 'DealsController@create');
Route::post('/offeredit', 'DealsController@edit');
Route::post('/canceloffer', 'DealsController@delete');
Route::post('/offerpromocode', 'DealsController@promocode');
// Route::post('/selectedcategories', 'DealsController@selectedcategories');
// Route::post('/selectedproducts', 'DealsController@selectedproducts');
Route::post('/dodcreate', 'DealsController@dodcreate');
Route::post('/editdodcreate', 'DealsController@editdodcreate');
Route::post('/offerfeatured', 'DealsController@featuredupdate');
Route::post('/changeoffer', 'DealsController@changeoffer');
//deals//
Route::post('/sendmail', 'DealsController@sendmail');
Route::post('/feedback', 'FeedbackController@feedback');
//our menu start
Route::get('/phoneorder', 'PhoneOrderController@index');
//our menu end
Auth::routes();
Route::get('/logout', 'Auth\LoginController@logout');
Route::get('/home', 'HomeController@index')->name('home');


////////////////////// Employee Panel //////////////////////////
/*--------------------- Employee Panel routes  -----------------------------*/


  // Route::get('/employee/shifts', 'HomeController@index');
  // Route::get('/employee/shifts', function () {
  //   return view('employee.shifts.index');
  // });

  // Route::get('/employee/shifts/week-shift', function () {
  //   return view('employee.shifts.employee-week-shift');
  // });
  Route::get('/super/employee/week-shift/{employee_id}', 'EmployeeController@weekshiftssuper');
  Route::post('/super/saveavailability/{employee_id}', 'EmployeeController@saveavailabilitysuper');
  
  Route::post('/dates-on-leave', 'EmployeeController@leavesdate');