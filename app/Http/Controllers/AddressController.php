<?php
namespace App\Http\Controllers;
use App\Address;
use App\GuestTempOrderdetail;
use Illuminate\Http\Request;
use App\User;
use Cookie;
use App\LocationCode;
use App\TempOrderLocation;
class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        $temp_val=request('temp_val');
        $id= Address::create([
            'name' => request('name'),
            'company_apartment' => request('company_apartment'),
            'street' => request('street_address'),
            'postal_code'  => request('postal_code'),
            'city_provience'  => request('city_provience'),
            //'buzzer_code'  => request('buzzer_code'),
            'mobile_no'  => request('mobile_no'),
            //'delivery_instrcution'  => request('delivery_instrcution'),
            'user_id'=> request('userid')
         ])->id;
         $points=pointsonnumber(request('mobile_no'));
         GuestTempOrderdetail::where('temp_id', '=', $temp_val)->update([
           'address_id' => $id,
           'phone' => request('mobile_no'),
           'available_points' => $points,
         ]);
         $postalcode=Address::where('id', '=', $id)->value('postal_code');
         $fullpostalcode=Address::where('id', '=', $id)->value('postal_code');
         $postalcode=substr($postalcode, 0 , 3);
         $locationid=LocationCode::where('codes', $postalcode)->value('id');
         TempOrderLocation::where('temp_id', '=', $temp_val)->update([
              'code' => $locationid,
              'fullcode' => $fullpostalcode,
          ]);
           return back();
    }

     public function gueststore()
    {
        $name='temp_order_id';
        $temp_val = Cookie::get($name);
        $this->validate(request(),[
             'name'  =>  'required',
             'street_address' =>'required',
             'postal_code'  =>'required',
             'city_provience' =>'required',
             //'buzzer_code' =>'required',
             'mobile_no' =>'required'
        ]);
        $id= Address::create([
            'name' => request('name'),
            'company_apartment' => request('company_apartment'),
            'street' => request('street_address'),
            'postal_code'  => request('postal_code'),
            'city_provience'  => request('city_provience'),
            'buzzer_code'  => request('buzzer_code'),
            'mobile_no'  => request('mobile_no'),
            'delivery_instrcution'  => request('delivery_instrcution')
            ])->id;
            $points=pointsonnumber(request('mobile_no'));
            GuestTempOrderdetail::where('temp_id', '=', $temp_val)->update([
                'address_id' => $id,
                'phone' => request('mobile_no'),
                'available_points' => $points,
            ]);
            $postalcode=Address::where('id', '=', $id)->value('postal_code');
            $fullpostalcode=Address::where('id', '=', $id)->value('postal_code');
            $postalcode=substr($postalcode, 0 , 3);
            $locationid=LocationCode::where('codes', $postalcode)->value('id');
            TempOrderLocation::where('temp_id', '=', $temp_val)->update([
                 'code' => $locationid,
                 'fullcode' => $fullpostalcode,
             ]);

            return back();
    }


    public function managergueststore()
   {
     $name='temp_order_id';
     $temp_val = Cookie::get($name);
       $this->validate(request(),[
            'name'  =>  'required',
            'street_address' =>'required',
            'postal_code'  =>'required',
            'city_provience' =>'required',
            //'buzzer_code' =>'required',
            'mobile_no' =>'required'
       ]);

       $addressid=Address::create([
           'name' => request('name'),
           'company_apartment' => request('company_apartment'),
           'street' => request('street_address'),
           'postal_code'  => request('postal_code'),
           'city_provience'  => request('city_provience'),
           'buzzer_code'  => request('buzzer_code'),
           'mobile_no'  => request('mobile_no'),
           'delivery_instrcution'  => request('delivery_instrcution')
           ])->id;
           GuestTempOrderdetail::where('temp_id', '=', $temp_val)->update([
             'address_id' => $addressid,
           ]);
           $postalcode=Address::where('id', '=', $addressid)->value('postal_code');
           $fullpostalcode=Address::where('id', '=', $addressid)->value('postal_code');
           $postalcode=substr($postalcode, 0 , 3);
           $locationid=LocationCode::where('codes', $postalcode)->value('id');
           TempOrderLocation::where('temp_id', '=', $temp_val)->update([
                'code' => $locationid,
                'fullcode' => $fullpostalcode,
            ]);
           return $addressid;
           return redirect('/checkout')->with('success','New Address Added');
   }




    public function deliveraddressdetail(){
        $address_id=request('address_id');
        $temp_val=request('temp_val');
        $postalcode=Address::where('id', '=', $address_id)->value('postal_code');
        $fullpostalcode=Address::where('id', '=', $address_id)->value('postal_code');
        $phone=Address::where('id', '=', $address_id)->value('mobile_no');
        $postalcode=substr($postalcode, 0 , 3);
        $locationid=LocationCode::where('codes', $postalcode)->value('id');
        TempOrderLocation::where('temp_id', '=', $temp_val)->update([
             'code' => $locationid,
             'fullcode' => $fullpostalcode,
         ]);
        $address_email_id=request('address_email_id');
        $address_detail=($address_id. ','. $address_email_id);
        $points=pointsonnumber($phone);
        GuestTempOrderdetail::where('temp_id', '=', $temp_val)->update([
          'address_id' => $address_id,
          'phone' => $phone,
          'available_points' => $points,
        ]);
        ///dd($address_id);
        return $address_detail;
    }

    public function destroy(){
        $addressdeleteid=request('addressdeleteid');
        Address::destroy($addressdeleteid);
        return "address-deleted";
    }

    public function editdeliveraddress(){
        $edit_address_id=request('edit_address_id');
        $name=Address::where('id', '=', $edit_address_id)->value('name');
        $company=Address::where('id', '=', $edit_address_id)->value('company_apartment');
        $street=Address::where('id', '=', $edit_address_id)->value('street');
        $postalcode=Address::where('id', '=', $edit_address_id)->value('postal_code');
        $city=Address::where('id', '=', $edit_address_id)->value('city_provience');
        $buzzercode=Address::where('id', '=', $edit_address_id)->value('buzzer_code');
        $mobno=Address::where('id', '=', $edit_address_id)->value('mobile_no');
        $instrcution=Address::where('id', '=', $edit_address_id)->value('delivery_instrcution');
        return $addressdetail=$name.'&'.$company.'&'.$street.'&'.$postalcode.'&'.$city.'&'.$buzzercode.'&'. $mobno.'&'.$instrcution.'&' .$edit_address_id;
    }
    public function editaddress()
    {
        $id=request('edit_id');
        $user_id=\Auth::user()->id;
        Address::where('id', '=', $id)->update(array(
            'name' => request('name'),
            'company_apartment' => request('company_apartment'),
            'street' => request('street_address'),
            'postal_code'  => request('postal_code'),
            'city_provience'  => request('city_provience'),
            'buzzer_code'  => request('buzzer_code'),
            'mobile_no'  => request('mobile_no'),
            'delivery_instrcution'  => request('delivery_instrcution'),
        ));
        return back();
    }
    public function guestaddress()
    {
        $phone=request('phone');
        $address=Address::where('mobile_no', '=', $phone)->value('name');
        return $address;
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Address  $address
     * @return \Illuminate\Http\Response
     */
    public function changepassword()
    {
      $usermail=request('usermail');
      $password=request('password');
      $bcryptpassword=bcrypt($password);
      User::where('email', '=', $usermail)->update([
        'password' => $bcryptpassword,
      ]);
       return \Redirect::back()->withSuccess( 'Password has been changed Successfully' );
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Address  $address
     * @return \Illuminate\Http\Response
     */
    public function edit(Address $address)
    {
        //
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Address  $address
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Address $address)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Address  $address
     * @return \Illuminate\Http\Response
     */
}
