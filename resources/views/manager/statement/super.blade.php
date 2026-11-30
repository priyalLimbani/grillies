@extends('layouts.super.master')
@section('bannerclass')

  <div class="order-banner internalbanner">

    @endsection

    @section('bannercontent')

      <h2>Statements</h2>
    @endsection
    @section('maincontent')

      {{--<input type="hidden" id="token" value="{{ csrf_token() }}">--}}

      <div class="super-container">

        <div class="container-fluid">

          <div class="main-container" id="app_statement">
          {{--<div id="app_statement">--}}
              <form method="post" action="{{route('statements.store', ['restaurant'=>$restaurant_id])}}"
                    id="formLocation" @submit="validate()">

                {{csrf_field()}}
                <div class="col-lg-12 nopadding addlocationform dispnone">

                  <div class="row">
                    <input type="hidden" name="restaurant_id" v-model="statement.restaurant_id" value="{{$restaurant_id}}">
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" id="date" name="date" placeholder="Today" value="{{$today}}">
                      </div>
                    </div>
                    @foreach($providers_online as $provider)

                      <div class="col-md-3 col-sm-6">
                        <div class="form-group">
                          <label>{{$provider->name}} (Online)</label>
                          <input type="text" class="form-control" name="prov_online_{{trim(urldecode($provider->name))}}" placeholder="Amount" 
                                 v-model="statement.provider_{{$provider->id}}" required v-validate="'required|decimal:2'">
                          <input type="hidden" name="prov_online_{{$provider->id}}" v-model="statement.provider_{{$provider->id}}" v-validate="'required|decimal:2'" />
                        </div>
                      </div>
                    @endforeach
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="o_wb">WB (Online)</label>
<input type="text" class="form-control" id="o_wb" name="o_wb" placeholder="Website" v-model="statement.o_wb" />
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>Total (Online)</label>
                        <input type="text" class="form-control" id="o_total" name="o_total" placeholder="O Total"
                               v-model="o_total" readonly>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    @foreach($providers_cash as $provider)
                      <div class="col-md-3 col-sm-6">
                        <div class="form-group">
                          <label>{{$provider->name}} (Cash)</label>
                          <input type="text" class="form-control" name="prov_cash_{{ trim(urldecode($provider->name)) }}" placeholder="Amount"
                                 v-model="statement.c_provider_{{$provider->id}}" required v-validate="'required|decimal:2'">
                          <input type="hidden" name="prov_cash_{{$provider->id}}" v-model="statement.c_provider_{{$provider->id}}" v-validate="'required|decimal:2'">
                        </div>
                      </div>
                    @endforeach
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>WB (Cash)</label>
                        <input type="text" class="form-control" id="c_wb" name="c_wb" placeholder="Amount" v-model="statement.c_wb">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>POS</label>
                        <input type="text" class="form-control" id="c_pos" name="c_pos" placeholder="Amount"
                               v-model="statement.c_pos" required v-validate="'required|decimal:2'">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>Total (Cash)</label>
                        <input type="text" class="form-control" id="c_total" name="c_total" placeholder="Amount" readonly
                               v-model="c_total">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>DB</label>
                        <input type="text" class="form-control" id="f_db" name="f_db" placeholder="Amount"
                               v-model="statement.f_db" required v-validate="'required|decimal:2'">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>DT</label>
                        <input type="text" class="form-control" id="f_dt" name="f_dt" placeholder="Amount"
                               v-model="statement.f_dt" required v-validate="'required|decimal:2'">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>EX</label>
                        <input type="text" class="form-control" id="f_ex" name="f_ex" placeholder="Amount"
                               v-model="statement.f_ex" />
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>EC</label>
                        <input type="text" class="form-control" id="f_ec" name="f_ec" placeholder="Amount" readonly
                               v-model="f_ec">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>F Total</label>
                        <input type="text" class="form-control" id="f_total" name="f_total" placeholder="Amount" readonly
                               v-model="f_total">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>CIT</label>
                        <input type="text" class="form-control" id="t_cit" name="t_cit" placeholder="Amount"
                               v-model="statement.t_cit" required v-validate="'required|decimal:2'">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>SHORT/CTIP</label>
                        <input type="text" class="form-control" id="t_short" name="t_short" placeholder="Amount"
                               readonly v-model="t_short">
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label>Actual</label>
                        <input type="text" class="form-control" id="t_actual" name="t_actual" placeholder="Amount"
                               readonly v-model="t_actual">
                      </div>
                    </div>

                  </div>
                  <button class="btn btn-success" type="submit" style="margin-bottom: 20px"
                          v-bind:disabled="errors.items.length !== 0">Submit</button>
                </div>
              </form>
            {{--</div>--}}

            <div class="form-group form-inline pull-left superadminfilters">


              <form method="get" action="{{url('/manager/statements/filter')}}" id="formFilterStatement">

                <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot"
                        name='restaurant_id' v-model="form.restaurant_id" v-on:change="filterAPI()">
                  <option value='0' {{request('location_filter')==0?'SELECTED' : null}}>All
                    locations
                  </option>
                  @foreach($locations as $location)
                    <option
                      value='{{$location->id}}' {{request('location_filter')==$location->id?'SELECTED' : null}}>{{$location->shortname}}</option>
                  @endforeach
                </select>

                <!-- </form> -->


                <select class="form-control col-lg-4 col-md-4 col-sm-3 col-xs-3 margin-bot"
                        name='date_type' v-model="form.date_type" v-on:change="changeType()">

                  <option value='1'>Today</option>

                  <option value='0'>From beginning</option>

                  <option value='2'>This month</option>

                  <option value='3'>Custom</option>

                </select>

                <div class="customfilter col-sm-6" hidden="true">
                  <div class="input-daterange input-group">

                    <input type="text" class="input form-control datepicker start" name="date_start"
                           placeholder="From date" v-model="form.date_star">

                    <span class="input-group-addon">to</span>

                    <input type="text" class="input form-control datepicker end" name="date_end"
                           placeholder="To date" v-model="form.date_end">

                    <span class="input-group-btn">
                      <button type="button" class="btn btn-success" v-on:click="filterAPI()">Submit</button>

                  </span>


                  </div>


                </div>

              </form>

            </div>
            <br><br><br>


            <table class="table table-responsive table-hover exportable_table">

              <thead>
              <tr>
                <th>Restaurant</th>
                <th>Date</th>
                <th>O Total</th>
                <th>C Total</th>
                <th>DB</th>
                <th>DT</th>
                <th>EC</th>
                <th>F Total</th>
                <th>Short/Ctip</th>
                <th>Actual</th>
                <th></th>
              </tr>
              </thead>

              <tbody class="filterdata">
              <tr v-for="item in statements">
                <td>@{{ item.restaurant.shortname }}</td>
                <td>@{{ item.date }}</td>
                <td>@{{ item.o_total | currencyFormat }}</td>
                <td>@{{ item.c_total | currencyFormat }}</td>
                <td>@{{ item.f_db | currencyFormat }}</td>
                <td>@{{ item.f_dt | currencyFormat }}</td>
                <td>@{{ item.f_ec | currencyFormat }}</td>
                <td>@{{ item.f_total | currencyFormat }}</td>
                <td>@{{ item.t_short | currencyFormat }}</td>
                <td>@{{ item.t_actual | currencyFormat }}</td>
                <td>
                  <button type="button" v-if="!item.is_expired" style="background: none; border: none" @click="edit_statement(item)">
                    <span class="glyphicon glyphicon-edit text-primary pointer edit-statement"></span>
                  </button>
                  <button type="button" v-if="!item.is_expired" style="background: none; border: none" @click="delete_statement(item)">
                    <span class="glyphicon glyphicon-remove-circle deleteicon pointer"></span>
                  </button>
                </td>
              </tr>
              </tbody>


            </table>
            <nav aria-label="Page navigation" v-if="result">
              <ul class="pagination">
                <li v-if="result.prev_page_url">
                  <a href="#" aria-label="Previous" v-on:click.prevent="filterAPI(result.prev_page_url)">
                    <span aria-hidden="true">Previous</span>
                  </a>
                </li>
                <li v-if="result.next_page_url">
                  <a href="#" aria-label="Next" v-on:click.prevent="filterAPI(result.next_page_url)">
                    <span aria-hidden="true">Next</span>
                  </a>
                </li>
              </ul>
            </nav>


          </div><!-- /.main-container-->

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
        window.axios.defaults.headers.common = {
          'X-Requested-With': 'XMLHttpRequest'
        };

        $(document).ready(function () {

          var app = new Vue({
            el: '#app_statement',
            data: {
              statement: {
                @foreach ($providers_online as $provider)
                provider_{{$provider->id}}: 0,
                prov_online_{{$provider->id}}:0,
                @endforeach
                @foreach ($providers_cash as $provider)
                c_provider_{{$provider->id}}: 0,
                @endforeach
                // c_sd: 0,
                o_wb: {{$o_wb}},
                c_wb: {{$c_wb}},
                c_pos: 0,
                f_db: 0,
                f_dt: 0,
                f_ex: {{$f_ex}},
                t_cit: 0,
                restaurant_id: 0,
              },
              form: {
                date_type: 0,
                restaurant_id: 0,
                date_start: '',
                date_end: ''
              },
              ctip:{{$restaurant_data->ctip}},
              statements: [],
              result: null
            },
            computed: {
              // a computed getter
              o_total: function () {
                total = @foreach ($providers_online as $provider) Number(this.statement.provider_{{$provider->id}}) + @endforeach Number(this.statement.o_wb);
                return total.toFixed(2);
              },
              c_total: function () {
                total = @foreach ($providers_cash as $provider) Number(this.statement.c_provider_{{$provider->id}}) + @endforeach Number(this.statement.c_wb) + Number(this.statement.c_pos);
                return total.toFixed(2);
              },
              f_ec: function () {
                total = Number(this.c_total) - (Number(this.statement.f_db) - Number(this.statement.f_dt) + Number(this.statement.f_ex));
                return total.toFixed(2);
              },
              f_total: function () {
                total = Number(this.o_total) + Number(this.c_total);
                return total.toFixed(2);
              },
              t_short: function () {
                total = Number(this.statement.t_cit) - this.ctip - Number(this.f_ec);
                return total.toFixed(2);
              },
              t_actual: function () {
                total = this.statement.t_cit - this.ctip;
                return total.toFixed(2);
              },
            },
            methods: {
              validate(event) {
                this.$validator.validateAll()
                  .then(success => {
                    // this.cr.total = this.total;
                  }, error => {
                    event.preventDefault();
                  })
              },
              filterAPI: function (url = false) {
                if(url === null){return;}
                this.form.date_start = $('[name=date_start]').val();
                this.form.date_end = $('[name=date_end]').val();
                if (url === false){
                  api_url = '/manager/statements/filter?' + $('#formFilterStatement').serialize();
                }else {
                  api_url = url + '&' + $('#formFilterStatement').serialize();
                }
                // console.log(api_url);
                axios
                  .get(api_url)
                  .then((resp) => {
                    setTimeout(() => {
                      $('[name=date_start]').val(this.form.date_start);
                      $('[name=date_end]').val(this.form.date_end);
                    }, 300);
                    this.result = resp.data;
                    this.statements = [];
                    if (resp.data.hasOwnProperty('data')) {
                      this.statements = resp.data.data;
                      
                    }
                  });
              },
              edit_statement:function(item){
                // this.statement=item;
                this.statement.o_wb=item.o_wb;
                this.statement.c_wb=item.c_wb;
                this.statement.c_pos=item.c_pos;
                this.statement.f_db=item.f_db;
                this.statement.f_dt=item.f_dt;
                this.statement.f_ex=item.f_ex;
                this.statement.t_cit=item.t_cit;
                this.statement.restaurant_id=item.restaurant_id;
                // this.form.restaurant_id=item.restaurant_id;
                // this.statement.date=item.date;
                $('#date').val(item.date);
                provider_list=JSON.parse(item.providers)
                @foreach ($providers_online as $provider)
                   if(provider_list.prov_online_{{$provider->id}}){
                    //alert(provider_list.prov_online_{{$provider->id}})
                     this.statement.provider_{{$provider->id}} = provider_list.prov_online_{{$provider->id}};
                   }else{
                     this.statement.provider_{{$provider->id}}=0;
                   }
                @endforeach
                @foreach ($providers_cash as $provider)
                  this.statement.c_provider_{{$provider->id}} = provider_list.prov_cash_{{$provider->id}};
                @endforeach
                $('.addlocationform').show();
                $('#formLocation').attr("action","/manager/"+item.restaurant_id+"/statements");
                this.ctip = item.restaurant.ctip;
              },
              delete_statement: function(item){
                token=$("input[name='_token']").val()
                if(confirm('You are about to delete this statement. Press okay to continue')){
                  $.ajax({
                    type: "post",
                    url: "/deletestatement",
                    data: {'id':item.id,'_token':token},
                    success: function (response) {
                      window.location.reload();  
                    }
                  });
                }
              },
              changeType: function () {
                // console.log(this.form.date_type)
                if (this.form.date_type == 3) {
                  $('.customfilter').show();
                  $('.datepicker').datepicker({
                    format: "yyyy-mm-dd",
                    autoclose: true,
                    todayHighlight: true
                  });
                } else {
                  $('.customfilter').hide();
                  $(".datepicker").datepicker('destroy');
                  this.filterAPI()
                }
              }
            },
            filters: {
              currencyFormat: function (value) {
                if (!value) return ''
                return '$' + parseFloat(value).toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');
              }
            },
            mounted() {
              this.filterAPI();
            }
          })

        })
      </script>

@endsection
