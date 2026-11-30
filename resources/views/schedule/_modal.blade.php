<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    {{ \Auth::user()->role != 'manager' && request()->segment(1) != 'manager' ? 'Generate schedule' : 'Edit schedule' }}
                </h3>
            </div>
            <div class="modal-body">
                @if (\Auth::user()->role != 'manager'  && request()->segment(1) != 'manager' )
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="type-new" name="type" value="new" checked>
                            <label class="form-check-label" for="type-new">New schedule</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="type-template" name="type" value="template">
                            <label class="form-check-label" for="type-template">Template schedule</label>
                        </div>
                        <div class="feedback">A new schedule will be generated</div>
                    </div>
                </div>
                <hr>
                @endif
                <form id="form" action="{{ \Auth::user()->role != 'seniormanager' ? route('schedules.create') : route('senior.schedules.create')}}" method="GET">
                    {{csrf_field()}}
                    <input type="hidden" name="start">
                    <input type="hidden" name="end">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Location:</label>
                            @if (\Auth::user()->role != 'manager'  && request()->segment(1) != 'manager')
                            <select name="restaurant_id" id="restaurant_id" class="form-control" required>
                                <option value="">Select a location</option>
                                @foreach($locations as $item)
                                    <option value="{{$item->id}}">{{$item->shortname}}</option>
                                @endforeach
                            </select>
                            <div id="feedback-restaurant" class="feedback-invalid">
                                The location field is required.
                            </div>
                            @elseif(\Auth::user()->location())
                                <input type="hidden" name="restaurant_id" id="restaurant_id" value="{{\Auth::user()->location()->id}}">
                                <div class="form-control">
                                    {{\Auth::user()->location()->shortname}}
                                </div>
                            @else
                                @php
                                    $location = $locations->where('id', request()->segment(2))->first();
                                @endphp
                                <input type="hidden" name="restaurant_id" id="restaurant_id" value="{{$location->id}}">
                                <div class="form-control">
                                    {{$location->shortname}}
                                </div>
                            @endif
                        </div>
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Schedule week:</label>
                            <div id="daterangemodal" class="form-control">
                                <span>Xxx 00 - 00, 0000</span>
                            </div>
                        </div>
                        <!--
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Hourly rate:</label>
                            <input class="form-control currency" type="text" name="hourly_rate" placeholder="$ 0.00">
                        </div>
                        -->
                    </div>
                    <div id="section-copy" class="row" style="display: none">
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Previous schedule:</label>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#" class="btn btn-success btn-submit">
                    {{ \Auth::user()->role != 'manager' ? 'Generate' : 'Edit' }}
                </a>
            </div>
        </div>
    </div>
</div>
@section('styles')
    @parent
<style>
    .modal-dialog {
        width: 320px;
    }
    .form-check {
        position: relative;
        display: block;
        padding-left: 1.25rem;
    }
    .form-check-inline {
        display: -ms-inline-flexbox;
        display: inline-flex;
        -ms-flex-align: center;
        align-items: center;
        padding-left: 0;
        margin-right: .75rem;
    }
    .feedback {
        font-size: 12px;
        margin-top: -10px;
    }
    .modal-body hr {
        margin-top: 11px;
        margin-bottom: 0px;
    }
    .daterangepicker {
        z-index: 99999;
    }
    .feedback-invalid {
        color: red;
        display: none;
    }
    .form-control.invalid {
        border: 1px solid red;
    }
</style>
@endsection
@section('scripts')
    @parent
<script>
$(function() {
    $(".currency").inputmask("currency", {
        groupSeparator: ',',
        placeholder: '0.00',
        numericInput: true,
        autoGroup: false
    })
    var minDate = moment().startOf('week'),
        mstart = moment().add(7, 'days').startOf('week'),
        mend = moment().add(7, 'days')
    function mcb(start, end) {
        $('#daterangemodal span').html(strFormtDate(start, end));
    }
    function strFormtDate(start, end, notSetup = null) {
        var str = '',
            start = start.startOf('week'),
            end = end.endOf('week')
        if (notSetup == null) {
            $('input[name=start]').val(start.format('YYYY-MM-DD'))
            $('input[name=end]').val(end.format('YYYY-MM-DD'))
        }
        
        
        if (start.format('DD') !== end.format('DD') && start.format('MM-YYYY') === end.format('MM-YYYY'))
            str = start.format('MMM DD') +' - '+end.format('DD, YYYY')
        else if (start.format('DD-MM') !== end.format('DD-MM') && start.format('YYYY') === end.format('YYYY'))
            str = start.format('MMM DD') +' - '+end.format('MMM DD, YYYY')
        return str
    }
    var rangeModal = $('#daterangemodal').daterangepicker({
        singleDatePicker: true,
        autoApply: true,
        startDate: mstart,
        endDate: mend,
        minDate: minDate,
        locale: {
          format: "YYYY-MM-DD",
        }
    }, mcb);
    mcb(mstart, mend);
    rangeModal.on('apply.daterangepicker', function(ev, picker) {
        var start = picker.startDate.startOf('week'),
            end = picker.endDate.endOf('week')
        rangeModal.data('daterangepicker').setStartDate(start)
        rangeModal.data('daterangepicker').setEndDate(end)
        $('input[name=start]').val(start.format('YYYY-MM-DD'))
        $('input[name=end]').val(end.format('YYYY-MM-DD'))
    })
    $('.btn-submit').click(function(e) {
        e.preventDefault()
        
        if (validateSelect()) {
            $('#restaurant_id').toggleClass('invalid')
            $('#feedback-restaurant').css('display', 'block')
        } else {
            document.getElementById('form').submit()
        }
        
    })
    function validateSelect() {
        var val = $('#restaurant_id').val()
        return val == ''
    }
    $('#restaurant_id').change(function () {
        var val = $(this).val()
        if (val != '') {
            $('#restaurant_id').removeClass('invalid')
            $('#feedback-restaurant').css('display', 'none')
        }
        getTemplate()
    })
    $('input[name=type]').change(function () {
        let type = ''
        if ($(this).prop('checked'))
            type = $(this).attr('id')
        
        if (type == 'type-template') {
            $('#section-new').css('display', 'none')
            $('#section-copy').css('display', 'block')
            $('#form').attr('action', "{{route('schedules.template.copy')}}")
            $('#form').attr('method', 'POST')
            getTemplate()
        } else if (type == 'type-new') {
            $('#section-copy').css('display', 'none')
            $('#section-new').css('display', 'block')
            $('#form').attr('action', "{{route('schedules.create')}}")
            $('#form').attr('method', 'GET')
            $('#form .template-date').remove()
        }
            
    })
    function getTemplate() {
        let location = $('#restaurant_id').val()
        let dom = $('#section-copy .col-md-12')
        
        if (location == '') {
            $('#restaurant_id').addClass('invalid')
            dom.append(''+
                '<div class="feedback-invalid" style="display: block">'+
                    'It is necessary to select a location.'+
                '</div>'+
            '')
        } else {
            $.ajax({
                url: "{{route('schedules.template')}}",
                data: { location: location },
                beforeSend: function( xhr ) {
                
                    $('#section-copy .feedback-invalid').remove()
                    $('#section-copy .form-check').remove()
                    dom.append(''+
                        '<div class="feedback-invalid" style="display: block; color: #636b6f;">'+
                            'Looking for schedule template for this location.'+
                        '</div>'+
                    '')
                    
                }
            }).done(function( data ) {
                
                let rows = JSON.parse(data)
                $('#section-copy .feedback-invalid').remove()
                if(rows.length == 0)
                    dom.append(''+
                        '<div class="feedback-invalid" style="display: block; color: #636b6f;">'+
                            'No previous schedules found.'+
                        '</div>'+
                    '')
                
                $.each(rows, function (key, value) {
                    let start = moment(value.start_date, 'YYYY-MM-DD HH:mm:ss')
                    let end = moment(value.end_date, 'YYYY-MM-DD  HH:mm:ss')
                    dom.append(''+
                        '<div class="form-check">'+
                            '<input class="form-check-input check-templates"'+
                                    ' data-start="'+value.start_date+'"'+
                                    ' data-end="'+value.end_date+'"'+
                                    ' type="checkbox" id="ct-'+key+'">'+
                            '<label class="form-check-label" for="ct-'+key+'">'+
                                strFormtDate(start, end, 1)+
                            '</label>'+
                        '</div>'+
                    '')
                })
                
            })
        }
    }
    $(document).on('change', '.check-templates', function(){
        $('#form .template-date').remove()
        $('#form').append(''+
            '<input type="hidden" name="template_start" value="'+$(this).data('start')+'" class="template-date">'+
            '<input type="hidden" name="template_end" value="'+$(this).data('end')+'" class="template-date">'+
        '')
    })
})
</script>
@endsection