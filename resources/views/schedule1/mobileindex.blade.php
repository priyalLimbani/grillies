@extends('layouts.super.master')
@section('bannerclass')
    <div class="order-banner internalbanner">
@endsection
    @section('bannercontent')
        <h2>Schedules</h2>
        <div class="button-container">
            @foreach($locations as $location_top)
            <a class="btn btn-primary ml-2 scrolltolocation" href="javascript:void(0)" data-elementid="location_id_{{$location_top->id}}">{{substr($location_top->shortname,0,3)}}</a><br>

            @endforeach
        </div>
    @endsection

    @section('maincontent')
      <div class="super-container">
        <div class="container-fluid">
            <div class="main-container">
                <div class="row">
                    <div class="col-sm-6 col-md-6">
                        <div class="form-group form-inline">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <!-- <button type="button" class="btn-range btn btn-primary"  data-toggle="modal" data-target="#exampleModal">Load data from</button> -->
                                <!-- <button type="button" class="showmonthdates btn-range btn btn-secondary">Month View</button> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4 col-md-push-2">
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
                            <input type="hidden" class=>
                            
                        </div>
                    </div>
                    
                </div>
                @foreach($stored_time as $key=>$value)
                    <input type='hidden' class="{{$key}}" value="{{$value}}">
                @endforeach
                @foreach($unavailabilties as $unv)
                    <input type='hidden' class="unv_range_emp_{{$unv->employee_id}}_date_{{date('l',strtotime($unv->date))}}" starttime="{{$unv->starttime}}" endtime="{{$unv->endtime}}">
                @endforeach
                @foreach(maxWeeklyhours() as $weeklyhours)
                    <input type='hidden' class="maxhours_{{$weeklyhours->id}}" value="{{is_null($weeklyhours->hours)?0:$weeklyhours->hours}}">
                @endforeach
                <form method="post" action="/super/mobileschedules/create" id="mobilesubmit" class="scheduleform">
                <div class="mob-schedule">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 col-md-12">
                                <p class="month">{{$monthdate}}</p>
                                <ul class="day">
                                @php
                                $begin = new DateTime( $last_sunday );
                                $end   = new DateTime( $looplastdate );
                                @endphp
                                <input type="hidden" name="date-start" id="date-start" value="{{$begin->format('Y-m-d')}}">
                                <input type="hidden" name="date-end" id="date-end" value="{{$end->format('Y-m-d')}}">
                                <input type="hidden" name="date-selected" id="date-selected" value="{{$selected_date}}">
                                @php($cellno=1)
                                @php($dayno=1)
                                @for($i = $begin; $i <= $end; $i->modify('+1 day'))
                                <!-- <th>{{$i->format("d, l")}}</th> -->
                                    <li class="{{$i->format('Y-m-d')==$selected_date?'li-active':null}}">
                                    <a href="javascript:void(0)" class="linktonewdate" reflink="/super/mobileschedules?f={{$last_sunday}}&sd={{$i->format('Y-m-d')}}&t={{$looplastdate}}">
                                    {{$i->format("d")}}<br>{{substr($i->format("l"),0,1)}}
                                    </a>
                                    </li>
                                    @if($i->format('Y-m-d')==$selected_date)
                                        @php($cellno=$dayno)
                                    @endif
                                    @php($dayno++)
                                @endfor
                                </ul>
                                <p class="mb-date-day">{{date("d M Y, l",strtotime($selected_date))}}</p>
                            @php($allrowcounter=1)
                            @php ($sdate=$last_sunday)
                            @php ($tdate=$looplastdate)
                    
                            @foreach($locations as $location)
                             @php ($status=array())
                                @php ($sharray="")
                                @foreach($location->schedules as $sched)
                                    @php ($date_from_user=$sched->start_date)

                                  @if (check_in_range($sdate, $tdate, $date_from_user) || strtotime($sdate) == strtotime($date_from_user) || strtotime($tdate) == strtotime($date_from_user)) 
                                @if($sharray == "")
                                    @php ($sharray=$sched->id )
                                  
                                  @php  (array_push($status,$sched->approval_status))

                                @else   
                                  @php ($sharray= $sharray.
                                  ','.$sched->id)   
                                   
                                  @php  (array_push($status,$sched->approval_status))
                                @endif
                                                            
                                @endif
                            @endforeach

                             
                         @if(count($status) > 0 )

                             @php ($approval_status=$status[0])
                         @else
                            @php ($approval_status='Pending')
                          @endif   
                          

                               @if($approval_status == 'Pending')
                                    @php ($class='btn-danger')
                                    @php($tblclass='pending-schedule-table')
                                     @php ($readonly="")
                                    @else
                                     @php ($class='btn-success')
                                      @php($tblclass='') 
                                       @php ($readonly="readonly")
                                    @endif  
                                <div class="res-block alldata_{{$location->id}} {{ $tblclass }}" id="location_id_{{$location->id}}">
                                   <h4>{{$location->shortname}} <span class="glyphicon glyphicon-collapse-down"></span></h4>
                                  <input type="button" name="approval_status" value="{{ $approval_status }}" data-id="{{$sharray}}" class="btn-range btn {{$class}}  approval_status" > 
                                @for($rowno=1; $rowno< 14; $rowno++)
                                    @php($k=1)
                                    
                                    @php
                                    
                                    $begin = new DateTime( $last_sunday );
                                    $end   = new DateTime( $looplastdate );
                                    $i= new DateTime( $selected_date );
                                    @endphp
                                    @php($setempid=getSetEmployeeForRow($begin->format('Y-m-d'),$end->format('Y-m-d'),$location->id,$allrowcounter))
                                <div class="mob-sched-block maintimeblock {{(getEmployeeLeave($setempid,$i->format('Y-m-d')))?'disableall':null}} timingrow_{{$allrowcounter}} timingrow_date_{{$i->format('Y_m_d')}}" at_row="{{$allrowcounter}}"> 
                                    <div class="row">
                                        <div class="col-md-10 col-block {{(getEmployeeLeave($setempid,$i->format('Y-m-d')))?'disableall':null}}">
                                            <select class="form-control input-sm employeeselection" name="employee_for_row_{{$allrowcounter}}" rowcounterselect="{{$allrowcounter}}" location_id="{{$location->id}}">
                                                <option value="">Select employee</option>
                                                @foreach($location->employes as $emp)
                                                <option value="{{$emp->id}}" {{$setempid==$emp->id?'selected':null}}>{{$emp->first_name}} {{$emp->last_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="Add more" locationid="{{$location->id}}" rowno="{{$allrowcounter}}" cellno="{{$cellno}}"><span class="glyphicon glyphicon-plus"></span></button>
                                        </div>
                                    </div>
                                    <div class="timecontainer">
                                    @php($cellnoforremove=1)
                                    @forelse(getSetScheduleTime($i->format('Y-m-d'),$location->id,$allrowcounter,$cellno) as $storedData)

                                    <input type="hidden" name="weeknote" class="weeknote" value="{{ $storedData->note }}" />

                                        <div class="row timehtml">
                                            <div class="col-md-3 col-block">
                                                <input placeholder="start"  type="text" class="form-control input-sm timepickertextstart starttimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="{{$storedData->start_date->format('G:i A')}}" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$i->format('l')}}" forjsdate="{{$i->format('m-d-Y')}}" {{$readonly}}>
                                            </div>

                                            <div class="col-md-3 col-block">
                                                <input placeholder="end"  type="text" class="form-control input-sm timepickertextend endtimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="{{$storedData->end_date->format('G:i A')}}" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$i->format('l')}}" forjsdate="{{$i->format('m-d-Y')}}" {{$readonly}}>
                                            </div>
                                            <input type="hidden" class="timepickertextdate" name="datefor_timepickertext_{{$k}}" value="{{$i->format('Y-m-d')}}">
                                            <input type="hidden" class="timepickerlocation" name="locationfor_timepickertext_{{$k}}" value="{{$location->id}}">
                                            <input type="hidden" class="timepickercell" name="cellfor_timepickertext_{{$k}}" value="{{$cellno}}">
                                            <input type="hidden" class="rowpickerrow" name="rowfor_timepickertext_{{$k}}" value="{{$allrowcounter}}">
                                            @if($cellnoforremove>1)
                                                <input type='button' class='removetimeslot' value='x'>
                                            @endif
                                        </div>
                                        @php($k++)
                                        @php($cellnoforremove++)
                                    @empty
                                        <div class="row timehtml">
                                            <div class="col-md-3 col-block">
                                                <input placeholder="start"  type="text" class="form-control input-sm timepickertextstart starttimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$i->format('l')}}" forjsdate="{{$i->format('m-d-Y')}}" {{$readonly}}>
                                            </div>

                                            <div class="col-md-3 col-block">
                                                <input placeholder="end"  type="text" class="form-control input-sm timepickertextend endtimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$i->format('l')}}" forjsdate="{{$i->format('m-d-Y')}}" {{$readonly}}> 
                                            </div>
                                            
                                            <input type="hidden" class="timepickertextdate" name="datefor_timepickertext_{{$k}}" value="{{$i->format('Y-m-d')}}">
                                            <input type="hidden" class="timepickerlocation" name="locationfor_timepickertext_{{$k}}" value="{{$location->id}}">
                                            <input type="hidden" class="timepickercell" name="cellfor_timepickertext_{{$k}}" value="{{$cellno}}">
                                            <input type="hidden" class="rowpickerrow" name="rowfor_timepickertext_{{$k}}" value="{{$allrowcounter}}">
                                            @if($cellnoforremove>1)
                                                <input type='button' class='removetimeslot' value='x'>
                                            @endif
                                        </div>
                                        @php($cellnoforremove++)
                                    @endforelse
                                            <div class="col-md-2 col-block">
                                            @if((getEmployeeLeave($setempid,$i->format('Y-m-d'))))
                                            <button class="pull-right btn btn-danger btn-xs buttonfor_row_{{$allrowcounter}} buttonfor_row_{{$allrowcounter}}_date_{{$i->format('Y_m_d')}}">
                                                N/A
                                            </button>
                                            @else
                                                <button class="pull-right btn btn-primary btn-xs totalcelltime celltimefor_location_{{$location->id}} celltimefor_row_{{$allrowcounter}} buttonfor_row_{{$allrowcounter}} buttonfor_row_{{$allrowcounter}}_date_{{$i->format('Y_m_d')}}" rowcounter="{{$allrowcounter}}">
                                                0:0
                                                </button>
                                            @endif
                                            </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-block">
                                            
                                            <div class="totaltimediv timing_for_row_{{$allrowcounter}}">
                                                Danforth <span><strong>0:0</strong></span> <br>
                                                Bayview <span><strong>0:0</strong></span> <br>
                                                Dundas <span><strong>0:0</strong></span> <br><br>
                                                <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span>
                                            </div>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-danger rangeoverlap"></span>
                                    @if($rowno>1)
                                        <button type='button' class="btn btn-danger removerow btn-sm">Remove row</button>
                                    @endif
                                </div>
                                    @php($allrowcounter++)
                                @endfor
                                
                                    <button type="button" class="addmore_row btn-range btn btn-primary" location_id="{{$location->id}}">Add Employee</button>
                                </div>
                                 <input type="hidden" name="note" class="note" value="">
                            @endforeach


                            </div>
                      
                            <div class="res-block alldata_4">
                             <div class="col-sm-4">     
                                 <textarea class="form-control" id="noteS" name="noteS" rows="3" onblur="myFunction()"></textarea>
                            </div>
                           
                         </div>   
                        </div>
                    </div>
                </div>
                    <input type="hidden" name="total_timepicker" id="total_timepicker" value="">
                    <input type="submit" class="btn btn-success" value="Save">
                </form>
                
            </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
      @if (\Auth::user()->role != 'manager' && request()->segment(1) != 'manager')
        @include('schedule1._modal')
        @include('schedule1.modals._sms')
      @endif
@endsection
@section('styles')
<link rel="stylesheet" href="/assets/css/daterangepicker.css">
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/css/themes/bootstrap.min.css"/>
<style>
    .scrolltolocation{
        writing-mode: vertical-rl;
        text-orientation: upright;
        text-transform:uppercase;
        font-size: smaller;
        padding: 0;
        margin-top: 5px;
        margin-right: 0;
        margin-left: 0;
    }
    .button-container{
        position:fixed;
        right:0;
        top:20%;
        width:20px;
        z-index:999;
    }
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
    @if (\Auth::user()->role != 'manager' && request()->segment(1) != 'manager')
    #empty td.td-sticky {
        left: 50%;
        right: 50%;
        transform: translateX(-50%);
    }
    @endif
    .td-empty {
        vertical-align: middle!important;
        font-weight: 800;
        opacity: .4;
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
</style>
@endsection
@section('scripts')
<script src="/assets/js/moment.min.js"></script>
  <script src="/assets/js/daterangepicker.min.js"></script>
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/alertify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.js"></script>

<script>
    
    $(".locationtr").click(function(){
        let loc_id=$(this).attr('location_id');
        $(".childlocationtr_"+loc_id).toggle(800);
    })
    $(".addmore_row").click(function(){
        let loc_id=$(this).attr('location_id');
        $(".alldata_"+loc_id).find(".hiddenRow:hidden:first").show();
    })
    $(".disableall").find("input").val('').attr('readonly',"readonly");
    $(".disableall").find("button").attr('disabled',"disabled");
 
   var usrrole= "<?php echo Auth::user()->role;?>";
   
    if(usrrole == 'super' || usrrole =='seniormanager'){
     $(".approval_status").click(function(){
        var status=$(this).val();
        if(status == 'Pending'){
            var txtmsg='Once you approve, this data will show in Employee shifts and Salary hours. Please confirm';
            var updatestatus='Approved';
        }else{
            var txtmsg="Once you mark this Pending, this will not get counted in salary and will disappear from Employee shifts. Please confirm.";
             var updatestatus='Pending';
        }
        if (confirm(txtmsg)) {
            var id=$(this).attr('data-id');
            var button=$(this);
          $.ajax({
            url: "/manager/schedules/updateApproval",
            method:"POST",
            data: {id:id,updatestatus:updatestatus},    
               success: function(result){
                var data=$(button).val(result)
                if(result == 'Pending'){
                 $(button).removeClass("btn-success").addClass("btn-danger");
                }
                if(result == 'Approved'){                     
                    $(button).removeClass("btn-danger").addClass("btn-success");
                
               }
              }
            });
      }
    });    
}
</script>
<script type="text/javascript">
    var note=$(".weeknote").val();
    $("#noteS").val(note);
       function myFunction(){
             var note=$("#noteS").val();
             //alert(note);
            $(".note").val(note);
        }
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
            location.href="/super/mobileschedules?f="+gstart.format('YYYY-MM-DD')+"&t="+gend.format('YYYY-MM-DD')
        })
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
        function setUpHeadTable() {
            $('.table thead tr th').remove()
            let dom = $('.table thead tr')
            let diff = gend.diff(gstart, 'days')
            let date = moment(gstart)
            let html = '<th class="td-sticky sticky-left">Employee</th>'
            for (let index = 0; index <= diff; index++) {
                html = html + '<th>'+date.format('ddd DD/MM')+'</th>'
                date.add(1, 'days')
            }
            @if (\Auth::user()->role != 'manager')
            html = html + '<th class="td-sticky sticky-right">Total of the week</th>'
            @endif
            /* dom.append(html) */
        }
        function getData(dat = null) {
            let tbody = $('.table tbody')
            let url = "{{route('schedules.get')}}"
            let data = {
                start: gstart.format("YYYY-MM-DD"),
                end: gend.format("YYYY-MM-DD")
            }
            if (dat > 0)
                data['location'] = dat
            @if (\Auth::user()->role == 'manager')
                data['full'] = true
            @endif
            $.ajax({
                url: url,
                data: data,
                beforeSend: function( xhr ) {
                    /* $('td#total h4 b').text('$0.00')
                    $('.table tbody tr').remove()
                    $('.table-overf').addClass('empty')
                    tbody.append(''+
                        '<tr id="empty"><td class="td-sticky">Searching schedule...</td></tr>'+
                    '') */
                }
            }).done(function( data ) {
                /* tbody.children().remove()
                rows = JSON.parse(data)
                if (rows.length > 0) {
                    $('.table-overf').removeClass('empty')
                    rederDataTable(rows)
                } else {
                tbody.append(''+
                    '<tr id="empty"><td class="td-sticky">No registered schedules</td></tr>'+
                    '')
                } */
            });
            
        }
        function rederDataTable(rows) {
            let total = 0
            $.each(rows, function (key, row) {
                total += renderRowTable(row)
            })
            $('td#total h4 b').text('$'+total.toFixed(2))
        }
        function renderRowTable(obj) { 
            let tbody = $('.table tbody')
            let diff = gend.diff(gstart, 'days')
            let date = moment(gstart)
            let newRow = ''
            newRow = ''+
                '<tr id="'+obj.employee_id+'">'+
                    '<td class="td-sticky sticky-left">'+obj.name+'</td>'
            
            for (let index = 0; index <= diff; index++) {
                newRow = newRow + 
                    '<td id="'+obj.employee_id+'-'+date.format('DD-MM')+'" class="td-empty">'+
                        'Not assigned</td>'
                date.add(1, 'days')
            }
            @if (\Auth::user()->role != 'manager')
            newRow = newRow +
                    '<td class="td-sticky sticky-right total-row">'+
                        '<h6><b>'+getHours(obj.total_horus)+'</b></h6>'+
                        '<h4><b>$'+parseFloat(obj.total_paid).toFixed(2)+'</b></h4>'+
                    '</td>'+
			    '</tr>'
            @endif
            tbody.append(newRow)
            renderCell(obj)
            return obj.total_paid
        }
        function renderCell(obj) {
            let eId = obj.employee_id
			let div = ''
            $.each(obj.schedules, function(i, rows) {
                if (rows) {
                    $.each(rows, function(indx, dat) {
                        let start = moment(dat.start_date)
						let end = moment(dat.end_date)
                        let hours = getHours(end.diff(start))
                        let id = eId+'-'+start.format('DD-MM')
                        div = ''+
                            '<div id="s-'+indx+'" class="schedule">'
                        if (dat.status != 'active' && !dat.note)
                            div = ''+
                                '<div id="s-'+indx+'" class="schedule text-warning" title="'+getTitle(dat)+'">'
                        if (dat.user && dat.user.role == 'manager' && dat.status == 'active')
                            div = ''+
								'<div id="s-'+indx+'" class="schedule text-success" title="'+getTitle(dat)+'">'  
                        div =  div +
                            '<span class="location"><b>'+dat.location+'</b></span>'+
                            '<h6>'+
                                '<span class="start">'+start.format('HH:mm')+'</span>'+
                                '-'+
                                '<span class="end">'+ (end.format('HH:mm') == '23:59' ? '00:00' : end.format('HH:mm'))  +'</span>'+
                            '</h6>'+
                            '<h4><b>'+hours+'</b></h4>'+
                        '</div>'
                        if ($('td#'+id).hasClass('td-empty')){
                            $('td#'+id).removeClass('td-empty')
                            $('td#'+id).text('')
                        }
                        $('td#'+id).append(div)
                    })
                }
            })
        }
        function getTitle(dat) {
            let str = dat.status != 'active' ? 'Waiting for approval' : 'Note: '
            if (dat.note)
                str += dat.note
            if (dat.user)
                str += ' | Create: '+ dat.user.name
            if (dat.user_edit)
                str += ' | Edit: '+ dat.user_edit.name
            if (dat.user_approv)
                str += ' | Approved: '+ dat.user_approv.name
            return str
        }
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
        })
        $('.locationfilter').change(function() {
            getData($(this).val())
        })
        /* $('.addnewcellschedule').click(function(){ */
        $(document).on("click",".maintimeblock", function(){
            calcTime()
            employeeselection($(this).attr('at_row'))
        })
        $(document).on("click",".addnewcellschedule", function(){
            timehtml="<div class='row timehtml'>"+$(this).parent().parent().parent().find(".timehtml").html()+"<input type='button' class='removetimeslot' value='x'></div>";
            $(this).parent().parent().parent().find(".timecontainer").append(timehtml);
            setIdName()
            calcTime();
            employeeselection($(this).attr('rowno'));
        })
        isDirty=false;
        $(document).on("keyup",".timepickertextstart,.timepickertextend", function(){
            calcTime()
            isDirty=true;
            setIdName()
            employeeselection($(this).attr('at_row'))
        })
        testrow_no=null;
        $(document).on("focusout",".timepickertextstart,.timepickertextend", function(){
            testrow_no=$(this).attr('at_row');
        })
        $(document).on("click",".main-container", function(){
            var $target = $(event.target);
            if(!$target.closest('.employeeselection').length && !$target.closest('.addmore_row').length) {
                /* $('.employeeselection').hide(); */
                if(testrow_no!==null){
                    calcTime()
                    employeeselection(testrow_no)
                }
            }  
        })
        $(document).on("click",".timepickertextstart,.timepickertextend", function(){
            calcTime()
            employeeselection($(this).attr('at_row'))
        })
        $(document).on("click",".removetimeslot", function(){
            $(this).parent().remove();
            setIdName()
            calcTime()
            /* employeeselection($(this).attr('at_row')) */
        })
        $(document).on('click', '.removerow', function(){
            $(this).parent().find('.employeeselection').val('')
            $(this).parent().find('.totaltimediv').html('')
                calcTime()
                setIdName()
                /* employeeselection($(this).attr('at_row')) */
            $(this).parent().hide();
        });
        $(document).on("change",".employeeselection", function(){
            /* employeeselection($(this).attr('rowcounterselect')) */
            var token=$("input[name='_token']").val();
            var emp_id=$(this).val();
            var row=$(this).attr("rowcounterselect");
            var loc_id=$(this).attr("location_id");
            var start_date= "{{$last_sunday}}";
            var end_date= "{{$looplastdate}}";
            found=false;
            $(".employeeselection").each(function(){
                if($(this).attr('location_id')==loc_id && $(this).attr('rowcounterselect')!=row && emp_id!=''){
                    if($(this).val()==emp_id){
                        found=true;
                    }
                }
            });
            if(found){
                $(this).val('')
                calcTime()
                setIdName()
                /* employeeselection($(this).attr('at_row')) */
                alert('Employee already selected')
                return false;
            }
            $.ajax({
                    type:'POST',
                    data: {'_token': token, 'emp_id':emp_id, 'row':row, 'start_date':start_date,'end_date':end_date},
                    url:'/dates-on-leave',
                    success:function(response){
                        $('.timingrow_'+row).find('input').removeAttr('readonly');
                        $('.timingrow_'+row).find('button').removeAttr('disabled');
                        
                        $('.buttonfor_row_'+row).addClass("totalcelltime").addClass("celltimefor_location_"+loc_id).addClass('celltimefor_row_'+row).removeClass('btn-danger').addClass('btn-primary').html("0:0");

                        response.forEach(function(el) {
                            $('.buttonfor_row_'+row+'_date_'+el).removeClass("totalcelltime").removeClass("celltimefor_location_"+loc_id).removeClass('celltimefor_row_'+row).removeClass('btn-primary').addClass('btn-danger').html('N/A');
                            $('.timingrow_date_'+el).find('input').attr('readonly','readonly');
                            $('.timingrow_date_'+el).find('button').attr('disabled','disabled');
                        })
                        /* employeeselection(row)
                        calcTime() */
                        calcTime()
                        setIdName()
                        employeeselection($(this).attr('at_row'))
                    }
            });
        })
        function dateRangeOverlaps(a_start, a_end, b_start, b_end) {
            d1=a_start.split(' ')[0]+ ' ' + pad(parseInt(a_start.split(' ')[1].split(':')[0])) + a_start.split(' ')[1].split(':')[1]
            d2=a_end.split(' ')[0]+ ' ' + pad(parseInt(a_end.split(' ')[1].split(':')[0])) + a_end.split(' ')[1].split(':')[1]
            d3=b_start.split(' ')[0]+ ' ' + pad(parseInt(b_start.split(' ')[1].split(':')[0])) + b_start.split(' ')[1].split(':')[1]
            d4=b_end.split(' ')[0]+ ' ' + pad(parseInt(b_end.split(' ')[1].split(':')[0])) + b_end.split(' ')[1].split(':')[1]
            if (d1 <= d3 && d3 <= d2) return true; // b starts in a
            if (d1 <= d4   && d4   <= d2) return true; // b ends in a
            if (d3 <  d1 && d2   <  d4) return true; // a in b
            /* if (a_start <= b_start && b_start <= a_end) return true; // b starts in a
            if (a_start <= b_end   && b_end   <= a_end) return true; // b ends in a
            if (b_start <  a_start && a_end   <  b_end) return true; // a in b */
            return false;
        }
        function pad(n){return n<10 ? '0'+n : n}
        function calcTime(){
            $(".timepickertextstart").each(function(){
                at_location=$(this).attr('at_location');
                at_cell=$(this).attr('at_cell');
                at_row=$(this).attr('at_row');
                startclassname="starttimefor_loc_"+at_location+"_row_"+at_row+"_cell_"+at_cell;
                endclassname="endtimefor_loc_"+at_location+"_row_"+at_row+"_cell_"+at_cell;
                cell_hours=0;
                cell_min=0;
                $("."+startclassname).each(function(){
                    thisid=$(this).attr('id');
                    /* console.log(thisid); */
                    loopnumber=thisid.split("_")[1];
                    starttime=$("#timepickertextstart_"+loopnumber).val();
                    endtime=$("#timepickertextend_"+loopnumber).val();
                    foremp=$("select[name='employee_for_row_"+at_row+"']").val();
                    fordate=$("#timepickertextend_"+loopnumber).attr('fordate');
                    forjsdate=$("#timepickertextend_"+loopnumber).attr('forjsdate');
                    unv_classname="unv_range_emp_"+foremp+"_date_"+fordate;
                    if(starttime!='' && endtime!=''){
                        if(parseInt(starttime.split(':')[0])>parseInt(endtime.split(':')[0])){
                            dt1 = new Date("07-26-2020 "+starttime);
                            dt2 = new Date("07-27-2020 "+endtime);
                            jsdt1 = "07-26-2020 "
                            jsdt2 = "07-27-2020 "
                        }
                        else{
                            dt1 = new Date("07-27-2020 "+starttime);
                            dt2 = new Date("07-27-2020 "+endtime);
                            jsdt1 = "07-27-2020 "
                            jsdt2 = "07-27-2020 "
                        }
                        if($("."+unv_classname).length>0){
                            r1 = $("."+unv_classname).attr('starttime')
                            r2 = $("."+unv_classname).attr('endtime')
                            d1strt=jsdt1+r1;
                            d1end=jsdt2+r2
                            d2strt=jsdt1+starttime
                            d2end=jsdt2+endtime
                            if(dateRangeOverlaps(d1strt,d1end,d2strt,d2end)){
                                $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('Unavailable from '+r1+' to '+r2);
                            }
                            else{
                                $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('');
                            }
                        }
                        else{
                            $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('');
                        }
                        differencetime_arr=diff_hours(dt1,dt2)
                        cell_hours=cell_hours+differencetime_arr[0];
                        cell_min=cell_min+differencetime_arr[1];
                         console.log(differencetime_arr)
                        /*console.log(cell_hours+":"+cell_min) */
                    }
                    /* alert(); */

                })
                if(cell_min>59){
                more_hour=timeConvert(cell_min/60)[0];
                cell_min=timeConvert(cell_min/60)[1];
                }
                else{
                more_hour=0;
                }
                /* alert(more_hour+':'+newcell_min) */
                cell_hours=cell_hours+more_hour
                /* cell_hours=cell_hours+more_hour */
                $(this).parent().parent().parent().parent().find('.totalcelltime').html(cell_hours+":"+cell_min)
                
    /*             
                starttime=$("#timepickertextstart_"+loopnumber).val();
                endtime=$("#timepickertextend_"+loopnumber).val(); */
                /* setIdName() */
            })
        }
        setIdName()
        calcTime()
        employeeselection()
        function setIdName(){
            
            timepickertextstart=document.getElementsByClassName('timepickertextstart');
            timepickertextend=document.getElementsByClassName('timepickertextend');
            timepickertextdate=document.getElementsByClassName('timepickertextdate');
            timepickerlocation=document.getElementsByClassName('timepickerlocation');
            timepickercell=document.getElementsByClassName('timepickercell');
            rowpickerrow=document.getElementsByClassName('rowpickerrow');
            
            for(i=1;i<= timepickertextstart.length ; i++){
                timepickertextstart[i-1].setAttribute("name","timepickertextstart_" + i);
                timepickertextend[i-1].setAttribute("name","timepickertextend_" + i);
                timepickertextstart[i-1].setAttribute("id","timepickertextstart_" + i);
                timepickertextend[i-1].setAttribute("id","timepickertextend_" + i);

                timepickertextdate[i-1].setAttribute("name","datefor_timepickertext_" + i);
                timepickerlocation[i-1].setAttribute("name","locationfor_timepickertext_" + i);
                timepickercell[i-1].setAttribute("name","cellfor_timepickertext_" + i);
                rowpickerrow[i-1].setAttribute("name","rowfor_timepickertext_" + i);
                $( "#timepickertextstart_" + i ).timepicker({
                    template: false,
                    showInputs: false,
                    minuteStep: 5,
                    defaultTime:false,
                     showMeridian: false //24hr mode 
                });
                $( "#timepickertextend_" + i ).timepicker({
                    template: false,
                    showInputs: false,
                    minuteStep: 5,
                    defaultTime:false,
                     showMeridian: false //24hr mode 
                });
            }
            $("#total_timepicker").val(i-1);
        }
    });
    function diff_hours(dt2, dt1) 
    {
        var diff =(dt2.getTime() - dt1.getTime()) / 1000;
        diff /= (60 * 60);
        hours= diff;
        if(hours<0){
            hours=hours*(-1);
        }
        return timeConvert(hours);

    }
    
    $('.linktonewdate').click(function(){
        redirectlink=$(this).attr('reflink');
    // Call ajax for pass data to other place
        $.ajax({
            type: 'POST',
            url: "/super/mobileschedules/create",
            data: $("#mobilesubmit").serialize(),
            success:function(data){
              location.href=redirectlink;
            } // getting filed value in serialize form
        })
    });
    function timeConvert(n) {
        var num = n*60;
        var hours = (num / 60);
        var rhours = Math.floor(hours);
        var minutes = (hours - rhours) * 60;
        var rminutes = Math.round(minutes);
        return [rhours, rminutes];
    }
    function employeeselection(rownoouter=0){
        $(".employeeselection").each(function(){
            if($(this).val()!=''){
                getvalues=getlocationwisetime($(this).val());
                max_hours = $('.maxhours_'+$(this).val()).val();
                max_hours = parseInt(max_hours);
                loc_1_h=getvalues[0]
                loc_1_m=getvalues[1]
                loc_2_h=getvalues[2]
                loc_2_m=getvalues[3]
                loc_3_h=getvalues[4]
                loc_3_m=getvalues[5]
                loc_4_h=getvalues[6]
                loc_4_m=getvalues[7]
                rowno=$(this).attr("rowcounterselect");
                location_id=$(this).attr("location_id");
                employee_id=$(this).val();
                stored_hours_1=parseInt($(".hours_emp_"+employee_id+"_location_id_"+1).val());
                stored_minutes_1=parseInt($(".minutes_emp_"+employee_id+"_location_id_"+1).val());
                stored_hours_2=parseInt($(".hours_emp_"+employee_id+"_location_id_"+2).val());
                stored_minutes_2=parseInt($(".minutes_emp_"+employee_id+"_location_id_"+2).val());
                stored_hours_3=parseInt($(".hours_emp_"+employee_id+"_location_id_"+3).val());
                stored_minutes_3=parseInt($(".minutes_emp_"+employee_id+"_location_id_"+3).val());
                stored_hours_4=parseInt($(".hours_emp_"+employee_id+"_location_id_"+4).val());
                stored_minutes_4=parseInt($(".minutes_emp_"+employee_id+"_location_id_"+4).val());
                
                if(!((loc_1_h+stored_hours_1)==0 && (loc_1_m+stored_minutes_1)==0)){
                    html="Danforth <span><strong>"+(loc_1_h+stored_hours_1)+":"+(loc_1_m+stored_minutes_1)+"</strong></span> <br>"
                }
                if(!((loc_2_m+stored_hours_2)==0 && (loc_2_m+stored_minutes_2)==0)){
                    html+="Bayview <span><strong>"+(loc_2_h+stored_hours_2)+":"+(loc_2_m+stored_minutes_2)+"</strong></span> <br>"
                }
                if(!((loc_3_m+stored_hours_3)==0 && (loc_3_m+stored_minutes_3)==0)){
                    html+="Dundas <span><strong>"+(loc_3_h+stored_hours_3)+":"+(loc_3_m+stored_minutes_3)+"</strong></span><br><br>"
                }
                if(!((loc_4_m+stored_hours_4)==0 && (loc_4_m+stored_minutes_4)==0)){
                    html+="Bloor <span><strong>"+(loc_4_h+stored_hours_4)+":"+(loc_4_m+stored_minutes_4)+"</strong></span><br><br>"
                }
                
                html+="<span class='total-tym'><span><strong>"+(loc_1_h+loc_2_h+loc_3_h+loc_4_h+stored_hours_1+stored_hours_2+stored_hours_3+stored_hours_4)+":"+(loc_1_m+loc_2_m+loc_3_m+loc_4_m+stored_minutes_1+stored_minutes_2+stored_minutes_3+stored_minutes_4)+" / "+max_hours+":00</strong></span>"
                
                if((loc_1_h+loc_2_h+loc_3_h+loc_4_h+stored_hours_1+stored_hours_2+stored_hours_3+stored_hours_4)>max_hours){
                    html+="<span data-toggle='tooltip' data-placement='top' title='Maximum hours exceeded' class='glyphicon glyphicon-alert'></span> </span>";

                }
                $(".timing_for_row_"+rowno).html(html)
            }
            else{
                if($(this).attr("rowcounterselect")!=rownoouter){
                    $(this).parent().parent().parent().hide();
                }
                rowno=$(this).attr("rowcounterselect");
                html="";
                /* html="Danforth <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Bayview <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Dundas <span><strong>"+0+":"+0+"</strong></span>" */
                $(".timing_for_row_"+rowno).html(html)
            }
        });
    }
    hideemptyrow();
    function hideemptyrow(){
        /* alert(); */
        $(".employeeselection").each(function(){
            if($(this).val()==''){
                $(this).parent().parent().parent().hide();
                $(this).parent().parent().parent().addClass("hiddenRow");
            }
        });
    }
    function getlocationwisetime(employee_id){
        
        loc_1_h=0
        loc_1_m=0
        loc_2_h=0
        loc_2_m=0
        loc_3_h=0
        loc_3_m=0
        loc_4_h=0
        loc_4_m=0
        $(".celltimefor_location_1").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_1_h=loc_1_h+htm_h;
                loc_1_m=loc_1_m+htm_m;
            }
        });
        $(".celltimefor_location_2").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_2_h=loc_2_h+htm_h;
                loc_2_m=loc_2_m+htm_m;
            }
        });
        $(".celltimefor_location_3").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_3_h=loc_3_h+htm_h;
                loc_3_m=loc_3_m+htm_m;
            }
        });
        $(".celltimefor_location_4").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_4_h=loc_4_h+htm_h;
                loc_4_m=loc_4_m+htm_m;
            }
        });

        return [loc_1_h, loc_1_m, loc_2_h, loc_2_m, loc_3_h, loc_3_m, loc_4_h, loc_4_m];
    }

/* 
    dt1 = new Date("07-27-2020 08:11 AM");
    dt2 = new Date("07-27-2020 1:14 PM");
    console.log(diff_hours(dt1, dt2)); */
    $(".scrolltolocation").click(function(){
      var idname=$(this).attr("data-elementid");
      $('html, body').animate(
          {
            scrollTop: $("#"+idname).offset().top,
          },
          500,
          'linear'
        )
  })
  function dateRangeOverlaps(a_start, a_end, b_start, b_end) {
        d1=a_start.split(' ')[0]+ ' ' + pad(parseInt(a_start.split(' ')[1].split(':')[0])) + a_start.split(' ')[1].split(':')[1]
        d2=a_end.split(' ')[0]+ ' ' + pad(parseInt(a_end.split(' ')[1].split(':')[0])) + a_end.split(' ')[1].split(':')[1]
        d3=b_start.split(' ')[0]+ ' ' + pad(parseInt(b_start.split(' ')[1].split(':')[0])) + b_start.split(' ')[1].split(':')[1]
        d4=b_end.split(' ')[0]+ ' ' + pad(parseInt(b_end.split(' ')[1].split(':')[0])) + b_end.split(' ')[1].split(':')[1]
        if (d1 <= d3 && d3 <= d2) return true; // b starts in a
        if (d1 <= d4   && d4   <= d2) return true; // b ends in a
        if (d3 <  d1 && d2   <  d4) return true; // a in b
        /* if (a_start <= b_start && b_start <= a_end) return true; // b starts in a
        if (a_start <= b_end   && b_end   <= a_end) return true; // b ends in a
        if (b_start <  a_start && a_end   <  b_end) return true; // a in b */
        return false;
    }
    function pad(n){return n<10 ? '0'+n : n}
  $(".scheduleform").submit(function(e){
      isoverlap=false;

        $(".employeeselection").each(function(){
            if($(this).val()!=''){
                rowno=$(this).attr("rowcounterselect");
                location_id=$(this).attr("location_id");
                empid=$(this).val();
                $(".employeeselection").each(function(){
                    inner_rowno=$(this).attr("rowcounterselect");
                    inner_location_id=$(this).attr("location_id");
                    innerempid=$(this).val();

                    if(location_id!=inner_location_id && empid==innerempid){
                        for(cell=1;cell<=7;cell++){
                            startclass='starttimefor_loc_'+location_id+'_row_'+rowno+'_cell_'+cell
                            endclass='endtimefor_loc_'+location_id+'_row_'+rowno+'_cell_'+cell
                            
                            innerstartclass='starttimefor_loc_'+inner_location_id+'_row_'+inner_rowno+'_cell_'+cell
                            innerendclass='endtimefor_loc_'+inner_location_id+'_row_'+inner_rowno+'_cell_'+cell

                            $("."+innerstartclass).each(function(){
                                /*  */
                                thisid=$(this).attr('id');
                                /* console.log(thisid); */
                                loopnumber=thisid.split("_")[1];
                                starttime=$("#timepickertextstart_"+loopnumber).val();
                                endtime=$("#timepickertextend_"+loopnumber).val();
                                
                                /* console.log(starttime)
                                console.log(endtime) */
                                if(starttime!='' && endtime!=''){
                                    
                                    if(parseInt(starttime.split(':')[0])>parseInt(endtime.split(':')[0])){
                                        jsdt1 = "07-26-2020 "
                                        jsdt2 = "07-27-2020 "
                                    }
                                    else{
                                        jsdt1 = "07-27-2020 "
                                        jsdt2 = "07-27-2020 "
                                    }
                                    d2strt=jsdt1+starttime
                                    d2end=jsdt2+endtime
                                    /* TO BE CHECK WITH EVERY COMBO IN SAME CELL */
                                    $("."+startclass).each(function(){
                                        /*  */
                                            innerloopthisid=$(this).attr('id');
                                            /* console.log(innerloopthisid); */
                                            innerlooploopnumber=innerloopthisid.split("_")[1];
                                            innerloopstarttime=$("#timepickertextstart_"+innerlooploopnumber).val();
                                            innerloopendtime=$("#timepickertextend_"+innerlooploopnumber).val();
                                            
                                            /* console.log(innerloopstarttime)
                                            console.log(innerloopendtime) */
                                            if(innerloopstarttime!='' && innerloopendtime!=''){
                                                
                                                if(parseInt(innerloopstarttime.split(':')[0])>parseInt(innerloopendtime.split(':')[0])){
                                                    innerloopjsdt1 = "07-26-2020 "
                                                    innerloopjsdt2 = "07-27-2020 "
                                                }
                                                else{
                                                    innerloopjsdt1 = "07-27-2020 "
                                                    innerloopjsdt2 = "07-27-2020 "
                                                }
                                                d1strt=innerloopjsdt1+innerloopstarttime
                                                d1end=innerloopjsdt2+innerloopendtime
                                                if(dateRangeOverlaps(d1strt,d1end,d2strt,d2end)){
                                                    /* overlap */
                                                    isoverlap=true
                                                }
                                            }
                                            /*  */
                                    });
                                    /* TO BE CHECK WITH EVERY COMBO IN SAME CELL */
                                }
                                /*  */
                            });
                        }
                    }
                    
                });
                
            }
        });
        if(isoverlap){
            e.preventDefault();
            console.log('Overlap timing');
            alert('Employee timing overlap');
        }
  });
  </script>
@endsection
