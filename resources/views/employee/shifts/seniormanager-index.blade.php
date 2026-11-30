@extends('layouts.super.master')
@section('bannerclass')
    <div class="order-banner internalbanner">
@endsection
    @section('bannercontent')
        <h2>Schedules</h2>
    @endsection

    @section('maincontent')
    <div class="super-container">
        <div class="container-fluid">
            <div class="main-container">
                <div class="row orderthumbs">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <div class="alert alert-success">
                            <b>1st-15th of {{date('F',strtotime($looplastdate))}}</b><br><span class="totalrevenue">{{firstHalfMonthHours(\Auth::user()->employee_id,$last_sunday,$loc_id='')}} hrs</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <div class="alert alert-warning">
                            <b>16th-{{date('tS',strtotime($looplastdate))}} of {{date('F',strtotime($looplastdate))}}</b><br><span class="cashpayment">{{secondHalfMonthHours(\Auth::user()->employee_id,$last_sunday,$loc_id='')}} hrs</span><br>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <div class="alert alert-info">
                            <b>{{date('F',strtotime($looplastdate))}}</b><br><span class="onlinepayment">{{monthHours(\Auth::user()->employee_id,$last_sunday,$loc_id='')}} hrs</span>
                        </div>
                    </div>
                </div>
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
                            <div class="col-md-1 col-block">
                                <button type="button" class="btn-range btn btn-success getweekDateData">show</button>
                            </div>
                            <input type="hidden" class="table_start_date" value="{{$last_sunday}}">
                            <input type="hidden" class="table_end_date" value="{{$looplastdate}}">
                            
                        </div>
                    </div>
                    
                </div>
                
                <div class="table-overf empty table-responsive schedule_table_div schedule-tbl table-striped ">
                    <form method="post" action="/employee/saveleaves">
                    {{@csrf_field()}}
                    <table class="table table-hover table-bordered employee-shift-tyms">
                        
                        <tbody class="alldata">  
                             <tr>
                                <th class="locationtr pointer" location_id="1">
                                   Shift Timings of {{\Auth::user()->name}}</th>
                                <th colspan=31></th>
                            </tr>
                            @php
                            $begin = new DateTime( $last_sunday );
                            $end   = new DateTime( $looplastdate );
                            $count=1;
                            @endphp
                            @for($i = $begin; $i <= $end; $i->modify('+1 day'))
                            <tr class="childlocationtr_1">
                                <td  class="emp-schd">
                                    <h4><b>{{$i->format('l')}}</b></h4>
                                    <h5>{{$i->format('d F, Y')}}</h5>
                                    <!-- <h5>10 August, 2020</h5> -->
                                    <!-- <button class=" btn btn-primary btn-xs totalcelltime celltimefor_location_1 celltimefor_row_1" rowcounter="1">0:0</button> <br> -->
                                    <label class="checkbox-inline ">
                                    @if(isTimeSlotExist($i->format('Y-m-d'),alllocations(),\Auth::user()->employee_id))
                                        <input type="checkbox" name="leave_for_date_{{$count}}" value="1" {{(\Auth::user()->employeeDetail->leaveExist($i->format('Y-m-d')))?'checked':null}} class="dispnone">
                                    @else
                                        <input type="checkbox" name="leave_for_date_{{$count}}" value="1" {{(\Auth::user()->employeeDetail->leaveExist($i->format('Y-m-d')))?'checked':null}}> Leave
                                    @endif
                                        
                                        <input type="hidden" name="date_{{$count}}" value="{{$i->format('Y-m-d')}}">
                                    </label>
                                </td>
                                <td class="weekdates alldate">
                                    <input type="hidden" name="schedule_1" value="1">
                                        <div class="timecontainer">
                                            <div class="timehtml">
                                                <div class="row">
                                                    <div class="bootstrap-timepicker timepicker col-md-12 mb-1 left-tym">
                                                        <div class="totaltimediv timing_for_row_1 ">
                                                            <div class="row">
                                                                @foreach($alllocations as $location)
                                                                <div class="col-md-2">
                                                                {{$location->shortname}}<br> 
                                                                    @foreach(getTimeSlot($i->format('Y-m-d'),$location->id,\Auth::user()->employee_id) as $slottime)
                                                                        <span><strong>{{$slottime->start_date->format('H:i')}} - {{$slottime->end_date->format('H:i')}}</strong></span>
                                                                    @endforeach
                                                                </div>
                                                                @endforeach
                                                                
                                                                {{-- <div class="col-md-2">
                                                                    Babyview <br>
                                                                    <span><strong>4:00 - 6:00</strong></span>
                                                                    <br>
                                                                    <span><strong>8:00 - 10:00</strong></span>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button class='btn interchange'><i class="glyphicon glyphicon-refresh"></i> Interchange</button>
                                                                </div> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @php($count++)
                                @endfor
                            </tbody>
                        </table>
                        <input type="submit" class="btn btn-primary" value="Save">
                    </form>
                </div>
            </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
              <!-- Modal -->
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
            /* alert(gstart.format('YYYY-MM-DD')+' '+gend.format('YYYY-MM-DD')); */
            location.href="/senior-manager/shifts?f="+gstart.format('YYYY-MM-DD')+"&t="+gend.format('YYYY-MM-DD')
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
