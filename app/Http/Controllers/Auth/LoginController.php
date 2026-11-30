<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */
    use AuthenticatesUsers;
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = '/checkout';
    protected function redirectTo()
    {
        if(\Auth::user()->role=='user') {
            $loginurl=$_SERVER['HTTP_REFERER'];
            $mainloginurl=basename($loginurl);
            if($mainloginurl=='login'){
              $id=\Auth::user()->id;
              \Session::flash('success', 'Successfully LoggedIn!');
              return '/user/'.$id;
            }
            else{
              return '/checkout';
            }
        }

        elseif(\Auth::user()->role=='manager') {
            $location=\Auth::user()->locations->first();
            \Session::flash('success', 'Successfully LoggedIn!');
              return  '/manager/'.$location->id;
        }

        elseif(\Auth::user()->role=='selforder') {
             $id=\Auth::user()->restaurant_id;
             \Session::flash('success', 'Successfully LoggedIn!');
               return '/selforder';
        }

        elseif(\Auth::user()->role=='seniormanager') {
          $id=\Auth::user()->id;
          \Session::flash('success', 'Successfully LoggedIn!');
          return '/senior-manager';
        }
        elseif(\Auth::user()->role=='employee') {
          $id=\Auth::user()->id;
          \Session::flash('success', 'Successfully LoggedIn!');
          return '/employee/shifts';
        }

        else{
            $id=\Auth::user()->id;
            return  '/super';
            \Session::flash('success', 'Successfully LoggedIn!');
        }

    }


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function logout(){
        \Auth::logout();
         \Session::flash('success', 'Successfully LoggedOut!');
        return redirect("/login");
        //return redirect('/checkout');
    }

}
