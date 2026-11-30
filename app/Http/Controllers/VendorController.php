<?php
namespace App\Http\Controllers;
use App\VendorRestaurant;
use http\Env\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\RestaurantLocation;
use App\Vendor;
class VendorController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function __construct()
  {
       $this->middleware('auth');
  }
  public function index()
  {
    $vendors = Vendor::orderBy('name')->simplePaginate(10);
//    dd($vendors);
    return view('super.vendor.index', compact('vendors'));
  }
  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    $locations = RestaurantLocation::all();
    return view('super.vendor.create', compact('locations'));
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
      'name' => 'required',
      'phone' => 'nullable',
      'email' => 'nullable|email',
      'address' => 'nullable',
      'restaurants' => 'required',
    ])->validate();
    $vendor = Vendor::create($request->all());
    $restaurants = $request->get('restaurants', []);
    foreach ($restaurants as $restaurant){
      $vendor->restaurants()->create([
        'restaurant_id'=> $restaurant,
        'vendor_id' => $vendor->id
      ]);
    }
    return redirect(route('vendors.index'));
  }
  /**
   * Display the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $locations = RestaurantLocation::all();
    $vendor = Vendor::with(['restaurants', 'restaurants.restaurant'])->findOrFail($id);
//    dd($vendor->restaurants);
    return view('super.vendor.show', compact('vendor', 'locations'));
  }
  /**
   * Show the form for editing the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    //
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
      'name' => 'required',
      'phone' => 'nullable',
      'email' => 'nullable|email',
      'address' => 'nullable',
      'locations' => 'required',
    ])->validate();
    $vendor = Vendor::findOrFail($id);
    $vendor->fill($request->all());
    $vendor->save();
    $restaurants = $request->get('locations', []);
    $locations = VendorRestaurant::where('vendor_id', $id)->pluck('restaurant_id')->toArray();
//    dd($locations);
    $for_delete = VendorRestaurant::where('vendor_id', $id)
      ->whereNotIn('restaurant_id', $restaurants)->get();
    foreach ($for_delete As $restaurant){
      $restaurant->delete();
    }
    foreach ($restaurants as $restaurant){
      if(!in_array($restaurant, $locations)){
        $vendor->restaurants()->create([
          'restaurant_id'=> $restaurant,
          'vendor_id' => $id
        ]);
      }
    }
    return response()->json($vendor);
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    $vendor = Vendor::findOrFail($id);
    $vendor->delete();
    return redirect(route('vendors.index'));
  }
}
