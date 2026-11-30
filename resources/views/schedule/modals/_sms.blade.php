<div class="modal fade" id="modal-sms" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Notify schedule <br>
                    <small>Notify employees via SMS</small>
                </h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="exampleInputEmail1">Location:</label>
                        <select id="notify_restaurant" class="form-control">
                            <option value="">Select a location</option>
                            @foreach($locations as $item)

                                @if ($item->schedules->count() > 0)
                                    <option value="{{$item->id}}">{{$item->shortname}}</option>
                                @endif
                                
                            @endforeach
                        </select>
                        <div id="feedback-notify_restaurant" class="feedback-invalid">
                            The location field is required.
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="exampleInputEmail1">Schedule to notify:</label>
                        <div id="notify-daterangemodal" class="form-control">
                            <span>Xxx 00 - 00, 0000</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-submit">Send notify</button>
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
    var nstart = nend = null;
    var send = true
    setUpData()

    function setUpData() {
        let day = parseInt(moment().format('DD'))
        if (day <= 15) {
            nstart = moment().startOf('month')
            nend = moment(nstart).add(14, 'days')
        } else {
            nend = moment().endOf('month');
            nstart = moment('16-'+nend.format('MM-YYYY'), 'DD-MM-YYYY')
        }
    }

    setupFormat(nstart, nend)

    $('.btn-submit').click(function(e) {
        e.preventDefault()

        if (selectIsEmpty()) {
            $('#notify_restaurant').toggleClass('invalid')
            $('#feedback-notify_restaurant').css('display', 'block')
            send = false
        }else
            send = true
        
        if (send) {
            console.log('Send SMS')
            ajax()
        }
    })

    var notifyRangeTable = $('#notify-daterangemodal').daterangepicker({
        singleDatePicker: true,
        autoApply: true,
        startDate: nstart,
        endDate: nend,
        minDate: moment().startOf('month'),
        locale: {
          format: "YYYY-MM-DD",
        }
    }, setupFormat);

    notifyRangeTable.on('apply.daterangepicker', function(ev, picker) {
        let day = parseInt(picker.startDate.format('DD'))
        if (day <= 15) {
            nstart = moment(picker.startDate).startOf('month')
            nend = moment(nstart).add(14, 'days')
        } else {
            nend = moment(picker.endDate).endOf('month');
            nstart = moment('16-'+nend.format('MM-YYYY'), 'DD-MM-YYYY')
        }

        notifyRangeTable.data('daterangepicker').setStartDate(nstart)
        notifyRangeTable.data('daterangepicker').setEndDate(nend)

        setupFormat(nstart, nend)
    })

    function setupFormat(start, end) {
        let str = start.format('MMM DD') +' - '+end.format('DD, YYYY')
        $('#notify-daterangemodal span').html(str);
    }

    function selectIsEmpty() {
        let val = $('#notify_restaurant').val()
        return val == ''
    }

    $('#notify_restaurant').change(function () {
        var val = $(this).val()
        if (val != '') {
            $('#notify_restaurant').removeClass('invalid')
            $('#feedback-notify_restaurant').css('display', 'none')
        }
    })

    function ajax() {
        let url = "{{route('schedules.sms.send')}}"
        let data = {
            _token: "{{ csrf_token() }}",
            start: nstart.format("YYYY-MM-DD"),
            end: nend.format("YYYY-MM-DD"),
            location: $('#notify_restaurant').val()
        }

        $.ajax({
            url: url,
            data: data,
            method: "POST",
            beforeSend: function( xhr ) {
                send = false
                $('.btn-submit').text('...')
                $('.btn-submit').attr('disabled', 'disabled')
            }
        }).done(function( data ) {
            $('.btn-submit').text('Send notify')
            $('.btn-submit').removeAttr('disabled')

            $('#modal-sms').modal('toggle')

            $.each(data, function(i, row) {
                alertify.notify('SMS sent: '+row.name, row.status.type, 5)
            })

        });
    }

})
</script>
@endsection