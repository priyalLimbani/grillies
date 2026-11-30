<?php
namespace App\Http\Controllers;
use App\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\FoodService;
use App\OrderSummary;
use App\Statement;
use App\RestaurantLocation;
class StatementController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index($restaurant)
  {
    if (\Auth::user()->role == 'manager') {
      $restaurant_id = \Auth::user()->locations->first()->id;
    } else {
      $restaurant_id = $restaurant;
    }
    $olddateshouldbe = date("Y-m-d H:i:s", strtotime('-24 hours'));
    
    $restaurant_data = RestaurantLocation::findOrFail($restaurant_id);
    $o_wb = 0;
    $c_wb = 0;
    $f_ex = 0;
    $providers_online = FoodService::where('online', true)->get();
    $providers_cash = FoodService::where('cash', true)->get();
    $statements = Statement::where('restaurant_id', $restaurant_id)->get();
    // dd($statements);
    $today = Carbon::today();
    $tomorrow = Carbon::today()->addDay();
    $total = Statement::where('restaurant_id', $restaurant_id)->where('date', $today)->count();
    if ($total == 0) {
      $o_wb = OrderSummary::where('restaurant_id', $restaurant_id)
        ->whereBetween('created_at', [$today, $tomorrow])
        ->where('order_status', 'delivered')
        ->where('payment_mode', 'Online')->sum('grand_total');
      $c_wb = OrderSummary::where('restaurant_id', $restaurant_id)
        ->whereBetween('created_at', [$today, $tomorrow])
        ->where('order_status', 'delivered')
        ->whereIn('payment_mode', ['Cash', 'SwipeCard'])->sum('grand_total');
      $f_ex = Expense::where('restaurant_id', $restaurant)
        ->where('status', 'Received')
        ->where('payment_type', 'Cash')
        ->whereBetween('shipping_date', [$today, $tomorrow])->sum('amount');
      }
    $statement = Statement::where('restaurant_id', $restaurant_id)->latest()->get();
    if($statement->count()>0){
      $min_date=$statement[0]->added_at->addDays(1)->format('Y-m-d');
    }
    else{
      $min_date="2017-01-01";
    }
    $today = $today->toDateString();
    return view('/manager.statement.index', compact('statements', 'today','min_date',
      'providers_online', 'providers_cash', 'restaurant_id', 'total', 'o_wb', 'c_wb', 'f_ex', 'restaurant_data'));
  }
  public function super($restaurant=1)
  {
    $restaurant_id = 1;
    $statements = Statement::with('restaurant')->get();
    $locations = RestaurantLocation::all();
    $restaurant_data = RestaurantLocation::findOrFail($restaurant_id);
    $o_wb = 0;
    $c_wb = 0;
    $f_ex = 0;
    $providers_online = FoodService::where('online', true)->get();
    $providers_cash = FoodService::where('cash', true)->get();
    $statements = Statement::where('restaurant_id', $restaurant_id)->orderBy('date')->get();
    //dd($statements);
    $today = Carbon::today();
    $tomorrow = Carbon::today()->addDay();
    $total = Statement::where('restaurant_id', $restaurant_id)->count();
    if ($total == 0) {
      $o_wb = OrderSummary::where('restaurant_id', $restaurant_id)
        ->whereBetween('created_at', [$today, $tomorrow])
        ->where('order_status', 'delivered')
        ->where('payment_mode', 'Online')->sum('grand_total');

      $c_wb = OrderSummary::where('restaurant_id', $restaurant_id)
        ->whereBetween('created_at', [$today, $tomorrow])
        ->where('order_status', 'delivered')
        ->whereIn('payment_mode', ['Cash', 'SwipeCard'])->sum('grand_total');
      $f_ex = Expense::where('restaurant_id', $restaurant)
        ->where('status', 'Received')
        ->where('payment_type', 'Cash')
        ->whereBetween('shipping_date', [$today, $tomorrow])->sum('amount');
    }
    $today = $today->toDateString();
    //dd()
    // return view('/manager.statement.super', compact('statements', 'locations'));
    return view('/manager.statement.super', compact('statements', 'today',
    'providers_online', 'providers_cash', 'restaurant_id', 'total', 'o_wb', 'c_wb', 'f_ex', 'restaurant_data','locations'));
  }
  public function filter(Request $request)
  {
    $olddateshouldbe = date("Y-m-d H:i:s", strtotime('-24 hours'));
    // $q = Statement::with('restaurant')->where('added_at','>=',$olddateshouldbe);
    $q = Statement::with('restaurant');
    // dd($statements);
    $restaurant_id = $request->get('restaurant_id', 0);
    $date_start = $request->get('date_start', '');
    $date_end = $request->get('date_end', '');
    $date_type = $request->get('date_type', 1);
    $today = Carbon::today();
    $tomorrow = Carbon::today()->addDay();
    if ($restaurant_id != 0) {
      $q = $q->where('restaurant_id', $restaurant_id);
    }
    if ($date_type == 1) {
      $q = $q->where('added_at','>=',$olddateshouldbe);
    }
    if ($date_type == 2) {
      $today->setDate($today->year, $today->month, 1);
      $q = $q->whereBetween('date', [$today, $tomorrow]);
    }
    if ($date_type == 3) {
      $q = $q->whereBetween('date', [$date_start, $date_end . ' 23:59:59']);
    }
    $statements = $q->orderBy('date','DESC')->paginate();
    return response()->json($statements);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, $restaurant)
  {
//    dd($request->all());
    Validator::make($request->all(), [
      'date' => 'required|date',
      'restaurant_id' => 'required',
      'o_wb' => 'required|numeric',
      'o_total' => 'required|numeric',
      'c_wb' => 'required|numeric',
      'c_pos' => 'required|numeric',
      'c_total' => 'required|numeric',
      'f_db' => 'required|numeric',
      'f_dt' => 'required|numeric',
      'f_ex' => 'required|numeric',
      'f_ec' => 'required|numeric',
      'f_total' => 'required|numeric',
      't_cit' => 'required|numeric',
      't_short' => 'required|numeric',
      't_actual' => 'required|numeric',
    ])->validate();
    $providers = [];
    foreach ($_POST as $key => $value) {
      if (strpos($key, 'prov_') === 0) {
        // value starts with book_
        // array_push($providers, [$key => $value]);
        $providers[$key]= $value;
      }
    }
    $statement_exist=Statement::where('date',$request->date)->where('restaurant_id',$request->restaurant_id)->exists();
    if($statement_exist){
      $timestamp=Statement::where('date',$request->date)->where('restaurant_id',$request->restaurant_id)->first()->added_at;
      Statement::where('date',$request->date)->where('restaurant_id',$request->restaurant_id)->delete();
    }
    else{
      $timestamp=date("Y-m-d H:i:s");
    }
    $statement = new Statement;
    $statement->fill($request->all());
    $statement->c_sd = 0;
    $statement->providers = json_encode($providers);
    $statement->added_at = $timestamp;
    $statement->save();
    // return redirect(route('statements.index', ['restaurant' => $restaurant]));
    return back();
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request $request
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $restaurant, $statement)
  {
    Validator::make($request->all(), [
      'date' => 'required|date',
      'restaurant_id' => 'required',
      'o_wb' => 'required|numeric',
      'o_total' => 'required|numeric',
      'c_wb' => 'required|numeric',
      'c_pos' => 'required|numeric',
      'c_total' => 'required|numeric',
      'f_db' => 'required|numeric',
      'f_dt' => 'required|numeric',
      'f_ex' => 'required|numeric',
      'f_ec' => 'required|numeric',
      'f_total' => 'required|numeric',
      't_cit' => 'required|numeric',
      't_short' => 'required|numeric',
      't_actual' => 'required|numeric',
    ])->validate();
    $providers = [];
    foreach ($_POST as $key => $value) {
      if (strpos($key, 'prov_') === 0) {
        // value starts with book_
        // array_push($providers, [$key => $value]);
        $providers[$key]= $value;
      }
    }
    Statement::where('date',$request->date)->where('restaurant_id',$ewquest->restaurant_id)->delete();
    // dd($providers);
    $statement = new Statement;
    $statement->fill($request->all());
    $statement->c_sd = 0;
    $statement->providers = json_encode($providers);
    $statement->save();
    return redirect(route('statements.index', ['restaurant' => $restaurant]));
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $statement
   * @return \Illuminate\Http\Response
   */
  public function destroy($restaurant, $statement)
  {

  }
  public function deletestatement(Request $request)
  {
    Statement::destroy($request->id);
  }
  public function exportCSV(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'date_type' => 'nullable|in:1,2,3',
      'date_start' => 'nullable|date',
      'date_end' => 'nullable|date',
    ]);
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $q = Statement::where('restaurant_id', $restaurant);
    $date_start = $request->get('date_start', '');
    $date_end = $request->get('date_end', '');
    $date_type = $request->get('date_type', 1);
    $today = Carbon::today();
    $tomorrow = Carbon::today()->addDay();
    if ($date_type == 1) {
      $q = $q->whereBetween('date', [$today, $tomorrow]);
    }
    if ($date_type == 2) {
      $today->setDate($today->year, $today->month, 1);
      $q = $q->whereBetween('date', [$today, $tomorrow]);
    }
    if ($date_type == 3) {
      $q = $q->whereBetween('date', [$date_start, $date_end . ' 23:59:59']);
    }
    $statements = $q->orderBy('date')->get();
    $headers = array(
      "Content-type" => "text/csv",
      "Content-Disposition" => "attachment; filename=statements-$restaurant_data->shortname.csv",
      "Pragma" => "no-cache",
      "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
      "Expires" => "0"
    );
    $columns = array('Date', 'O WB','O Total', 'C WB', 'C POS', 'C Total', 'F DB', 'F DT', 'F EX', 'F EC', 'F Total',
      'T CIT', 'T Short', 'T Actual');
    $callback = function () use ($statements, $columns) {
      $file = fopen('php://output', 'w');
      fputcsv($file, $columns);
      foreach ($statements as $statement) {
        fputcsv($file, array(
          $statement->date,
          $statement->o_wb,
          $statement->o_total,
          $statement->c_wb,
          $statement->c_pos,
          $statement->c_total,
          $statement->f_db,
          $statement->f_dt,
          $statement->f_ex,
          $statement->f_ec,
          $statement->f_total,
          $statement->t_cit,
          $statement->t_short,
          $statement->t_actual,
        ));
      }
      fclose($file);
    };
    return response()->stream($callback, 200, $headers);
  }
}
