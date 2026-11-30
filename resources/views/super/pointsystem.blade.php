@extends('layouts.super.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>Point system</h2>

@endsection

@section('maincontent')
<div class="super-container">
    <div class="container-fluid">
        <div class="main-container row">
          <div class="minimum_redepmtion_div col-lg-6">
            <h2>Redemption system</h2>
            <div class="input-group">
              <span class="input-group-addon">
                Min Redemption Threshold
              </span>  
              <input type="number" name="points_to_redeem" class="form-control points_to_redeem" value="{{$redemptionsystem->minimum_redemption}}" placeholder="min val" />
            </div>
            <br>
            <div class="input-group">
                <span class="input-group-addon">Points</span>
                <input type="text" class="form-control" id="redemptionsystem_points" placeholder="points"  data-toggle="tooltip" title="Equivalent points" value="{{$redemptionsystem->points}}">
                <span class="input-group-addon">=</span>
                <input type="text" class="form-control" id="redemptionsystem_amount" placeholder="$" value="{{$redemptionsystem->amount}}">
                <span class="input-group-addon">CAD</span>
                
            </div>
            <br>
            <button class="btn btn-primary points_to_redeembutton" type="submit">Save</button>
              <br>
              <br>
          </div>
        </div>
        <div class="main-container row">
            <div class="col-lg-6">
              <form method="POST" action="/">
                  {{csrf_field()}}
                  <h2>Slab 1 <input type="button" class="btn btn-primary btn-xs copypointsystemcalendar" value="Copy calendar to slab 2"></h2>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">For every subtotal of</span>
                      <input type="text" class="form-control" id="amount_slab1" placeholder="Amount" value="{{$slab1->amount}}">
                      <span class="input-group-addon" id="basic-addon2">CAD</span>
                  </div>
                      <br>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">User will get</span>
                      <input type="text" class="form-control" id="points_slab1" placeholder="Points" value="{{$slab1->points}}">
                      <span class="input-group-addon" id="basic-addon2">Points</span>
                  </div>
                  <br>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">Range</span>
                      <input type="text" class="form-control" id="range1_slab1" placeholder="$" value="{{$slab1->range1}}">
                      <span class="input-group-addon" id="basic-addon2">to</span>
                      <input type="text" class="form-control" id="range2_slab1" placeholder="$"  data-toggle="tooltip" title="This value will be ignored if slab 2 is inactive" value="{{$slab1->range2}}">
                      <span class="input-group-addon" id="basic-addon2">CAD</span>
                  </div>
                  <br>
                  <button type="button" class="btn btn-primary fullwidth saveslab1">Save slab settings</button>
              </form>
              <br>
              <div id="cal1"></div>
            </div>
            <div class="col-lg-6">
              <form method="POST" action="/">
                  {{csrf_field()}}
                  <h2>Slab 2<sup><span class="glyphicon glyphicon-info-sign" data-toggle="tooltip" title="High Priority"></span></sup></h2>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">For every subtotal of</span>
                      <input type="text" class="form-control" id="amount_slab2" placeholder="Amount" value="{{$slab2->amount}}">
                      <span class="input-group-addon" id="basic-addon2">CAD</span>
                  </div>
                      <br>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">User will get</span>
                      <input type="text" class="form-control" id="points_slab2" placeholder="Points" value="{{$slab2->points}}">
                      <span class="input-group-addon" id="basic-addon2">Points</span>
                  </div>
                  <br>
                  <div class="input-group">
                      <span class="input-group-addon" id="basic-addon2">Range</span>
                      <input type="text" class="form-control" id="range1_slab2" placeholder="$" value="{{$slab2->range1}}">
                      <span class="input-group-addon" id="basic-addon2">to</span>
                      <input type="text" class="form-control" id="range2_slab2" placeholder="$" value="{{$slab2->range2}}">
                      <span class="input-group-addon" id="basic-addon2">CAD</span>
                  </div>
                  <br />
                  <button type="button" class="btn btn-primary fullwidth saveslab2">Save slab settings</button>
              </form>
              <br>
              <div id="cal2"></div>
            </div>
          </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->

@endsection

@section('scripts')
<script>

  document.addEventListener('DOMContentLoaded', function() {
    dateStr= "{{date('Y-m-d')}}";
    var date = new Date(dateStr + 'T00:00:00'); 
    
    slab1existingdata=[
      @foreach($slab1->events as $event)
      {
        'id':{{ $event->event_id }},
        'title': "{{ $event->title }}",
        'start': new Date("{{ $event->start }}"),
        'end': new Date("{{ $event->end }}"),
        'allDay': {{ $event->allDay }}
      },
      @endforeach
    ];
    slab2existingdata=[
      @foreach($slab2->events as $event)
      {
        'id':{{ $event->event_id }},
        'title': "{{ $event->title }}",
        'start': new Date("{{ $event->start }}"),
        'end': new Date("{{ $event->end }}"),
        'allDay': {{ $event->allDay }}
      },
      @endforeach
    ];
    // calendar2.addResource(slab2existingdata);
    slab1existingdata.forEach(slab1data => {
      calendar.addEvent(slab1data);
    });
    slab2existingdata.forEach(slab2data => {
      calendar2.addEvent(slab2data);
    });
  });

</script>
@endsection
