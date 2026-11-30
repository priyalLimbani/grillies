@extends('layouts.super.master')

@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection

    @section('bannercontent')
      <h2>Vendors Management</h2>
      <h4>Create vendor</h4>
    @endsection

    @section('maincontent')
      <div class="super-container" id="app_vendor">
        <div class="container">
          <form action="{{route('vendors.store')}}" method="post" id="formVendor" @submit="validate()">
            {!! csrf_field() !!}
            <div class="row">
              <div class="col-xs-12">
                <h3>Create vendor</h3>
              </div>
              <div class="form-group col-xs-6 col-sm-4">
                <label>Name</label>
                <input type="text" class="form-control" name="name" v-model="vendor.name" required
                       v-validate="'required|string'" placeholder="Name">
              </div>
              <div class="form-group col-xs-6 col-sm-4">
                <label>Phone</label>
                <input type="text" class="form-control" name="phone" v-model="vendor.phone"
                       v-validate="'required|string'" placeholder="Phone">
              </div>
              <div class="form-group col-xs-6 col-sm-4">
                <label>Email</label>
                <input type="email" class="form-control" name="email" v-model="vendor.email"
                       v-validate="'email'" placeholder="Email">
              </div>
              <div class="form-group col-xs-12">
                <label>Address</label>
                <input type="text" class="form-control" name="address" v-model="vendor.address"
                       v-validate="'string'" placeholder="Address">
              </div>

              <div class="form-group col-xs-12">
                <h4>Restaurants</h4>
              @foreach($locations as $location)
                  <label style="margin-left: 20px;">{{$location->shortname}}</label>
                  <input type="checkbox" name="restaurants[]" value="{{$location->id}}"
                         v-model="vendor.locations">
              @endforeach
              </div>

              {{--</fieldset>--}}
              <div class="col-xs-12 text-center">
                <button type="submit" class="btn btn-primary"
                        :disabled="errors.items.length !== 0 || vendor.locations.length == 0 ">Save</button>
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
        el: '#app_vendor',
        data: {
          vendor: {
            name: '',
            phone: '',
            email: '',
            address: '',
            locations: []
          },
        },
        computed: {
        },
        methods: {
          validate(event) {
            this.$validator.validateAll()
              .then(success => {
              }, error => {
                event.preventDefault();
              })
          }
        },
        filters: {},
        mounted() {
        }

      })

    })
  </script>
@endsection