@php($allrowcounter=1)

@if($loca_id==2)
    @php($allrowcounter=$allrowcounter+9)
@endif
@if($loca_id==3)
    @php($allrowcounter=$allrowcounter+18)
@endif
@if($loca_id==4)
    @php($allrowcounter=$allrowcounter+27)
@endif
    @foreach($locations->where('id',$loca_id) as $location)
    
    @for($rowno=1; $rowno< 10; $rowno++)
        <tr class="childlocationtr_{{$location->id}}" at_row="{{$allrowcounter}}">
            @php($k=1)
            @php($cellno=1)
            @php
            
            $begin = new DateTime( $last_sunday );
            $end   = new DateTime( $looplastdate );

            $actualbegin = new DateTime( $actuallast_sunday );
            $actualend   = new DateTime( $actuallooplastdate );
            @endphp
            <td>
                @php($setempid=getSetEmployeeForRow($begin->format('Y-m-d'),$end->format('Y-m-d'),$location->id,$allrowcounter))
                <select class="form-control input-sm employeeselection" name="employee_for_row_{{$allrowcounter}}" rowcounterselect="{{$allrowcounter}}" location_id="{{$location->id}}">
                    <option value="">Select employee</option>
                    @foreach($location->employes as $emp)
                    <option value="{{$emp->id}}" {{$setempid==$emp->id?'selected':null}}>{{$emp->first_name}} {{$emp->last_name}}</option>
                    @endforeach
                </select>
                <div class="totaltimediv timing_for_row_{{$allrowcounter}}">
                Danforth <span><strong>0:0</strong></span> <br>
                Bayview <span><strong>0:0</strong></span> <br>
                Dundas <span><strong>0:0</strong></span><br>
                Bloor <span><strong>0:0</strong></span>
                </div>
                @if($rowno>1)
                <button type='button' class="btn btn-danger removerow btn-sm">Remove row</button>
                @endif
            </td>
            @php($actual_i=$actualbegin)
            @for($i = $begin; $i <= $end; $i->modify('+1 day'))
                <td class="weekdates alldate {{(getEmployeeLeave($setempid,$actual_i->format('Y-m-d')))?'disableall':null}} timingrow_{{$allrowcounter}} timingrow_date_{{$actual_i->format('Y_m_d')}}">
                <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="Add more" locationid="{{$location->id}}" rowno="{{$allrowcounter}}" cellno="{{$cellno}}"><span class="glyphicon glyphicon-plus"></span></button>
                
                @if((getEmployeeLeave($setempid,$actual_i->format('Y-m-d'))))
                    <button class="pull-right btn btn-danger btn-xs  buttonfor_row_{{$allrowcounter}} buttonfor_row_{{$allrowcounter}}_date_{{$actual_i->format('Y_m_d')}}">
                        N/A
                    </button>
                @else
                    <button class="pull-right btn btn-primary btn-xs totalcelltime celltimefor_location_{{$location->id}} celltimefor_row_{{$allrowcounter}}  buttonfor_row_{{$allrowcounter}} buttonfor_row_{{$allrowcounter}}_date_{{$actual_i->format('Y_m_d')}}" rowcounter="{{$allrowcounter}}">
                        0:0
                    </button>
                @endif
                <input type="hidden" name="schedule_{{$location->id}}" value="{{$location->id}}">

                <div class="timecontainer">
                    @php($cellnoforremove=1)
                    @forelse(getSetScheduleTime($i->format('Y-m-d'),$location->id,$allrowcounter,$cellno) as $storedData)
                        <div class="timehtml">
                        @if($cellnoforremove>1)
                            <input type='button' class='removetimeslot' value='x'>
                        @endif
                            <div class="row">
                                <div class="bootstrap-timepicker timepicker col-md-6 mb-1 left-tym">
                                    <input placeholder="start" id="timepickertextstart_{{$k}}" type="text" class="form-control input-sm timepickertextstart starttimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="{{$storedData->start_date->format('H:i')}}" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$actual_i->format('l')}}" forjsdate="{{$actual_i->format('m-d-Y')}}">
                                    
                                </div>
                                <div class="bootstrap-timepicker timepicker col-md-6 right-tym">
                                    <input placeholder="end" id="timepickertextend_{{$k}}" type="text" class="form-control input-sm timepickertextend endtimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="{{$storedData->end_date->format('H:i')}}" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$actual_i->format('l')}}" forjsdate="{{$actual_i->format('m-d-Y')}}">          
                                </div>
                                <input type="hidden" class="timepickertextdate" name="datefor_timepickertext_{{$k}}" value="{{$actual_i->format('Y-m-d')}}">
                                <input type="hidden" class="timepickerlocation" name="locationfor_timepickertext_{{$k}}" value="{{$location->id}}">
                                <input type="hidden" class="timepickercell" name="cellfor_timepickertext_{{$k}}" value="{{$cellno}}">
                                <input type="hidden" class="rowpickerrow" name="rowfor_timepickertext_{{$k}}" value="{{$allrowcounter}}">
                            </div>
                        </div>
                        @php($k++)
                        @php($cellnoforremove++)
                    @empty
                        <div class="timehtml">
                        @if($cellnoforremove>1)
                            <input type='button' class='removetimeslot' value='x'>
                        @endif
                            <div class="row">
                                <div class="bootstrap-timepicker timepicker col-md-6 mb-1 left-tym">
                                    <input placeholder="start" id="timepickertextstart_{{$k}}" type="text" class="form-control input-sm timepickertextstart starttimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$actual_i->format('l')}}" forjsdate="{{$actual_i->format('m-d-Y')}}">
                                    
                                </div>
                                <div class="bootstrap-timepicker timepicker col-md-6 right-tym">
                                    <input placeholder="end" id="timepickertextend_{{$k}}" type="text" class="form-control input-sm timepickertextend endtimefor_loc_{{$location->id}}_row_{{$allrowcounter}}_cell_{{$cellno}}" value="" at_location="{{$location->id}}" at_cell="{{$cellno}}" at_row="{{$allrowcounter}}" foremp="{{$setempid}}" fordate="{{$actual_i->format('l')}}" forjsdate="{{$actual_i->format('m-d-Y')}}">          
                                </div>
                                <input type="hidden" class="timepickertextdate" name="datefor_timepickertext_{{$k}}" value="{{$actual_i->format('Y-m-d')}}">
                                <input type="hidden" class="timepickerlocation" name="locationfor_timepickertext_{{$k}}" value="{{$location->id}}">
                                <input type="hidden" class="timepickercell" name="cellfor_timepickertext_{{$k}}" value="{{$cellno}}">
                                <input type="hidden" class="rowpickerrow" name="rowfor_timepickertext_{{$k}}" value="{{$allrowcounter}}">
                            </div>
                        </div>
                        @php($cellnoforremove++)
                    @endforelse
                    <span class="text-danger rangeoverlap"></span>
                </div>
                </td>
                @php($k++)
                @php($cellno++)
                @php($actual_i->modify('+1 day'))
            @endfor
        </tr>
        @php($allrowcounter++)
    @endfor
    @endforeach