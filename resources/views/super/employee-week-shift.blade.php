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
                    <form method="post" action="/super/saveavailability/{{$employee_id}}">
                    {{@csrf_field()}}
                    <div class="emp-week-shift">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 col-md-12">
                                    <h3 class="month">Please type hours of unavailability of {{$employeedetail->first_name}} {{$employeedetail->last_name}}</h3>
                                    <div class="row">
                                        @php
                                        $begin = new DateTime( $last_sunday );
                                        $end   = new DateTime( $looplastdate );
                                        $count=1;
                                        @endphp
                                        @for($i = $begin; $i <= $end; $i->modify('+1 day'))
                                        <div class="col-md-3 col-sm-12">
                                            <div class="">
                                            <div class="mob-sched-block">  
                                                <h4>{{$i->format('l')}}</h4>  
                                                <div class="row">
                                                @php($storedavailablity=getEmpUnavialibility($i->format('l'),$employee_id))
                                                @if(!is_null($storedavailablity))
                                                    @php($starttime=$storedavailablity->starttime)
                                                    @php($endtime=$storedavailablity->endtime)
                                                @else
                                                    @php($starttime=null)
                                                    @php($endtime=null)
                                                @endif
                                                    <div class="col-md-4 col-block">
                                                        <input placeholder="start" type="text" class="form-control input-sm timepickertextstart" id="starttime_{{$count}}" name="starttime_{{$count}}" value="{{$starttime}}">
                                                    </div>
                                                    <div class="col-md-2 col-block text-center">
                                                        <p>to</p>
                                                    </div>
                                                    <div class="col-md-4 col-block">
                                                        <input placeholder="end" type="text" class="form-control input-sm timepickertextend" id="endtime_{{$count}}" name="endtime_{{$count}}" value="{{$endtime}}">
                                                    </div>
                                                </div>
                                                <input type="hidden" name="date_{{$count}}" value="{{$i->format('Y-m-d')}}">
                                                <!-- <div class="row">
                                                    <div class="col-md-2 col-block">
                                                        <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                                    </div>
                                                </div> -->
                                            </div>
                                    
                                            </div>
                                        </div>
                                        @php($count++)
                                        @endfor


                                    </div>
                                    
                                    <input type="submit" class="btn btn-success" value="Save">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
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
            location.href="/employee/shifts/week-shift?f="+gstart.format('YYYY-MM-DD')+"&t="+gend.format('YYYY-MM-DD')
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
                gend = moment(gstart).add(14, 'days')
            } else {
                gend = moment(picker.endDate).endOf('month');
                gstart = moment('16-'+gend.format('MM-YYYY'), 'DD-MM-YYYY')
            }
            getData() 
        })
        $('.btn-range').click(function() {
            var type = $(this).data('type'),
                start = gstart,
                end = gend
            if (type == 'previous') {
                gstart = start.subtract(7, 'days')
                gend = end.subtract(7, 'days')
            } else if(type == 'next') {
                gstart = start.add(7, 'days')
                gend = end.add(7, 'days')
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
            var weekStart = currentDate.clone().startOf('week');
            var weekEnd = currentDate.clone().endOf('week');
            /* gstart = moment().startOf('month') */
            gstart = weekStart
            gend = moment(weekStart).add(6, 'days')

            let day = parseInt(moment().format('DD'))
            /* if (day <= 15) {
                gstart = moment().startOf('month')
                gend = moment(gstart).add(14, 'days')
            } else {
                gend = moment().endOf('month');
                gstart = moment('16-'+gend.format('MM-YYYY'), 'DD-MM-YYYY')
            } */
        }
        for(i=1;i<=7;i++){
            $( "#starttime_" + i+','+"#endtime_" + i ).timepicker({
                template: false,
                showInputs: false,
                minuteStep: 5,
                defaultTime:false,
                showMeridian: false //24hr mode
            });
        }
    });
  </script>
@endsection
