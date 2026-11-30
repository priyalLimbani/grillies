<?php
namespace App\Http\Controllers;
use App\Expense;
use App\FoodService;
use App\OrderSummary;
use Illuminate\Http\Request;
use App\Employee;
use App\RestaurantLocation;
use App\CashRegister;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class CashResgisterController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'status' => 'nullable|in:Opening,Evening,Closing',
      'from_date' => 'nullable|date',
      'to_date' => 'nullable|date',
    ]);
    $status = $request->get('status', null);
    $from_date = $request->get('from_date', null);
    $to_date = $request->get('to_date', null);
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $query = CashRegister::where('restaurant_id', $restaurant);
    if ($status) {
      $query = $query->where('status', $status);
    }
    if ($from_date) {
      $query = $query->where('date', '>=', $from_date);
    }
    if ($to_date) {
      $query = $query->where('date', '<=', $to_date);
    }
    $registers = $query->orderByDesc('date')->simplePaginate(10);
//    dd($registers);
    return view('manager.cash-register.index', compact('restaurant_data', 'registers',
      'status', 'from_date', 'to_date'));
  }
  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create($restaurant)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    // $employees = Employee::where('restaurant_id', $restaurant)->get();
  
    $employees_ids=\DB::table('employee_restaurant_location')->where('restaurant_location_id',$restaurant)->get(['employee_id'])->pluck('employee_id')->toArray();
    $employees = Employee::whereIn('id',$employees_ids)->get();
    
    $providers_cash = FoodService::where('cash', true)->get();
    $query = CashRegister::where('restaurant_id', $restaurant);
    $today = Carbon::today();
    $opening = null;
    $evening = null;
    $closing = null;
    $cr = new CashRegister();
    $cr->b_100 = 0;
    $cr->b_50 = 0;
    $cr->b_20 = 0;
    $cr->b_10 = 0;
    $cr->b_5 = 0;
    $cr->b_2 = 0;
    $cr->b_1 = 0;
    $cr->b_025 = 0;
    $cr->b_010 = 0;
    $cr->b_005 = 0;
    $cr->total = 0;
    $cr->till = 250;
    $cr->cash_web = 0;
    $cr->cash_instore = 0;
    $cr->cash_expense = 0;
    $cr->difference = 0;
    $cr->done_by = '';
    $date = Carbon::today();
    $status = 'Opening';
    $cr->status = $status;
    if ($query->count() == 0) {
      $cr->date = $date->toDateString();
      $last = null;
    } else {
      $last = $query->orderByDesc('created_at')->first();
      if ($last->status == 'Closing') {
        if ($last->date == $today->toDateString()) {
          $cr = null;
          $registers = CashRegister::where('restaurant_id', $restaurant)->where('date', $last->date)->get();
          foreach ($registers as $register) {
            if ($register->status == 'Opening') {
              $opening = $register;
              $opening->cash_providers = json_decode($opening->cash_providers);
            } elseif ($register->status == 'Evening') {
              $evening = $register;
              $evening->cash_providers = json_decode($evening->cash_providers);
            } elseif ($register->status == 'Closing') {
              $closing = $register;
              $closing->cash_providers = json_decode($closing->cash_providers);
            }
          }
        } else {
          $cr->status = 'Opening';
          $cr->date = $today->toDateString();
        }
        $last = null;
      } else {
        $date = new Carbon($last->date);
        $cr->date = $date->toDateString();
        $registers = CashRegister::where('restaurant_id', $restaurant)->where('date', $last->date)->get();
        if ($registers->count() > 2) {
          if ($date == $today) {
            $cr = null;
            $date = $today;
          } else {
            $cr->status = 'Opening';
            $cr->date = $today->toDateString();
            $date = $today;
          }
        } else {
          $status = $registers->count() == 1 ? 'Evening' : 'Closing';
          $cr->status = $status;
          foreach ($registers as $register) {
            if ($register->status == 'Opening') {
              $opening = $register;
              $opening->cash_providers = json_decode($opening->cash_providers);
            } elseif ($register->status == 'Evening') {
              $evening = $register;
              $evening->cash_providers = json_decode($evening->cash_providers);
            }
          }
        }
      }
    }
    if ($status == 'Evening') {
      $cr->cash_web = OrderSummary::where('restaurant_id', $restaurant)
        ->where('order_status', '!=', 'cancelled')
        ->where('payment_mode', 'Cash')
        ->where('payment_status', 'paid')
        ->where('created_at', '>', $opening->created_at)->sum('grand_total');
      $cr->cash_expense = Expense::where('restaurant_id', $restaurant)
        ->where('status', 'Received')
        ->where('payment_type', 'Cash')
        ->where('shipping_date', '>', $opening->created_at)->sum('amount');
    } elseif ($status == 'Closing') {
      $cr->cash_web = OrderSummary::where('restaurant_id', $restaurant)
        ->where('order_status', '!=', 'cancelled')
        ->where('payment_mode', 'Cash')
        ->where('payment_status', 'paid')
        ->where('created_at', '>', $evening->created_at)->sum('grand_total');
      $cr->cash_expense = Expense::where('restaurant_id', $restaurant)
        ->where('status', 'Received')
        ->where('payment_type', 'Cash')
        ->where('shipping_date', '>', $evening->created_at)->sum('amount');
    }
    return view('manager.cash-register.create', compact('restaurant_data', 'date', 'status',
      'employees', 'opening', 'evening', 'closing', 'cr', 'providers_cash'));
  }
  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'date' => 'required|date',
      'restaurant_id' => 'required|integer',
      'done_by' => 'required|string',
      'status' => 'required|string',
      'b_100' => 'required|integer',
      'b_50' => 'required|integer',
      'b_20' => 'required|integer',
      'b_10' => 'required|integer',
      'b_5' => 'required|integer',
      'b_2' => 'required|integer',
      'b_1' => 'required|integer',
      'b_025' => 'required|integer',
      'b_010' => 'required|integer',
      'b_005' => 'required|integer',
      'total' => 'required|numeric',
      'till' => 'required|numeric',
      'cash_web' => 'required|numeric',
      'cash_instore' => 'required|numeric',
      'cash_expense' => 'required|numeric',
    ])->validate();
    $providers = [];
    foreach ($_POST as $key => $value) {
      if (strpos($key, 'prov_') === 0) {
        $providers[$key] = $value;
      }
    }
    if(isset($request->cash_difference)){
       if($request->cash_difference != ''){
         $difference=$request->cash_difference;
       }
        //$difference=0;
    }else{
      $difference=0;
    }
      $request->merge([
        'difference' => $difference,
      ]);
   //dd($difference);
   //dd($request->all());
    $cash_register = new CashRegister();
    //dd($cash_register);
    $cash_register->fill($request->all());
    if ($cash_register->status == 'Opening') {
      $cash_register->difference = 0;
    }
    $cash_register->cash_providers = json_encode($providers);
    $cash_register->save();
    return redirect(route('cash-register.index', ['restaurant' => $restaurant]));
  }
  /**
   * Display the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function show($restaurant, $date)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $date = new Carbon($date);
    $opening = null;
    $evening = null;
    $closing = null;
    $registers = CashRegister::where('restaurant_id', $restaurant)->where('date', $date)->get();
    foreach ($registers as $register) {
      if ($register->status == 'Opening') {
        $opening = $register;
        $opening->cash_providers = json_decode($opening->cash_providers);
      } elseif ($register->status == 'Evening') {
        $evening = $register;
        $evening->cash_providers = json_decode($evening->cash_providers);
      } elseif ($register->status == 'Closing') {
        $closing = $register;
        $closing->cash_providers = json_decode($closing->cash_providers);
      }
    }
    return view('manager.cash-register.show', compact('restaurant_data', 'date',
      'opening', 'evening', 'closing'));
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
    //
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    //
  }
  public function exportCSV(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'status' => 'nullable|in:Opening,Evening,Closing',
      'from_date' => 'nullable|date',
      'to_date' => 'nullable|date',
    ]);
    $status = $request->get('status', null);
    $from_date = $request->get('from_date', null);
    $to_date = $request->get('to_date', null);
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $query = CashRegister::where('restaurant_id', $restaurant);
    if ($status) {
      $query = $query->where('status', $status);
    }
    if ($from_date) {
      $query = $query->where('date', '>=', $from_date);
    }
    if ($to_date) {
      $query = $query->where('date', '<=', $to_date);
    }
    $registers = $query->orderByDesc('date')->get();
    $headers = array(
      "Content-type" => "text/csv",
      "Content-Disposition" => "attachment; filename=cash-register-$restaurant_data->shortname.csv",
      "Pragma" => "no-cache",
      "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
      "Expires" => "0"
    );
    $columns = array(
      'Date', 'Status', 'b_100', 'b_50', 'b_20', 'b_10', 'b_5', 'b_2', 'b_1',
      'b_025', 'b_010', 'b_005', 'Total', 'Till', 'Cash Web', 'Cash Instore', 'Cash Expense',
      'Cash Providers', 'Difference', 'Done by');
    $callback = function () use ($registers, $columns) {
      $file = fopen('php://output', 'w');
      fputcsv($file, $columns);
      foreach ($registers as $register) {
        fputcsv($file, array(
          $register->date,
          $register->status,
          $register->b_100,
          $register->b_50,
          $register->b_20,
          $register->b_10,
          $register->b_5,
          $register->b_2,
          $register->b_1,
          $register->b_025,
          $register->b_010,
          $register->b_005,
          $register->total,
          $register->till,
          $register->cash_web,
          $register->cash_instore,
          $register->cash_expense,
          $register->cash_providers,
          $register->difference,
          $register->done_by,
        ));
      }
      fclose($file);
    };
    return response()->stream($callback, 200, $headers);
  }
}
