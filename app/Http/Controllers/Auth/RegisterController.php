<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Mail\UserSignUp;
use Mail;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
     protected function redirectTo()
     {
             $loginurl=$_SERVER['HTTP_REFERER'];
             $mainloginurl=basename($loginurl);
             if($mainloginurl=='register'){
               $id=\Auth::user()->id;
               \Session::flash('success', 'Successfully SignUp!');
              //  Mail::to($usermail)->send(new SendForPrint($order_id, $order_summarie_detail, $order_detail));
               return '/user/'.$id;
             }else{
              //  Mail::to($usermail)->send(new SendForPrint($order_id, $order_summarie_detail, $order_detail));
               return '/checkout';
             }
      }




    //  protected $redirectTo = '/checkout';
    //Session::get('success', 'Successfully Signup!');
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            //'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',

            //'restaurant_id' => 'required|string|max:255',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        \Session::flash('success', 'Successfully Signed in!');
        $email=$data['email'];
        Mail::to($email)->send(new UserSignUp($email));
        return User::create([
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'user',
        ]);
    }
}
