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

        @if($cr)
          <div class="container">
            <form action="{{route('cash-register.store', ['restaurant' => $restaurant_data->id])}}"
                  method="post" id="formCashRegister" @submit="validate()">
              {!! csrf_field() !!}
              <input type="hidden" name="restaurant_id" value="{{$restaurant_data->id}}">
              {{--<input type="hidden" name="date" value="{{$date->toDateString()}}">--}}
              {{--<input type="hidden" name="status" value="{{$status}}">--}}
              <div class="row">
                <div class="col-xs-12">
                  <h3>Cash register for ({{$date->toFormattedDateString()}}) : {{$status}}</h3>
                </div>
                <div class="form-group col-xs-6 col-sm-4">
                  <label>Date</label>
                  <input type="text" class="form-control" name="date" value="{{$cr->date}}"
                         readonly>
                </div>
                <div class="form-group col-xs-6 col-sm-4">
                  <label>Status</label>
                  <input type="text" class="form-control" name="status" value="{{$cr->status}}" readonly>
                </div>
                <div class="form-group col-xs-6 col-sm-4">
                  <label>Done by</label>
                  <select name="done_by" id="done_by" class="form-control" v-model="cr.done_by" required
                          v-validate="'required'">
                    <option value="">Select a employee</option>
                    @foreach($employees as $employee)
                      <option value="{{$employee->fullName}}">{{$employee->fullName}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-xs-12">
                  <hr>
                  <h4>Denomination</h4>
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$100</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_100" name="b_100"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$50</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_50" name="b_50"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$20</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_20" name="b_20"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$10</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_10" name="b_10"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$5</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_5" name="b_5"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$2</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_2" name="b_2"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$1</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_1" name="b_1"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$0.25</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_025" name="b_025"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$0.10</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_010" name="b_010"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$0.05</label>
                  <input type="number" class="form-control" min="0" v-model="cr.b_005" name="b_005"
                         v-validate="'required|integer'">
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$Total</label>
                  <input type="text" class="form-control" min="0" v-model="total" name="total" readonly>
                </div>
                <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                  <label>$Till</label>
                  <input type="text" class="form-control" min="0" v-model="cr.till" name="till" readonly>
                </div>
                {{--<fieldset style="display: initial" @if($status=='Opening') readonly @endif>--}}
                <div class="col-xs-12">
                  <hr>
                  <h4>Cash income</h4>
                </div>
                <div class="form-group col-xs-4 col-md-3 col-lg-2">
                  <label>Web</label>
                  <input type="text" class="form-control" min="0" v-model="cr.cash_web" name="cash_web" />
                </div>
                <div class="form-group col-xs-4 col-md-3 col-lg-2">
                  <label>Instore</label>
                  <input type="text" class="form-control" min="0" v-model="cr.cash_instore" name="cash_instore"
                         v-validate="'required|decimal:2'">
                </div>
                @foreach($providers_cash as $provider)
                  <div class="form-group col-xs-4 col-md-3 col-lg-2">
                    <label>{{$provider->name}} (Cash)</label>
                    <input type="text" class="form-control" name="prov_{{ trim(urldecode($provider->name)) }}" placeholder="Amount"
                           v-model="providers.provider_{{$provider->id}}" readonly v-validate="'required|decimal:2'">
                  </div>
                @endforeach

                <div class="form-group col-xs-4 col-md-3 col-lg-2">
                  <label>Expense</label>
                  <input type="text" class="form-control" min="0" v-model="cr.cash_expense" name="cash_expense"
                         />
                </div>
                <div class="form-group col-xs-4 col-md-3 col-lg-2"
                     :class="{'has-error': difference < 0, 'has-success': difference == 0, 'has-warning': difference > 0}">
                  <label>Difference</label>
                  <input type="number" class="form-control" min="0" v-model="difference"
                         name="cash_difference" readonly
                         :class="{'bg-danger': difference < 0, 'bg-success': difference == 0, 'bg-warning': difference > 0}">
                </div>
                {{--</fieldset>--}}
                <div class="col-xs-12 text-center">
                  <button type="submit" class="btn btn-primary" v-bind:disabled="errors.items.length !== 0">Save
                    : {{$status}}</button>
                </div>

                @if ($errors->any())
                  <div class="col-xs-12">
                    <div class="alert alert-danger">
                      <ul>
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                @endif

              </div>

            </form>
          </div><!-- /.main-container-->
        @else
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <div class="alert alert-danger" role="alert">
                  The cash register was closed. You cannot make more movements in the day
                </div>
              </div>
            </div>
          </div>
        @endif
      </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@endsection
@section('scripts')
  <script src="/js/vue.js"></script>
  <script src="/js/axios.min.js"></script>
  <script src="/js/vee-validate.min.js"></script>
  <script>
    Vue.use(VeeValidate, {
      classes: true,
      classNames: {
        valid: 'is-valid',
        invalid: 'is-invalid'
      }
    });
    $(document).ready(function () {
      var app = new Vue({
        el: '#app_cash_register',
        data: {
          cr: {!! $cr !!},
          result: null,
          providers: {
            @foreach ($providers_cash as $provider)
            provider_{{$provider->id}}: 0,
            @endforeach
            total: 0
          }
        },
        computed: {
          total: function () {
            total = Number(this.cr.b_100 * 100) + Number(this.cr.b_50 * 50) + Number(this.cr.b_20 * 20) +
              Number(this.cr.b_10 * 10) + Number(this.cr.b_5 * 5) + Number(this.cr.b_2 * 2) +
              Number(this.cr.b_1 * 1) + Number(this.cr.b_025 * 0.25) + Number(this.cr.b_010 * 0.10) +
              Number(this.cr.b_005 * 0.05);
            return total.toFixed(2)
          },
          difference: function () {
            console.log(this.cr.cash_expense);
            console.log(this.total);
            difference = (Number(this.total) + Number(this.cr.cash_expense)) - (Number(this.cr.till) +
              @foreach ($providers_cash as $provider) Number(this.providers.provider_{{$provider->id}}) + @endforeach
              Number(this.cr.cash_web) + Number(this.cr.cash_instore) );
            console.log(difference.toFixed(2));
            return difference.toFixed(2);
          }
        },
        methods: {
          validate(event) {
            this.$validator.validateAll()
              .then(success => {
                this.cr.total = this.total;
              }, error => {
                event.preventDefault();
              })
          }
        },
        filters: {},
        mounted() {
          this.cr.date = "{{$date->toDateString()}}";
        }

      })

    })
  </script>
@endsection