@extends('layouts.manager.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Order to vendor: <span>{{$restaurant_data->shortname}}</span></h2>
      <small>{{$restaurant_data->fullname}}</small>
    @endsection

    @section('maincontent')
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container" id="app_expenses">
        <div class="container">
          <form method="post" id="formExpenses" @submit.prevent="sendForm()" data-vv-scope="form-1">
            {!! csrf_field() !!}
            <div class="row">
              <div class="form-group col-xs-6 col-sm-4 col-lg-3">
                <label>Vendor</label>
                <p>{{$expense->vendor->name}}</p>
              </div>
              @if($expense->vendor->email)
                <div class="form-group col-xs-6 col-sm-4 col-lg-3">
                  <label>Email</label>
                  <p>{{$expense->vendor->email}}</p>
                </div>
              @endif
              @if($expense->vendor->phone)
                <div class="form-group col-xs-6 col-sm-4 col-lg-3">
                  <label>Phone</label>
                  <p>{{$expense->vendor->phone}}</p>
                </div>
              @endif
              @if($expense->status !== 'Pending')
                <div class="form-group col-xs-6 col-sm-4 col-lg-3">
                  <label>Status</label>
                  <select name="status" class="form-control" required v-validate="'required'" v-model="form.status"
                  @change="changeStatus()">
                    <option value="">Select a status</option>
                    <option value="Pending">Pending</option>
                    <option value="Received">Received</option>
                    <option value="Canceled">Canceled</option>
                  </select>
                </div>
              @endif
              <div class="col-xs-12" v-if="form.status === 'Received'">
                <div class="row" id="row_extra" style="display: none">
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Invoice</label>
                    <input type="text" class="form-control" name="invoice" v-model="form.invoice" required
                           v-validate="'required'" placeholder="Invoice">
                  </div>
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Amount</label>
                    <input type="text" class="form-control" name="amount" v-model="form.amount" required
                           v-validate="'required|decimal:2'" placeholder="Amount">
                  </div>
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Shipping</label>
                    <input type="text" class="form-control" name="shipping_date" v-model="form.shipping_date"
                           v-validate="'date_format:yyyy-MM-dd HH:mm'" placeholder="Shipping yyyy-mm-dd HH:MM">
                  </div>
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Type</label>
                    <select name="type" class="form-control" required v-validate="'required'" v-model="form.type">
                      <option value="">Select a type</option>
                      <option value="Pickup">Pickup</option>
                      <option value="Delivery">Delivery</option>
                    </select>
                  </div>
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Payment status</label>
                    <select name="payment_status" class="form-control" required v-validate="'required'" v-model="form.payment_status">
                      <option value="">Select a status</option>
                      <option value="Paid">Paid</option>
                      <option value="Not Paid">Not Paid</option>
                    </select>
                  </div>
                  <div class="form-group col-xs-6 col-sm-4">
                    <label>Payment type</label>
                    <select name="payment_type" class="form-control" v-validate="''" v-model="form.payment_type">
                      <option value="">Select a type</option>
                      <option value="Cash">Cash</option>
                      <option value="Card">Card</option>
                      <option value="Cheque">Cheque</option>
                    </select>
                  </div>
                  <div class="form-group col-xs-6 col-sm-4" v-if="form.payment_type==='Cheque'">
                    <label>Cheque status</label>
                    <select name="cheque_status" class="form-control" v-model="form.cheque_status">
                      <option value="">Select a status</option>
                      <option value="Deducted">Deducted</option>
                      <option value="Nt. Deduct">Nt. Deduct</option>
                    </select>
                  </div>
                  <div class="form-group col-xs-6 col-sm-4" v-if="form.payment_type==='Cheque'">
                    <label>Cheque nro</label>
                    <input type="text" class="form-control" name="cheque_nro" v-model="form.cheque_nro"
                           v-validate="'required'" placeholder="Cheque nro">
                  </div>
                  <div class="form-group col-xs-6 col-sm-4" v-if="form.payment_type==='Cheque'">
                    <label>Cheque date</label>
                    <input type="text" class="form-control" name="cheque_date" v-model="form.cheque_date"
                           v-validate="'date_format:yyyy-MM-dd'" placeholder="Cheque date yyyy-mm-dd">
                  </div>
                  <div class="form-group col-xs-12">
                    <label>Notes</label>
                    <input type="text" class="form-control" name="notes" v-model="form.notes"
                           v-validate="" placeholder="Notes">
                  </div>

                </div>
              </div>

              @if($expense->status == 'Pending')
                <div class="col-xs-12 text-center">
                  @if($expense->vendor->email)
                    <button type="button" class="btn btn-primary" @click="sendEmail()" v-bind:disabled="waiting"
                            v-if="form.status === 'Pending'">@{{title}}
                    </button>
                  @endif
                    @if($expense->vendor->phone && env('API_SMS'))
                      <button type="button" class="btn btn-primary" @click="sendSMS()" v-bind:disabled="waiting"
                              v-if="form.status === 'Pending'">@{{ titleSMS }}
                      </button>
                    @endif
                  @if($expense->status == 'Pending')
                    <button type="button" class="btn btn-primary" @click="setToReceived()"
                            v-if="form.status === 'Pending'">Received budget
                    </button>
                  @endif
                </div>
              @endif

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
            <div class="row">
              <div class="col-xs-12">
                <hr>
                <h4>Items</h4>
              </div>
              <div class="col-xs-12">
                <button type="button" class="btn btn-primary" @click="addItem()">Add Item</button>
                <table class="table table-responsive">
                  <thead>
                  <tr>
                    <th>Name</th>
                    <th>Unit</th>
                    <th>Unit price</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(f_item, index) in list_items">
                    <td>@{{ f_item.item_name }}</td>
                    <td>@{{ f_item.item_unit }}</td>
                    <td>@{{ f_item.unit_value }}</td>
                    <td>@{{ f_item.quantity }}</td>
                    <td>@{{ f_item.total_value }}</td>
                    <td>
                      <span class="glyphicon glyphicon-edit text-primary pointer"
                            style="margin-right: 3px" @click="editItem(f_item, index)"></span>
                      <span class="glyphicon glyphicon-remove-circle deleteicon pointer"
                            @click="deleteItem(f_item, index)"></span>
                    </td>
                  </tr>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>Total</td>
                    <td>@{{ total }}</td>
                    <td></td>
                  </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-xs-12 text-center">
                <button type="submit" class="btn btn-primary"
                        v-bind:disabled="(form.status === 'Received' && (errors.has('form-1.invoice') ||
                        errors.has('form-1.amount') || errors.has('form-1.shipping_date') || errors.has('form-1.type') ||
                        errors.has('form-1.payment_status')||errors.has('form-1.cheque_nro')||
                        errors.has('form-1.cheque_date'))) || total == 0">Save Order
                </button>
              </div>
            </div>

          </form>
          <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
              <form action="" @submit.prevent="saveItem()" data-vv-scope="form-2">
                {!! csrf_field() !!}
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">@{{ modal_title }}</h4>
                  </div>
                  <div class="modal-body">
                    <div class="row" v-if="form2">
                      <div class="col-xs-6 col-lg-4 form-group">
                        <label>Item</label>
                        <select class="form-control" name="item_id" v-model="form2.item_id" v-validate="'required'"
                                v-on:change="changeItem()" required>
                          <option value="">Select a item</option>
                          <option v-for="item in items" v-bind:value="item.id">@{{ item.name }}</option>
                        </select>
                      </div>
                      <div class="col-xs-6 col-lg-4 form-group">
                        <label>Avg Price:</label>
                        <p>@{{form2.unit_value}} </p>
                      </div>
                      <div class="col-xs-6 col-lg-4 form-group">
                        <label>Quantity <span v-if="form2.item_unit">(@{{form2.item_unit}})</span></label>
                        <input type="number" min="1" class="form-control" name="quantity" placeholder="Quantity"
                               v-model="form2.quantity" v-validate="'required|numeric|min:1'" v-on:change="setTotal()"
                               required>
                      </div>
                      <div class="col-xs-6 col-lg-4 form-group">
                        <label>Total Price</label>
                        <p>@{{form2.total_value}}</p>
                        {{--
                                                    <input type="text" class="form-control" name="total" placeholder="Total price"
                                                           v-model="total_item" readonly>
                        --}}
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"
                            v-bind:disabled="!form2.item_id || !form2.quantity">Save
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>

        </div><!-- /.main-container-->

      </div><!-- /.container-fluid -->
  </div><!-- /.second-banner -->
@endsection
@section('scripts')
  <link href="/toastr/toastr.min.css" rel="stylesheet"/>
  <script src="/toastr/toastr.min.js"></script>
  <script src="/js/vue.js"></script>
  <script src="/js/axios.min.js"></script>
  <script src="/js/vee-validate.min.js"></script>
  <script src="{{asset('js/moment.min.js')}}"></script>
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
        el: '#app_expenses',
        data: {
          modal_title: 'Add Item',
          title: 'Sent email to vendor',
          titleSMS: 'Sent sms to vendor',
          vendor: null,
          waiting: false,
          dirty: true,
          dirty2: true,
          total_item: 0,
          items: [],
          list_items: [],
          vendor_selected: true,
          form: {!! $expense !!},
          form2: {
            id: null,
            item_id: '',
            item_name: '',
            item_unit: '',
            quantity: null,
            unit_value: null,
            total_value: null
          },
          index_edit: null,
          result: null,
          total: 0,
        },
        methods: {
          sendForm() {
            this.form.items_json = JSON.stringify(this.list_items);
            this.form.total = this.total;
            this.$validator.validateAll('form-1')
              .then(success => {
                axios.post('{{route('expenses.update', ['restaurant' => $restaurant_data->id, 'id'=> $expense->id])}}', this.form)
                  .then((resp) => {
                    console.log(resp.data);
                    if (resp.data) {
                      if (resp.data.status == 'success') {
                        toastr.success(resp.data.msg);
                        window.location.replace('{{route('expenses.index', ['restaurant' => $restaurant_data->id])}}');
                      } else {
                        toastr.error(resp.data.msg);
                      }
                    }
                  });
              }, error => {
                console.log('Error ', error);
              })
          },
          sendEmail() {
            vm = this;
            vm.waiting = true;
            vm.title = 'Please wait...';
            axios.post('/manager/{{$restaurant_data->id}}/expenses/{{$expense->id}}/send-email')
              .then(resp => {
                console.log(resp.data);
                if (resp.data) {
                  if (resp.data.status == 'success') {
                    toastr.success(resp.data.msg);
                  } else {
                    toastr.error(resp.data.msg);
                  }
                }
              }).finally(() => {
              vm.waiting = false;
              vm.title = 'Sent email to vendor';
            })
          },
          sendSMS() {
            vm = this;
            vm.waiting = true;
            vm.titleSMS = 'Please wait...';
            axios.post('/manager/{{$restaurant_data->id}}/expenses/{{$expense->id}}/send-sms')
              .then(resp => {
                console.log(resp.data);
                if (resp.data) {
                  if (resp.data.status == 'success') {
                    toastr.success(resp.data.msg);
                  } else {
                    toastr.error(resp.data.msg);
                  }
                }
              }).finally(() => {
              vm.waiting = false;
              vm.titleSMS = 'Sent sms to vendor';
            })
          },
          setToReceived() {
            this.form.status = 'Received';
            this.form.shipping_date = moment().format('YYYY-MM-DD HH:mm');
            setTimeout(function () {
              $('#row_extra').attr('style', false);
            }, 500);
          },
          changeStatus(){
            if (this.form.status === 'Received'){
              setTimeout(function () {
                $('#row_extra').attr('style', false);
              }, 500);
              if(this.form.shipping_date === null || this.form.shipping_date === ''){
                this.form.shipping_date = moment().format('YYYY-MM-DD HH:mm');
              }
            }
          },
          getVendorItems() {
            vm = this;
            axios.get('/manager/vendor-item?vendor_id=' + this.form.vendor_id)
              .then(function (response) {
                // handle success
                console.log('Items', response.data);
                vm.items = response.data;
              })
          },
          addItem() {
            this.dirty2 = true;
            this.resetForm2();
            $('#itemModal').modal('show');
            this.title = 'Add Item';
          },
          changeItem() {
            let aux = null;
            if (this.form2.item_id !== '') {
              this.dirty2 = false;
              let id = this.form2.item_id;
              aux = this.items.find(function (element) {
                return element.id == id;
              });
              this.form2.unit_value = Number(aux.avg_price).toFixed(2);
              this.form2.item_name = aux.name;
              this.form2.item_unit = aux.unit;
              console.log('Aux:', aux);
              console.log('unit_value:', this.form2.unit_value);
            } else {
              this.form2.unit_value = 0;
              this.form2.item_unit = '';
              this.vendor = null;
            }
            this.setTotal();
          },
          setTotal() {
            if (!this.form2.unit_value || !this.form2.quantity) {
              this.form2.total_value = 0.00;
              return;
            }
            this.form2.total_value = Number(this.form2.unit_value * this.form2.quantity).toFixed(2);
          },
          calculateTotal(){
            total = 0.00;
            this.list_items.forEach(function (value) {
              total = Number(total) + Number(value.total_value);
              total = Number(total).toFixed(2);
            });
            this.total = total; //Number(this.form.total) + Number(this.form2.total_value);
          },
          saveItem() {
            if(this.index_edit === null){
              this.list_items.push(JSON.parse(JSON.stringify(this.form2)));
            }else{
              this.list_items.splice(this.index_edit,1, JSON.parse(JSON.stringify(this.form2)))
            }
            $('#itemModal').modal('hide');
            this.resetForm2();
            this.calculateTotal();
            // this.$forceUpdate();
            toastr.success('Item has been saved.');
          },
          resetForm2() {
            this.form2.item_id = '';
            this.form2.item_name = '';
            this.form2.item_unit = '';
            this.form2.quantity = null;
            this.form2.unit_value = null;
            this.form2.total_value = null;
            this.form2.id = null;
            this.index_edit = null;
          },
          editItem(item, index){
            this.resetForm2();
            this.form2 = JSON.parse(JSON.stringify(item));
            this.index_edit = index;
            $('#itemModal').modal('show');
            this.title = 'Edit Item';
          },
          deleteItem(item, index){
            this.list_items.splice(index,1);
            this.calculateTotal();
            toastr.success('Item has been deleted.');
          }


        },
        filters: {},
        mounted() {
          this.getVendorItems();
          if (this.form.type == null) {
            this.form.type = '';
          }
          if (this.form.payment_status == null) {
            this.form.payment_status = '';
          }
          if (this.form.payment_type == null) {
            this.form.payment_type = '';
          }
          if (this.form.cheque_status == null) {
            this.form.cheque_status = '';
          }
          this.form._method = 'PUT';
          setTimeout(function () {
            $('#row_extra').attr('style', false);
          }, 500);
          console.log('Details:', this.form.details);
          local_items = [];
          $.each(this.form.details,function (key, value) {
            temp_item = {
              id: value.id,
              item_id : value.item_id,
              item_name: value.item.name,
              item_unit: value.item.unit,
              quantity: value.quantity,
              unit_value: value.unit_value,
              total_value: value.total_value
            };
            console.log(temp_item);
            local_items.push(JSON.parse(JSON.stringify(temp_item)));
          });
          this.list_items = local_items;
          this.calculateTotal();
        }

      })

    })
  </script>
@endsection