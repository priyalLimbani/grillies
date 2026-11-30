@extends('layouts.super.master')
@section('bannerclass')
    <div class="order-banner internalbanner">
@endsection
    @section('bannercontent')
        <h2>Approve schedules</h2>
    @endsection

@section('maincontent')
    <div class="super-container">
        <div class="container-fluid">
          	<div class="main-container">
				<div class="form-group form-inline pull-left superadminfilters">
                    @if($drafts->count() > 0)
                        <select class="form-control" id="draft">
                            @foreach ($drafts as $item)
                                <option 
                                    data-start="{{$item->start_at->toDateString()}}"
                                    data-end="{{$item->end_at->toDateString()}}"
                                    value="{{$item->restaurant_location_id}}">
                                    {{$item->getRangeDate()}}
                                </option>
                            @endforeach
                        </select>
                    @endif
				</div>
          	    <table class="table table-responsive table-hover">
          	      	<thead>
          	      	  	<tr>
                            <th>Employee</th>
          	      	  	</tr>
          	      	</thead>
          	      	<tbody>
						<tr id="empty">
							<td colspan="9">No registered schedules</td>
						</tr>
          	      	</tbody>
				</table>
          	</div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
	</div><!-- /.second-banner -->
@endsection
@section('styles')
    @parent
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .table thead th,
        .table tbody td,
        .table tfoot td {
            width: 150px;
            text-align:center;
            vertical-align: middle;
        }
        .table tbody td:first-child,
        .table tbody td:last-child {
            text-align: left;
            vertical-align: middle;
        }
        .table tbody td:last-child {
            text-align:center;
        }
        .table tbody td > h5,
        .table tbody td > h6,
        .table tbody td > h4{
            margin-top: 5px;
            margin-bottom: 5px;
        }
        .table tbody td > hr {
            margin-top: 6px;
            margin-bottom: 6px;
        }
        .table tbody td.add-schedule {
            cursor: pointer;
            height: 80px;
        }
        .form-inline {
            width: 180px;
        }
        .feedback-invalid {
            color: red;
            display: none;
        }
        .form-control.invalid {
            border: 1px solid red;
        }
        .schedule {
            margin-top: 5px;
            border-top: 1px solid #ddd;
        }
        .text-warning {
            color: #ffc107!important;
        }
        .ajs-message {
            color: #fff!important;
        }
        .schedule:first-child {
            border-top: none;
        }
        .schedule h4,
        .schedule h6 {
            margin-top: 5px;
            margin-bottom: 5px;
        }
        .text-warning {
            color: #ffc107!important;
        }
        .text-danger {
            color: #dc3545!important;
        }
    </style>
@endsection
@section('scripts')
    @parent
    <script src="/assets/js/moment.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/alertify.min.js"></script>
    <script type="text/javascript">
        $(function() {
            var select = $('#draft').find(':selected')
            var strStart = select.data('start')
            var strEnd = select.data('end')
            var gstart = moment(strStart, "YYYY-MM-DD").startOf('week')
            var gend = moment(strEnd, "YYYY-MM-DD").endOf('week')
            var session = JSON.parse(sessionStorage.getItem("arry"))
            var arry = session ? session : []
            setUpHeadTable()
            getData()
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
                dom.append(html)
            }
            function getData() {
                var draft = $('#draft').find(':selected')
                var tbody = $('.table tbody')
                let url = "{{route('schedules.get')}}"
                let data = {
                    start: moment(draft.data('start'), "YYYY-MM-DD").startOf('week').format("YYYY-MM-DD"),
                    end: moment(draft.data('end'), "YYYY-MM-DD").endOf('week').format("YYYY-MM-DD"),
                    location: draft.val(),
                    status: 'draft'
                }
                
                if (arry.length == 0)
                    $.ajax({
                        url: url,
                        data: data,
                    }).done(function( res ) {
                        arry = JSON.parse(res)
                        sessionStorage.setItem("arry", JSON.stringify(arry))
                        rederTableInit()
                    });
                else
                    rederTableInit()
            }
            function rederTableInit() {
                $.each(arry, function (key, row) {
                    renderRowTable(row)
                    renderCell(row) 
                })
            }
            function renderRowTable(obj) {
                var tbody = $('.table tbody')
                var newRow = ''
                tbody.children('#empty').remove()
                newRow = ''+
                '<tr id="'+obj.employee_id+'">'+
                    '<td>'+obj.name+'</td>'
                    
                for (let index = 0; index < gend.diff(gstart, 'days')+1; index++) {
                    newRow = newRow +
                        '<td id="'+obj.employee_id+'-'+index+'">'+
                        '</td>'
                }
                tbody.append(newRow)
            }
            function renderCell(data) {
                let eId = data.employee_id
                let div = ''
                let total_horus = total_paid = 0
                $.each(data.schedules, function(day, schedules) {
                    if ($('#'+eId+'-'+day).children('.schedule').length > 0)
					    $('#'+eId+'-'+day).children('.schedule').remove()
                        if (schedules) {
                        $.each(schedules, function(indx, val) {
                            if (val) {
                                let start = moment(val.start_date)
                                let end = moment(val.end_date)
                                let hours = getHours(end.diff(start))
                                div = ''+
                                    '<div id="d-'+day+'h-'+indx+'" class="schedule">'
                                if (val.status && val.status == 'draft')
                                    div = ''+
                                        '<div id="d-'+day+'h-'+indx+'" class="schedule text-warning" title="'+getTitle(val)+'">'
                                else if (val.status && val.status == 'delete')
                                    div = ''+
                                        '<div id="d-'+day+'h-'+indx+'" class="schedule text-danger" title="'+getTitle(val)+'">'
                                div =  div +
                                    '<span class="location"><b>'+val.location+'</b></span>'+
                                    '<h6>'+
                                        '<span class="start">'+start.format('HH:mm')+'</span>'+
                                        '-'+
                                        '<span class="end">'+(end.format('HH:mm') == '23:59' ? '00:00' : end.format('HH:mm'))+'</span>'+
                                    '</h6>'+
                                    '<h4><b>'+hours+'</b></h4>'+
                                    '<button'+
                                        ' data-s="d-'+day+'h-'+indx+'"'+
                                        ' data-id="'+val.id+'"'+
                                        ' data-type="active"'+
                                        ' data-start="'+val.start_date+'"'+
                                        ' data-end="'+val.end_date+'"'+
                                        ' data-status="'+val.status+'"'+
                                        ' type="button" class="btn btn-xs btn-success btn-approv">'+
                                            '<i class="fas fa-check"></i>'+
                                        '</button>'+
                                    '&nbsp;&nbsp;'+
                                    '<button'+
                                        ' data-s="d-'+day+'h-'+indx+'"'+
                                        ' data-id="'+val.id+'"'+
                                        ' data-type="delete"'+
                                        ' data-status="'+val.status+'"'+
                                        ' type="button" class="btn btn-xs btn-danger btn-approv">'+
                                            '<i class="fas fa-times"></i>'+
                                        '</button>'+
                                '</div>'
                                $('#'+eId+'-'+day).append(div)
                                total_horus = total_horus + end.diff(start)
                                total_paid = total_paid + ((data.hourly_rate/60) * (end.diff(start) / (60*1000)).toFixed(0))
                            }
                        })
                    }
                    div = ''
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
            $(document).on('click', '.btn-approv', function() {
                let data = $(this).data()
                let url = "{{route('schedules.approved')}}"
                data['_token'] = $('meta[name=csrf-token]').attr('content')
        
                $.ajax({
                    method: "POST",
                    url: url,
                    data: data,
                }).done(function( res ) {
                    alertify.success('To be approved')
                    $('#'+data.s).remove()
                }).fail(function( res ) {
                    alertify.error('Error: '+res.responseJSON.error.message)
                })
            })
        })
    </script>
@endsection
