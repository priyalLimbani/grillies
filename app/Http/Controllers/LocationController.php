<?php
namespace App\Http\Controllers;
use App\VendorRestaurant;
use Illuminate\Http\Request;
use App\RestaurantLocation;
use App\OpenClose;
use App\User;
use Illuminate\Support\Facades\Validator;
class LocationController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $locations = RestaurantLocation::all();
    return view('super.locations', compact('locations'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    Validator::make($request->all(), [
      'shortname' => 'required|string',
      'fullname' => 'required|string',
      'email' => 'required|email',
      'phone' => 'nullable',
      'ctip' => 'required',
    ])->validate();
    $restaurant = RestaurantLocation::create($request->all());
    OpenClose::create(array(
      'restaurant_id'=> $restaurant->id,
      'open'=> '0',
      'reason'=> 'Sorry, We don\'t do delivery for this location',
      'delivery_close'=>'1',
      'pickup_close'=>'1',
    ));
    return redirect(route('locations.index'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    Validator::make($request->all(), [
      'shortname' => 'required|string',
      'fullname' => 'required|string',
      'email' => 'required|email',
      'phone' => 'nullable',
      'ctip' => 'required',
    ])->validate();
    $restaurant = RestaurantLocation::findOrFail($id);
    $restaurant->fill($request->all());
    $restaurant->save();
    return redirect(route('locations.index'));
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    $restaurant = RestaurantLocation::findOrFail($id);
    $restaurant->delete();
    return redirect(route('locations.index'));
  }
}
