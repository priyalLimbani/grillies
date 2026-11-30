@extends('layouts.super.master')
@section('bannerclass')
  <div class="order-banner internalbanner">
    @endsection
    @section('bannercontent')
      <h2>Schedule {{$location->shortname}}</h2>
    @endsection

    @section('maincontent')
      <div class="super-container">
        <div class="container-fluid">
          	<div class="main-container">
				<button id="add-employee" type="button" class="btn btn-success">
					Add employee
				</button>
				<div class="form-group form-inline pull-left superadminfilters">
					<select class="form-control" name="employee">
					<option value="0" selected>Select employee</option>
					@foreach($employees as $employee)
						
						<option 
							data-hourly="{{ $employee->hasPivot() ? $employee->getfirstPivot()->hourly_rate : 0}}"
							value="{{$employee->id}}">
							{{$employee->fullname}}
						</option>
					@endforeach
					</select>
					<br>
					<div id="feedback-employee" class="feedback-invalid">
						The location field is required.
					</div>
				</div>
          	    <table class="table table-responsive table-hover">
          	      	<thead>
          	      	  	<tr>
							<th>Employee</th>
							@php
								$start = Carbon::parse($start);
								$end = Carbon::parse($end);
							@endphp
							@for ($i = 0; $i < $start->diffInDays($end)+1; $i++)
								@php
									$d = $start->copy()->addDays($i)
								@endphp
								<th>{{substr($d->format('l'), 0, 3)}} {{$d->format('d/m')}}</th>
							@endfor
          	      	  	  	<th>Total</th>
          	      	  	</tr>
          	      	</thead>
          	      	<tbody>
						<tr id="empty">
							<td colspan="9">No registered schedules</td>
						</tr>
          	      	</tbody>
				</table>
				<div class="col-md-12">
					<form id="sync-form" action="{{route('schedules.sync', $location)}}" method="post">
						{{csrf_field()}}
						<input type="hidden" name="start" value="{{$start}}">
						<input type="hidden" name="end" value="{{$end}}">
						<input type="hidden" name="arry">
						<button id="save-schedule" type="button" class="btn btn-success pull-right">
							Save schedule
						</button>
					</form>
				</div> 
          	</div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
	  </div><!-- /.second-banner -->
	  @include('schedule.modals._create')
	  @include('schedule.modals._hourly')
	  @if (\Auth::user()->role == 'manager')
	  	@include('schedule.modals._note')
	  @endif
	  
@endsection
@section('styles')
<link rel="stylesheet" href="/assets/css/daterangepicker.css">
<link rel="stylesheet" href="/assets/css/bootstrap-timepicker.min.css">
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
</style>
@endsection
@section('scripts')
  @parent
  <script src="/assets/js/moment.min.js"></script>
  <script src="/assets/js/daterangepicker.min.js"></script>
  <script src="/assets/js/bootstrap-timepicker.min.js"></script>
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script>
	  $(".currency").inputmask("currency", {
			groupSeparator: ',',
			placeholder: '0.00',
			numericInput: true,
			autoGroup: false
		})
		$('.time').timepicker({
			minuteStep: 1,
			showMeridian: false
		})
  </script>
  <script type="text/javascript">
    $(function() {
		var session = JSON.parse(sessionStorage.getItem("arry"))
		var sessionDB = JSON.parse(sessionStorage.getItem("db"))
		var arry = session ? session : []
		var db = sessionDB ? sessionDB : []
		var type = 'normal'
        var gstart = moment("{{$start}}").startOf('week');
        var gend = moment("{{$end}}").endOf('week');
		getData()
		fullData()
		
		$('#add-employee').click(function() {
			var selectEmployee = $('select[name=employee]')
			if (validateSelect()) {
				selectEmployee.toggleClass('invalid')
				$('#feedback-employee').css('display', 'block')
			} else {
				var emplyVal = selectEmployee.children('option:selected').val()
				var emplyText = selectEmployee.children('option:selected').text()
				var emplyHour = selectEmployee.children('option:selected').data('hourly')
				if (emplyHour == 0) {
					$('#model-hourly').modal('toggle')
					$('#model-hourly .modal-title small').text(emplyText)
					sessionStorage.setItem("obj", JSON.stringify({
						employee_id: emplyVal,
						name: emplyText,
						schedules: [],
						hourly_rate: emplyHour,
						total_horus: 0.00,
						total_paid: 0.00,
					}))
				} else {
					let obj = {
						employee_id: emplyVal,
						name: emplyText,
						schedules: [],
						hourly_rate: emplyHour,
						total_horus: 0.00,
						total_paid: 0.00,
					}
					pushArray(obj)
				}
			}
		})
		function pushArray(obj) {
			if (!arry.inArray(function(o) { return o.employee_id == obj.employee_id })) {
				renderRowTable(obj)
				arry.push(obj)
				sessionStorage.setItem("arry", JSON.stringify(arry))
			}
		}
		function validateSelect() {
			var val = $('select[name=employee]').val()
			return val == 0
		}
		$('select[name=employee]').change(function () {
			var val = $(this).val()
			if (val != 0) {
				$(this).removeClass('invalid')
				$('#feedback-employee').css('display', 'none')
			}
		})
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
						'<button type="button" '+
							'class="add-schedule"'+
							'data-day="'+index+'"'+
							'data-emply="'+obj.employee_id+'"'+
						'>'+
						'Add schedule</button>'+
					'</td>'
			}
			newRow = newRow +
				'<td class="total-row">'+
					'<h6><b>00:00</b></h6>'+
                    '<h4><b>$0.00</b></h4>'+
                '</td>'+
			'</tr>'
			tbody.append(newRow)
		}
		function rederTableInit() {
			$.each(arry, function (key, row) {
				renderRowTable(row)
				renderCell(row) 
			})
		}
		Array.prototype.inArray = function(comparer) { 
			for(var i=0; i < this.length; i++) { 
				if(comparer(this[i])) return true; 
			}
			return false; 
		}; 
		$('#add-hourly').click(function () {
			let obj = JSON.parse(sessionStorage.getItem("obj"))
			let hourly = $('input[name=hourly_rate]').val()
			if (hourly == '')
				$('input[name=hourly_rate]').addClass('invalid')
			else {
				$('input[name=hourly_rate]').removeClass('invalid')
				obj.hourly_rate = parseFloat(hourly.substr(2))
				sessionStorage.removeItem("obj")
				pushArray(obj)
				$('#model-hourly').modal('toggle')
			}
		})

		$(document).on('click', '.add-schedule', function () {
			let emply = $(this).attr('data-emply')
			let day = $(this).attr('data-day')
			let date = moment(gstart).add(day, 'days')
			let data  = arry.find(function(row){
				return row.employee_id == emply
			})
			sessionStorage.setItem("data", JSON.stringify(data))
			sessionStorage.setItem("day", day)
			sessionStorage.setItem("date", date.format('DD-MM-YYYY'))
			$('#model-create').modal('toggle')
			$('.modal-title span').text(date.format('ddd, DD/MM'))
			$('.modal-title small').text(data.name)
			$('#total_hours').text('$ '+calcHourlyRate())
		})
		$('input[name=start_time]').timepicker().on('changeTime.timepicker', function(e) {
			validteInpuTime('end_time')
			validateRegister()
				
		})
		$('input[name=end_time]').timepicker().on('changeTime.timepicker', function(e) {
			validteInpuTime('start_time')
			validateRegister()
		})
		function diffHours() {
			let strStart = sessionStorage.getItem("date")+' '+$('input[name=start_time]').val()
			let strEnd = sessionStorage.getItem("date")+' '+$('input[name=end_time]').val()
			let inputStart = moment(strStart, 'DD-MM-YYYY HH:mm')
			let inputEnd = moment(strEnd, 'DD-MM-YYYY HH:mm')
			if (!isScheduleNormal()) {
				inputEnd.add(1, 'days')
				$('.modal-title span').text(inputStart.format('DD')+' - '+inputEnd.format('DD/MM'))
			} else
				$('.modal-title span').text(inputStart.format('ddd, DD/MM')) 
			
			let minute = inputEnd.diff(inputStart, 'minute')
			$('label[for=start_time] span').text(inputStart.format('ddd, DD/MM'))
			$('label[for=end_time] span').text(inputEnd.format('ddd, DD/MM'))
			return minute
		}
		function calcHourlyRate() {
			let hours = diffHours()
			let data = JSON.parse(sessionStorage.getItem("data"))
			return (data.hourly_rate * (hours / 60)).toFixed(2)
		}
		function validteInpuTime(params, boo = true) {
			let dom = $('input[name='+params+']')
			$('.time').removeClass('invalid')
			if (isScheduleNormal())
				if (diffHours() < 0)
					dom.addClass('invalid')
				else 
					dom.removeClass('invalid')
			if (diffHours() > 0)
				$('#total_hours').text('$ '+calcHourlyRate())
			else
				$('#total_hours').text('$ 0.00')
		}
		$('#add-time').click(function() {
			let boo = true
			if (isScheduleNormal()) 
				if (diffHours() <= 0) {
					$('.time').addClass('invalid')
					return 
				return 
					return 
				}
			let data = JSON.parse(sessionStorage.getItem("data"))
			let day = sessionStorage.getItem("day")
			let date = sessionStorage.getItem("date")
			let startTime = $('input[name=start_time]').val()
			let endTime = $('input[name=end_time]').val()
			let start = moment(date+' '+startTime, 'DD-MM-YYYY HH:mm')
			let end = moment(date+' '+endTime, 'DD-MM-YYYY HH:mm')
			let index  = arry.findIndex(function(row){
				return row.employee_id == data.employee_id
			})
			let rows = getDataSchedule(start, end, day)
			
			if ($('#confict-schedule').attr('data-show') == 'true') {
				boo = $('input[name=resolve]').prop('checked')
			}
			if (boo) {
				data.schedules = insertSchedule(data.schedules, rows)
				arry[index] = renderCell(data)
				sessionStorage.setItem("arry", JSON.stringify(arry))
				$('#model-create').modal('toggle')
			}
		})
		$('#model-create').on('hidden.bs.modal', function (e) {
			$('#confict-schedule').css('display', 'none')
			$('#confict-schedule small').text('')
			$('#confict-schedule').attr('data-show', 'false')
			$('#resolve-confict').css('display', 'none')
			$('input[name=resolve]').prop('checked', false)
			$('#busy-schedule .render-class').remove()
			sessionStorage.removeItem("date")
			sessionStorage.removeItem("data")
			sessionStorage.removeItem("day")
		})
		function insertSchedule(data, rows) {
			$.each(rows, function (i, row) {
				if (typeof data[row.day] == 'undefined')
					data[row.day] = [] 
				clearSchedule(data[row.day], row.date.start_date, row.date.end_date)
				if (!data[row.day]) {
					data[row.day] = []
				}
				data[row.day][row.indx] = {
					start_date: row.date.start_date.format("YYYY-MM-DD HH:mm:ss"),
					end_date: row.date.end_date.format("YYYY-MM-DD HH:mm:ss"),
					status: "{{ \Auth::user()->role == 'manager' ? 'draft' : 'active' }}",
					note: $('#note') ? $('#note').val() : null
				}
			})
			return data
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
						if (val && uniqueDraft(schedules, val) && val.status != 'delete') {
							let start = moment(val.start_date)
							let end = moment(val.end_date)
							let hours = getHours(end.diff(start))
							div = ''+
                            	'<div id="s-'+indx+'" class="schedule">'
							if (val.status && val.status == 'draft' && !val.note)
								div = ''+
									'<div id="s-'+indx+'" class="schedule" title="Waiting for approval">'
							else if (val.status && val.status == 'draft' && val.note)
								div = ''+
									'<div id="s-'+indx+'" class="schedule" title="Waiting for approval - note: '+val.note+'">'
							div =  div +
								'<h6>'+
									'<span class="start">'+start.format('HH:mm')+'</span>'+
									'-'+
									'<span class="end">'+(end.format('HH:mm') == '23:59' ? '00:00' : end.format('HH:mm'))+'</span>'+
								'</h6>'+
								'<h4><b>'+hours+'</b></h4>'+
								'<button'+
									' data-eid="'+eId+'"'+
									' data-day="'+day+'"'+
									' data-indx="'+parseInt(start.format("HH"))+'"'+
									' type="button" class="btn btn-xs btn-danger btn-remove">X</button>'+
							'</div>'
							$('#'+eId+'-'+day).append(div)
							total_horus = total_horus + end.diff(start)
							total_paid = total_paid + ((data.hourly_rate/60) * (end.diff(start) / (60*1000)).toFixed(0))
						}
					})
				}
				div = ''
			})
			
			data.total_horus = total_horus
			data.total_paid = total_paid.toFixed(2)
			renderTotal(data)
			return data
		}
		function renderTotal(data) {
			let eId = data.employee_id
			let tr = $('tr#'+eId)
			let td = tr.children('.total-row')
			td.children().remove()
			let total_paid = parseFloat(data.total_paid).toFixed(2)
			td.append(''+
				'<td class="total-row">'+
						'<h6><b>'+getHours(data.total_horus)+'</b></h6>'+
						'<h4><b>$'+total_paid+'</b></h4>'+
					'</td>'+
				'</tr>'+
			'')
		}
		function setHours(start, end) {
			return moment.utc(end.diff(start)).format("HH:mm");
		}
		$(document).on('click', '.btn-remove', function () {
			let eid = $(this).data('eid')
			let day = $(this).data('day')
			let indx = $(this).data('indx')
			let data  = arry.find(function(row){
				return row.employee_id == eid
			})
			let index  = arry.findIndex(function(row){
				return row.employee_id == eid
			})
			@if (\Auth::user()->role == 'manager')
				
				if (data.schedules[day][indx].id) {
					sessionStorage.setItem("day", day)
					sessionStorage.setItem("indx", indx)
					sessionStorage.setItem("data", JSON.stringify(data))
					sessionStorage.setItem("index", index)
					$('#model-note').modal('toggle')
				} else
					data.schedules[day][indx] = null
			@else
				data.schedules[day][indx] = null
			@endif
			@if (\Auth::user()->role != 'manager')
				arry[index] = data
				sessionStorage.setItem("arry", JSON.stringify(arry))
				$('.table tbody tr').remove()
				rederTableInit()
			@endif
		})
		$('#model-note').on('show.bs.modal', function (e) {
			let day = sessionStorage.getItem("day")
			let indx = sessionStorage.getItem("indx")
			let data = JSON.parse(sessionStorage.getItem("data"))
			let index = sessionStorage.getItem("index")
			let date = data.schedules[day][indx]
			$('.modal-title small').text(data.name)
			let start = moment(date.start_date, 'DD-MM-YYYY HH:mm:ss')
			let end = moment(date.end_date, 'DD-MM-YYYY HH:mm:ss')
			$('.modal-title span').text(start.format('ddd, DD/MM - HH:mm')+'/'+end.format('HH:mm'))
			$('#model-note #note').val('')
		})
		$('#model-note .btn-delete').click(function () {
			let day = sessionStorage.getItem("day")
			let indx = sessionStorage.getItem("indx")
			let data = JSON.parse(sessionStorage.getItem("data"))
			let index = sessionStorage.getItem("index")
			data.schedules[day][indx].status = 'delete'
			data.schedules[day][indx].note = $('#model-note #note').val()
			arry[index] = data
			sessionStorage.setItem("arry", JSON.stringify(arry))
			$('.table tbody tr').remove()
			rederTableInit()
			$('#model-note').modal('toggle')
		})
		$('#model-note').on('hidden.bs.modal', function (e) {
			$('#model-note #note').val('')
			sessionStorage.removeItem("day")
			sessionStorage.removeItem("indx")
			sessionStorage.removeItem("data")
			sessionStorage.removeItem("index")
		})
		$('#save-schedule').click(function () {
			@if (\Auth::user()->role != 'manager')
				setupSendArray()
			@endif
			let data = JSON.parse(sessionStorage.getItem("arry"))
			sessionStorage.removeItem("arry")
			sessionStorage.removeItem("db")
			$('input[name=arry]').val(JSON.stringify(data))
			document.getElementById('sync-form').submit()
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
		function getData() {
			var tbody = $('.table tbody')
			let url = "{{route('schedules.get')}}"
			let data = {
				start: gstart.format("YYYY-MM-DD"),
				end: gend.format("YYYY-MM-DD"),
				location: "{{$location->id}}"
			}
			if (arry.length == 0)
				$.ajax({
					url: url,
					data: data,
				}).done(function( data ) {
					arry = JSON.parse(data)
					sessionStorage.setItem("arry", JSON.stringify(arry))
					rederTableInit()
				});
			else
				rederTableInit()
        }
		function fullData() {
			let url = "{{route('schedules.get')}}"
			let data = {
				start: gstart.format("YYYY-MM-DD"),
				end: gend.format("YYYY-MM-DD"),
				except: "{{$location->id}}",
			}
			if (db.length == 0)
				$.ajax({
					url: url,
					data: data,
				}).done(function( data ) {
					db = JSON.parse(data)
					sessionStorage.setItem("db", JSON.stringify(db))
				});
		}
		function unique(schedule) {
			let date = sessionStorage.getItem("date")
			let startTime = $('input[name=start_time]').val()
			let endTime = $('input[name=end_time]').val()
			let start = moment(date+' '+startTime, 'DD-MM-YYYY HH:mm')
			let end = moment(date+' '+endTime, 'DD-MM-YYYY HH:mm')
			if (!isScheduleNormal())
				end.add(1, 'days')
			
			var boo = true
			$.each(schedule, function (i, v) {
				if (v) {
					let start_date = moment(v.start_date, 'YYYY-MM-DD HH:mm:ss')
					let end_date = moment(v.end_date, 'YYYY-MM-DD HH:mm:ss').subtract(1, 'seconds')
					let endC = moment(end).subtract(1, 'seconds')
					if (!isScheduleNormal())
						endC.add(1, 'days')
					if(start_date.isBetween(start, end) || end_date.isBetween(start, end)) {
						boo = false
						return 
					} else if(start.isBetween(v.start_date, v.end_date) || endC.isBetween(v.start_date, v.end_date)) {
						boo = false
						return 
					} 
				}
					
			})
			return boo
		}
		function uniqueDraft(schedule, obj) {
			var boo = true
			if (obj.status == 'active') {
				let start = moment(obj.start_date, 'YYYY-MM-DD HH:mm:ss')
				let end = moment(obj.end_date, 'YYYY-MM-DD HH:mm:ss')
				if (!isScheduleNormal())
					end.add(1, 'days')
				
				$.each(schedule, function (i, v) {
					if (v && v.status == 'draft') {
						let start_date = moment(v.start_date, 'YYYY-MM-DD HH:mm:ss')
						let end_date = moment(v.end_date, 'YYYY-MM-DD HH:mm:ss').subtract(1, 'seconds')
						let endC = moment(end).subtract(1, 'seconds')
						
						if (!isScheduleNormal())
							endC.add(1, 'days')
						if(start_date.isBetween(start, end) || end_date.isBetween(start, end)) {
							boo = false
							return 
						}
					}
				})
			}
			return boo
		}
		function validateRegister() {
			$('#busy-schedule .render-class').remove()
			let data = JSON.parse(sessionStorage.getItem("data"))
			let day = sessionStorage.getItem("day")
			let index  = arry.findIndex(function(row){
				return row.employee_id == data.employee_id
			})
			if (!unique(arry[index].schedules[day])) {
				$('#confict-schedule').css('display', 'block')
				$('#confict-schedule small').text('If you continue to replace the conflicting schedules')
				$('#confict-schedule').attr('data-show', 'true')
				$('#resolve-confict').css('display', 'block')
				return 
			} 
			
			let dat  = db.find(function(row){
				return row.employee_id == data.employee_id
			})
			if (dat && !unique(dat.schedules[day])) {
				$('#confict-schedule').css('display', 'block')
				$('#busy-schedule').css('display', 'block')
				$('#confict-schedule small').text('The employee is not available for this schedule')
				$('#confict-schedule').attr('data-show', 'true')
				render(dat.schedules[day])
				return 
			}
			
			clearModalConflict()
		}

		function clearModalConflict() {
			$('#confict-schedule').css('display', 'none')
			$('#busy-schedule').css('display', 'none')
			$('#confict-schedule small').text('')
			$('#confict-schedule').attr('data-show', 'false')
			$('#resolve-confict').css('display', 'none')
			$('input[name=resolve]').prop('checked', false)
			$('#busy-schedule .render-class').remove()
		}
		function clearSchedule(data, start, end) {
			$.each(data, function (i, v) {
				let boo = false
				if (v) {
					let start_date = moment(v.start_date, 'YYYY-MM-DD HH:mm:ss')
					let end_date = moment(v.end_date, 'YYYY-MM-DD HH:mm:ss').subtract(1, 'seconds')
					let endC = moment(end).subtract(1, 'seconds')
					if(start_date.isBetween(start, end) || end_date.isBetween(start, end)) {
						boo = true 
					} else if(start.isBetween(v.start_date, v.end_date) || endC.isBetween(v.start_date, v.end_date)) {
						boo = true 
					} 
					if (boo) {
						data[i] = null
						boo = false
					}
				}
			})
		}
		function render(schedule) {
			$('#busy-schedule i').remove()
			let dom = $('#busy-schedule')
			$.each(schedule, function (i, v) {
				if (v) {
					let start_date = moment(v.start_date, 'YYYY-MM-DD HH:mm:ss')
					let end_date = moment(v.end_date, 'YYYY-MM-DD HH:mm:ss')
					dom.append(''+
						'<div class="render-class"><i>'+start_date.format('HH:mm')+' - '+end_date.format('HH:mm')+' | '+v.location+' </i><br></div>'+
					'')
				}
			})
		}
		$('input[name=type]').change(function() {
			clearModalConflict()
			type = $(this).val()
			if (type == 'normal') {
				$('.feedback').text('Hours on the same day')
				$('span.date ').css('display', 'none')
			} else if (type == 'night')  {
				$('.feedback').text('Schedules that continue until the next day')
				$('span.date ').css('display', 'inline')
			}
			validteInpuTime('start_time')
			validteInpuTime('end_time')
		})
		function isScheduleNormal() {
			return type == 'normal'
		}
		function getDataSchedule(start, end, day) {
			let rows = []
			if (isScheduleNormal()) {
				rows.push({
					day: parseInt(day),
					indx: parseInt(start.format("HH")),
					date: {
						start_date: start,
						end_date: end
					}
				})
			} else {
				let start_date = moment(end).startOf('day')
				let end_date = moment(start).endOf('day')
				rows.push({
					day: parseInt(day),
					indx: parseInt(start.format("HH")),
					date: {
						start_date: start,
						end_date: end_date
					}
				})
				rows.push({
					day: parseInt(day) + 1,
					indx: parseInt(start_date.format("HH")),
					date: {
						start_date: start_date.add(1, 'days'),
						end_date: end.add(1, 'days')
					}
				})
			}
			return rows
		}
		$('#model-create').on('show.bs.modal', function (e) {
			clearModalConflict()
			validteInpuTime('start_time')
			validteInpuTime('end_time')
			validateRegister()
		})
		@if (\Auth::user()->role != 'manager')
			function setupSendArray() {
				let data = JSON.parse(sessionStorage.getItem("arry"))
				let hours = [] 
				
				
				$.each(data, function(key, row) {
					$.each(row.schedules, function(day, schedule) {
						hours[day] = []
						$.each(schedule, function(indx, hour) {
							if(hour && uniqueDraft(schedule, hour)) {
								hours[day][indx] = hour
							}
						})
					})
					data[key].schedules = hours
					hours = []
				})
				sessionStorage.setItem("arry", JSON.stringify(data))
			}
		@endif
    });
  </script>
@endsection
