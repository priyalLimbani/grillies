<?php
namespace App\Http\Controllers;
use App\Expense;
use App\ExpenseDetail;
use App\RestaurantLocation;
use App\Vendor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderVendor;
use GuzzleHttp;

class ExpenseController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'status' => 'nullable|in:Pending,Received,Canceled',
      'date' => 'nullable|date',
      'search' => 'nullable',
    ]);
    $status = $request->get('status', null);
    $search = $request->get('search', null);
    $cheque_date = $request->get('cheque_date', null);
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $query = Expense::with('vendor')->where('restaurant_id', $restaurant);
    if ($status) {
      $query = $query->where('status', $status);
    }
    if ($cheque_date) {
      $query = $query->where('cheque_date', $cheque_date);
    }
    if ($search) {
      $query = $query->Where('invoice', 'like', '%' . $search . '%')->orWhereHas('vendor', function ($q) use ($search) {
        $q->where('name', 'like', '%' . $search . '%');
      });
    }
    $expenses = $query->orderByDesc('created_at')->simplePaginate(10);
    return view('manager.expenses.index', compact('restaurant_data', 'expenses', 'status', 'search',
      'cheque_date'));
  }
  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create($restaurant)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $vendors = Vendor::whereHas('restaurants', function ($query) use ($restaurant) {
      $query->where('restaurant_id', $restaurant);
    })->orderBy('name')->get();
//    dd($vendors);
    return view('manager.expenses.create', compact('restaurant_data', 'vendors'));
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
      'vendor_id' => 'required|integer',
      'total' => 'required|numeric',
      'items' => 'required|json',
    ])->validate();
    $vendor = Vendor::findOrFail($request->get('vendor_id'));
    $items = json_decode($request->get('items'));
    $total = $request->get('total');
    $vendor_id = $request->get('vendor_id');
    $expense = new Expense();
    $expense->vendor_id = $request->get('vendor_id');
    $expense->total_estimated = $request->get('total');
    $expense->restaurant_id = $restaurant;
    $expense->save();
    foreach ($items as $item) {
      $expense_detail = new ExpenseDetail();
      $expense_detail->expense_id = $expense->id;
      $expense_detail->item_id = $item->item_id;
      $expense_detail->quantity = $item->quantity;
      $expense_detail->unit_value = $item->unit_value;
      $expense_detail->total_value = $item->total_value;
      $expense_detail->save();
    }
    return redirect(route('expenses.index', ['restaurant' => $restaurant]));
  }
  /**
   * Display the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function show($restaurant, $id)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $expense = Expense::with(['details', 'vendor', 'details.item'])->findOrFail($id);
    return view('manager.expenses.show', compact('restaurant_data', 'expense'));
  }
  /**
   * Show the form for editing the specified resource.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function edit($restaurant, $id)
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
  public function update(Request $request, $restaurant, $id)
  {
    Validator::make($request->all(), [
      'status' => 'required|in:Pending,Received,Canceled',
      'total' => 'required|numeric',
      'items_json' => 'required|json',
    ]);
    if ($request->status === 'Received') {
      Validator::make($request->all(), [
        'vendor_id' => 'required|integer',
        'invoice' => 'required',
        'type' => 'required',
        'payment_status' => 'required',
        'amount' => 'required|numeric',
      ])->validate();
    }
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $expense = Expense::findOrFail($id);
    $expense->fill($request->all());
    $expense->total_estimated = $request->get('total');
    $expense->save();
    $items = json_decode($request->get('items_json'));
    $no_delete = array_pluck($items, 'id');
    $expenses = ExpenseDetail::where('expense_id', $id)->whereNotIn('id', $no_delete)->get();
    foreach ($expenses as $element){
      $element->delete();
    }
    foreach ($items as $item) {
      if ($item->id == null) {
        $expense_detail = new ExpenseDetail();
      } else {
        $expense_detail = ExpenseDetail::find($item->id);
      }
      $expense_detail->expense_id = $expense->id;
      $expense_detail->item_id = $item->item_id;
      $expense_detail->quantity = $item->quantity;
      $expense_detail->unit_value = $item->unit_value;
      $expense_detail->total_value = $item->total_value;
      $expense_detail->save();
    }
    return response()->json(['msg' => 'The order has been updated', 'status' => 'success']);
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($restaurant, $id)
  {
    //
  }
  public function sendPreOrderEmail($restaurant, $id)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $expense = Expense::with(['details', 'vendor', 'details.item'])->findOrFail($id);
//    return response()->json($expense);
    if ($expense->vendor->email) {
      Mail::to($expense->vendor->email)->send(new OrderVendor($expense, $restaurant_data));
      return response()->json(['msg' => 'The email has been sent correctly', 'status' => 'success']);
    } else {
      return response()->json(['msg' => 'The vendor has no registered mail', 'status' => 'error']);
    }
//    return response()->json(['msg' => 'The email has not been sent', 'status' => 'error']);
  }
  public function sendPreOrderSMS($restaurant, $id)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $expense = Expense::with(['details', 'vendor', 'details.item'])->findOrFail($id);
//    return response()->json($expense);
    if ($expense->vendor->phone && env('API_SMS')) {
      $client = new GuzzleHttp\Client();
      $phone = str_replace('+', '', $expense->vendor->phone);
      $phone = str_replace(' ', '', $phone);
      $phone = str_replace('-', '', $phone);
      $headers = [
        'content-type' => 'application/json',
        'authkey' => env('API_SMS')
      ];
      $message = view('mail.sms-vendor', ['order' => $expense, 'restaurant' => $restaurant_data])->render();
      $body = [
        "sender" => "GRILLI",
        "route" => "4",
        "country" => "0",
        "sms" => [
          [
            "message" => $message,
            "to" => [$phone]
          ]
        ]
      ];
      $request = new GuzzleHttp\Psr7\Request('POST', 'https://api.msg91.com/api/v2/sendsms?country=0',
        $headers, json_encode($body));
      $response = $client->send($request);
      $result = $response->getBody();
      return response()->json(['msg' => 'SMS send '.$result, 'status' => 'success']);
    } else {
      return response()->json(['msg' => 'The vendor has no registered phone', 'status' => 'error']);
    }
//    return response()->json(['msg' => 'The email has not been sent', 'status' => 'error']);
  }
  public function cancelOrder($restaurant, $id)
  {
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $expense = Expense::findOrFail($id);
    $expense->status = 'Canceled';
    $expense->save();
    return redirect(route('expenses.index', ['restaurant' => $restaurant]));
  }
  public function exportCSV(Request $request, $restaurant)
  {
    Validator::make($request->all(), [
      'status' => 'nullable|in:Pending,Received,Canceled',
      'date' => 'nullable|date',
      'search' => 'nullable',
    ]);
    $status = $request->get('status', null);
    $search = $request->get('search', null);
    $cheque_date = $request->get('cheque_date', null);
    $restaurant_data = RestaurantLocation::findOrFail($restaurant);
    $query = Expense::with('vendor')->where('restaurant_id', $restaurant);
    if ($status) {
      $query = $query->where('status', $status);
    }
    if ($cheque_date) {
      $query = $query->where('cheque_date', $cheque_date);
    }
    if ($search) {
      $query = $query->Where('invoice', 'like', '%' . $search . '%')->orWhereHas('vendor', function ($q) use ($search) {
        $q->where('name', 'like', '%' . $search . '%');
      });
    }
    $expenses = $query->orderByDesc('created_at')->get();
    $headers = array(
      "Content-type" => "text/csv",
      "Content-Disposition" => "attachment; filename=expenses-$restaurant_data->shortname.csv",
      "Pragma" => "no-cache",
      "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
      "Expires" => "0"
    );
    $columns = array(
      'Vendor', 'Status', 'Amount', 'Invoice', 'Type', 'Shipping',
      'Payment Status', 'Payment Type',
      'Cheque', 'Cheque Status', 'Cheque Date', 'Notes', 'Created');
    $callback = function () use ($expenses, $columns) {
      $file = fopen('php://output', 'w');
      fputcsv($file, $columns);
      foreach ($expenses as $order) {
        $amount = $order->status == 'Pending' ? $order->total_estimated : $order->amount;
        $items = '';
        fputcsv($file, array(
          $order->vendor->name,
          $order->status,
          $amount,
          $order->invoice,
          $order->type,
          $order->shipping_date,
          $order->payment_status,
          $order->payment_type,
          $order->cheque_nro,
          $order->cheque_status,
          $order->cheque_date,
          $order->notes,
          $order->created_at,
        ));
      }
      fclose($file);
    };
    return response()->stream($callback, 200, $headers);
  }
}
