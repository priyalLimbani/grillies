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
                <div class="row">
                    <div class="col-sm-6 col-md-6">
                        <div class="form-group form-inline">
                            @if (\Auth::user()->role != 'manager' && request()->segment(1) != 'manager')
                                <select class="form-control locationfilter superfilter" name="location_filter">
                                    <option value="0" selected="">All locations</option>
                                    @foreach($locations as $item)
                                        <option value="{{$item->id}}">{{$item->shortname}}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="form-inline btn btn-success" data-toggle="modal" data-target="#exampleModal">
                                    Generate schedule
                                </button>
                                <button type="button" class="form-inline btn btn-primary" data-toggle="modal" data-target="#modal-sms">
                                    Notify schedule
                                </button>
                                @if($drafts)
                                    <a href="{{  \Auth::user()->role == 'super' ? route('schedules.approved.view') : route('senior.schedules.approved.view') }}" class="form-inline btn btn-warning">
                                        <span class="badge badge-light">{{$drafts}}</span>
                                        Schedule changes
                                    </a>
                                @endif
                            @else
                                <form id="form" action="{{ \Auth::user()->role != 'manager' && request()->segment(1) != 'manager' ? route('schedules.create') : route('manager.schedules.create', Request::segment(2)) }}" method="GET">
                                    <input type="hidden" name="restaurant_id" value="{{\Auth::user()->location()->id}}">
                                    <input type="hidden" name="start" value="{{$limitDate['minDate']}}">
                                    <input type="hidden" name="end" value="{{$limitDate['maxDate']}}">
                                    <button class="form-inline btn btn-success" type="submit">
                                        Edit schedules
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div> 
                    <div class="col-sm-6 col-md-6 text-right">
                        <div class="form-group form-inline">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" data-type="previous" class="btn-range btn btn-secondary"><</button>
                                <button type="button" data-type="next" class="btn-range btn btn-secondary">></button>
                            </div>
                            <div id="daterangetable" class="form-control">
                                <span>Xxx 00 - 00, 0000</span>
                            </div>
                        </div>
                    </div>
                </div>
 
                <div class="table-overf empty">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Sun 0/00</th>
                                <th>Mon 0/00</th>
                                <th>Tue 0/00</th>
                                <th>Wed 0/00</th>
                                <th>Thu 0/00</th>
                                <th>Fri 0/00</th>
                                <th>Sat 0/00</th>
                                @if (\Auth::user()->role != 'manager')
                                <th>Total of the week</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                          <tr id="empty"><td class="td-sticky">No registered schedules</td></tr>
                        </tbody>
                        @if (\Auth::user()->role != 'manager')
                        <tfoot>
                            <tr style="background: #fafafa;">
                                <td colspan="15"></td>
                                <td class="td-sticky sticky-right-150 "><h4><b>Total</b></h4></td>
                                <td id="total" class="td-sticky sticky-right"><h4><b>$0.00</b></h4></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
      @if (\Auth::user()->role != 'manager' && request()->segment(1) != 'manager')
        @include('schedule._modal')
        @include('schedule.modals._sms')
      @endif
@endsection
@section('styles')
<link rel="stylesheet" href="/assets/css/daterangepicker.css">
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/css/themes/bootstrap.min.css"/>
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
        text-align:center;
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
  @parent
  <script src="/assets/js/moment.min.js"></script>
  <script src="/assets/js/daterangepicker.min.js"></script>
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/alertify.min.js"></script>
  <script type="text/javascript">
    $(function() {
        sessionStorage.removeItem("arry")
        sessionStorage.removeItem("db")
        var gstart = gend = null;
        setUpData()
        cb(gstart, gend)
        setUpHeadTable()
        getData()
        function setUpData() {
            let day = parseInt(moment().format('DD'))
            if (day <= 15) {
                gstart = moment().startOf('month')
                gend = moment(gstart).add(14, 'days')
            } else {
                gend = moment().endOf('month');
                gstart = moment('16-'+gend.format('MM-YYYY'), 'DD-MM-YYYY')
            }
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
            dom.append(html)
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
                    $('td#total h4 b').text('$0.00')
                    $('.table tbody tr').remove()
                    $('.table-overf').addClass('empty')
                    tbody.append(''+
                        '<tr id="empty"><td class="td-sticky">Searching schedule...</td></tr>'+
                    '')
                }
            }).done(function( data ) {
                tbody.children().remove()
                rows = JSON.parse(data)
                if (rows.length > 0) {
                    $('.table-overf').removeClass('empty')
                    rederDataTable(rows)
                } else {
                tbody.append(''+
                    '<tr id="empty"><td class="td-sticky">No registered schedules</td></tr>'+
                    '')
                }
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
                gstart = start.subtract(15, 'days')
                gend = end.subtract(15, 'days')
            } else if(type == 'next') {
                gstart = start.add(15, 'days')
                gend = end.add(15, 'days')
            }
            rangeTable.data('daterangepicker').setStartDate(gstart)
            rangeTable.data('daterangepicker').setEndDate(gend)
            cb(gstart, gend)
            setUpHeadTable()
            getData()
        })
        $('.locationfilter').change(function() {
            getData($(this).val())
        })
    });
  </script>
@endsection
