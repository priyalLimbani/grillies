@extends('layouts.super.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
    <input type="hidden" id="token" value="{{csrf_token()}}">
    @endsection

    @section('bannercontent')
      <h2>Vendor: <span>{{$vendor->name}}</span></h2>
      <small>{{$vendor->address}}</small>
    @endsection

    @section('maincontent')

      <div class="super-container" id="app_vendor">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <h3>Vendor detail
                <button type="button" class="btn btn-primary pull-right"
                        data-toggle="modal" data-target="#vendorModal">Edit vendor</button>
              </h3>
              <hr>
            </div>

            <div class="col-xs-4 form-group">
              <label>Name</label>
              <h4>@{{vendor.name}}</h4>
            </div>
            <div class="col-xs-4 form-group">
              <label>Phone</label>
              <h4>@{{vendor.phone}}</h4>
            </div>
            <div class="col-xs-4 form-group">
              <label>Email</label>
              <h4>@{{vendor.email}}</h4>
            </div>
            <div class="col-xs-12 form-group">
              <label>Address</label>
              <h4>@{{vendor.address}}</h4>
            </div>

            <div class="col-xs-12 form-group">
              <label>Restaurants</label>
              <h4>
                {{--{{$vendor->restaurants}}--}}
                @foreach($vendor->restaurants as $restaurant)

                  @if ($loop->last)
                    {{$restaurant->restaurant->shortname}} ({{$restaurant->restaurant->fullname}}).
                  @else
                    {{$restaurant->restaurant->shortname}} ({{$restaurant->restaurant->fullname}}),
                  @endif
                @endforeach
              </h4>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-12">
              <h3>Items
                <button type="button" class="btn btn-primary pull-right" v-on:click="addItem()">Add
                  Item
                </button>
              </h3>
              <hr>
            </div>
            <div class="col-xs-12">
              <table class="table table-responsive table-hover" id="table-items" style="margin-top: 1em">
                <thead>
                <tr>
                  <th>Name</th>
                  <th>Unit</th>
                  <th>Avg. Price</th>
                  <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="item in result">
                  <td>@{{ item.name }}</td>
                  <td>@{{ item.unit }}</td>
                  <td>@{{ item.avg_price}}</td>
                  <td>
                    <button type="button" style="background: none; border: none" v-on:click="editItem(item)">
                      <span class="glyphicon glyphicon-edit pointer text-primary"></span>
                    </button>
                    <button type="button" style="background: none; border: none" v-on:click="deleteItem(item)">
                      <span class="glyphicon glyphicon-remove-circle pointer text-danger"></span>
                    </button>
                  </td>
                </tr>
                </tbody>
              </table>
            </div>

            <div class="col-xs-12">
              <a class="btn btn-primary" href="{{route('vendors.index')}}">Back</a>
            </div>
          </div>
        </div>

        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <form action="" v-on:submit.prevent="saveItem()">
              {!! csrf_field() !!}
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                  </button>
                  <h4 class="modal-title" id="myModalLabel">@{{ title }}</h4>
                </div>
                <div class="modal-body">
                  <div class="row" v-if="form">
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Name</label>
                      <input type="text" class="form-control" name="name" placeholder="Item name"
                             v-model="form.name" v-validate="'required|min:2'">
                    </div>
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Unit</label>
                      <input type="text" class="form-control" name="unit" placeholder="Unit measure"
                             v-model="form.unit" v-validate="'required|min:2'">
                    </div>
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Avg Price</label>
                      <input type="text" class="form-control" name="avg_price" placeholder="Average price"
                             v-model="form.avg_price" v-validate="'required|decimal:2'">
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" id="btn_save"
                          v-bind:disabled="errors.items.length !== 0">Save</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="modal fade" id="vendorModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-lg" role="document">
            <form action="" v-on:submit.prevent="saveVendor()">
              {!! csrf_field() !!}
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                  </button>
                  <h4 class="modal-title" id="myModalLabel">Edit Vendor</h4>
                </div>
                <div class="modal-body">
                  <div class="row" v-if="vendor">
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Name</label>
                      <input type="text" class="form-control" name="name" placeholder="Item name"
                             v-model="vendor.name" v-validate="'required|min:2'">
                    </div>
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Phone</label>
                      <input type="text" class="form-control" name="phone" placeholder="Phone"
                             v-model="vendor.phone">
                    </div>
                    <div class="col-xs-6 col-lg-4 form-group">
                      <label>Email</label>
                      <input type="email" class="form-control" name="avg_price" placeholder="Average price"
                             v-model="vendor.email">
                    </div>
                    <div class="col-xs-12 form-group">
                      <label>Address</label>
                      <input type="text" class="form-control" name="avg_price" placeholder="Address"
                             v-model="vendor.address">
                    </div>
                    <div class="form-group col-xs-12" v-if="vendor.hasOwnProperty('locations')">
                      <h4>Restaurants</h4>
                      @foreach($locations as $location)
                        <label style="margin-left: 20px;">{{$location->shortname}}</label>
                        <input type="checkbox" name="restaurants[]" value="{{$location->id}}"
                               v-model="vendor.locations">
                      @endforeach
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" id="btn_save1">Save</button>
                </div>
              </div>
            </form>
          </div>
        </div>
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
    toastr.options = {
      "closeButton": false,
      "positionClass": "toast-bottom-right",
      "showDuration": "300",
      "hideDuration": "1000",
    };
    Vue.use(VeeValidate, {
      classes: true,
      classNames: {
        valid: 'is-valid',
        invalid: 'is-invalid'
      }
    });

    $(document).ready(function () {
      var app = new Vue({
        el: '#app_vendor',
        data: {
          url_form: '/super/vendor-item',
          title: 'Create item',
          vendor: {!! $vendor !!},
          form: {
            "_token": $('#token').val(),
            vendor_id: {{$vendor->id}},
            name: '',
            unit: '',
            avg_price: 0.00
          },
          result: []
        },
        methods: {
          initForm: function () {
            this.title = 'Create item';
            this.url_form = '/super/vendor-item';
            this.form["_token"] = $('#token').val();
            this.form.vendor_id = {{$vendor->id}};
            this.form.name = '';
            this.form.unit = '';
            this.form.avg_price = 0.00;
            if(this.form.hasOwnProperty('_method')){
              delete this.form['_method'];
            }
          },
          addItem: function () {
            console.log('Add item');
            this.initForm();
            $('#myModal').modal('show');
          },
          editItem: function (item) {
            this.url_form = '/super/vendor-item/' + item.id;
            this.title = 'Edit item';
            this.form = JSON.parse(JSON.stringify(item));
            this.form["_token"] = $('#token').val();
            this.form["_method"] = 'PUT';
            $('#myModal').modal('show');
          },
          deleteItem: function (item) {
            url_form = '/super/vendor-item/' + item.id;
            console.log('Delete item:', url_form);
            axios.delete(url_form).then((resp)=>{
              console.log('resp:', resp);
              toastr.success('Item deleted');
              this.getItems();
            });
          },
          validate(event) {
            this.$validator.validateAll()
              .then(success => {
                // this.cr.total = this.total;
              }, error => {
                event.preventDefault();
              })
          },
          saveItem: function () {
            $('#btn_save').attr('disabled','disabled');
            console.log('Try save form', this.form);
            axios.post(this.url_form, this.form)
              .then((resp) => {
                console.log('Response save: ', resp.data);
                $('#btn_save').attr('disabled',false);
                $('#myModal').modal('hide');
                toastr.success('Item saved');
                this.getItems();
              }, (error) => {
                $('#btn_save').attr('disabled',false);
                console.log('error:', error);
              })
              .catch((error) => {
                $('#btn_save').attr('disabled',false);
              });
          },
          saveVendor: function () {
            $('#btn_save1').attr('disabled','disabled');
            console.log('Try save form', this.vendor);
            this.vendor['_method'] = 'PUT';
            this.vendor['_token'] = $('#token').val();
            axios.post('/super/vendors/'+ this.vendor.id, this.vendor)
              .then((resp) => {
                console.log('Response save: ', resp.data);
                $('#btn_save1').attr('disabled',false);
                $('#vendorModal').modal('hide');
                toastr.success('Vendor saved');
              }, (error) => {
                $('#btn_save1').attr('disabled',false);
                console.log('error:', error);
              })
              .catch((error) => {
                $('#btn_save1').attr('disabled',false);
              });
          },
          getItems: function () {
            api_url = '/super/vendor-item?vendor_id={{$vendor->id}}';
            // console.log(api_url);
            axios.get(api_url)
              .then((resp) => {
                console.log('Response: ', resp);
                this.result = resp.data;
              });
          },
        },
        filters:
          {
            currencyFormat: function (value) {
              if (!value) return '';
              return '$' + value.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');
            }
          }
        ,
        mounted() {
          this.getItems();
          console.log(this.vendor);
          list = [];
          this.vendor.restaurants.forEach(function (restaurant) {
            console.log('Restaurant:', restaurant);
            list.push(restaurant.restaurant_id);
          });
          this.vendor.locations = list;
          console.log('New vendor',this.vendor);
        }

      })

    })
  </script>
@endsection