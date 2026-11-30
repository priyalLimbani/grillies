<!-- Modal -->

<div class="modal fade" id="changepass" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
  <form action="/changepassword" method="get">
    {{csrf_field()}}
    <input type="hidden" value="{{(Auth::user()->role=="user")}}" name="userid">
    <input type="hidden" value="{{Auth::user()->email}}" name="usermail">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Change <label for="password">Password</label>
        <div class="input-group col-lg-8">
          <span class="input-group-addon" id="basic-addon1"><span class="glyphicon glyphicon-lock"></span></span>
          <input type="password" id="password" name="password" value="{{@old('password')}}" class="form-control" placeholder="Password" required/>
          </select>
        </div>

      </h4>
      </div>
      <div class="modal-body">
        <button class="btn btn-success" type="submit">Apply</button>
      </div>
</form>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
