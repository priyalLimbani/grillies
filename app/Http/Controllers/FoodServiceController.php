<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\FoodService;
class FoodServiceController extends Controller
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
      $food_services = FoodService::all();
      return view('super.food_services', compact('food_services'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      Validator::make($request->all(), [
        'name' => 'required|string',
        'description' => 'nullable|string',
        'phone' => 'nullable|string',
        'website' => 'nullable',
      ])->validate();
      FoodService::create($request->all());
      return redirect(route('food_services.index'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
      Validator::make($request->all(), [
        'name' => 'required|string',
        'description' => 'nullable|string',
        'phone' => 'nullable|string',
        'website' => 'nullable',
      ])->validate();
      $food_service = FoodService::findOrFail($id);
      $food_service->fill($request->all());
      $food_service->save();
      return redirect(route('food_services.index'));
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      $food_service = FoodService::findOrFail($id);
      $food_service->delete();
      return redirect(route('food_services.index'));
    }
}
