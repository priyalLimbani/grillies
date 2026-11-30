@extends('layouts.manager.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Create order to vendor: <span>{{$restaurant_data->shortname}}</span></h2>
      <small>{{$restaurant_data->fullname}}</small>
    @endsection

    @section('maincontent')
      <input type="hidden" id="token" value="{{ csrf_token() }}">

      <div class="super-container" id="app_expenses">
        <div class="container">
          <form action="{{route('expenses.store', ['restaurant' => $restaurant_data->id])}}"
                method="post" id="formExpenses" data-vv-scope="form-1" @submit="sendForm()">
            {!! csrf_field() !!}
            <input type="hidden" name="restaurant_id" v-model="form.restaurant_id">
            <input type="hidden" name="items" v-model="form.items_json">
            <input type="hidden" name="total" v-model="form.total">
            <div class="row">
              <div class="form-group col-xs-6 col-sm-4">
                <label>Vendor</label>
                <select name="vendor_id" id="vendor_id" class="form-control" v-model="form.vendor_id" required
                        v-validate="'required|integer'" v-on:change="getInfoVendor()" v-bind:readonly="vendor_selected">
                  <option value="">Select a vendor</option>
                  @foreach($vendors as $vendor)
                    <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-xs-6 col-sm-4" v-if="vendor && vendor.email">
                <label>Email</label>
                <p>@{{ vendor.email }}</p>
              </div>
              <div class="col-xs-6 col-sm-4" v-if="vendor && vendor.phone">
                <label>Phone</label>
                <p>@{{ vendor.phone }}</p>
              </div>
              <div class="col-xs-12 text-center">
                <button type="button" class="btn btn-primary" @click.prevent="validate('form-1')"
                        v-bind:disabled="dirty || errors.has('form-1.vendor_id') || vendor_selected">
                  Confirm vendor
                </button>
              </div>
              {{--
                            <div class="form-group col-xs-3 col-sm-2 col-lg-1">
                              <label>$1</label>
                              <input type="number" class="form-control" min="0" v-model="cr.b_1" name="b_1"
                                     v-validate="'required|integer'">
                            </div>
                            <div class="form-group col-xs-4 col-md-3 col-lg-2">
                              <label>Instore</label>
                              <input type="text" class="form-control" min="0" v-model="cr.cash_instore" name="cash_instore"
                                     v-validate="'required|decimal:2'">
                            </div>
              --}}
              {{--</fieldset>--}}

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
            <div class="row" v-if="vendor_selected">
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
                  <tr v-for="(f_item, index) in form.items">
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
                    <td>@{{ form.total }}</td>
                    <td></td>
                  </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-xs-12 text-center">
                <button type="submit" class="btn btn-primary"
                        v-bind:disabled="form.total == 0">Save Order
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
                    <h4 class="modal-title" id="myModalLabel">@{{ title }}</h4>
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
          vendors: {!! $vendors !!},
          title: 'Add item',
          vendor: null,
          dirty: true,
          dirty2: true,
          total_item: 0,
          items: [],
          vendor_selected: false,
          form: {
            restaurant_id: {{$restaurant_data->id}},
            vendor_id: '',
            status: 'Pending',
            total: 0,
            items: [],
            items_json: null
          },
          form2: {
            item_id: '',
            item_name: '',
            item_unit: '',
            quantity: null,
            unit_value: null,
            total_value: null
          },
          index_edit: null,
          result: null,
        },
        computed: {
          total: function () {
            // total = Number(this.cr.b_100 * 100);
            // return total.toFixed(2)
            return 100.00;
          },
        },
        methods: {
          validate(scope) {
            this.$validator.validateAll(scope)
              .then(success => {
                this.vendor_selected = true;
                this.getVendorItems();
              }, error => {
              })
          },
          resetForm2() {
            this.form2.item_id = '';
            this.form2.item_name = '';
            this.form2.item_unit = '';
            this.form2.quantity = null;
            this.form2.unit_value = null;
            this.form2.total_value = null;
            this.index_edit = null;
          },

          getInfoVendor() {
            console.log('Change Vendor: ', this.form.vendor_id);
            if (this.form.vendor_id !== '') {
              this.dirty = false;
              let id = this.form.vendor_id;
              this.vendor = this.vendors.find(function (element) {
                return element.id == id;
              });
            } else {
              this.vendor = null;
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
            this.form.items.forEach(function (value) {
              total = Number(total) + Number(value.total_value);
              total = Number(total).toFixed(2);
            });
            this.form.total = total; //Number(this.form.total) + Number(this.form2.total_value);
          },
          saveItem() {
            if(this.index_edit === null){
              this.form.items.push(JSON.parse(JSON.stringify(this.form2)));
            }else{
              this.form.items.splice(this.index_edit,1, JSON.parse(JSON.stringify(this.form2)))
            }
            $('#itemModal').modal('hide');
            this.resetForm2();
            this.calculateTotal();
            toastr.success('Item has been saved.');
            // this.$forceUpdate();
          },
          sendForm(){
            this.form.items_json = JSON.stringify(this.form.items);
          },
          editItem(item, index){
            this.resetForm2();
            this.form2 = JSON.parse(JSON.stringify(item));
            this.index_edit = index;
            $('#itemModal').modal('show');
            this.title = 'Edit Item';
          },
          deleteItem(item, index){
            this.form.items.splice(index,1);
            this.calculateTotal();
            toastr.success('Item has been deleted.');
          }
        },
        filters: {},
        mounted() {
        }

      })

    })
  </script>
@endsection