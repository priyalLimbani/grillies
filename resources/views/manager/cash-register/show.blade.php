@extends('layouts.manager.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Cash register: <span>{{$restaurant_data->shortname}}</span></h2>
      <small>{{$restaurant_data->fullname}}</small>
    @endsection

    @section('maincontent')
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container" id="app_cash_register">
        @if($opening)
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <h3>Cash register for ({{$date->toFormattedDateString()}}) : {{$opening->status}} - Done
                  by: {{$opening->done_by}}</h3>
              </div>
              <div class="col-xs-12">
                <h4>Denomination</h4>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$100</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_100}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$50</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_50}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$20</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_20}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$10</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_10}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$5</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_5}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$2</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_2}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$1</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_1}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.25</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_025}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.10</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_010}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.05</label>
                <input type="number" class="form-control" min="0" value="{{$opening->b_005}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Total</label>
                <input type="text" class="form-control" value="{{$opening->total}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Till</label>
                <input type="text" class="form-control" value="{{$opening->till}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Web</label>
                <input type="text" class="form-control" value="{{$opening->cash_web}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Instore</label>
                <input type="text" class="form-control" value="{{$opening->cash_instore}}" disabled>
              </div>
              @foreach($opening->cash_providers as $key => $value)
                <div class="form-group col-xs-4 col-md-3 col-lg-2">
                  <label>{{$key}} (Cash)</label>
                  <input type="text" class="form-control" placeholder="Amount" value="{{$value}}"
                          readonly>
                </div>
              @endforeach
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Expense</label>
                <input type="text" class="form-control" value="{{$opening->cash_expense}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Difference</label>
                <input type="text" class="form-control @if($opening->difference == 0) bg-success @elseif($opening->difference < 0) bg-danger @else bg-warning @endif"
                       value="{{$opening->difference}}" disabled>
              </div>
              <div class="col-xs-12">
                <hr>
              </div>
            </div>
          </div>
        @endif

        @if($evening)
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <h3>Cash register for ({{$date->toFormattedDateString()}}) : {{$evening->status}} - Done
                  by: {{$evening->done_by}}</h3>
              </div>
              <div class="col-xs-12">
                <h4>Denomination</h4>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$100</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_100}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$50</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_50}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$20</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_20}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$10</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_10}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$5</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_5}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$2</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_2}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$1</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_1}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.25</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_025}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.10</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_010}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.05</label>
                <input type="number" class="form-control" min="0" value="{{$evening->b_005}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Total</label>
                <input type="text" class="form-control" value="{{$evening->total}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Till</label>
                <input type="text" class="form-control" value="{{$evening->till}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Web</label>
                <input type="text" class="form-control" value="{{$evening->cash_web}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Instore</label>
                <input type="text" class="form-control" value="{{$evening->cash_instore}}" disabled>
              </div>
              @foreach($evening->cash_providers as $key => $value)
                <div class="form-group col-xs-4 col-md-3 col-lg-2">
                  <label>{{$key}} (Cash)</label>
                  <input type="text" class="form-control" placeholder="Amount" value="{{$value}}"
                         readonly>
                </div>
              @endforeach
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Expense</label>
                <input type="text" class="form-control" value="{{$evening->cash_expense}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Difference</label>
                <input type="text" class="form-control @if($evening->difference == 0) bg-success @elseif($evening->difference < 0) bg-danger @else bg-warning @endif"
                       value="{{$evening->difference}}" disabled>
              </div>
              <div class="col-xs-12">
                <hr>
              </div>
            </div>
          </div>
        @endif

        @if($closing)
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <h3>Cash register for ({{$date->toFormattedDateString()}}) : {{$closing->status}} - Done
                  by: {{$closing->done_by}}</h3>
              </div>
              <div class="col-xs-12">
                <h4>Denomination</h4>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$100</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_100}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$50</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_50}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$20</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_20}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$10</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_10}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$5</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_5}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$2</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_2}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$1</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_1}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.25</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_025}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.10</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_010}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$0.05</label>
                <input type="number" class="form-control" min="0" value="{{$closing->b_005}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Total</label>
                <input type="text" class="form-control" value="{{$closing->total}}" disabled>
              </div>
              <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                <label>$Till</label>
                <input type="text" class="form-control" value="{{$closing->till}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Web</label>
                <input type="text" class="form-control" value="{{$closing->cash_web}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Instore</label>
                <input type="text" class="form-control" value="{{$closing->cash_instore}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Expense</label>
                <input type="text" class="form-control" value="{{$closing->cash_expense}}" disabled>
              </div>
              <div class="form-group col-xs-4 col-sm-3 col-lg-2">
                <label>Cash Difference</label>
                <input type="text" class="form-control @if($closing->difference == 0) bg-success @elseif($closing->difference < 0) bg-danger @else bg-warning @endif"
                       value="{{$closing->difference}}" disabled>
              </div>
              <div class="col-xs-12">
                <hr>
              </div>
            </div>
          </div>
        @endif
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <a class="btn btn-primary" href="{{route('cash-register.index', ['restaurant' => $restaurant_data->id])}}">Back</a>
              </div>
            </div>
          </div>
      </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@endsection
