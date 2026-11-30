@extends('layouts.super.master')
@section('bannerclass')
    <div class="order-banner internalbanner">
@endsection
    @section('bannercontent')
        <h2>Schedules Hours</h2>
    @endsection

    @section('maincontent')
    <div class="super-container">
        <div class="container-fluid">
            <div class="main-container">
                <div class="row">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group form-inline date-data">
                            <div class="row">
                                <div class="col-md-3 col-block">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" data-type="previous" class="btn-range btn btn-secondary"><</button>
                                        <button type="button" data-type="next" class="btn-range btn btn-secondary">></button>
                                    </div>
                                </div>
                                <div class="col-md-4 col-block">
                                    <div id="daterangetable" class="form-control">
                                        <span>Xxx 00 - 00, 0000</span>
                                    </div>
                            </div>
                            <div class="col-md-4 col-block">
                                <select id=loc>
                                    <option value="">Select location</option>
                                    @foreach($locations as $location)
                                         @php
                                           $selected='' ;
                                        @endphp
                                        @if(isset($_REQUEST['l']) &&  $_REQUEST['l']== $location->id)
                                        @php
                                            $selected ="selected";
                                        @endphp
                                    @endif
                                           
                                    <option value="{{$location->id}}" {{ $selected }}>{{$location->shortname}}</option>
                                     @endforeach
                                </select>
                                       <!--  <li><a href="/manager/{{$location->id}}"  target="blank">{{$location->shortname}}</a></li> -->
                            </div>
                            <div class="col-md-1 col-block">
                                <button type="button" class="btn-range btn btn-success getweekDateData">show</button>
                            </div>
                            <input type="hidden" class="table_start_date" value="2020-07-26">

                            <input type="hidden" class="table_end_date" value="2020-08-01">
                            
                        </div>
                    </div>
                    
                </div>
                
                <div class="table-overf empty table-responsive schedule_table_div schedule-tbl table-striped ">
                    <form method="post" action="/employee/saveleaves">
                    {{@csrf_field()}}
                    <table class="table table-hover table-bordered employee-shift-tyms">
                        
                        <tbody class="alldata">  
                            <tr>
                                <th class="locationtr pointer">
                                   Employees</th>
                                <th>1st-15th</th>
                                <th>16th - {{date('tS',strtotime($looplastdate))}}</th>
                                <th>Month</th>
                            </tr>
                            @php
                            $begin = new DateTime( $last_sunday );
                            $end   = new DateTime( $looplastdate );
                            if(isset($_GET['l'])){
                               $loc_id=$_GET['l'];
                            }else{
                               $loc_id='';
                            }
                            $firsthalf=0; 
                            $secondhalf=0;
                            $month=0;
                            @endphp
                            @foreach($allemployees as $emp)
                                    @php 
                                    $first=firstHalfMonthHours($emp->id,$last_sunday,$loc_id);
                                    $second=secondHalfMonthHours($emp->id,$last_sunday,$loc_id);
                                    $third=monthHours($emp->id,$last_sunday,$loc_id);
                                    @endphp
                            @if($first != 0 || $second != 0 || $third != 0)
                            <tr>
                                <td>{{$emp->first_name}} {{$emp->last_name}}</td>
                                <td>{{$first}} hour(s)</td>
                                <td>{{$second}} hour(s)</td>
                                <td>{{$third}} hour(s)</td>
                            </tr>
                            @endif
                                    @php 
                                    $firsthalf =$firsthalf+$first;
                                    $secondhalf=$secondhalf+$second;
                                    $month=$month+$third;
                                     @endphp   
                            @endforeach
                              <tr>
                                  <td>Total</td>
                                  <td>{{$firsthalf}} hour(s)</td>
                                  <td>{{$secondhalf}} hour(s)</td>
                                  <td>{{$month}} hour(s)</td>
                              </tr>      
                            </tbody>
                        </table>
                        
                    </form>
                </div>
            </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
              <!-- Modal -->
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    Load Scheduled data
                </h3>
                
            </div>
            <div class="modal-body">
                
                <form id="form" action="http://localhost:8000/super/schedules/create" method="GET">
                    <input type="hidden" name="_token" value="XOo3MGCwTvlNOfEOe4G5z9tnncWKkCWN64GEMkI8">
                    <input type="hidden" name="start">
                    <input type="hidden" name="end">
                    <div class="row">
                       
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Pick data from:</label>
                            <div id="daterangemodal" class="form-control">
                                <span>Xxx 00 - 00, 0000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#" class="btn btn-success btn-submit">
                    Load data
                </a>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('styles')
    @parent
<style>
    .table-overf {
        width: 100%;
        position: relative;
        overflow-x: scroll;
    }
    .table-overf.empty {
        overflow-x: hidden;
    }
    .table thead th,
    .table tbody td,
    .table tfoot td {
        min-width: 150px;
        /* text-align:center; */
    }
    .td-sticky {
        vertical-align: middle!important;
        background-color: #fafafa;
        position: sticky;
        z-index: 100;
    }
    .sticky-left {
        left: 0;
        right: auto;
    }
    .sticky-right {
        left: auto;
        right: 0;
    }
    .sticky-right-150 {
        left: auto;
        right: 150px;
    }
   
    .schedule {
        margin: 5px 0;
        padding: 5px 2px;
        border-top: 1px solid #ddd;
    }
    .schedule h6,
    .schedule h4 {
        margin-top: 2px;
        margin-bottom: 2px;
    }
    .schedule:first-child {
        border-top: none;
    }
    .text-warning {
        color: #ffc107!important;
    }
    .text-success {
        color: #28a745!important;
    }
    .applyBtn ,.cancelBtn{
        display:none;
    } 
</style>
@endsection
@section('scripts')
<script src="/assets/js/moment.min.js"></script>
  <script src="/assets/js/daterangepicker.min.js"></script>
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/alertify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.js"></script>

<script type="text/javascript">
    $(function() {
        sessionStorage.removeItem("arry")
        sessionStorage.removeItem("db")
        var gstart = gend = null;
        setUpData()
        cb(gstart, gend)
        /* setUpHeadTable()
        getData() */
        $(".getweekDateData").click(function(){
            var l=$("#loc").val();
            /* alert(gstart.format('YYYY-MM-DD')+' '+gend.format('YYYY-MM-DD')); */
            location.href="/super/monthly-data?f="+gstart.format('YYYY-MM-DD')+"&t="+gend.format('YYYY-MM-DD')+"&l="+l
        })
        function getHours(ms) {
            let hours = parseInt(ms / (60*60*1000))
            let hmls = hours * (60*60*1000)
            let minuts = ((ms - hmls) / (60*1000)).toFixed(0)
            if (minuts == 60) {
                minuts = 0
                hours++
            }
				
            if (minuts < 10)
                minuts = '0'+minuts
            if (hours < 10)
                hours ='0'+hours
            return hours+':'+minuts
        }
        var rangeTable = $('#daterangetable').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            startDate: gstart,
            endDate: gend,
            locale: {
              format: "YYYY-MM-DD",
            }
        }, cb);
        function cb(start, end) {
            var str = start.format('MMM DD') +' - '+end.format('DD, YYYY')

            $('.table_start_date').val(start.format('YYYY-MM-DD'));
            $('.table_end_date').val(end.format('YYYY-MM-DD'));
            $('#daterangetable span').html(str);
            
        }
        rangeTable.on('apply.daterangepicker', function(ev, picker) {
            let day = parseInt(picker.startDate.format('DD'))
            if (day <= 15) {
                gstart = moment(picker.startDate).startOf('month')
                gend = moment(gstart).endOf('month')
            } else {
                gstart = moment(picker.startDate).startOf('month')
                gend = moment(gstart).endOf('month')
            }
            getData() 
        })
        $('.btn-range').click(function() {
            var type = $(this).data('type'),
                start = gstart,
                end = gend
            if (type == 'previous') {
                gstart = start.subtract(1, 'months')
                gend = end.subtract(1, 'months').endOf('month')
            } else if(type == 'next') {
                gstart = start.add(1, 'months')
                gend = end.add(1, 'months').endOf('month')
            }
            rangeTable.data('daterangepicker').setStartDate(gstart)
            rangeTable.data('daterangepicker').setEndDate(gend)
            cb(gstart, gend)
            /* setUpHeadTable() */
            /* getData() */
        });
        function setUpData() {
            
            var currentDate = moment("{{$last_sunday}}");
            /* var currentDate = moment("2020-07-19"); */
            var weekStart = currentDate.clone().startOf('month');
            var weekEnd = currentDate.clone().endOf('month');
            /* gstart = moment().startOf('month') */
            gstart = weekStart
            //console.log(gstart);
            gend = moment(weekStart).endOf('month')

            let day = parseInt(moment().format('DD'))
            /* if (day <= 15) {
                gstart = moment().startOf('month')
                gend = moment(gstart).add(14, 'days')
            } else {
                gend = moment().endOf('month');
                gstart = moment('16-'+gend.format('MM-YYYY'), 'DD-MM-YYYY')
            } */
        }
    });
  </script>
@endsection
