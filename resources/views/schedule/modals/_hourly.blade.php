<div id="model-hourly" class="modal" tabindex="-1" role="dialog">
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
                            <label for="exampleInputEmail1">Hourly rate:</label>
                            <input class="form-control currency" type="text" name="hourly_rate" placeholder="$ 0.00">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button id="add-hourly" type="button" class="btn btn-success">Add</button>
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
    </style>
    @endsection