<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Mail\SendFeedback;
use Mail;
class FeedbackController extends Controller
{
    //
  public function feedback()
  {
      $name=request('name');
      $contactno=request('contactno');
      $email=request('email');
      $msg=request('message');
    Mail::to('online@grillies.ca')->send(new SendFeedback($name, $contactno, $email, $msg));
    //Mail::to('amit@codepenters.com')->send(new SendFeedback($name, $contactno, $email, $msg));
    return \Redirect::back()->withSuccess( 'Your Feedback has been sent. We will contact you soon' );
  }
}
