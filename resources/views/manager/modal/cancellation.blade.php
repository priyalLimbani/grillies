<!-- Delivery type Modal -->
<!-- Delivery type Modal -->

<form method='POST' action='/cancelorder'>
{{csrf_field()}}

    <div class="modal fade cancel_Modal" id="cancelModal{{$detail->id}}" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel">
      <div class="modal-dialog cancelationmodal" role="document">

        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <img src="/images/grillies-logo-white.png" alt="Grillies white logo">
            <h4 class="modal-title" id="cancelModalLabel">Select reason for cancellation</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-6">
                <div class="input-group">
                  <span class="input-group-addon">
                    <input type="radio" aria-label="" name="cancelreason" value="late">
                  </span>
                  <input type="text" class="form-control" readonly value="Late">
                </div><!-- /input-group -->
              </div>

              <div class="col-lg-6">
                <div class="input-group">
                  <span class="input-group-addon">
                    <input type="radio" aria-label="" name="cancelreason" value="Change of mind">
                  </span>
                  <input type="text" class="form-control" readonly value="Change of mind">
                </div><!-- /input-group -->
              </div>
            </div>
            <br>
            <textarea class="form-control" name="othercancelreason" placeholder="Other reason"></textarea>

            <br>
            <input type="hidden" value="{{$detail->id}}" name="cancel_id">
            <button class="btn btn-success">Submit</button>
          </div>
        </div>
      </div>
    </div>
</form>
