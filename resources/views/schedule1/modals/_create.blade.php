<div id="model-create" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <span></span> 
                    <small class="pull-right"></small>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="normal" name="type" value="normal" checked>
                            <label class="form-check-label" for="normal">Normal schedule</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="night" name="type" value="night">
                            <label class="form-check-label" for="night">Night schedule</label>
                        </div>
                        <div class="feedback">Hours on the same day</div>
                    </div>
                    <div class="col-md-12">
                        <label for="start_time"><span class="date"></span> Start time:</label>
                        <input class="form-control time" type="text" name="start_time" placeholder="00:00 XX">
                    </div>
                    <div class="col-md-12">
                        <label for="end_time"><span class="date"></span> End time:</label>
                        <input class="form-control time" type="text" name="end_time" placeholder="00:00 XX">
                    </div>

                    @if (\Auth::user()->role == 'manager')
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="note">Note</label>
                                <textarea class="form-control" id="note" rows="3"></textarea>
                            </div>
                        </div>
                    @endif

                    <div class="col-md-12">
                        <h4 id="confict-schedule" class="feedback-invalid" data-show="false">
                            Schedule conflict:
                            <br>
                            <small></small>
                        </h4>
                        <div id="resolve-confict" class="form-check text-right">
                            <label class="form-check-label" for="defaultCheck1">
                                Select to continue
                            </label>
                            <input name="resolve" class="form-check-input" type="checkbox" id="defaultCheck1">
                        </div>
                        <div id="busy-schedule">
                            <h5>Busy schedule</h5>
                            <i>00:00 - 00:00</i>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <span id="total_hours" class="pull-left"></span>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button id="add-time" type="button" class="btn btn-primary">Save changes</button>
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

    .form-control.invalid {
        border: 1px solid red;
    }

    #resolve-confict,
    #busy-schedule {
        display: none;
    }

    #busy-schedule {
        border-top: 1px solid #e5e5e5;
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

    span.date {
        display: none;
    }
</style>
@endsection