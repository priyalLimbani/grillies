<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use App\Vendor;
use App\VendorItem;
use Illuminate\Http\Request;
class VendorItemController extends Controller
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
  public function index(Request $request)
  {
    Validator::make($request->all(), [
      'vendor_id' => 'required|integer',
    ])->validate();
    $vendor_id = $request->get('vendor_id', null);
    $items = VendorItem::where('vendor_id', $vendor_id)->get();
    return response()->json($items);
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
   * @param  \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    Validator::make($request->all(), [
      'vendor_id' => 'required|integer',
      'name' => 'required',
      'unit' => 'required',
      'avg_price' => 'required|numeric',
    ])->validate();
    $item = VendorItem::create($request->all());
    return response()->json($item, 201);
  }
  /**
   * Display the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $item = VendorItem::findOrFail($id);
    return response()->json($item);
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
      'vendor_id' => 'required|integer',
      'name' => 'required',
      'unit' => 'required',
      'avg_price' => 'required|numeric',
    ])->validate();
    $item = VendorItem::findOrFail($id);
    $item->fill($request->all());
    $item->save();
    return response()->json($item);
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    $item = VendorItem::findOrFail($id);
    $item->delete();
    return response()->json(null, 204);
  }
}
