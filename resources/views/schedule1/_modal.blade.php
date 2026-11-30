<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    {{ \Auth::user()->role != 'manager' && request()->segment(1) != 'manager' ? 'Load Scheduled data' : 'Load Scheduled data' }}
                </h3>
            </div>
            <div class="modal-body">
                
                <form id="form" action="{{ \Auth::user()->role != 'seniormanager' ? route('schedules.create') : route('senior.schedules.create')}}" method="GET">
                    {{csrf_field()}}
             <!--        @foreach($locations as $location)
                    <label><input type="checkbox" value="{{$location->id}}" name="finddataforlocation[]"> {{$location->shortname}}</label> 
                    @endforeach -->
                    <input type="hidden" name="start">
                    <input type="hidden" name="end">
                    <div class="row">
                       
                        <div class="col-md-12">
                            <label for="exampleInputEmail1">Pick data from:</label>
                            <div id="daterangemodal" class="form-control">
                                <span>Xxx 00 - 00, 0000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#" class="btn btn-success btn-submit">
                    {{ \Auth::user()->role != 'manager' ? 'Load data' : 'Load data' }}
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
    
    var maxDate = moment("{{$last_sunday}}").endOf('week'),
        // mstart = moment("{{$last_sunday}}").subtract(7, 'days').endOf('week'),
        mstart = moment("{{$last_sunday}}"),
        mend = moment("{{$looplastdate}}").endOf('week')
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
        maxDate: maxDate,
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
            // document.getElementById('form').submit()
            // $('input[name=start]').val(start.format('YYYY-MM-DD'))
        // $('input[name=end]').val(end.format('YYYY-MM-DD'))
            startdate=$('input[name=start]').val()
            enddate=$('input[name=end]').val()
            actualstartdate=$('.table_start_date').val()
            actualenddate=$('.table_end_date').val()
            token=$("input[name='_token']").val();
            //$("input[name='finddataforlocation[]']:checked").each(function(){
                loca_id=$("#selectedlocation_id").val();
               // loca_id=this.value;
                $.ajax({
                    url: "/super/schedules/search",
                    method: "post",
                    async: false,
                    data: {'_token':token,'startdate':startdate,'enddate':enddate,'actualstartdate':actualstartdate,'actualenddate':actualenddate,'loca_id':loca_id},
                    beforeSend: function( xhr ) {
                     
                    }
                }).done(function( data ) {
                    console.log(data)
                    $(".alldata_"+loca_id).html(data);
                    setIdName()
                    calcTime()
                    employeeselection()
                    hideemptyrow()
                    $("#exampleModal").modal('hide');
                });
            //});
        }
        
    })
    function hideemptyrow(){
        $(".employeeselection").each(function(){
            if($(this).val()==''){
                $(this).parent().parent().hide();
                $(this).parent().parent().addClass("hiddenRow");
            }
        });
    }
    // setIdName()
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
                    showMeridian: false //24hr mode
                });
                $( "#timepickertextend_" + i ).timepicker({
                    template: false,
                    showInputs: false,
                    minuteStep: 5,
                    defaultTime:false,
                    showMeridian: false //24hr mode
                });
            }
            $("#total_timepicker").val(i-1);
        }
    // set timer start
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
                    foremp=$("select[name='employee_for_row_"+at_row+"']").val();
                    fordate=$("#timepickertextend_"+loopnumber).attr('fordate');
                    forjsdate=$("#timepickertextend_"+loopnumber).attr('forjsdate');
                    
                    unv_classname="unv_range_emp_"+foremp+"_date_"+fordate;
                    /* console.log(starttime)
                    console.log(endtime) */
                    if(starttime!='' && endtime!=''){
                        
                        if(parseInt(starttime.split(':')[0])>parseInt(endtime.split(':')[0])){
                            
                            dt1 = new Date("07-26-2020 "+starttime);
                            dt2 = new Date("07-27-2020 "+endtime);
                            jsdt1 = "07-26-2020 "
                            jsdt2 = "07-27-2020 "
                        }
                        else{
                            dt1 = new Date("07-27-2020 "+starttime);
                            dt2 = new Date("07-27-2020 "+endtime);
                            jsdt1 = "07-27-2020 "
                            jsdt2 = "07-27-2020 "
                        }
                        if($("."+unv_classname).length>0){
                            r1 = $("."+unv_classname).attr('starttime')
                            r2 = $("."+unv_classname).attr('endtime')
                            d1strt=jsdt1+r1;
                            d1end=jsdt2+r2
                            d2strt=jsdt1+starttime
                            d2end=jsdt2+endtime
                            if(dateRangeOverlaps(d1strt,d1end,d2strt,d2end)){
                                $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('Unavailable from '+r1+' to '+r2);
                            }
                            else{
                                $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('');
                            }
                        }
                        else{
                            $("#timepickertextend_"+loopnumber).parent().parent().parent().parent().find('.rangeoverlap').html('');
                        }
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
                max_hours = $('.maxhours_'+$(this).val()).val();
                max_hours = parseInt(max_hours);

                loc_1_h=getvalues[0]
                loc_1_m=getvalues[1]
                loc_2_h=getvalues[2]
                loc_2_m=getvalues[3]
                loc_3_h=getvalues[4]
                loc_3_m=getvalues[5]
                loc_4_h=getvalues[6]
                loc_4_m=getvalues[7]
                rowno=$(this).attr("rowcounterselect");
                // html="Danforth <span><strong>"+loc_1_h+":"+loc_1_m+"</strong></span> <br>"
                // html+="Bayview <span><strong>"+loc_2_h+":"+loc_2_m+"</strong></span> <br>"
                // html+="Dundas <span><strong>"+loc_3_h+":"+loc_3_m+"</strong></span> <br>"
                // html+="Bloor <span><strong>"+loc_4_h+":"+loc_4_m+"</strong></span>"
                html="";
                if(!(loc_1_h==0 && loc_1_m==0)){
                    html="Danforth <span><strong>"+loc_1_h+":"+loc_1_m+"</strong></span> <br>"
                }
                if(!(loc_2_h==0 && loc_2_m==0)){
                    html+="Bayview <span><strong>"+loc_2_h+":"+loc_2_m+"</strong></span> <br>"
                }
                if(!(loc_3_h==0 && loc_3_m==0)){
                    html+="Dundas <span><strong>"+loc_3_h+":"+loc_3_m+"</strong></span><br><br>"
                }
                if(!(loc_4_h==0 && loc_4_m==0)){
                    html+="Bloor <span><strong>"+loc_4_h+":"+loc_4_m+"</strong></span><br><br>"
                }
                html+="<span class='total-tym'><span><strong>"+(loc_1_h+loc_2_h+loc_3_h+loc_4_h)+":"+(loc_1_m+loc_2_m+loc_3_m+loc_4_m)+" / "+max_hours+":00</strong></span>"
                if((loc_1_h+loc_2_h+loc_3_h+loc_4_h)>max_hours){
                    html+="<span data-toggle='tooltip' data-placement='top' title='Maximum hours exceeded' class='glyphicon glyphicon-alert'></span> </span>";

                }
                $(".timing_for_row_"+rowno).html(html)
            }
            else{
                rowno=$(this).attr("rowcounterselect");
                html="Danforth <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Bayview <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Dundas <span><strong>"+0+":"+0+"</strong></span> <br>"
                html+="Bloor <span><strong>"+0+":"+0+"</strong></span>"
                $(".timing_for_row_"+rowno).html(html)
            }
        });
    }
    function dateRangeOverlaps(a_start, a_end, b_start, b_end) {
        d1=a_start.split(' ')[0]+ ' ' + pad(parseInt(a_start.split(' ')[1].split(':')[0])) + a_start.split(' ')[1].split(':')[1]
        d2=a_end.split(' ')[0]+ ' ' + pad(parseInt(a_end.split(' ')[1].split(':')[0])) + a_end.split(' ')[1].split(':')[1]
        d3=b_start.split(' ')[0]+ ' ' + pad(parseInt(b_start.split(' ')[1].split(':')[0])) + b_start.split(' ')[1].split(':')[1]
        d4=b_end.split(' ')[0]+ ' ' + pad(parseInt(b_end.split(' ')[1].split(':')[0])) + b_end.split(' ')[1].split(':')[1]
        if (d1 <= d3 && d3 <= d2) return true; // b starts in a
        if (d1 <= d4   && d4   <= d2) return true; // b ends in a
        if (d3 <  d1 && d2   <  d4) return true; // a in b
        /* if (a_start <= b_start && b_start <= a_end) return true; // b starts in a
        if (a_start <= b_end   && b_end   <= a_end) return true; // b ends in a
        if (b_start <  a_start && a_end   <  b_end) return true; // a in b */
        return false;
    }
    function pad(n){return n<10 ? '0'+n : n}
    function getlocationwisetime(employee_id){
        
        loc_1_h=0
        loc_1_m=0
        loc_2_h=0
        loc_2_m=0
        loc_3_h=0
        loc_3_m=0
        loc_4_h=0
        loc_4_m=0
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
        $(".celltimefor_location_4").each(function(){
            var rowno=$(this).attr('rowcounter');
            var emp_id=$("select[name='employee_for_row_"+rowno+"']").val();
            if(emp_id==employee_id){
                htmltime=$(this).html();
                htm_h=parseInt(htmltime.split(':')[0]);
                htm_m=parseInt(htmltime.split(':')[1]);
                loc_4_h=loc_4_h+htm_h;
                loc_4_m=loc_4_m+htm_m;
            }
        });

        return [loc_1_h, loc_1_m, loc_2_h, loc_2_m, loc_3_h, loc_3_m, loc_4_h, loc_4_m];
    }
    // set timer end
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