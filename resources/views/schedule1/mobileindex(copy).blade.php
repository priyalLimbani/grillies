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
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" class="btn-range btn btn-primary"  data-toggle="modal" data-target="#exampleModal">Load data from</button>
                                <!-- <button type="button" class="showmonthdates btn-range btn btn-secondary">Month View</button> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4 col-md-push-2">
                        <div class="form-group form-inline date-data">
                            <div class="row">
                                <div class="col-md-3 col-block">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" data-type="previous" class="btn-range btn btn-secondary"><</button>
                                        <button type="button" data-type="next" class="btn-range btn btn-secondary">></button>
                                    </div>
                                </div>
                                <div class="col-md-4 col-block">
                                    <div id="daterangetable" class="form-control">
                                        <span>Xxx 00 - 00, 0000</span>
                                    </div>
                            </div>
                            <div class="col-md-1 col-block">
                                <button type="button" class="btn-range btn btn-success getweekDateData">show</button>
                            </div>
                            <input type="hidden" class="table_start_date" value="{{$last_sunday}}">
                            <input type="hidden" class="table_end_date" value="{{$looplastdate}}">
                            <input type="hidden" class=>
                            
                        </div>
                    </div>
                    
                </div>
                
                <div class="mob-schedule">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 col-md-12">
                                <p class="month">{{$monthdate}}</p>
                                <ul class="day">
                                @php
                                $begin = new DateTime( $last_sunday );
                                $end   = new DateTime( $looplastdate );
                                @endphp
                                <input type="hidden" name="date-start" id="date-start" value="{{$begin->format('Y-m-d')}}">
                                <input type="hidden" name="date-end" id="date-end" value="{{$end->format('Y-m-d')}}">
                                
                                @for($i = $begin; $i <= $end; $i->modify('+1 day'))
                                <!-- <th>{{$i->format("d, l")}}</th> -->
                                    <li class="{{$i->format('Y-m-d')==$selected_date?'li-active':null}}">
                                    <a href="/super/mobileschedules?f={{$last_sunday}}&sd={{$i->format('Y-m-d')}}&t={{$looplastdate}}">
                                    {{$i->format("d")}}<br>{{substr($i->format("l"),0,1)}}
                                    </a>
                                    </li>
                                @endfor
                                </ul>
                                <p class="mb-date-day">{{date("d M Y, l",strtotime($selected_date))}}</p>
                                <div class="res-block">
                                   <h4>Danforth <span class="glyphicon glyphicon-collapse-down"></span></h4>
                                <div class="mob-sched-block"> 
                                    <div class="row">
                                        <div class="col-md-10 col-block">
                                            <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                <option>Kiranpreet Kaur</option>
                                                <option>Sahleen</option>
                                                <option>Peter</option>
                                                <option>Aamir khan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-3 col-block">
                                            <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                        </div>
                                        <div class="col-md-3 col-block">
                                            <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button class="btn btn-primary btn-xs totalcelltime">
                                                8:30
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-block">
                                            <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                Bayview <span><strong>08:30</strong></span> <br>
                                                Dundas <span><strong>08:00</strong></span> <br><br>
                                                <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mob-sched-block"> 
                                    <div class="row">
                                        <div class="col-md-10 col-block">
                                            <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                <option>Kiranpreet Kaur</option>
                                                <option>Sahleen</option>
                                                <option>Peter</option>
                                                <option>Aamir khan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-3 col-block">
                                            <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                        </div>
                                        <div class="col-md-3 col-block">
                                            <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button class="btn btn-primary btn-xs totalcelltime">
                                                8:30
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-block">
                                            <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                Bayview <span><strong>08:30</strong></span> <br>
                                                Dundas <span><strong>08:00</strong></span> <br><br>
                                                <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mob-sched-block"> 
                                    <div class="row">
                                        <div class="col-md-10 col-block">
                                            <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                <option>Kiranpreet Kaur</option>
                                                <option>Sahleen</option>
                                                <option>Peter</option>
                                                <option>Aamir khan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-3 col-block">
                                            <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                        </div>
                                        <div class="col-md-3 col-block">
                                            <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                        </div>
                                        <div class="col-md-2 col-block">
                                            <button class="btn btn-primary btn-xs totalcelltime">
                                                8:30
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-block">
                                            <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                Bayview <span><strong>08:30</strong></span> <br>
                                                Dundas <span><strong>08:00</strong></span> <br><br>
                                                <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="button" class="btn-range btn btn-primary">Add Employee</button>
                                </div>


                                <div class="res-block">
                                    <h4>Babyview <span class="glyphicon glyphicon-collapse-down"></span></h4>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 
                                 <button type="button" class="btn-range btn btn-primary">Add Employee</button>
                                 </div>


                                 <div class="res-block">
                                    <h4>Dundas<span class="glyphicon glyphicon-collapse-down"></span></h4>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 <div class="mob-sched-block"> 
                                     <div class="row">
                                         <div class="col-md-10 col-block">
                                             <select class="form-control input-sm" id="exampleFormControlSelect1">
                                                 <option>Kiranpreet Kaur</option>
                                                 <option>Sahleen</option>
                                                 <option>Peter</option>
                                                 <option>Aamir khan</option>
                                             </select>
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button type="button" class="btn btn-default btn-xs addnewcellschedule" data-toggle="tooltip" title="" locationid="1" rowno="1" cellno="4" data-original-title="Add more"><span class="glyphicon glyphicon-plus"></span></button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-3 col-block">
                                             <input placeholder="start" type="text" class="form-control input-sm timepickertextstartmanpreet starttimefor_loc_1_row_1_cell_1manpreet" value="11:00 AM" at_location="1" at_cell="1" at_row="1" name="timepickertextstart_1manpreet" id="timepickertextstart_1manpreet">
                                         </div>
                                         <div class="col-md-3 col-block">
                                             <input placeholder="end" type="text" class="form-control input-sm timepickertextendmanpreet endtimefor_loc_1_row_1_cell_1manpreet" value="16:00 PM" at_location="1" at_cell="1" at_row="1" name="timepickertextend_1manpreet" id="timepickertextend_1manpreet">
                                         </div>
                                         <div class="col-md-2 col-block">
                                             <button class="btn btn-primary btn-xs totalcelltime">
                                                 8:30
                                             </button>
                                         </div>
                                     </div>
                                     
                                     <div class="row">
                                         <div class="col-md-4 col-block">
                                             <p>Danforth <span><strong>24:00</strong></span>  <br>
                                                 Bayview <span><strong>08:30</strong></span> <br>
                                                 Dundas <span><strong>08:00</strong></span> <br><br>
                                                 <span class="total-tym"><span><strong>40:30 / 40:00</strong></span> <span data-toggle="tooltip" data-placement="top" title="Maximum hours exceeded" class="glyphicon glyphicon-alert"></span> </span></p>
                                        </div>
                                     </div>
                                 </div>
                                 
                                 <button type="button" class="btn-range btn btn-primary">Add Employee</button>
                                 </div>

                                
                                <input type="submit" class="btn btn-success" value="Save">
                            </div>
                        </div>
                    </div>
                </div>
                
            </div><!-- /.main-container-->
        </div><!-- /.container-fluid -->
      </div><!-- /.second-banner -->
      @if (\Auth::user()->role != 'manager' && request()->segment(1) != 'manager')
        @include('schedule1._modal')
        @include('schedule1.modals._sms')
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
        /* text-align:center; */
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
<script src="/assets/js/moment.min.js"></script>
  <script src="/assets/js/daterangepicker.min.js"></script>
  <script src="/assets/js/jquery.inputmask.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.12.0/build/alertify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.js"></script>

<script>
    
    $(".locationtr").click(function(){
        let loc_id=$(this).attr('location_id');
        $(".childlocationtr_"+loc_id).toggle(800);
    })
    $(".addmore_row").click(function(){
        let loc_id=$(this).attr('location_id');
        $(".alldata_"+loc_id).find(".hiddenRow:hidden:first").show();
    })
    $(".disableall").find("input").attr('readonly',"readonly");
    $(".disableall").find("button").attr('disabled',"disabled");

</script>
<script type="text/javascript">
    $(function() {
        sessionStorage.removeItem("arry")
        sessionStorage.removeItem("db")
        var gstart = gend = null;
        setUpData()
        cb(gstart, gend)
        /* setUpHeadTable()
        getData() */
        $(".getweekDateData").click(function(){
            /* alert(gstart.format('YYYY-MM-DD')+' '+gend.format('YYYY-MM-DD')); */
            location.href="/super/mobileschedules?f="+gstart.format('YYYY-MM-DD')+"&t="+gend.format('YYYY-MM-DD')
        })
        function setUpData() {
            
            var currentDate = moment("{{$last_sunday}}");
            /* var currentDate = moment("2020-07-19"); */
            var weekStart = currentDate.clone().startOf('week');
            var weekEnd = currentDate.clone().endOf('week');
            /* gstart = moment().startOf('month') */
            gstart = weekStart
            gend = moment(weekStart).add(6, 'days')

            let day = parseInt(moment().format('DD'))
            /* if (day <= 15) {
                gstart = moment().startOf('month')
                gend = moment(gstart).add(14, 'days')
            } else {
                gend = moment().endOf('month');
                gstart = moment('16-'+gend.format('MM-YYYY'), 'DD-MM-YYYY')
            } */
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
            /* dom.append(html) */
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
                    /* $('td#total h4 b').text('$0.00')
                    $('.table tbody tr').remove()
                    $('.table-overf').addClass('empty')
                    tbody.append(''+
                        '<tr id="empty"><td class="td-sticky">Searching schedule...</td></tr>'+
                    '') */
                }
            }).done(function( data ) {
                /* tbody.children().remove()
                rows = JSON.parse(data)
                if (rows.length > 0) {
                    $('.table-overf').removeClass('empty')
                    rederDataTable(rows)
                } else {
                tbody.append(''+
                    '<tr id="empty"><td class="td-sticky">No registered schedules</td></tr>'+
                    '')
                } */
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

            $('.table_start_date').val(start.format('YYYY-MM-DD'));
            $('.table_end_date').val(end.format('YYYY-MM-DD'));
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
                gstart = start.subtract(7, 'days')
                gend = end.subtract(7, 'days')
            } else if(type == 'next') {
                gstart = start.add(7, 'days')
                gend = end.add(7, 'days')
            }
            rangeTable.data('daterangepicker').setStartDate(gstart)
            rangeTable.data('daterangepicker').setEndDate(gend)
            cb(gstart, gend)
            /* setUpHeadTable() */
            /* getData() */
        })
        $('.locationfilter').change(function() {
            getData($(this).val())
        })
        /* $('.addnewcellschedule').click(function(){ */
        $(document).on("click",".addnewcellschedule", function(){
            timehtml="<div class='timehtml'>"+$(this).parent().find(".timehtml").html()+"</div>";
            $(this).parent().find(".timecontainer").append(timehtml);
            setIdName()
        })
        $(document).on("keyup",".timepickertextstart,.timepickertextend", function(){
            calcTime()
            setIdName()
            employeeselection()
        })
        $(document).on("change",".employeeselection", function(){
            employeeselection()
        })
        
        function calcTime(){
            $(".timepickertextstart").each(function(){
                at_location=$(this).attr('at_location');
                at_cell=$(this).attr('at_cell');
                at_row=$(this).attr('at_row');
                startclassname="starttimefor_loc_"+at_location+"_row_"+at_row+"_cell_"+at_cell;
                endclassname="endtimefor_loc_"+at_location+"_row_"+at_row+"_cell_"+at_cell;
                cell_hours=0;
                cell_min=0;
                $("."+startclassname).each(function(){
                    thisid=$(this).attr('id');
                    /* console.log(thisid); */
                    loopnumber=thisid.split("_")[1];
                    starttime=$("#timepickertextstart_"+loopnumber).val();
                    endtime=$("#timepickertextend_"+loopnumber).val();
                    console.log(starttime)
                    console.log(endtime)
                    if(starttime!='' && endtime!=''){
                        dt1 = new Date("07-27-2020 "+starttime);
                        dt2 = new Date("07-27-2020 "+endtime);
                        differencetime_arr=diff_hours(dt1,dt2)
                        cell_hours=cell_hours+differencetime_arr[0];
                        cell_min=cell_min+differencetime_arr[1];
                        /* console.log(differencetime_arr)
                        console.log(cell_hours+":"+cell_min) */
                    }
                    /* alert(); */

                })
                if(cell_min>59){
                more_hour=timeConvert(cell_min/60)[0];
                cell_min=timeConvert(cell_min/60)[1];
                }
                else{
                more_hour=0;
                }
                /* alert(more_hour+':'+newcell_min) */
                cell_hours=cell_hours+more_hour
                /* cell_hours=cell_hours+more_hour */
                $(this).parent().parent().parent().parent().parent().find('.totalcelltime').html(cell_hours+":"+cell_min)
                
    /*             
                starttime=$("#timepickertextstart_"+loopnumber).val();
                endtime=$("#timepickertextend_"+loopnumber).val(); */
                /* setIdName() */
            })
        }
        setIdName()
        calcTime()
        employeeselection()
        function setIdName(){
            timepickertextstart=document.getElementsByClassName('timepickertextstart');
            timepickertextend=document.getElementsByClassName('timepickertextend');
            timepickertextdate=document.getElementsByClassName('timepickertextdate');
            timepickerlocation=document.getElementsByClassName('timepickerlocation');
            timepickercell=document.getElementsByClassName('timepickercell');
            rowpickerrow=document.getElementsByClassName('rowpickerrow');
            for(i=1;i<= timepickertextstart.length ; i++){
                timepickertextstart[i-1].setAttribute("name","timepickertextstart_" + i);
                timepickertextend[i-1].setAttribute("name","timepickertextend_" + i);
                timepickertextstart[i-1].setAttribute("id","timepickertextstart_" + i);
                timepickertextend[i-1].setAttribute("id","timepickertextend_" + i);

                timepickertextdate[i-1].setAttribute("name","datefor_timepickertext_" + i);
                timepickerlocation[i-1].setAttribute("name","locationfor_timepickertext_" + i);
                timepickercell[i-1].setAttribute("name","cellfor_timepickertext_" + i);
                rowpickerrow[i-1].setAttribute("name","rowfor_timepickertext_" + i);
                $( "#timepickertextstart_" + i ).timepicker({
                    template: false,
                    showInputs: false,
                    minuteStep: 5,
                    defaultTime:false,
                     /* showMeridian: false //24hr mode  */
                });
                $( "#timepickertextend_" + i ).timepicker({
                    template: false,
                    showInputs: false,
                    minuteStep: 5,
                    defaultTime:false,
                     /* showMeridian: false //24hr mode  */
                });
            }
            $("#total_timepicker").val(i-1);
        }
    });
    function diff_hours(dt2, dt1) 
    {
        var diff =(dt2.getTime() - dt1.getTime()) / 1000;
        diff /= (60 * 60);
        hours= diff;
        if(hours<0){
            hours=hours*(-1);
        }
        return timeConvert(hours);

    }

    function timeConvert(n) {
        var num = n*60;
        var hours = (num / 60);
        var rhours = Math.floor(hours);
        var minutes = (hours - rhours) * 60;
        var rminutes = Math.round(minutes);
        return [rhours, rminutes];
    }
    function employeeselection(){
        $(".employeeselection").each(function(){
            if($(this).val()!=''){
                getvalues=getlocationwisetime($(this).val());
                loc_1_h=getvalues[0]
                loc_1_m=getvalues[1]
                loc_2_h=getvalues[2]
                loc_2_m=getvalues[3]
                loc_3_h=getvalues[4]
                loc_3_m=getvalues[5]
                rowno=$(this).attr("rowcounterselect");
                html="Danforth <span><strong>"+loc_1_h+":"+loc_1_m+"</strong></span> <br>"
                html+="Bayview <span><strong>"+loc_2_h+":"+loc_2_m+"</strong></span> <br>"
                html+="Dundas <span><strong>"+loc_3_h+":"+loc_3_m+"</strong></span>"
                $(".timing_for_row_"+rowno).html(html)
            }
            else{
                $(this).parent().parent().hide();
                rowno=$(this).attr("rowcounterselect");
                html="Danforth <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Bayview <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Dundas <span><strong>"+0+":"+0+"</strong></span>"
                $(".timing_for_row_"+rowno).html(html)
            }
        });
    }
    hideemptyrow();
    function hideemptyrow(){
        $(".employeeselection").each(function(){
            if($(this).val()==''){
                $(this).parent().parent().hide();
                $(this).parent().parent().addClass("hiddenRow");
            }
        });
    }
    function getlocationwisetime(employee_id){
        
        loc_1_h=0
        loc_1_m=0
        loc_2_h=0
        loc_2_m=0
        loc_3_h=0
        loc_3_m=0
        $(".celltimefor_location_1").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_1_h=loc_1_h+htm_h;
                loc_1_m=loc_1_m+htm_m;
            }
        });
        $(".celltimefor_location_2").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_2_h=loc_2_h+htm_h;
                loc_2_m=loc_2_m+htm_m;
            }
        });
        $(".celltimefor_location_3").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_3_h=loc_3_h+htm_h;
                loc_3_m=loc_3_m+htm_m;
            }
        });

        return [loc_1_h, loc_1_m, loc_2_h, loc_2_m, loc_3_h, loc_3_m];
    }

/* 
    dt1 = new Date("07-27-2020 08:11 AM");
    dt2 = new Date("07-27-2020 1:14 PM");
    console.log(diff_hours(dt1, dt2)); */
  </script>
@endsection
