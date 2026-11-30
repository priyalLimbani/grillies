if($('#gallerydropzone').length==1){
  window.onload = function() {
    Dropzone.autoDiscover=true;
  };
}
  $(function () {
  $('.datepicker').datepicker({
      format: "yyyy-mm-dd",
      autoclose: true,
      todayHighlight: true
      });
  });
$(document).ready (function(){
  $('.homepage_reset').click();
  $('#searchbox').val('');
// $('.homepage_reset').hide();
  // setInterval(function(){
  //    $(".play").trigger('click');
  // },5000);
//cursole starts
$('.carousel').carousel({
  interval: 2000
})
//cursole end

$(".disableenterbtn").bind("keypress", function(e) {
  if (e.keyCode == 13) {
    return false;
  }
});
  //$('#freeitem').click();
//for hiding flash msg div
  setTimeout(function() {
    $('.flashmsg').fadeOut('slow');
  }, 5000); // <-- time in milliseconds
//shubham code start
$(document).ajaxStart(function () {
  $(".loading-overlay").show();
   $(".loading").show();
 }).ajaxStop(function () {
    $(".loading").hide();
    $(".loading-overlay").hide();
});
function minimum_orderamount(){
  return 60;
}
$(document).on("click",".minimumalert",function(e){
  e.preventDefault();
  alert("Order value for delivery should be at least $"+minimum_orderamount());
});
$(document).on("click",".pickupminimumalert",function(e){
  pickupmin(e);
});
$("input[name='nameyourorder']").keyup(function(){
  $("input[name='nameyourorder']").val($(this).val());
});
$("input[name='yourname']").keyup(function(){
  $("input[name='yourname']").val($(this).val());
});
$("input[name='yourmobileno']").keyup(function(){
  $("input[name='yourmobileno']").val($(this).val());
});
$(document).on('change', "input[name='paymenttype']", function(){
//$("input[name='paymenttype']").change(function(){
  if($(this).val()=='Cash' || $(this).val()=='Swipecard'){
    $("input[name='creditcardnumber']").val('');
    $("input[name='creditcardnumber']").removeAttr("required");
    $(".paynowbbutton").html("Proceed ($<span class='grand_total'>"+$(".grand_total").html()+"</span> Amount Payable)");
    $("select[name='month']").val('');
    $("select[name='month']").removeAttr("required");
    $("select[name='year']").val('');
    $("select[name='year']").removeAttr("required");
    $(".carddetails").hide(100);
    $(".carddetails").find('input').removeAttr("required");
    $(".carddetails").find('select').removeAttr("required");
    $(".carddetails").find('input').val("");
    $(".carddetails").find('select').val("");
  }
  else{
    $("input[name='creditcardnumber']").attr("required","required");
    $(".paynowbbutton").html("Pay now ($<span class='grand_total'>"+$(".grand_total").html()+"</span>)");
    $("select[name='month']").attr("required","required");
    $("select[name='year']").attr("required","required");
    $(".carddetails").show(100);
    $(".carddetails").find('input').attr("required","required");
    $(".carddetails").find('select').attr("required","required");
  }
  $('#proceedtopay').submit(function(e){
    productcount=$('.yes').val();
    if(productcount>=2){
    }
    else{
      e.preventDefault();
      alert('There are no items in your cart.');
    }
  });

});
$(".setordertype").submit(function(e){
  ordertype=$(this).find("input[name='checkdeliverytype']").val();
  locationcode=$(this).find("input[name='locationcode']").val();
  orderlocation=$(this).find("select[name='orderlocation']").val();
  if((ordertype=='1' && locationcode=='') || (ordertype=='2' && orderlocation=='0')){
    e.preventDefault();
  }
});

$(".ordertypecontinue, .deliverymodalbutton").click(function(e){
  ordertype=$('.setordertype').find("input[name='checkdeliverytype']").val();
  locationcode=$(this).parent().parent().parent().find("input[name='locationcode']").val();
  orderlocation=$(this).parent().parent().parent().find("select[name='orderlocation']").val();
  var token=$('#token').val();
    if((ordertype=='1' && locationcode=='') || (ordertype=='2' && orderlocation=='0')){
      alert("Please select location");
    }
    else{
        $.ajax({
            type:'POST',
            data: {'_token': token, 'ordertype':ordertype, 'locationcode':locationcode, 'orderlocation':orderlocation},
            url:'/restaurant-status',
            success:function(data){
              console.log(data);
              // alert(data);
              if(data==1){
                $('.setordertype').submit();
              }
              else{
                $('.selector-container, .setordertype').hide();
                $('.storeopenclose').show();
                $('.closingmsg').html(data);
              }
            },
            error:function(e){
              console.log(e);
              alert("There was an error while processing this request. We apologise for the inconvenience caused");
            }
       });
    }
});
// $(document).on('submit', '.setordertype', function(){
//   setTimeout(function(){
//     $('html, body').animate({
//             scrollUp: $('#items').offset().top-6
//         }, 1000);
//   }, 500);
// });
$('.deliverytypemodalbtn').click(function(){
  $('.selector-container, .setordertype').show();
  $('.storeopenclose').hide();
});
//shubham code ends

 //**jquery for all searchbox starts********//
//Search box case sensitive off commands
jQuery.expr[':'].Contains = function(a, i, m) {
  return jQuery(a).text().toUpperCase().indexOf(m[3].toUpperCase()) >= 0;
};
jQuery.expr[':'].contains = function(a, i, m) {
  return jQuery(a).text().toUpperCase().indexOf(m[3].toUpperCase()) >= 0;
};
// case sensitive command ends
/////search box////
$('#searchbox').keyup(function(){
  var text=$(this).val();
  $('.rows').hide();
  $('.rows:contains('+text+')').show();
})
$(".usersearchbox").keyup(function(){
  var status=$(".userorder").val();
  var text=$(this).val();
  $('.tr-all').hide();
  $('.'+status+':contains('+text+')').show();
});
////searchbox end ////
//**jquery for all searchbox ends***********//
//  j query for selecting order type(deliver,pickup) on modal (start)-----------------
  $('.deliver_order').click(function(){
    $(this).addClass('active');
    $('.pickup_order').removeClass('active');
    $('.delivery-details').show();
    $('.pickup-details').hide();
    $(".delivery-details").find(".locationcode").attr("required","required");
    $(".pickup-details").find(".orderlocation").removeAttr("required");
  });
$(document).on('click', '#canceladdress', function(){
  $('.addressthumb').show();
  $('.newaddress').hide();
  $('.newaddressbtn').hide();
  $(".changepasswordtext").show();
  setTimeout(function(){
    $('html, body').animate({
            scrollTop: $('#headingTwo').offset().top-6
        }, 1000);
  }, 500);
  // location.reload();
});
  $('.pickup_order').click(function(){
    $(this).addClass('active');
    $('.deliver_order').removeClass('active');
    $('.delivery-details').hide();
    $('.pickup-details').show();
    $(".pickup-details").find(".orderlocation").attr("required","required");
    $(".delivery-details").find(".locationcode").removeAttr("required");
  });

$('.locationcode').keyup(function(){
  var text=$(this).val();
  var text = text.substring(0, 3);
  textlen=text.length;
  var textexists= $('.rows:contains('+text+')').length;
  if(textexists !=0 && textlen>=3){
    $('.ordertypecontinue').prop("disabled",false);
    $('.updateordertypecontinue').prop("disabled",false);
    $('.notdeliverhere').hide();
  }
  else{
    $('.ordertypecontinue').prop("disabled",true);
    $('.updateordertypecontinue').prop("disabled",true);
    if(textlen>=3){
      $('.notdeliverhere').show();
    }
  }
  if (textlen==0) {$('.notdeliverhere').hide();}
})
//validation on postal code of checkout page start
$('.addpincode').keyup(function(e){
  var text=$(this).val();
  var text = text.substring(0, 3);
  textlen=text.length;
    var textexists= $('.rows:contains('+text+')').length;
    if(textexists !=0 && textlen>=3){
      $('.addaddress').prop("disabled",false);
        $('.notdeliverhere').hide();
    }
    else{
          $('.addaddress').prop("disabled",true);
      if(textlen>=3){
        $('.notdeliverhere').show();
      }
    }
    if (textlen==0) {$('.notdeliverhere').hide();}
})
//validation on postal code of checkout page end

//delivery type modal start ////
$(".updateordertypecontinue, .updatedeliverymodalbutton").click(function(e){
  ordertype=$('.setordertype').find("input[name='checkdeliverytype']").val();
  locationcode=$(this).parent().parent().parent().find("input[name='locationcode']").val();
  orderlocation=$(this).parent().parent().parent().find("select[name='orderlocation']").val();
  var token=$('#token').val();
    if((ordertype=='1' && locationcode=='') || (ordertype=='2' && orderlocation=='0')){
      alert("Please select location");
    }
    else{
        $.ajax({
            type:'POST',
            data: {'_token': token, 'ordertype':ordertype, 'locationcode':locationcode, 'orderlocation':orderlocation},
            url:'/updaterestaurant-status',
            success:function(data){
              // alert(data);
              if(data==1){
                $('.setordertype').submit();
              }
              else{
                $('.selector-container, .setordertype').hide();
                $('.storeopenclose').show();
                if(data!='0'){
                  $('.closingmsg').html(data);
                }
              }
            },
            error:function(){
              alert("There was an error while processing this request. We apologise for the inconvenience caused");
            }
       });
    }
});

//delivery type modal end //////
// $('.uniquecode').click(function(){
//     var locationvalue=$(this).html();
//     var locationintvalue=$(this).next().val();
//        $('.locationcode').val(locationvalue);
//        $('.locationcodevalue').val(locationintvalue);
//        $('.setlocationcodes').hide();
//   });
//  j query for selecting order type(deliver,pickup) on modal (end)-----------------

//thumbnails modal (start)
  $('.modal_open').click(function(){
      //alert(restaurant_id);
    var restaurant_id=$(this).prev().val();
    var item_id=$(this).prev().prev().val();
    var category_id=$(this).prev().prev().prev().val();
    var token=$('#token').val();
    $.ajax({
        type:'POST',
          url:'/order',
          data: {'_token': token, 'restaurant_id':restaurant_id,'item_id':item_id, 'category_id':category_id},
          success:function(data){
                 $('.productcustomize-modal').html(data);
                 clicks[0]=$('#radio_previous').val();
                // alert(clicks[0]);
                 combos[0]=$('#combo_previous').val();
                 excheese[0]=$('#cheese_previous').val();
                // alert(combos[0]);
          },
          error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
  });
//thumbnails modal (end)
//order summary edit modal (start)
  $(document).on('click', '.modal_edit', function(){
  // $('.modal_edit').click(function(){
    var category_id=$(this).next().val();
    var item_id=$(this).next().next().val();
    var unique_id=$(this).next().next().next().val();
    var token=$('#token').val();
   /* var restaurant_id=$(this).next().val();
    var item_id=$(this).next().next().val();
    var category_id=$(this).next().next().next().val();
    var token=$('#token').val();*/

    $.ajax({
        type:'GET',
          url:'/ordersummaries',
          data: {'_token': token, 'item_id':item_id, 'category_id':category_id, 'unique_id':unique_id},
          success:function(data){
                 $('.productcustomize-modal').html(data);
                 clicks[0]=$('#radio_previous').val();
                 //alert(clicks[0]);
                 combos[0]=$('#combo_previous').val();
                 excheese[0]=$('#cheese_previous').val();
                 //alert(combos[0]);
                 console.log(data);
          }
          ,
          error:function(data){
            alert(data);
            alert(JSON.stringify(data))
            console.log(data);
        }
    });
  });
//order summary edit modal (end)

//manager order summary edit modal (start)
  $(document).on('click', '.manager_modal_edit', function(){
    var category_id=$(this).next().val();
    var item_id=$(this).next().next().val();
    var unique_id=$(this).next().next().next().val();
    var token=$('#token').val();
    $.ajax({
        type:'POST',
          url:'managerordersummaries',
          data: {'_token': token, 'item_id':item_id, 'category_id':category_id, 'unique_id':unique_id},
          success:function(data){
                 $('.productcustomize-modal').html(data);
                clicks[0]=$('#radio_previous').val();
                 //alert(clicks[0]);
                 combos[0]=$('#combo_previous').val();
                 excheese[0]=$('#cheese_previous').val();
                 //alert(combos[0]);
          },
          error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
  });
//manager order summary edit modal (end)
// $('.albumupload').submit(function({
//   location.reload();
// })
// modal for phone order start
$('.phone_modal_open').click(function(){
   var restaurant_id=$(this).prev().val();
    var item_id=$(this).prev().prev().val();
    var category_id=$(this).prev().prev().prev().val();
  var token=$('#token').val();

  $.ajax({
      type:'POST',
        url:'/phoneorder',
        data: {'_token': token, 'item_id':item_id, 'restaurant_id':restaurant_id,'category_id':category_id},
        success:function(data){
               $('.productcustomize-modal').html(data);
               clicks[0]=$('#radio_previous').val();
              // alert(clicks[0]);
               combos[0]=$('#combo_previous').val();
               excheese[0]=$('#cheese_previous').val();
              // alert(combos[0]);
        },
        error:function(){
          alert("There was an error while processing this request. We apologise for the inconvenience caused");
      }
  });
});
//modal for phone order end
//confirm order edit modal (start)
  // $('.confirm_modal_edit').click(function(){
  //   var category_id=$(this).next().val();
  //   var item_id=$(this).next().next().val();
  //   var unique_id=$(this).next().next().next().val();
  //   var token=$('#token').val();
  //   $.ajax({
  //       type:'GET',
  //         url:'/confirmmodal',
  //         data: {'_token': token, 'item_id':item_id, 'category_id':category_id, 'unique_id':unique_id },
  //         success:function(data){
  //             $('.productcustomize-modal').html(data);
  //                clicks[0]=$('#radio_previous').val();
  //               // alert(clicks[0]);
  //                combos[0]=$('#combo_previous').val();
  //                excheese[0]=$('#cheese_previous').val();
  //                //alert('combo='+combos[0]+', baseprice='+clicks[0]+', excheese='+excheese[0]);
  //         },
  //         error:function(){
  //           alert("There was an error while processing this request. We apologise for the inconvenience caused");
  //       }
  //   });
  // });
// confirm order edit modal (end)

// //manager confirm order edit modal (start)
//   $('.manager_confirm_modal_edit').click(function(){
//     var category_id=$(this).next().val();
//     var item_id=$(this).next().next().val();
//     var unique_id=$(this).next().next().next().val();
//     var token=$('#token').val();
//     $.ajax({
//         type:'GET',
//           url:'managerconfirmmodal',
//           data: {'_token': token, 'item_id':item_id, 'category_id':category_id, 'unique_id':unique_id },
//           success:function(data){
//               $('.productcustomize-modal').html(data);
//                  clicks[0]=$('#radio_previous').val();
//                 // alert(clicks[0]);
//                  combos[0]=$('#combo_previous').val();
//                  excheese[0]=$('#cheese_previous').val();
//                  //alert('combo='+combos[0]+', baseprice='+clicks[0]+', excheese='+excheese[0]);
//           },
//           error:function(){
//             alert("There was an error while processing this request. We apologise for the inconvenience caused");
//         }
//     });
//   });
// manager confirm order edit modal (end)


//  jquery for plus minus button of modal (start)----------------------------
$(document).on('click', '.less_itemcount', function(){
  var less_item_count=$('.item_counter').val();
  item_amount=$('.item_amount').html();
  var less_item_count=parseFloat(less_item_count);
  item_amount=parseFloat(item_amount);
  calculate_item_amount=parseFloat(item_amount / less_item_count);
  calculate_item_amount=parseFloat(calculate_item_amount).toFixed(2);
  new_item_amount= parseFloat(item_amount - calculate_item_amount);
  new_item_amount=(Math.round(new_item_amount*100))/100;
  new_item_amount=parseFloat(new_item_amount).toFixed(2);
  if(less_item_count>1){
  var new_less_count=less_item_count-1;
  $('.item_counter').val(new_less_count);
  $('.item_amount').html(new_item_amount);
  $('.item_amount').val(new_item_amount);
  }
  else{
    alert( "Quantity can't be less than  one" );
    $('.item_counter').val(1);
    $('.item_amount').html(calculate_item_amount);
    $('.item_amount').val(calculate_item_amount);
  }
});
$(document).on('click', '.add_itemcount', function () {
  var add_item_count=$('.item_counter').val();
  item_amount=$('.item_amount').html();
  var add_item_count=parseFloat(add_item_count);
  item_amount=parseFloat(item_amount);
  calculate_item_amount=parseFloat(item_amount / add_item_count);
  calculate_item_amount=parseFloat(calculate_item_amount);
  new_item_amount= parseFloat(item_amount + calculate_item_amount);
  new_item_amount=(Math.round(new_item_amount*100))/100;
  new_item_amount=parseFloat(new_item_amount).toFixed(2);
  var new_add_count=add_item_count+1;
  //var new_add_count=parseFloat(new_add_count);
  $('.item_counter').val(new_add_count);
  $('.item_amount').html(new_item_amount);
  $('.item_amount').val(new_item_amount);
});
//////////////////////////////////////////////var clicks = new Array();
var excheese = new Array();
$(document).on('click', '.extracheesebox', function () {
  var extracheesecheckedval=$(this).prev().val();
  var token=$('#token').val();
  var product_price=$('.item_amount').html();
  var quantity=$('.item_counter').val();
  excheese.push(extracheesecheckedval);
  $('#cheese_previous').val(excheese[excheese.length-2]);
  var prevcheese=$('#cheese_previous').val();
    if($(this).prev().prop("checked") == true){
      var a='1';
    }
    else{
      var a='0';
    }
   if(a!='1'){
      var extracheese='1';
      $(this).prev().prop('checked', true);
      $(this).addClass('selected');
      $('.extracheesecounter').html('1');
   }
  else {
      var extracheese='0';
      $(this).prev().prop('checked', false);
      $(this).removeClass('selected');
      $('.extracheesecounter').html('0');
  }

  $.ajax({
      type:'POST',
      data:{'_token':token, 'extracheese':extracheese, 'product_price':product_price, 'prevcheese':prevcheese, 'quantity':quantity},
      url:'/extracheese',
      success: function(data){
        $('.item_amount').html(data);
        $('.item_amount').val(data);
      },error:function(data){
        alert('error!!!');
      }
  });
});
//  jquery for plus minus button of modal (end)----------------------------------

//jquery for delete productitem from order summary/confirm-order (start)
$(document).on('click', '.delete_product_item', function () {
  var cat_id=$(this).closest('td').find('input[type="hidden"]').val();
  var token=$('#token').val();
  var ordertype=$('.ordertype').val();
  $.ajax({
        type:'POST',
          url:'/productdelete',
          data: {'_token': token, 'cat_id':cat_id, 'ordertype':ordertype},
          success:function(data){
            $('.summary').load(' .summary');
            $('.subtotal').load(' .subtotal');
            $('.confirmsubtotal').load(' .confirmsubtotal');
            location.reload();
          },
          error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
});
// $(document).on('submit', '.updatemodal', function(){
//   $('.confirmsubtotal').load('. confirmsubtotal');
// })
//jquery for delete productitem from order summary (end)
$('.pickupminimumalert').click(function(){
  pickupmin(e);
});

function pickupmin(e) {
    e.preventDefault();
    alert("Please add at least one product to proceed");
}
//jquery for ordersummary corner's plus minus button (start)
$(document).on('click', '.minusbtn', function(){
// $('.minusbtn').click(function(){
  $(this).css("pointer-events", 'none');
  token=$('#token').val();
  promocode=$('.dealcodebox').val();
  taxable_amount=$('.taxable_amount').html();
  ordertype=$('.ordertype').val();
  var minusquantity=$(this).next().val();
  var minussignamount=$(this).parent().parent().next().find("span:first").html();
  calculate_amount=parseFloat(minussignamount)/parseFloat(minusquantity);
  change_amount=parseFloat(minussignamount)-parseFloat(calculate_amount);
  change_amount=Math.round(change_amount*100)/100;
  change_amount=parseFloat(change_amount).toFixed(2);
  id=$(this).next().next().next().val();
  temp_id=$(this).next().next().next().next().val();
  if(minusquantity>1){
    new_minusquantity=parseFloat(minusquantity)-1;
    $(this).next().val(new_minusquantity);
    $(this).parent().parent().next().find("span:first").html(change_amount);
  }
  else{
    alert("Quantity can't be less than one");
    new_minusquantity=1;
    change_amount=minussignamount;
    $(this).next().val(1);
    $(this).parent().parent().next().find("span:first").html(minussignamount);
  }

  $.ajax({
        type:'POST',
        url:"/summaryminusbutton",
        data: {'_token': token, 'new_minusquantity': new_minusquantity, 'change_amount':change_amount, 'id':id, 'temp_id':temp_id, 'ordertype': ordertype, 'taxable_amount':taxable_amount},
        success:function(data){
            console.log(data);
            var values=data.split('&');
            var subtotal= values[0];
            var subtotal= parseFloat(subtotal).toFixed(2);
            var tax= values[1];
            var tax= parseFloat(tax).toFixed(2);
            var delivery_charges= values[2];
            var delivery_charges= parseFloat(delivery_charges).toFixed(2);
            var amount= values[3];
            var amount= parseFloat(amount).toFixed(2);
           $('.subtotal_amount').html(subtotal);
           $('.tax').html(tax);
           $('.deliverycharges').html(delivery_charges);
           $('.grandtotal').html(amount);
           amount=parseFloat(amount);
          if($(".ordertype").val()==1)
          {
                    if(amount>(minimum_orderamount()-1)){
                      $(".order-summary-checkout").html("<a href='/checkout' class='btn btn-warning'>CHECKOUT <span class='glyphicon glyphicon-forward'></span></a>");
                      $(".changecheckoutbutton").html("<span class='btn btn-warning'>Checkout <span class='glyphicon glyphicon-forward'></span>");
                     }
                     else{
                      var remaining=minimum_orderamount()-amount;
                       remaining=(Math.round(remaining*100))/100;
                       remaining=remaining.toFixed(2);
                      $(".order-summary-checkout").html("<div class='alert alert-warning centertext'>Please add $"+remaining+" more to meet the delivery minimum.</div><span class='btn btn-default minimumalert'>CHECKOUT <span class='glyphicon glyphicon-forward'></span></span>");
                      $(".changecheckoutbutton").html("<span class='btn btn-default minimumalert'>Checkout <span class='glyphicon glyphicon-forward'></span>");
                     }
            }
              $(".summary").load(" .summary");
              //$('.subtotal').load('.subtotal');
              $('.confirmsubtotal').load(' .confirmsubtotal');
              location.reload();
        },
         error:function(){
          alert('error!!!');
        }
  });
});
$(document).on('click', '.plusbtn', function(){
// $('.plusbtn').click(function(){
  token=$('#token').val();
  $(this).css("pointer-events", 'none');
  var plusquantity=$(this).prev().val();
  var plussignamount=$(this).parent().parent().next().find("span:first").html();
  calculate_amount=parseFloat(plussignamount)/parseFloat(plusquantity);
  plus_change_amount=parseFloat(plussignamount)+parseFloat(calculate_amount);
  plus_change_amount=Math.round(plus_change_amount*100)/100;
  plus_change_amount=parseFloat(plus_change_amount).toFixed(2);
  change_plusquantity=parseFloat(plusquantity)+1;
  $(this).prev().val(change_plusquantity);
  $(this).parent().parent().next().find("span:first").html(plus_change_amount);
  id=$(this).next().val();
  temp_id=$(this).next().next().val();

   $.ajax({
        type:'POST',
        url:"/summaryplusbutton",
        data: {'_token': token, 'new_plusquantity': change_plusquantity, 'plus_change_amount':plus_change_amount, 'id':id, 'temp_id':temp_id},
        success:function(data){
          console.log(data);
            var values=data.split('&');
            var subtotal= values[0];
            var subtotal= parseFloat(subtotal).toFixed(2);
            var tax= values[1];
            var tax= parseFloat(tax).toFixed(2);
            var delivery_charges= values[2];
            var delivery_charges= parseFloat(delivery_charges).toFixed(2);
            var amount= values[3];
            var amount= parseFloat(amount).toFixed(2);
           $('.subtotal_amount').html(subtotal);
           $('.tax').html(tax);
           $('.deliverycharges').html(delivery_charges);
           $('.grandtotal').html(amount);
           amount=parseFloat(amount);
           if($(".ordertype").val()==1){
               if(amount>(minimum_orderamount()-1)){
                $(".order-summary-checkout").html("<a href='/checkout' class='btn btn-warning'>CHECKOUT <span class='glyphicon glyphicon-forward'></span></a>");
                $(".changecheckoutbutton").html("<span class='btn btn-warning'>Checkout <span class='glyphicon glyphicon-forward'></span>");
               }
               else{
                var remaining=minimum_orderamount()-amount;
                remaining=(Math.round(remaining*100))/100;
                remaining=remaining.toFixed(2);
                $(".order-summary-checkout").html("<div class='alert alert-warning centertext'>Please add $"+remaining+" more to meet the delivery minimum.</div><span class='btn btn-default minimumalert'>CHECKOUT <span class='glyphicon glyphicon-forward'></span></span>");
               $(".changecheckoutbutton").html("<span class='btn btn-default minimumalert'>Checkout <span class='glyphicon glyphicon-forward'></span>");
               }
           }
           location.reload();
        },
         error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
  });
});
//jquery for ordersummary corner's plus minus button (end)

//place order page login button (start)
$('#loginproceed').click(function(){
    var token=$('#token').val();
    var email=$('#checkemail').val();
    //alert(email);
    $.ajax({
        type:'POST',
        url:"/checkemail",
        data: {'_token': token, 'email':email},
        success:function(data){
              //console.log(data);
             var values = data.split(',');
             var email= values[0];
             var number= values[1];
            if (number==1)
            {
             $('.checkdiv').hide();
              $('.loginform').show();
              $('.loginemail').val(email);
            }
            else
            {
              $('.checkdiv').hide();
             $('.signupform').show();
             $('.signupemail').val(email);
            }
       },
            error:function()
            {
              alert//("There was an error while processing this request. We apologise for the inconvenience caused");
            }
    });
});
//place order page login button (end)
$(document).on('click', '.deliver_address', function () {
  var token=$('#token').val();
  var address_email_id=$(this).prev().val();
  var address_id=$(this).prev().prev().val();
  var temp_val=$('.temp_val').val();
  $.ajax({
    type:'POST',
    url:"/deliveraddress",
    data: {'_token': token, 'address_id':address_id, 'address_email_id':address_email_id, 'temp_val':temp_val},
    success:function(data){
      console.log(data);
      var address_detail = data.split(',');
      var address_id= address_detail[0];
      var address_email= address_detail[1];
      $('.address_id').val(address_id);
      $('.user_id').val(address_email);
      $('.confirm_address_div').load(' .confirm_address_div');
      $(".outerpaymentdiv").load(location.href + " .paynow");
      $('.deliverycharges').load(' .deliverycharges');
    },
    error:function(){
      alert('There was an error while processing this request. We apologise for the inconvenience caused');
    }
  });
});

///for manager  start
// $(document).on('click', '.deliver_address', function () {
//   var token=$('#token').val();
//   var address_email_id=$(this).prev().val();
//   var address_id=$(this).prev().prev().val();
//   var temp_val=$('.temp_val').val();
//   alert(temp_val);
//   $.ajax({
//     type:'POST',
//     url:"/deliveraddress",
//     data: {'_token': token, 'address_id':address_id, 'address_email_id':address_email_id},
//     success:function(data){
//
//       console.log(data);
//       var address_detail = data.split(',');
//       var address_id= address_detail[0];
//       var address_email= address_detail[1];
//       $('.address_id').val(address_id);
//       $('.user_id').val(address_email);
//     },
//     error:function(){
//       alert('error!!!');
//     }
//
//   });
// });
//for manager end
var combos = new Array();
// combos[0] = 6;
$(document).on('click', '.combobox', function () {
  $('.combobox').removeClass('selected');
  $(this).addClass('selected');
  $(this).prev().prop('checked', true);
  var combocheckedval=$(this).prev().val();
  var token=$('#token').val();
  var comboval=$('input[name="item_combo"]:checked').val();
  var product_price=$('.item_amount').html();
   var quantity=$('.item_counter').val();
  combos.push(combocheckedval);
  $('#combo_previous').val(combos[combos.length-2]);
 // var prevcombo=$('#combo_previous').val();
  var prevcombo=$(this).parent().parent().next().val();
// alert(comboval);
//   return false;
  if(comboval==1 || comboval==2 || comboval==3){
     $('.can_div').show();
  }
  else{
    $('.can_div').hide();
    $('.canchecked').prop('checked', false);
    $('.canbox').removeClass('selected');
  }

      $.ajax({
        type:'POST',
        url:'/comboprice',
        data:{'_token':token, 'comboval':comboval, 'product_price':product_price, 'prevcombo':prevcombo, 'quantity':quantity},
        success:function(data){
        console.log(data);
          $('.item_amount').html(data);
          $('.item_amount').val(data);
        },error:function(){
          alert('There was an error while processing this request. We apologise for the inconvenience caused');
        }
  });
});

// $('.addressdelete').click(function(){
//   var token=$('#token').val();
//   var addressdeleteid=$(this).next().val();
//     $.ajax({
//         type:'POST',
//         url:"/addressdelete",
//         // processData: false,
//         data: {'_token': token, 'addressdeleteid':addressdeleteid},
//         success:function(data){
//           alert('gh');
//           $('.address_id').val(null);
//           location.reload();
//         },error:function(){
//           alert("There was an error while processing this request. We apologise for the inconvenience caused");
//         }
//     });
// });
$(document).on('click', '.addressdelete', function () {
  var addressdeleteid=$(this).next().val();
   var token=$('#token').val();
   var address_id=$('.address_id').val();
if(confirm("Confirm delete")){
    $.ajax({
        type:'POST',
        url:"/addressdelete",
        //processData: false,
        data: {'_token': token, 'addressdeleteid':addressdeleteid},
        success:function(html){
          $('.address_id').val("");
           $('.address_div').load(' .address_div');
        },error:function(){
          alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
  }
});

$(document).on('click', '.confirm-minus', function () {
    quantity=$(this).next().val();
    amount=$(this).parent().parent().parent().next().find('.amount').html();
    var token=$('#token').val();
    var quantity=parseFloat(quantity);
    var taxable_amount=$('.taxable_amount').html();
    amount=parseFloat(amount);
    calculate_item_amount=parseFloat(amount / quantity);
    new_item_amount= parseFloat(amount - calculate_item_amount);
    new_item_amount=(Math.round(new_item_amount*100))/100;
    temp_id=$(this).parent().parent().parent().prev().find('.temp_id').val();
    id=$(this).parent().parent().parent().prev().find('.unique_id').val();
    if(quantity>1){
    var new_less_count=quantity-1;
    var new_less_count=parseFloat(new_less_count);
    $(this).next().val(new_less_count);
    $(this).parent().parent().parent().next().find('.amount').html(new_item_amount);
   }
   else{
    new_less_count=1;
    new_item_amount=calculate_item_amount;
    alert( "Quantity can't be less than  one" );
    $(this).next().val(new_less_count);
    $(this).parent().parent().parent().next().find('.amount').html( new_item_amount);
  }

   $.ajax({
        type:'POST',
        url:"/confirmminusbutton",
        //processData: false,
        data: {'_token': token, 'new_minusquantity': new_less_count, 'change_amount':new_item_amount, 'id':id, 'temp_id':temp_id, 'taxable_amount':taxable_amount},
        success:function(data){
          console.log(data);
            var values=data.split('&');
            var subtotal= values[0];
            var tax= values[1];
            var delivery_charges= values[2];
            var amount= values[3];
           $('.order_amount').html(subtotal);
           $('.tax').html(tax);
           $('.delivery_charges').html(delivery_charges);
           $('.grand_total').html(amount);
           $("input[name='grand_total']").val(amount);
           $('.subtotal').load(' .subtotal');
           $('.confirmsubtotal').load(' .confirmsubtotal');

        },
         error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
});
$(document).on('click', '.confirm-plus', function () {
   quantity=$(this).prev().val();
   amount=$(this).parent().parent().parent().next().find('.amount').html();
   var token=$('#token').val();
   var add_item_count=parseFloat(quantity);
   item_amount=parseFloat(amount);
   calculate_item_amount=parseFloat(item_amount / add_item_count);
   new_item_amount= parseFloat(item_amount + calculate_item_amount);
   new_item_amount=(Math.round(new_item_amount*100))/100;
   new_item_amount=parseFloat(new_item_amount).toFixed(2);
   var new_add_count=add_item_count+1;
   var new_add_count=parseFloat(new_add_count);
   $(this).prev().val(new_add_count);
   $(this).parent().parent().parent().next().find('.amount').html(new_item_amount);
   temp_id=$(this).parent().parent().parent().prev().find('.temp_id').val();
   id=$(this).parent().parent().parent().prev().find('.unique_id').val();

    $.ajax({
        type:'POST',
        url:"/confirmplusbutton",
        //processData: false,
        data: {'_token': token, 'new_plusquantity': new_add_count, 'plus_change_amount':new_item_amount, 'id':id, 'temp_id':temp_id},
        success:function(data){
          console.log(data);
            var values=data.split('&');
            var subtotal= values[0];
            subtotal=parseFloat(subtotal).toFixed(2);
            var tax= values[1];
            var tax=parseFloat(tax).toFixed(2);
            var delivery_charges= values[2];
            var delivery_charges=parseFloat(delivery_charges).toFixed(2);
            var amount= values[3];
            var amount=parseFloat(amount).toFixed(2);
           $('.order_amount').html(subtotal);
           $('.tax').html(tax);
           $('.delivery_charges').html(delivery_charges);
           $('.grand_total').html(amount);
           $("input[name='grand_total']").val(amount);
        },
         error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
});

// $('.tip').change(function(){
$(document).on('click', '.tip', function(){
var token =$('#token').val();
var tip_val=$(this).val();
$("input[name='tipval']").val(tip_val);
  $.ajax({
      type:'POST',
      url:'/tip',
      data: {'_token': token, 'tip_val': tip_val},
      success:function(data){
        console.log(data);
          $('.grand_total').html(data);
          $('.grand_total').val(data);
          if(parseFloat(data)==0){
            // $("input[name='paymenttype']").val('Cash');
            let name="paymenttype"
            let SelectdValue="Cash"
            let UnselectdValue="Online"
            $('input[name="' + name+ '"][value="' + SelectdValue + '"]').prop('checked', true);
            $('input[name="' + name+ '"][value="' + UnselectdValue + '"]').prop('checked', false).attr("disabled","disabled").removeAttr("checked");
            $("input[name='creditcardnumber']").val('');
            $("input[name='creditcardnumber']").removeAttr("required");
            $(".paynowbbutton").html("Proceed ($<span class='grand_total'>"+$(".grand_total").html()+"</span> Amount Payable)");
            $("select[name='month']").val('');
            $("select[name='month']").removeAttr("required");
            $("select[name='year']").val('');
            $("select[name='year']").removeAttr("required");
            $(".carddetails").hide(100);
            $(".carddetails").find('input').removeAttr("required");
            $(".carddetails").find('select').removeAttr("required");
            $(".carddetails").find('input').val("");
            $(".carddetails").find('select').val("");
          }
          else{
            let name="paymenttype"
            let SelectdValue="Cash"
            let UnselectdValue="Online"
            $('input[name="' + name+ '"][value="' + SelectdValue + '"]').prop('checked', false);
            $('input[name="' + name+ '"][value="' + UnselectdValue + '"]').prop('checked', true).removeAttr("disabled");
            $("input[name='creditcardnumber']").attr("required","required");
            $(".paynowbbutton").html("Pay now ($<span class='grand_total'>"+$(".grand_total").html()+"</span>)");
            $("select[name='month']").attr("required","required");
            $("select[name='year']").attr("required","required");
            $(".carddetails").show(100);
            $(".carddetails").find('input').attr("required","required");
            $(".carddetails").find('select').attr("required","required");
          }
      },error:function(){
        alert('There was an error while processing this request. We apologise for the inconvenience caused');
      }
   });
});
var clicks = new Array();
// clicks[0] = 'base_price';
$(document).on('click', '.fillingbox', function () {
  var token=$('#token').val();
  var fillingval=$(this).prev().val();
  var product_price=$('.item_amount').html();
  var prevfilling=$('#radio_previous').val();
  var item_id=$('.item_id').val();
  var cat_id=$('.cat_id').val();
  var quantity=$('.item_counter').val();
  // clicks.push(fillingval);
  // $('#radio_previous').val(clicks[clicks.length-2]);
  $.ajax({
    type:'POST',
    url:'/fillingprice',
   data:{'_token':token, 'fillingval':fillingval, 'product_price':product_price, 'item_id':item_id, 'cat_id':cat_id, 'prevfilling':prevfilling, 'quantity':quantity},
   success:function(data){
     console.log(data);
      $('#radio_previous').val(fillingval);
       $('.item_amount').html(data);
       $('.item_amount').val(data);
   },error:function(){
     alert('There was an error while processing this request. We apologise for the inconvenience caused');
     }
  });
});
///////////////// order summarie corner start ///////////
$('.ordertype_checkbox').click(function(e){
   var valueorder= $('.ordertype').val();
   if(valueorder!=1){
    $('.delivery_order').addClass('active');
    $('.pickup_order').removeClass('active');
    $('.delivery-details').show();
    $('.pickup-details').hide();
    $("input[name='checkdeliverytype']").val('1');
   }
   else{
   $('.pickup_order').addClass('active');
   $('.deliver_order').removeClass('active');
   $('.delivery-details').hide();
   $('.pickup-details').show();
   $("input[name='checkdeliverytype']").val('2');
   }
   e.preventDefault();
});
/////////////////order summarie corner end ///////////

////////edit address modal////////////////////
$('.edit-modal').click(function(){
    var edit_address_id=$(this).next().val();
    var token=$('#token').val();
   $.ajax({
      type:'GET',
      url:'/delivereditaddress',
      data:{'_token':token, 'edit_address_id':edit_address_id},
      success:function(data){
          var detail=data.split('&');
          var name= detail[0];
          var company= detail[1];
          var street= detail[2];
          var postalcode= detail[3];
          var city= detail[4];
          var buzzercode= detail[5];
          var mobno= detail[6];
          var instrcution= detail[7];
          var id=detail[8];
           $('#name').val(name);
           $('#apartment').val(company);
           $('#street').val(street);
           $('#zip').val(postalcode);
           $('#city').val(city);
           $('#buzzer').val(buzzercode);
           $('#phone').val(mobno);
           $('#instructions').val(instrcution);
           $('#editid').val(id);
      },error:function(){
        alert('There was an error while processing this request. We apologise for the inconvenience caused');
        }
  });
});
/////////////////edit address modal//////////
//for manager start
$(document).on('click', '.edit-modal', function () {
    var edit_address_id=$(this).next().val();
    var token=$('#token').val();
   $.ajax({
      type:'GET',
      url:'/delivereditaddress',
      data:{'_token':token, 'edit_address_id':edit_address_id},
      success:function(data){
          var detail=data.split('&');
          var name= detail[0];
          var company= detail[1];
          var street= detail[2];
          var postalcode= detail[3];
          var city= detail[4];
          var buzzercode= detail[5];
          var mobno= detail[6];
          var instrcution= detail[7];
          var id=detail[8];
          // var address_id=detail[9];
           $('#name').val(name);
           $('#apartment').val(company);
           $('#street').val(street);
           $('#zip').val(postalcode);
           $('#city').val(city);
           $('#buzzer').val(buzzercode);
           $('#phone').val(mobno);
           $('#instructions').val(instrcution);
           $('#editid').val(id);
      },error:function(){
        alert('There was an error while processing this request. We apologise for the inconvenience caused');
        }
  });
});
//for manager end
/////////////////////super admin start ////////////////////////////////////////////////////////////


//filers start for super dashboard
$('.statusfilter, .locationfilter, .datefilter').change(function(){
  var start=$('.start').val();
  var end=$('.end').val();
  var token=$('#token').val();
  var status_filter=$('.statusfilter').val();
  var location_filter=$('.locationfilter').val();
  var datefilter=$('.datefilter').val();
  $('.customfilter').hide();

  if(datefilter!=3){
    $.ajax({
        type:'post',
        data:{'_token':token, 'status_filter':status_filter, 'location_filter':location_filter, 'datefilter':datefilter,'start':start, 'end':end},
        url:'/supersfilter',
        success:function(data){
////for thumbvalues start
    $.ajax({
        type:'post',
        data:{'_token':token, 'status_filter':status_filter, 'location_filter':location_filter, 'datefilter':datefilter,'start':start, 'end':end},
        url:'/superthumbvalue',
        success:function(data){
          value=data.split('&');
          var pendorder=value[0];
          var totalrevenue=value[1];
          var cashpayment=value[2];
          var onlinepayment=value[3];
          $('#searchbox').val('');
           // alert(pendorder+','+totalrevenue+','+cashpayment+','+onlinepayment);
          $('.pendorder').html(pendorder);
          $('.totalrevenue').html(totalrevenue);
          $('.cashpayment').html(cashpayment);
          $('.onlinepayment').html(onlinepayment);
        }
    });
//////for thumbvalues end
          $('.filterdata').html(data);
        }
    });
  }
  else{
      $('.customfilter').show();
      $('.supercustomdatefilter').click();
  }
});
$('.supercustomdatefilter').click(function(){
  var start=$('.start').val();
  var end=$('.end').val();
  var token=$('#token').val();
  var status_filter=$('.statusfilter').val();
  var location_filter=$('.locationfilter').val();
  var datefilter=$('.datefilter').val();
  $.ajax({
    type:'post',
    data:{'_token':token, 'status_filter':status_filter, 'location_filter':location_filter, 'datefilter':datefilter, 'start':start, 'end':end},
    url:'/supersfilter',
    success:function(data){
      $.ajax({
          type:'post',
          data:{'_token':token, 'status_filter':status_filter, 'location_filter':location_filter, 'datefilter':datefilter,'start':start, 'end':end},
          url:'/superthumbvalue',
          success:function(data){
            value=data.split('&');
            var pendorder=value[0];
            var totalrevenue=value[1];
            var cashpayment=value[2];
            var onlinepayment=value[3];
            $('#searchbox').val('');
            // alert(pendorder+','+totalrevenue','+','+cashpayment+','+onlinepayment);
            $('.pendorder').html(pendorder);
            $('.totalrevenue').html(totalrevenue);
            $('.cashpayment').html(cashpayment);
            $('.onlinepayment').html(onlinepayment);
          }
      });
      $('.filterdata').html(data);
    }
  });
});

//filers end for super dashboard

$(document).on('click', '.order-status', function(){
  var status=$(this).prev().val();
  var status_id=$(this).prev().prev().val();
  var token=$('#token').val();
  if(status=='pending'){
    $(this).removeClass('label-warning');
    $(this).addClass('label-success');
    $(this).html("Delivered");
  }else{
    $(this).removeClass('label-success');
    $(this).addClass('label-warning');
    $(this).html("Pending");
  }
  $.ajax({
    type:'POST',
    data:{'_token':token, 'status':status, 'status_id':status_id},
    url:'/orderstatuschange',
    success: function(data){
    },error:function()
      {
        alert('There was an error while processing this request. We apologise for the inconvenience caused');
      }
  });
});


  $('.deleteuser').click(function(){
      var deleteid=$(this).prev().val();
      var token=$('#token').val();
      $.ajax({
          type:'post',
          data:{'_token':token, 'deleteid':deleteid},
          url: '/super/deleteuser',
          success:function(data)
          {
            location.reload();
          },error:function()
          {
            alert('There was an error while processing this request. We apologise for the inconvenience caused');
          }
      });
  });
//filter for user profile page start
$('.userlocationfilter, .userdatefilter').change(function(){
  var token=$('#token').val();
  var location_filter=$('.userlocationfilter').val();
  var datefilter=$('.userdatefilter').val();
  var customer_id=$('.customer_id').val();
   // alert(status_filter);
   // alert(location_filter);
    //alert(customer_id);
  if(datefilter!=3){
    $.ajax({
        type:'post',
        data:{'_token':token, 'customer_id':customer_id , 'location_filter':location_filter, 'datefilter':datefilter},
        url:'/userprofilefilter',
        success:function(data){
          $('.user_profile_filter').html(data);
        }
    });
  }
  else{
       $('.customfilter').show();
       $('.setcustomdate').click(function(){
        var start=$('.start').val();
        var end=$('.end').val();
        $.ajax({
          type:'post',
          data:{'_token':token, 'customer_id':customer_id , 'location_filter':location_filter, 'datefilter':datefilter, 'start':start, 'end':end},
          url:'/userprofilefilter',
          success:function(data){
            //alert(data);
            $('.user_profile_filter').html(data);
          }
        });
      });
  }
});
//filter for user profile page end

///////////////////// super admin end ////////////////////////////////////////////////////////////////

//////////manager start ///////////-------------------------------------
//filter for user manager page start
$('.managerlocationfilter, .managerdatefilter').change(function(){
  var token=$('#token').val();
  var orderstatus_filter=$('.managerlocationfilter').val();
  var datefilter=$('.managerdatefilter').val();
  var restaurant_id=$('.restaurant_id').val();
  var managerfilterurl='/manager/'+restaurant_id+'/managerfilter';
  if(datefilter!=3){
    $.ajax({
        type:'post',
        data:{'_token':token,  'order_status':orderstatus_filter, 'datefilter':datefilter, 'restaurant_id':restaurant_id},
        url: managerfilterurl,
        success:function(data){
          // value=data.split('&');
          // var tabeldata=value[0];
          // alert(tabeldata);
          // var modaldata=value[1];
          $('.manager-filter-dashboard').html(data);
        }
    });
    var start=$('.start').val();
    var end=$('.end').val();
    $.ajax({
      type:'post',
      data:{'_token':token,  'order_status':orderstatus_filter, 'datefilter':datefilter, 'start':start, 'end':end, 'restaurant_id':restaurant_id},
      url: '/manager/'+restaurant_id+'/managerthumbvalue',
      success:function(data){
        // value=data.split('&');
        // var pendcount=value[0];
        // // var pickupcount=value[1];
        // var delivercount=value[1];
        // var cancelcount=value[2];
        // $('#searchbox').val('');
        // $('.pendcounter').html(pendcount);
        // // $('.pickupcounter').html(pickupcount);
        // $('.delivercounter').html(delivercount);
        // $('.cancelcounter').html(cancelcount);
        value=data.split('&');
          var pendorder=value[0];
          var totalrevenue=value[1];
          var cashpayment=value[2];
          var onlinepayment=value[3];
          $('#searchbox').val('');
           // alert(pendorder+','+totalrevenue+','+cashpayment+','+onlinepayment);
          $('.pendorder').html(pendorder);
          $('.totalrevenue').html(totalrevenue);
          $('.cashpayment').html(cashpayment);
          $('.onlinepayment').html(onlinepayment);
      }
    });
  }
  else{
       $('.customfilter').show();
       // $('.setcustomdate').click();
  }
});
$('.setcustomdate').click(function(){
 var start=$('.start').val();
 var end=$('.end').val();
 var token=$('#token').val();
 var orderstatus_filter=$('.managerlocationfilter').val();
 var datefilter=$('.managerdatefilter').val();
 var restaurant_id=$('.restaurant_id').val();
 var managerfilterurl='/manager/'+restaurant_id+'/managerfilter';
 $.ajax({
   type:'post',
   data:{'_token':token,  'order_status':orderstatus_filter, 'datefilter':datefilter, 'start':start, 'end':end, 'restaurant_id':restaurant_id},
   url: managerfilterurl,
   success:function(data){
     $('.manager-filter-dashboard').html(data);
   }
 });
 $.ajax({
   type:'post',
   data:{'_token':token,  'order_status':orderstatus_filter, 'datefilter':datefilter, 'start':start, 'end':end, 'restaurant_id':restaurant_id},
   url: '/manager/'+restaurant_id+'/managerthumbvalue',
   success:function(data){
     value=data.split('&');
     var pendcount=value[0];
     // var pickupcount=value[1];
     var delivercount=value[1];
     var cancelcount=value[2];
     $('#searchbox').val('');
     $('.pendcounter').html(pendcount);
     // $('.pickupcounter').html(pickupcount);
     $('.delivercounter').html(delivercount);
     $('.cancelcounter').html(cancelcount);
   }
 });
});
$('.settingcheckbox').change(function(){
  var restaurant=$('.restaurantid').val();
    if($(this).is(':checked') == true){
      $('.closingreasondiv').hide(300);
    }
    else {
      $('.closingreasondiv').show(300);
    }
})

//filter for manager page end

////manager's index status filter start ////// -----
  $('.danforthstatusfilter').change(function(){
     filtervalue= $(this).val();
     if(filtervalue==3){
        $('.rows').show();
     }
     else{
        $('.rows').hide();
        $('.filter_'+filtervalue).show();
     }
  });
   ////manager's index status filter start ////// -----
////////////manager end //////////--------------------------------------------
////load the addresses  of guest start////////
// $('#guestnewaddress').submit(function(){
//   var phone=$('#phone').val();
//   var token=$('#token').val();
//   $.ajax({
//       type:'post',
//       data:{'_token':token, 'phone':phone},
//       url:'guestaddress',
//       success:function(data){
//         console.log(data);
//         $('.details').html(data);
//       },error: function(){
//         alert('error!!!');
//       }
//   });
// });
////load the addresses  of guest end////////
////add addresses  of guest start////////
// $('#guestnewaddress').submit(function(e){
//   var name=$(this).find("input[name='name']").val(); //mandatory
//   var company_apartment=$(this).find("input[name='company_apartment']").val();
//   var street_address=$(this).find("input[name='street_address']").val(); //mandatory
//   var postal_code=$(this).find("input[name='postal_code']").val(); //mandatory
//   var city_provience=$(this).find("input[name='city_provience']").val(); //mandatory
//   var buzzer_code=$(this).find("input[name='buzzer_code']").val();
//   var mobile_no=$(this).find("input[name='mobile_no']").val(); //mandatory
//   var delivery_instrcution=$(this).find("textarea.instructions").val();
//   var token=$("input[name='_token']").val();
//
//   $.ajax({
//       type:'post',
//       data:{'_token':token, 'name':name, 'company_apartment':company_apartment, 'street_address':street_address, 'postal_code':postal_code, 'city_provience':city_provience, 'buzzer_code':buzzer_code,  'mobile_no':mobile_no, 'delivery_instrcution':delivery_instrcution},
//       url:'guestnewaddress',
//       success:function(data){
//         console.log(data);
//         $("input[name='address_id']").val(data);
//         $('.panel-heading').removeClass('active');
//         $('#collapseTwo').removeClass('in');
//         $('#collapseThree').addClass('in');
//         $('#headingThree').addClass('active');
//         $("input[name='address_id']").val(data);
//         setTimeout(function(){
//           $('html, body').animate({
//                   scrollTop: $('#headingThree').offset().top-6
//               }, 1000);
//         }, 500);
//
//       },error: function(){
//         alert('There was an error while processing this request. We apologise for the inconvenience caused');
//       }
//   });
// });
////add the addresses  of guest end////////

$('#managerguestnewaddress').click(function(e){
  var name=$(this).parent().prev().find("input[name='name']").val(); //mandatory
  var company_apartment=$(this).parent().prev().find("input[name='company_apartment']").val();
  var street_address=$(this).parent().prev().find("input[name='street_address']").val(); //mandatory
  var postal_code=$(this).parent().prev().find("input[name='postal_code']").val(); //mandatory
  var city_provience=$(this).parent().prev().find("input[name='city_provience']").val(); //mandatory
  var buzzer_code=$(this).parent().prev().find("input[name='buzzer_code']").val();
  var mobile_no=$(this).parent().prev().find("input[name='mobile_no']").val(); //mandatory
  var delivery_instrcution=$(this).find("input[name='delivery_instrcution']").val();
   if(name=='' || street_address=='' || postal_code== '' || city_provience=='' || mobile_no==''){
     alert('Please fill the mandatory fields');
     e.preventDefault();
   }
  else{
    var token=$("input[name='_token']").val();
    $.ajax({
        type:'post',
        data:{'_token':token, 'name':name, 'company_apartment':company_apartment, 'street_address':street_address, 'postal_code':postal_code, 'city_provience':city_provience, 'buzzer_code':buzzer_code,  'mobile_no':mobile_no, 'delivery_instrcution':delivery_instrcution},
        url:'/managerguestnewaddress',
        success:function(data){
          console.log(data);
          $("input[name='address_id']").val(data);
          $('.panel-heading').removeClass('active');
          $('#headingThree').addClass('active');
          $('.confirm_address_div').load(' .confirm_address_div');
          $(".outerpaymentdiv").load(location.href + " .paynow");
          $('.deliverycharges').load(' .deliverycharges');
          setTimeout(function(){
            $('html, body').animate({
                    scrollTop: $('#headingThree').offset().top-6
                }, 1000);
          }, 500);
        },error: function(){
          alert('There was an error while processing this request. We apologise for the inconvenience caused');
        }
    });
  }
});


//shubham start
$(".finalpayment").submit(function(e){
  var total=$("input[name='grand_total']").val();
  var redeemhtml=$(".redeemedamount").html();
  if(redeemhtml=='' || redeemhtml==undefined){
    var redeem=0;
  }
  else{
    var redeem=parseFloat(redeemhtml);
  }
  total=parseFloat(total)+parseFloat(redeem)
  var address=$("input[name='address_id']").val();
  var type=$("input[name='ordertype']").val();
  
  var yourmobileno=$("input[name='yourmobileno']").val();
  var pickup_order_time=$("select[name='pickup_order_time']").val();
  //alert("type="+type+", address_id="+address+", total="+total);
  if(type==2 && total==0){
    e.preventDefault();
    alert("Please add items in your cart.");
    return false;
  }
  if(type==1 && total<minimum_orderamount()){
    e.preventDefault();
    alert("Order value for delivery should be at least $"+minimum_orderamount());
    $("#headingThree").click();
    setTimeout(function(){
      $('html, body').animate({
              scrollTop: $('#headingThree').offset().top-6
          }, 1000);
    }, 500);
    return false;
  }
  if(type==1 && address==''){
    e.preventDefault();
    alert("Please select address");
    $("#headingTwo").click();
    setTimeout(function(){
      $('html, body').animate({
              scrollTop: $('#headingTwo').offset().top-6
          }, 1000);
    }, 500);
     return false;
  }
  if(type==2 && pickup_order_time==''){
    e.preventDefault();
    alert("Please select pickup order time");
    $("#headingTwo").click();
    setTimeout(function(){
      $('html, body').animate({
              scrollTop: $('#headingTwo').offset().top-6
          }, 1000);
    }, 500);
     return false;
  }
  if(type==2 && yourmobileno==''){
    e.preventDefault();
    alert("Please add your phone number");
    $("#headingTwo").click();
    setTimeout(function(){
      $('html, body').animate({
              scrollTop: $('#headingTwo').offset().top-6
          }, 1000);
    }, 500);
     return false;
  }
  

});
//shubham end

/////////Index delivery pickup button start ////////////////
$('.indexdeliverybtn, .navdeliverytypebtn').click(function(){
    $('.deliver_order').addClass('active');
    $('.pickup_order').removeClass('active');
    $('.delivery-details').show();
    $('.pickup-details').hide();
    $("input[name='checkdeliverytype']").val('1');
});
$('.indexpickupbtn').click(function(){
   $('.pickup_order').addClass('active');
   $('.deliver_order').removeClass('active');
   $('.delivery-details').hide();
   $('.pickup-details').show();
   $("input[name='checkdeliverytype']").val('2');
});
//Index delivery pickup button end ////////////////

//add or remove class from modal's things start ///////
   //for bun,taco tortilla, burrito tortilla//
$(document).on('click', '.bunbox', function () {
    $('.bunbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.buncount').html('1');
});

$(document).on('click', '.fillingbox', function () {
    $('.fillingbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.fillingcount').html('1');
});
$(document).on('click', '.beanbox', function () {
    $('.beanbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.beancount').html('1');
});
$(document).on('click', '.salsabox', function () {
    $('.salsabox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.salsacount').html('1');
});
$(document).on('click', '.cheesebox', function () {
    var cheesevalue=$(this).prev().val();
    $('.cheesebox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.cheesecount').html('1');
    if(cheesevalue!=5){
      $('.extracheesediv').show();
    }else{
      $('.extracheesediv').hide();
      if($('.extracheese').is(':checked') == true){
        $('.extracheesebox').click()
      }
    }
});
$(document).on('click', '.ricebox', function () {
    $('.ricebox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.ricecount').html('1');
});
$(document).on('click', '.saladbox', function () {
    $('.saladbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.saladcount').html('1');
});

$(document).on('click', '.sizebox', function () {
    var itemid = $('.item_id').val();
    $('.sizebox').removeClass('selected');
    $(this).addClass('selected');
    var prevfruittopcount=$('input[name="item_fruittop[]"]:checked').length;
    var price=$(this).next().val();
    var size=$(this).prev().val();
    var itemquantity =$('.item_counter').val();
    var itemquantity =parseInt(itemquantity);
    $('.sizecount').html('1');
    if(size == "Large"){
      if($(this).prev().is(':checked') == true){
      }
      else{
            var price= parseFloat(price);
            var base_price=$('.item_amount').html();
            var base_price= parseFloat(base_price);
            var newprice= base_price + (price * itemquantity);
            var newprice=parseFloat(newprice).toFixed(2);
            var fruittopcounter=$('.fruittopcounter').html();
            var fruittopcounter=parseFloat(fruittopcounter);
            $('.item_amount').val(newprice);
            $('.item_amount').html(newprice);
      }
    }
    else{
        var price=$('#large_price').val();
        var price= parseFloat(price);
        var base_price=$('.item_amount').html();
        var base_price= parseFloat(base_price);
        var fruittopcounter=$('.fruittopcounter').html();
        var fruittopcounter=parseFloat(fruittopcounter);
        var prev_size=$('#size_previous').val();
        if(prev_size=='Large'){
          var newprice=base_price - (price * itemquantity);
        }
        else{
          var newprice=base_price;
        }
        if(itemid==35 || itemid==33){
          var count=fruittopcounter - 2;
          var count= parseFloat(count);
          if(fruittopcounter>2){
          var fruit_topping_price=count * itemquantity;
          var fruit_topping_price=parseFloat(fruit_topping_price).toFixed(2);
          var newprice=newprice+fruit_topping_price;
          var newprice=parseFloat(newprice).toFixed(2);
          }
        }
        var newprice=parseFloat(newprice).toFixed(2);
        $('.item_amount').val(newprice);
        $('.item_amount').html(newprice);
    }
    $(this).prev().prop('checked', true);
    $('#size_previous').val(size);
});
$(document).on('click', '.lemtypebox', function () {
    $('.lemtypebox').removeClass('selected');
    $(this).addClass('selected');
    var price=$(this).next().val();
    var size=$(this).prev().val();
    var itemquantity =$('.item_counter').val();
    var itemquantity =parseInt(itemquantity);
    if(size == "2"){
      if($(this).prev().is(':checked') == true){
      }
      else{
        var price= parseFloat(price);
        var base_price= $('.item_amount').html();
        var base_price= parseFloat(base_price);
        var newprice= base_price + (price * itemquantity);
        var newprice=parseFloat(newprice).toFixed(2);
        $('.item_amount').val(newprice);
        $('.item_amount').html(newprice);
      }
    }
    else{
        var price= parseFloat(price);
        var newprice=itemquantity * price;
        var newprice=parseFloat(newprice).toFixed(2);
        $('.item_amount').val(newprice);
        $('.item_amount').html(newprice);
    }
    $(this).prev().prop('checked', true);
});
var nodip = new Array();
$(document).on('click', '.dipsaucebox', function (){
    $('.dipsaucebox').removeClass('selected');
    $(this).addClass('selected');
    var dipsaucevalue=$(this).prev().val();
    var price=$(this).next().val();
    var price=parseInt(price);
    var nonzeroprice=$(this).next().next().val();
    var itemquantity=$('.item_counter').val();
    var itemquantity=parseInt(itemquantity);
    $('.dipsaucecount').html('1');
    nodip.push(dipsaucevalue);
    $('#prevdipsauce').val(nodip[nodip.length-2]);
    var prevdipsauce=$('#prevdipsauce').val();
    if(dipsaucevalue==5 && prevdipsauce!=''){
      if($(this).prev().is(':checked') == true){
      }
      else{
        var base_price=$('.item_amount').html();
        var base_price=parseFloat(base_price);
        var newamount= base_price - (itemquantity * nonzeroprice);
        var newamount= parseFloat(newamount).toFixed(2);
        $('.item_amount').html(newamount);
        $('.item_amount').val(newamount);
      }
    }
      if($('.dipsaucechecked').is(':checked') == true){
      }
      else{
        var base_price=$('.item_amount').html();
        var base_price=parseFloat(base_price);
        var newamount= base_price + (itemquantity * price);
        $('.item_amount').html(newamount);
        $('.item_amount').val(newamount);
      }
    $(this).prev().prop('checked', true);
});
$(document).on('click', '.proteinbox', function () {
    $('.proteinbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.proteincount').html('1');
});
$(document).on('click', '.typebox', function () {
    $('.typebox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
});

$(document).on('click', '.icecreambox', function () {
    $('.icecreambox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.icecreamcount').html('1');
});
$(document).on('click', '.grillsaucebox', function () {
    $('.grillsaucebox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.grillsaucecount').html('1');
});
// $(document).on('click', '.combobox', function () {
//     $('.combobox').removeClass('selected');
//     $(this).addClass('selected');
//     $(this).prev().prop('checked', true);
// });
$(document).on('click', '.canbox', function () {
    $('.canbox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.cancount').html('1');
});
$(document).on('click', '.extraitembox', function () {
    $('.extraitembox').removeClass('selected');
    $(this).addClass('selected');
    $(this).prev().prop('checked', true);
    $('.extraitemcount').html('1');
});

$(document).on('click', '.fruittopbox', function () {
  var prevtotal=$('input[name="item_fruittop[]"]:checked').length;
  var price=$(this).next().val();
  var price=parseFloat(price);
    if($(this).prev().prop("checked") == true){
      var a='1';
    }
    else{
      var a='0';
    }
     var itemid = $(this).next().next().val();
     var fruittopcounter=$('.fruittopcounter').html();
    if(a!=1){
      $(this).prev().prop('checked', true);
      $(this).addClass('selected');
      var fruittopnewcounter= parseInt(fruittopcounter)+1;
      $('.fruittopcounter').html(fruittopnewcounter);
    }
    else{
      $(this).prev().prop('checked', false);
      $(this).removeClass('selected');
      var fruittopnewcounter= parseInt(fruittopcounter)-1;
      $('.fruittopcounter').html(fruittopnewcounter);
    }
    if(itemid==35 || itemid==33){
      var total=$('input[name="item_fruittop[]"]:checked').length;
      if(total>2 && total > prevtotal){
          var itemquantity=$('.item_counter').val();
          var itemquantity=parseFloat(itemquantity);
          var amount=$('.item_amount').html();
          var amount = parseFloat(amount);
          var new_amount= amount + (itemquantity*price);
          var new_amount=parseFloat(new_amount).toFixed(2);
          $('.item_amount').html(new_amount);
          $('.item_amount').val(new_amount);
      }
      else if(total>=2 && total < prevtotal){
          var itemquantity=$('.item_counter').val();
          var itemquantity=parseFloat(itemquantity);
          var amount=$('.item_amount').html();
          var amount = parseFloat(amount);
          var new_amount= amount - (itemquantity * price);
          var new_amount=parseFloat(new_amount).toFixed(2);
          $('.item_amount').html(new_amount);
          $('.item_amount').val(new_amount);
      }
      else{
      }
    }
});

$(document).on('click', '.veggiebox', function () {
  var token=$('#token').val();
  var product_price=$('.item_amount').html();
  var veggieprice=$(this).next().val();
  var quantity=$('.item_counter').val();
  var category_id=$('.cat_id').val();
  var selectedveggie = $('input:checkbox.veggie').filter(':checked').map(function () {
    return this.value;
  }).get();
    var veggiecounter=$('.veggiecounter').html();
    if ($(this).prev().val() == '18') {
        if($(this).prev().prop("checked") != true){
          $('.allveggies').prop('checked', false);
          $('.veggiebox').removeClass('selected');
          $(this).prev().prop('checked', true);
          $(this).addClass('selected');
          if(category_id=='16' || category_id=='17'){
            $('.grillbox').hide();
            $('.grillsauce').removeAttr("required");
            $('.grillsaucebox').removeClass('selected');
            $('.grillsauce').prop('checked', false);
            $('.grillsaucecount').html('0');
          }
          // var veggienewcounter= parseInt(veggiecounter)+1;
          $('.veggiecounter').html(0);
            var veggiestatus='1';
        }
        else{
          $(this).prev().prop('checked', false);
          $(this).removeClass('selected');
          var veggienewcounter= 0;
          $('.veggiecounter').html(veggienewcounter);
          var veggiestatus='0';
        }
        $.ajax({
            type:'POST',
            data:{'_token':token, 'product_price':product_price, 'quantity':quantity, 'veggiestatus':veggiestatus, 'selectedveggie':selectedveggie},
            url:'/noveggie',
            success: function(data){
              $('.item_amount').html(data);
              $('.item_amount').val(data);
            },error:function(data){
              alert('There was an error while processing this request. We apologise for the inconvenience caused');
            }
        });
    }
    else if(veggieprice != 0) {
       var extraveggie=$(this).prev().val();
      if($(this).prev().prop("checked") == true){
        var veggiestatus='1';
      }
      else{
        var veggiestatus='0';
      }
      if($(this).prev().prop("checked") != true){
        $(this).prev().prop('checked', true);
        $(this).addClass('selected');
        if($('.noveggie').prop('checked') == false)
        {
            var veggienewcounter= parseInt(veggiecounter)+1;
            $('.veggiecounter').html(veggienewcounter);
        }
        else{
            $('.noveggie').prop('checked', false);
            $('.noveggiebox').removeClass('selected');
            var veggienewcounter=1;
            $('.veggiecounter').html(veggienewcounter);
        }
      }
      else{
        $(this).prev().prop('checked', false);
        $(this).removeClass('selected');
        var veggienewcounter= parseInt(veggiecounter)-1;
        $('.veggiecounter').html(veggienewcounter);
      }
      if(category_id==16 || category_id==17)
      {
       setTimeout(function(){
                 var selectedveggie1 = $('input:checkbox.veggie').filter(':checked').map(function () {
                   return this.value;
                 }).get();
                 if(jQuery.inArray("24", selectedveggie1) !== -1 || jQuery.inArray("25", selectedveggie1) !== -1  || jQuery.inArray("26", selectedveggie1) !== -1 ){
                   $('.grillbox').show();
                   $('.grillsauce').attr("required","required");
                 }else{
                   $('.grillbox').hide();
                   $('.grillsauce').removeAttr("required");
                   $('.grillsaucebox').removeClass('selected');
                   $('.grillsauce').prop('checked', false);
                   $('.grillsaucecount').html('0');
                 }
        }, 500);
      }
      $.ajax({
          type:'POST',
          data:{'_token':token, 'extraveggie':extraveggie, 'product_price':product_price, 'veggiestatus':veggiestatus, 'quantity':quantity, 'veggieprice':veggieprice},
          url:'/extraveggie',
          success: function(data){
            $('.item_amount').html(data);
            $('.item_amount').val(data);
          },error:function(data){
            alert('There was an error while processing this request. We apologise for the inconvenience caused');
          }
      });
    }//else if end
    else{
        if($(this).prev().prop("checked") != true){
          $(this).prev().prop('checked', true);
          $(this).addClass('selected');
          if($('.noveggie').prop('checked') == false)
          {
              var veggienewcounter= parseInt(veggiecounter)+1;
              $('.veggiecounter').html(veggienewcounter);
          }
          else{
              $('.noveggie').prop('checked', false);
              $('.noveggiebox').removeClass('selected');
              var veggienewcounter=1;
              $('.veggiecounter').html(veggienewcounter);
          }
       }
       else{
          $(this).prev().prop('checked', false);
          $(this).removeClass('selected');
          var veggienewcounter= parseInt(veggiecounter)-1;
          $('.veggiecounter').html(veggienewcounter);
      }
  }
});
$(document).on('click', '.saucebox', function () {
  // if($(this).prev().prop("checked") == true){
  //     var a='1';
  //   }
  //   else{
  //     var a='0';
  // }
    var saucecounter=$('.saucecounter').html();
    if ($(this).prev().val() == '10') {
       if($(this).prev().prop("checked") != true){
          $('.allsauces').prop('checked', false);
          $('.saucebox').removeClass('selected');
          $(this).prev().prop('checked', true);
          $(this).addClass('selected');
          // var saucenewcounter= parseInt(saucecounter)+1;
          $('.saucecounter').html(0);
      }
      else{
          $(this).prev().prop('checked', false);
          $(this).removeClass('selected');
          var saucenewcounter=0;
          $('.saucecounter').html(saucenewcounter);
      }
   }
   else
   {
        if($(this).prev().prop("checked") != true){
            $(this).prev().prop('checked', true);
            $(this).addClass('selected');
            if($('.nosauce').prop('checked') == false)
            {
              var saucenewcounter= parseInt(saucecounter)+1;
              $('.saucecounter').html(saucenewcounter);
            }
            else{
                $('.nosauce').prop('checked', false);
                $('.nosaucebox').removeClass('selected');
                var saucenewcounter=1;
                $('.saucecounter').html(saucenewcounter);
            }
        }
        else{
          $(this).prev().prop('checked', false);
          $(this).removeClass('selected');
          var saucenewcounter= parseInt(saucecounter)-1;
          $('.saucecounter').html(saucenewcounter);
       }
   }
});
//add or remove class from modal's things end ///////

/////////////////////manager code start////////////////////
$('#findmobilenobtn').click(function(e){
  var mobileno=$('#mobile').val();
  var ordertype=$('#ordertypevalue').val();
  textlen=mobileno.length;
  var token=$('#token').val();
  if(textlen==0){
    alert('Enter Mobile Number');
    return false;
  }
    $('#yourmobileno').val(mobileno);
    $('input[name="yourmobileno"]').val(mobileno);
    var phone=$('#phone').val(mobileno);
    $('.panel-heading').removeClass('active');
    $('#headingTwo').addClass('active');
    // $('#headingTwo').click();
    setTimeout(function(){
            $('html, body').animate({
                    scrollTop: $('#headingTwo').offset().top-6
                }, 1000);
          }, 500);
    $.ajax({
      type:'GET',
      data:{'_token':token, 'mobileno':mobileno, 'ordertype':ordertype},
      url:'findmobile',
      success:function(data){
        console.log(data);
        alert(data);
        if(ordertype=='2' || ordertype=='3' || ordertype=='4'){
          $('.yourname').val(data);
        }
        else{
          $('.loadexistingaddress').html(data);
            if(data==" "){
              $('.newaddressbtn').show();
            }else{
              $('.newaddressbtn').hide();
            }
         }
      },
      error:function(){
      alert('error');
      }
    });
});

// $('.loadaddress').click(function(){
//   var mobile=$('#mobile').val();
//   var token =$('#token').val();
//   if($('.selector-delivery').hasClass('active')==true){
//     var deliverytype = 'delivery';
//   }
//   else{
//      var deliverytype = 'pickup';
//   }
//   // alert(deliverytype);
//   // alert(mobile);
//   $.ajax({
//     type:'POST',
//     data:{'_token':token, 'mobile':mobile, 'deliverytype':deliverytype},
//     url:'loadaddress',
//     success:function(data){
//     console.log(data);
//       $('.output').html(data);
//       // alert(data);
//     },
//     error:function(){
//       $('.output').html('Error');
//     }
//   });
// });
 $('.manager_modal_open').click(function(){
    var restaurant_id=$(this).prev().val();
    var item_id=$(this).prev().prev().val();
    var category_id=$(this).prev().prev().prev().val();
    var token=$('#token').val();

    $.ajax({
        type:'POST',
          url:'managerorder',
          data: {'_token': token,restaurant_id:restaurant_id, 'item_id':item_id, 'category_id':category_id},
          success:function(data){
                 $('.productcustomize-modal').html(data);
                 clicks[0]=$('#radio_previous').val();
                // alert(clicks[0]);
                 combos[0]=$('#combo_previous').val();
                 excheese[0]=$('#cheese_previous').val();
                // alert(combos[0]);
          },
          error:function(){
            alert("There was an error while processing this request. We apologise for the inconvenience caused");
        }
    });
  });
////////////////////manager code end ////////////////////
//selforder start
  $('.selforder_modal_open').click(function(){
     var item_id=$(this).prev().val();
     var category_id=$(this).prev().prev().val();
     var token=$('#token').val();

     $.ajax({
         type:'GET',
           url:'/selforder/modalopen',
           data: {'_token': token, 'item_id':item_id, 'category_id':category_id},
           success:function(data){
                  $('.productcustomize-modal').html(data);
                  clicks[0]=$('#radio_previous').val();
                 // alert(clicks[0]);
                  combos[0]=$('#combo_previous').val();
                  excheese[0]=$('#cheese_previous').val();
                 // alert(combos[0]);
           },
           error:function(){
             alert("There was an error while processing this request. We apologise for the inconvenience caused");
         }
     });
   });
   $(document).on('click', '.selforder_modal_edit', function(){
     var category_id=$(this).next().val();
     var item_id=$(this).next().next().val();
     var unique_id=$(this).next().next().next().val();
     var token=$('#token').val();
     $.ajax({
         type:'GET',
           url:'selfordersummaries',
           data: {'_token': token, 'item_id':item_id, 'category_id':category_id, 'unique_id':unique_id},
           success:function(data){
                  $('.productcustomize-modal').html(data);
                 clicks[0]=$('#radio_previous').val();
                  //alert(clicks[0]);
                  combos[0]=$('#combo_previous').val();
                  excheese[0]=$('#cheese_previous').val();
                  //alert(combos[0]);
           },
           error:function(){
             alert("There was an error while processing this request. We apologise for the inconvenience caused");
         }
     });
   });
$(document).on('click', '.delete-image', function(){
  var deleteid=$(this).next().val();
  var token=$('#token').val();
  var restaurant_id=$('#rest_id').val();
  var deleteimageurl='/manager/'+restaurant_id+'/deleteimage';
  $.ajax({
      type:'POST',
        url:'deleteimage',
        data: {'_token': token, 'deleteid':deleteid},
        success:function(data){
            location.reload();
        },
        error:function(){
          alert("There was an error while processing this request. We apologise for the inconvenience caused");
      }
  });
});

///self order end
function pickupmin(e) {
    e.preventDefault();
    alert("Please add at least one product to proceed");
}
//amit's code for deal start
$(document).on('click', '.selectallproduct', function(){
  if($(this).is(':checked') == false){
    $('.allproduct').prop('checked', false);
  }
  else{
    $('.allproduct').prop('checked', true);
  }
});
$(document).on('change', '.allproduct', function(){
// $(".allproduct").change(function(){
    if ($('.allproduct:checked').length == $('.allproduct').length) {
      $('.selectallproduct').prop('checked', true);
    }
    else{
      $('.selectallproduct').prop('checked', false);
    }
});


$('.allburgers').click(function(){
  if($(this).is(':checked') == false){
    $('.burgers').prop('checked', false);
  }
  else{
    $('.burgers').prop('checked', true);
  }
});

$('.allburritos').click(function(){
  if($(this).is(':checked') == false){
    $('.burritos').prop('checked', false);
  }
  else{
    $('.burritos').prop('checked', true);
  }
});

$('.alltacos').click(function(){
  if($(this).is(':checked') == false){
    $('.tacos').prop('checked', false);
  }
  else{
    $('.tacos').prop('checked', true);
  }
});

$('.allsalads').click(function(){
  if($(this).is(':checked') == false){
    $('.salads').prop('checked', false);
  }
  else{
    $('.salads').prop('checked', true);
  }
});

$('.allrice').click(function(){
  if($(this).is(':checked') == false){
    $('.rice').prop('checked', false);
  }
  else{
    $('.rice').prop('checked', true);
  }
});

$('.allsides').click(function(){
  if($(this).is(':checked') == false){
    $('.sides').prop('checked', false);
  }
  else{
    $('.sides').prop('checked', true);
  }
});

$('.alldrinks').click(function(){
  if($(this).is(':checked') == false){
    $('.drinks').prop('checked', false);
  }
  else{
    $('.drinks').prop('checked', true);
  }
});
$('.deleteoffer').click(function(){
  var offer_id=$(this).next().val();
  var token=$('#token').val();
   if(confirm("Are you sure you want to delete this?")){
      $.ajax({
          type:'post',
          data:{'_token': token, 'offer_id':offer_id},
          url:'/canceloffer',
          success: function(data){
            location.reload();
          },error:function(){
              alert("There was an error while processing this request. We apologise for the inconvenience caused");
            }
      });
   }
   else{
       return false;
   }
});
$(document).on('click', '.dealcode', function(){
  var ordertype=$('.itemcount').val();
  if(ordertype==undefined){
    alert('Please add at least one item to proceed');
    return false;
  }
    $(this).hide();
    $('.dealcodediv').show();
});
$(document).on('click', '.delete_offer', function(){
  var token=$('#token').val();
  $.ajax({
    type:'POST',
    data:{'_token': token},
    url:'/changeoffer',
    success: function(data){
      $(".summary").load(" .summary");
      $(".confirmsubtotal").load(" .confirmsubtotal");
      location.reload();
    },error:function(){
        alert("There was an error while processing this request. We apologise for the inconvenience caused");
      }
  });
});
$(document).on('click', '.dealcodebutton', function(){
  var promocode=$('.dealcodebox').val();
  var token=$('#token').val();
  var catid=$('.catid').val();
  //orderlocation=$(this).parent().parent().parent().find("select[name='orderlocation']").val();
 // alert(orderlocation);
  var itemid=$('.itemid').val();
  var offeritemid = $('input[name="offeritemid"]').val();
  var uniqueid=$('.uniqueid').val();
  var ordertype=$('.ordertype').val();
  var grandtotal=$('.subtotal_amount').html();
  var deliverycharges =$('.deliverycharges').html();
  var tax = $('.tax').html();
    $.ajax({
        type:'post',
        data:{'_token':token, 'promocode':promocode, 'catid':catid, 'itemid':itemid, 'uniqueid':uniqueid, 'ordertype':ordertype, 'grandtotal':grandtotal, 'deliverycharges':deliverycharges, 'tax':tax, 'offeritemid':offeritemid},
        url:'/offerpromocode',
        success:function(data){
          console.log(data);
          var values=data.split('&');
          var grandtotal= values[0];
          var discount = values[1];
          var dealtype=values[2];
          var newgrandtotal = values[3];
          var newtax = values[4];
          var promocode= values[5];
          $('.gotoffer').show();
          $('.destroy_offer').show();
          //$(".subtotal").load(" .subtotal");
          if(dealtype == null)
          {
              $('.gotoffer').html(data);
          }
          else
          {
                if(dealtype=="flatoff"){
                  $('.subtotal_amount').html(grandtotal);
                  $('.grandtotal').html(newgrandtotal);
                  //$('.gotoffer').html("Coupon '"+ promocode +"' applied successfully. Discount $"+ discount);
                  $('.tax').html(newtax);
                  $('.dealcodediv').hide();
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
                else if(dealtype=="percentoff"){
                  $('.subtotal_amount').html(grandtotal);
                  $('.grandtotal').html(newgrandtotal);
                 // $('.gotoffer').html("Coupon '"+ promocode +"' applied successfully. Discount $"+ discount);
                  $('.tax').html(newtax);
                  $('.dealcodediv').hide();
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
                else if(dealtype=="freedelivery"){
                  $('.subtotal_amount').html(grandtotal);
                  $('.grandtotal').html(newgrandtotal);
                 // $('.gotoffer').html("Coupon '"+ promocode +"' applied successfully. Discount $"+ discount);
                  $('.deliverycharges').html(0);
                  $('.tax').html(newtax);
                  $('.dealcodediv').hide();
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
                else if(dealtype=="flatcombo"){
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
                // else if(dealtype=="percentoncombo"){
                //   $('.subtotal_amount').html(grandtotal);
                //   $('.grandtotal').html(newgrandtotal);
                //   $('.gotoffer').html('Coupon applied successfully. Discount $'+ discount);
                //   $('.dealcodediv').hide();
                // }
                else if(dealtype=="freeitem"){
                  $('.subtotal_amount').html(grandtotal);
                  $('.grandtotal').html(newgrandtotal);
                  //$('.gotoffer').html("Coupon '"+ promocode +"' applied successfully. One Item has been added in your cart for free");
                  $('.tax').html(newtax);
                  $(".summary").load(" .summary");
                  $(".confirmsubtotal").load(" .confirmsubtotal");
                  setTimeout(function(){
                    $('#freeitem').click();
                    //$('.freeitemm').click();
                  }, 700);
                  $('.dealcodediv').hide();
                  $(".discountamountdiv").load(" .discountamountdiv");
                }
                // else if(dealtype=="dod"){
                //   alert(data);
                //   $('.offeritem').show();
                //   $('.dealcodediv').hide();
                // }
                else if(dealtype=='mealbundle'){
                  $('.subtotal_amount').html(grandtotal);
                  $('.grandtotal').html(newgrandtotal);
                 // $('.gotoffer').html("Coupon '"+ promocode +"' applied successfully. Discount $"+ discount);
                  $('.tax').html(newtax);
                  $('.dealcodediv').hide();
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
                else{
                  //alert(data);
                  $(".discountamountdiv").load(" .discountamountdiv");
                  location.reload();
                }
            // $('.gotoffer').html('congrats you got offer of $'+ discount);
            // if(dealtype == 'freedelivery'){
            //   $('.deliverycharges').html(0);
            //   $('.gotoffer').html('your delivery charges are $0');
            // }
          }
       },error:function(){
         alert('error!!!');
      }
    });
});
// $(document).on('click', '.freeitemm', function(){
//   alert();
// });

// $('.validcategory').click(function(){
//   var validcategory = $(this).parent().next().val();
//   var token = $('input[name="token"]').val();
//   $.ajax({
//     type:'post',
//     data:{'_token':token, 'validcategory':validcategory},
//     url:'/selectedcategories',
//     success:function(data){
//       $('.selectedproandcat').html(data);
//     },error:function(){
//       alert('error!!!');
//     }
//   });
//
// });
//
// $('.validproduct').click(function(){
//   var validproduct= $(this).parent().prev().val();
//   var token = $('input[name="token"]').val();
//
//   $.ajax({
//     type:'post',
//     data:{'_token':token, 'validproduct':validproduct},
//     url:'/selectedproducts',
//     success:function(data){
//       $('.selectedproandcat').html(data);
//     },error:function(){
//       alert('error!!!');
//     }
//   });
// });
$('.featured').click(function(){
  var token=$('#token').val();
  var offerid=$(this).next().val();
  var featuredvalue=$(this).next().next().val();
  $.ajax({
    type:'post',
    data:{'_token':token, 'offerid':offerid, 'featuredvalue':featuredvalue},
    url:'/offerfeatured',
    success:function(data){
      console.log(data);
       location.reload();
    },error:function(){
      alert('error!!!');
    }
  });
   $('.featured').html('Make Featured');
   $('.featured').addClass('label-danger');
})
$('.offername').click(function(){
  var offerid=$(this).prev().val();
  var token=$('#token').val();
  $.ajax({
    type:'post',
    data:{'_token':token, 'offerid':offerid},
    url:'/editoffer',
    success:function(data){
      console.log(data);
      $('.addnewoffer').hide();
      $('.addnewdodoffer').hide();
      $('.dealofday').hide();
      $('.adduserform').hide();
      $('#offerfilter').hide();
      $('.offer_filter_div').hide();
      $('.editofferdiv').html(data);
      $('.editofferdiv').show(300);
      setTimeout(function(){
              $('html, body').animate({
                      scrollTop: $('.editofferdiv').offset().top-6
                  }, 1000);
            }, 500);
      $(".datepicker").datepicker('destroy');
      $('.datepicker').datepicker({
          format: "yyyy-mm-dd",
          autoclose: true,
          todayHighlight: true
      });
       //location.reload();
    },error:function(){
      alert('error!!!');
    }
  });
});
//dod filter starts
$('#offerfilter').change(function(){
  var filterval=$(this).val();
  if(filterval=='alldeal'){
    $('.alloffer').show();
  }
  else if(filterval=='dod'){
    $('.alloffer').hide();
    $('.offer_dod').show();
  }
  else{
    $('.alloffer').hide();
    $('.offer_promo').show();
  }
});
//dod filter end
//amit's code for deal end
//add manager button (super admin's manager panel)start
$(document).on('click', '#addnewuser',function(){
  $('.adduserform').toggle(400);
  $('.dealofday').hide()
});
function cleanFormFoodService(){
  $('#formFoodService')[0].reset();
  $('#method').remove();
  $('#online1').attr('checked',false);
  $('#online2').attr('checked',false);
  $('#cash1').attr('checked',false);
  $('#cash2').attr('checked',false);
}
$(document).on('click', '#addnewlocation',function(){
  $('#submitButton').html('Submit');
  $('#formLocation')[0].reset();
  $('#formLocation').attr('action', $('#formLocation').attr('data-action'));
  $('.addlocationform').toggle(400);
  $('.dealofday').hide()
  $('#method').remove();
});
$(document).on('click', '#addFoodService',function(){
  $('#submitButton').html('Submit');
  cleanFormFoodService();
  $('#formFoodService').attr('action', $('#formFoodService').attr('data-action'));
  $('.addlocationform').toggle(400);
});
$(document).on('click', '.edit-location',function(){
  $('#submitButton').html('Edit');
  $('#method').remove();
  $('#formLocation')[0].reset();
  $('#formLocation').append('<input type="hidden" name="_method" value="PUT" id="method" />')
  $('#formLocation').attr('action', $(this).attr('data-url'));
  $('#shortname').val($(this).attr('data-shortname'));
  $('#fullname').val($(this).attr('data-fullname'));
  $('#email').val($(this).attr('data-email'));
  $('#phone').val($(this).attr('data-phone'));
  $('#ctip').val($(this).attr('data-ctip'));
  $('.addlocationform').show(400);
  $('.dealofday').hide()
});
$(document).on('click', '.edit-foodservice',function(){
  $('#submitButton').html('Edit');
  cleanFormFoodService();
  $('#formFoodService').append('<input type="hidden" name="_method" value="PUT" id="method" />')
  $('#formFoodService').attr('action', $(this).attr('data-url'));
  $('#name').val($(this).attr('data-name'));
  $('#description').val($(this).attr('data-description'));
  $('#phone').val($(this).attr('data-phone'));
  $('#website').val($(this).attr('data-website'));
  $(this).attr('data-online') == 1 ? $('#online1').attr('checked',true) : $('#online2').attr('checked',true);
  $(this).attr('data-cash') == 1 ? $('#cash1').attr('checked',true) : $('#cash2').attr('checked',true);
  $('.addlocationform').show(400);
  $('.dealofday').hide()
});
//add manager button (super admin's manager panel)end
//faq starts
// $(document).on('click', '.faqhead', function(){
//   $(this).find("input[name='faqbtn']").v();
// });
//faq end
 //pranav sir code start
 //text/x-generic main.js ( ASCII text, with CRLF, LF line terminators )
$(document).on('change', '#dealtype', function(){
  var dealtype=$(this).val();
  $('.hidden-offer-details').show();
  if (dealtype=="flatoff") {
    $('.offerdetail').hide();
    $('.flatoff').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').hide();
  }
  else if (dealtype=="percentoff") {
    $('.offerdetail').hide();
    $('.percentoff').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').hide();
  }
  else if (dealtype=="freeitem") {
    $('.offerdetail').hide();
    $('.freeitem').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').show();
  }
  else if (dealtype=="freedelivery") {
    $('.offerdetail').hide();
    $('.freedelivery').show();
    $('.exceptdod').show();
    $('.validordertype').hide();
    $('.items').hide();
  }
  else if (dealtype=="flatcombo") {
    $('.offerdetail').hide();
    $('.fixedoncombo').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').hide();
  }
  else if (dealtype=="percentoncombo") {
    $('.offerdetail').hide();
    $('.percentoncombo').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').hide();
  }
  else if (dealtype=="mealbundle") {
    $('.offerdetail').hide();
    $('.fixedpriceforbundle').show();
    $('.exceptdod').show();
    $('.validordertype').show();
    $('.items').show();
  }
  else {
    alert('Some error occurred.')
  }
})
$('.dealaddbtn').click(function(e){
  var dealtype=$('#dealtype').val();
  var allproducts=$('input.allproduct:checked').length;
  var restaurant_array=$('input.restaurant_array:checked').length;
   if(dealtype=='freeitem' || dealtype=='mealbundle'){
     if(allproducts==0){
       alert('Deal not added. Please select at least one item from Select item modal.');
       e.preventDefault();
     }
   }
});

$('.usetype').change(function(){
  usetype=$(this).val();
  if (usetype=='limit'){
    $(this).parent().next().show();
  }
  else {
    $(this).parent().next().hide();
  }
})
$(document).on('click', '#addnewaddress', function(){
  $('.addressthumb').hide();
  $('.newaddress').show();
  $(".changepasswordtext").hide();
})

$(document).on('click', '#manageraddnewaddress', function () {
  $('.addressthumb').hide();
  $('.newaddress').show();
  $('.newaddressbtn').show();
  $(".changepasswordtext").hide();
})

$(function () {
    $('[data-toggle="tooltip"]').tooltip();
})
$(function(){
  $('[data-toggle="popover"]').popover();
})
$('.addnewdodoffer').click(function(){
  $('.dealofday').toggle(300);
  $('.adduserform').hide(300);
});
// $('.addnewoffer').click(function(){
//   $('.adduserform').toggle(300);
//   $('.dealofday').hide(300);
// })
$('#guestproceed').click(function(){
  $('.addressthumb').hide();
  $('.newaddress').show();
  $('.panel-heading').removeClass('active');
  $('#headingTwo').addClass('active');
});

$('.loginsignup').click(function(){
  $('.collapseTwo').show();
  $('.newaddress').hide();
  $('.panel-heading').removeClass('active');
  $('#headingTwo').addClass('active');
});
$('.alreadyloginproceed').click(function(){
  $('.panel-heading').removeClass('active');
  $('#headingTwo').addClass('active');
  $('#headingTwo').click();
  setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('#headingTwo').offset().top-6
              }, 1000);
        }, 500);
});
$('#yourmobileno, #mobile, #phone ,#contactno, .mobileno').keypress(function(e){
  if (event.which != 8 && event.which != 0 && (event.which < 48 || event.which > 57)) {
      return false;
  }
  var mobnolen=$(this).val();
    textlen=mobnolen.length;
    if(textlen>=12){
      e.preventDefault();
    }
});

$('#pickuporderproceed').click(function(e){
   ordertype=$('#ordertypevalue').val();
   var mobile = $('#yourmobileno').val();
   var pickup_order_time= $('.pickup_order_time').val();
   var name= $('#yourname').val();
     if(ordertype ==2  && name == "" || mobile == "" || pickup_order_time==''){
       alert('Please fill mobile number, name and pickup time');
       e.preventDefault();
       return false;
     }
        $('.panel-heading').removeClass('active');
        $('#headingThree').addClass('active');
        // $('#headingThree').click();
        setTimeout(function(){
                $('html, body').animate({
                        scrollTop: $('#headingThree').offset().top-6
                    }, 1000);
              }, 500);
});
$('.pickuppromocodenotreload').click(function(){
  var name=$('#yourname').val();
  var phone=$('#yourmobileno').val();
  var token=$('#token').val();
  if(phone==''){
    return false;
  }
  $.ajax({
    type:'POST',
    data:{'_token':token, 'phone':phone, 'name':name},
    url:'/pickupforpromo',
    success:function(data){
      $(".available_points").html(data);
      var redval= $(".redval").val();
      if(parseInt(data) < parseInt(redval)){
        $(".otpresponse").html("You need at least "+redval+" points to redeem")
      }
      else{
        $(".otpresponse").html("")
        $('.redeemnow_sendotp').show();
        $(".points_redemption_div").hide();

      }
      clearInterval(countdown);
    },error:function(){
      alert('errror!!!');
    }
  });
});

// for selforder checkout starts
$('#selforderpickuporderproceed').click(function(e){
   ordertype=$('#ordertypevalue').val();
   var mobile = $('#yourmobileno').val();
   var name= $('#yourname').val();
     if(ordertype ==3  && name == "" || ordertype==4 && name == ""){
       alert('Please enter your name to proceed');
       e.preventDefault();
       return false;
     }
     else{
       if(mobile==''){
        alert('Please enter your mobile number to proceed');
        e.preventDefault();
        return false;
       }
        $('.panel-heading').removeClass('active');
        $('#selfheadingTwo').addClass('active');
        $('#collapseOne').removeClass('in');
        $('#collapseTwo').addClass('in').removeAttr('style');
        setTimeout(function(){
                $('html, body').animate({
                        scrollTop: $('#selfheadingTwo').offset().top-6
                    }, 1000);
              }, 500);
    }
});
$('#selfheadingTwo').click(function(e){
  ordertype=$('#ordertypevalue').val();
  var mobile = $('#yourmobileno').val();
  var name= $('#yourname').val();
    if(ordertype==3 && name=='' || ordertype==4 && name==''){
      alert('Please fill name to proceed');
      $('.panel-heading').removeClass('active');
      $('#headingOne').addClass('active');
      return false;
    }
  else{
    if(mobile==''){
      alert('Please enter your mobile number to proceed');
      e.preventDefault();
      return false;
     }
    $('.panel-heading').removeClass('active');
    $('#headingOne').addClass('active');
      setTimeout(function(){
            $('html, body').animate({
                    scrollTop: $('#selfheadingTwo').offset().top-6
                }, 1000);
          }, 500);
  }
});
$('#selfheadingThree').click(function(e){
  ordertype=$('#ordertypevalue').val();
  var mobile = $('#yourmobileno').val();
  var name= $('#yourname').val();
    if(ordertype==3 && name=='' || ordertype==4 && name==''){
      alert('Please fill name to proceed');
      $('.panel-heading').removeClass('active');
      $('#headingOne').addClass('active');
      return false;
    }
  else{
    if(mobile==''){
      alert('Please enter your mobile number to proceed');
      e.preventDefault();
      return false;
     }
      $('.panel-heading').removeClass('active');
      $('#headingThree').addClass('active');
       setTimeout(function(){
        $('html, body').animate({
              scrollTop: $('#headingThree').offset().top-6
            }, 1000);
        }, 500);
  }
});
// for selforder checkout end
$('#headingOne').click(function(){
// $(document).on('click', '#headingOne', function(){
    setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('#headingOne').offset().top-6
              }, 1000);
        }, 500);
});
$('#headingTwo').click(function(){
// $(document).on('click', '#headingTwo', function(){
  $('.panel-heading').removeClass('active');
  $('#headingTwo').addClass('active');
    setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('#headingTwo').offset().top-6
              }, 1000);
        }, 500);
});
$('#headingThree').click(function(e){
// $(document).on('click', '#headingThree', function(){
  ordertype=$('#ordertypevalue').val();
  var pickup_order_time= $('.pickup_order_time').val();
  var mobile = $('#yourmobileno').val();
  var name= $('#yourname').val();
    if(ordertype==2 && name==''|| mobile=='' || pickup_order_time==''){
      alert('Please fill mobile number, name and pickup time');
      $('.panel-heading').removeClass('active');
      $('#headingTwo').addClass('active');
      return false;
    }
  else{
      $('.panel-heading').removeClass('active');
      $('#headingThree').addClass('active');
       setTimeout(function(){
        $('html, body').animate({
              scrollTop: $('#headingThree').offset().top-6
            }, 1000);
        }, 500);
  }
});
// function validatenamemobile() {
//
//   var mobile = $('#yourmobileno').val();
//   var name= $('#yourname').val();
//   validated='true';
//     if(ordertypevalue==2 && name==''||mobile==''){
//
//       alert('Please fill mobile number and name');
//       validated='false';
//     }
// }
// $('#headingFour').click(function(e){
$(document).on('click', '#headingFour', function(){
  ordertype=$('#ordertypevalue').val();
  var mobile = $('#yourmobileno').val();
  var name= $('#yourname').val();
  var pickup_order_time= $('.pickup_order_time').val();
    if(ordertype==2 && name==''|| mobile=='' || pickup_order_time==''){
      var pickup_order_time= $('.pickup_order_time').val();
      $('.panel-heading').removeClass('active');
      $('#headingTwo').addClass('active');
      return false;
    }
     $('.panel-heading').removeClass('active');
     $('#headingFour').addClass('active');
      setTimeout(function(){
        $('html, body').animate({
              scrollTop: $('#headingFour').offset().top-6
            }, 1000);
        }, 500);
});

// $('.confirmorder').click(function(){
$(document).on('click', '.confirmorder', function(){
  $('.panel-heading').removeClass('active');
  $('#headingFour').addClass('active');
  // $('#headingFour').click();
  setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('#headingFour').offset().top-6
              }, 1000);
        }, 500);
});
//for selforder checkout start
$('.selforderconfirmorder').click(function(){
  $('.panel-heading').removeClass('active');
  $('#selfheadingThree').addClass('active');
  $('#collapseTwo').removeClass('in');
  $('#collapseThree').addClass('in');
  // $('#collapseThree').hide();
  setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('#headingThree').offset().top-6
              }, 1000);
        }, 500);
});
// for selforder checkout end
// $('.deliverhere').click(function(){
$(document).on('click', '.deliverhere', function(){
  $('.panel-heading').removeClass('active');
  $('#headingThree').addClass('active');
})
// $('.newaddressproceed').click(function(){
$(document).on('click', '.newaddressproceed', function(){
    $('.panel-heading').removeClass('active');
    $('#headingThree').addClass('active');
});
$('.panel-heading').click(function(){
$('.panel-heading').removeClass('active');
$(this).addClass('active');
  var thispanel = $(this);
})
  $('body').scrollspy({ target: '#navbar-order', offset:100 })
  offsetdiff=0;
  $('.scroll').click(function(){
      $('html, body').animate({
              scrollTop: $($.attr(this,'href')).offset().top-offsetdiff
          }, 1000);
    return false;
  });
  $('.selector-delivery').click(function(){
    $('.selector').removeClass('active');
    $(this).addClass('active');
    $('.pickup-details').hide();
    $('.delivery-details').show();
    $("input[name='checkdeliverytype']").val('1');
  });
  $('.selector-pickup').click(function(){
    $('.selector').removeClass('active');
    $(this).addClass('active');
    $('.delivery-details').hide();
    $('.pickup-details').show();
    $("input[name='checkdeliverytype']").val('2');
  });

  if ($('#page').val()=='orderpage'){
  offsetdiff=135;
  $(window).scroll(function(){
    var y=$(this).scrollTop();
    var navbaroffset=$('.prodmainmenu').offset().top;
    var itemsoffset=$('#items').offset().top;
    if ($('#page').val()=='orderpage'){
        if(itemsoffset != '' && itemsoffset-y>=120){
          $('.prodmainmenu').removeClass('fixedtotop');
          $('.ordernavlogo').hide(500);
          offsetdiff=135;
        }
        else if(navbaroffset != '' && navbaroffset-y<=0) {
          $('.prodmainmenu').addClass('fixedtotop');
          $('.ordernavlogo').show(500);
          offsetdiff=80;
        }
      }
  });
  };

  if ($('#page').val()=='orderpage'){
  offsetdiff=135;
  $(window).scroll(function(){
  var y=$(this).scrollTop();
  var navbaroffset=$('.productmobilemenu').offset().top;
  var itemsoffset=$('#items').offset().top;
  if ($('#page').val()=='orderpage'){
      if(itemsoffset != '' && itemsoffset-y>=120){
        $('.productmobilemenu').removeClass('prodmenufixedmob');
        offsetdiff=135;
      }
      else if(navbaroffset != '' && navbaroffset-y<=0) {
        $('.productmobilemenu').addClass('prodmenufixedmob');
        offsetdiff=80;
      }
    }
  });
  };

$('.promo').click(function(){
  $('.promo_box').show();
});
$('.dealcodebox').keyup(function(){
  var promocode=$(this).val();
  $('#checkoutpromo').val(promocode);
  $('#test').val(promocode);
});
//user start
$(".userorder").change(function(){
  $(".usersearchbox").val('');
  $(".tr-all").hide();
  $("."+$(this).val()).show();
});
$(".backtoaddress").click(function(){
  $('.addressthumb').show();
  $(".changepasswordtext").show();
  $('.newaddress').hide();
});
$(document).on('click', '.reorderfrommanager', function(e){
  var orderid=$(this).prev().val();
  var userid=$(this).prev().prev().val();
  var token=$("input[name='_token']").val();
  var is_restaurant_open=$(this).next().val();
  ordertype=$('.orderdetail_ordertype').val();
  locationcode=$(".orderdetail_locationcode").val();
  orderlocation=$(".orderdetail_orderlocation").val();
  if(is_restaurant_open==0){
    e.preventDefault();
    alert('We are closed right now, please try after some time.');
  }
  else{
    $.ajax({
      type:'POST',
      data: {'_token': token, 'ordertype':ordertype, 'locationcode':locationcode, 'orderlocation':orderlocation},
      url:'/restaurant-status',
      success:function(data){
        console.log(data);
        // alert(data);
        if(data==1){
          $.ajax({
            url: '/managerreorder',
            type: 'post',
            data: {'_token':token , 'orderid':orderid, 'userid':userid},
            success: function (data) {
              // alert(data);
              if(data==0){
                alert('Restaurant is closed right now, please try after some time.');
              }else{
                window.location.href="/manager/"+data+"/managercheckout";
              }
            }
          });
        }
        else{
          $('.selector-container, .setordertype').hide();
          $('.storeopenclose').show();
          $('.closingmsg').html(data);
          alert(data);
        }
      },
      error:function(e){
        console.log(e);
        alert("There was an error while processing this request. We apologise for the inconvenience caused");
      }
    });
    
  }
});
$(document).on('click', '.reorderbyuser', function(e){
  var is_restaurant_open=$(this).next().val();
  if(is_restaurant_open==0){
    e.preventDefault();
    alert('We are closed right now, please try after some time.');
  }
});
//User end
$(document).on("submit", ".additemcustomization", function(){
  var veggie=$(this).find('.item_veggie').val();
  var sauce =$(this).find('.item_sauce').val();
  var fruittop=$(this).find('.item_fruittop').val();
  var itemid=$(this).find('.item_id').val();
  //var canvalue=$('input[name="item_can"]:checked').val();
  var comboval=$('input[name="item_combo"]:checked').val();
  if(veggie=='1'){
    if($('.veggiechecked').is(':checked') == false){
      alert('Please select at least one Topping');
        return false;
    }
  }
  if(sauce=='1'){
    if($('.saucechecked').is(':checked') == false){
      alert('Please select at least one sauce');
        return false;
    }
  }
  if(fruittop=='1' && itemid!='34'){
    if($('.fruittopchecked').is(':checked') == false){
      alert('Please select at least one fruit topping');
        return false;
    }
  }
  if(comboval==1 || comboval==2 || comboval==3){
   if($('.canchecked').is(':checked') == false){
     alert('Please select at least one can');
     return false;
   }
  }
});

});//document.ready end here


$(document).ready(function () {
  var trigger = $('.hamburger'),
      overlay = $('.overlay'),
     isClosed = false;
    trigger.click(function () {
      hamburger_cross();
    });
    function hamburger_cross() {
      if (isClosed == true) {
        overlay.hide();
        trigger.removeClass('is-open');
        trigger.addClass('is-closed');
        isClosed = false;
      } else {
        overlay.show();
        trigger.removeClass('is-closed');
        trigger.addClass('is-open');
        isClosed = true;
      }
  }
  $('[data-toggle="offcanvas"]').click(function () {
        $('#wrapper').toggleClass('toggled');
  });

  var trigger = $('.hamburger'),
      overlay = $('.overlay'),
     isClosed = false;
    trigger.click(function () {
      hamburger_cross();
    });
    function hamburger_cross() {
      if(isClosed == true) {
        overlay.hide();
        trigger.removeClass('is-open');
        trigger.addClass('is-closed');
        isClosed = false;
      }else {
        overlay.show();
        trigger.removeClass('is-closed');
        trigger.addClass('is-open');
        isClosed = true;
      }
  }
  $('[data-toggle="offcanvas"]').click(function () {
        $('#wrapper').toggleClass('toggled');
  });

  $("#menu-toggle").click(function(e) {
    var menustatus=$(this).prev().val();
    if (menustatus=='hidden') {
      //$("#menu-toggle").addClass('fixedtest');
      $('#menustatus').val('shown');
    } else {
      //$("#menu-toggle").removeClass('fixedtest');
      $('#menustatus').val('hidden');
    }
    $("#sidebar-wrapper").toggleClass("active");
    $(this).addClass('')
  });
});

$(document).on('click', '.cancelofferedit', function(){
  $('.editofferdiv').hide(300);
  $('.addnewoffer').show(300);
  $('.addnewdodoffer').show(300);
  $('.offer_filter_div').show();
  setTimeout(function(){
          $('html, body').animate({
                  scrollTop: $('.container-fluid').offset().top-6
              }, 1000);
        }, 500);
});
$(document).on('change', '.pickup_order_time', function(){
  var pickup_time=$(this).val();
  $('input[name=order_pickup_time]').val(pickup_time);
});
$(document).on('click', '.orderreciept', function(){
  var order_id=$(this).prev().val();
  var error_transaction_order_reciept=$(this).prev().prev().length;
  var token=$('#token').val();
  $.ajax({
      type:'GET',
      url:'/orderreciept',
      data:{'_token':token, 'order_id':order_id, 'error_transaction_order_reciept':error_transaction_order_reciept},
      success:function(data){
        $('.orderrecieptdetail').html(data);
      },error: function(){
        alert('error!!!');
      }
    });
})
$(document).on('submit', '.resetform', function(e){
  e.preventDefault();
})
$(document).on('click', '.manager_edit_address', function(){
  var edit_id=$(this).parent().parent().find("input[name='edit_id']").val();
  var token=$('.token').val();
  var name=$(this).parent().parent().find("input[name='name']").val();
  var street_address=$(this).parent().parent().find("input[name='street_address']").val();
  var company_apartment=$(this).parent().parent().find("input[name='company_apartment']").val();
  var postal_code=$(this).parent().parent().find("input[name='postal_code']").val();
  var city_provience=$(this).parent().parent().find("input[name='city_provience']").val();
  var buzzer_code=$(this).parent().parent().find("input[name='buzzer_code']").val();
  var mobile_no=$(this).parent().parent().find("input[name='mobile_no']").val();
  var delivery_instrcution=$(this).parent().parent().find("input[name='delivery_instrcution']").val();
  $.ajax({
      type:'POST',
      url:'/deliveraddressedit',
      data:{'_token':token, 'name':name, 'edit_id':edit_id, 'street_address':street_address, 'company_apartment':company_apartment,'postal_code':postal_code,'city_provience':city_provience,'buzzer_code':buzzer_code,'mobile_no':mobile_no, 'delivery_instrcution':delivery_instrcution},
      success:function(data){
        // alert(data);
        $('#editaddress').modal('toggle');
        $('#findmobilenobtn').click();
        setTimeout(function() {
          $("#headingTwo").click();
        }, 500);
        // setTimeout(function() {
        //     $('.managereditaddress').show();
        //     $('.managerdeliverypickup').removeClass('collapsed');
        //     $('#collapseTwo').addClass('in');
        // }, 2000); //

      },error:function(){
        alert("Error!");
        }
    });
})
$('.status_lable').click(function(){
  $('.status_lable').removeClass('btn-primary');
  $('.status_lable').addClass('btn-default');
  $(this).removeClass('btn-default');
  $(this).addClass('btn-primary');
});
$('.finalpayment').submit(function(){
  $('.paynowbbutton').prop('disabled', true);
  setTimeout(function(){
    $('.paynowbbutton').prop('disabled', false);
  }, 4500);
});
// $('.usernewaddress').submit(function(){
//   $('.confirm_address_div').load(' .confirm_address_div');
//   $("#collapseFour").load(location.href + " #collapseFour>*", "");
//   $('.deliverycharges').load(' .deliverycharges');
// });
// $('.deliverhere').click(){
//
// }
// $( "#target" ).mousemove(function( event ) {
//   var msg = "Handler for .mousemove() called at ";
//   msg += event.pageX + ", " + event.pageY;
//   $( "#log" ).append( "<div>" + msg + "</div>" );
// });
//for manager dashboard starts

//for manager dashboard end
var countdown;
time=20;
function counter(){
    
    if (time !== 0){
        $('#timeleft').text(time - 1);
    }else{
      $(".resendotp").removeClass('disable');
      $(".removeextra_aftertimeup").hide();
      
        clearInterval(countdown);
    }
    time--
}
countdown = setInterval(counter , 1000);
$(document).on("click",'.redeemnow_sendotp', function(){
  $(".otp").val('');
  $(".points_to_redeem").val('');
  $(this).hide();
  var token= $("input[name='_token']").val();
  var availablepoints= $(".available_points").text();
  var redval= $(".redval").val();
  if(parseInt(availablepoints) >= parseInt(redval)){
    $(".points_redemption_div").toggle();
    clearInterval(countdown);
    time=20
    countdown = setInterval(counter , 1000);
    $.ajax({
      type: "POST",
      url: "/sendotp",
      data: {'_token':token},
      success: function (response) {
        // console.log(response)
        $(".otpresponse").html("")
        // location.reload();
      }
    });
  }
  else{
    $(".otpresponse").html("You need at least "+redval+" points to redeem")
  }
  
})
$(document).on("click",'.resendotp', function(){
  $(".resendotp").addClass('disable');
  $(".removeextra_aftertimeup").show();
  clearInterval(countdown);
  time=20
  countdown = setInterval(counter , 1000);
  var token= $("input[name='_token']").val();
  $.ajax({
    type: "POST",
    url: "/sendotp",
    data: {'_token':token},
    success: function (response) {
      // console.log(response)
      // location.reload();
    }
  });
})

var calendarEl = document.getElementById('cal1');

    var calendar = new FullCalendar.Calendar(calendarEl, {
      plugins: [ 'interaction', 'dayGrid', 'timeGrid' ],
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      // defaultDate: {{date('Y-m-d')}},
      navLinks: true, // can click day/week names to navigate views
      selectable: true,
      selectMirror: true,
      eventClick: function(info) {
        // change the border color just for fun
        info.el.style.borderColor = 'red';
        info.el.remove();
        calendar.getEventById( info.event.id ).remove();
      },
      select: function(arg) {

        var title = "Slab 1";
        // console.log(arg);
        var titles=calendar.getEvents();
        var exists=false;
        calendar.addEvent({
          id:Date.now(),
          title: title,
          start: arg.start,
          end: arg.end,
          allDay: arg.allDay
        })
        calendar.unselect()
      },
      editable: true,
      eventLimit: true, // allow "more" link when too many events
      
    });

    calendar.render();
    // 2nd calendar
    var calendarEl2 = document.getElementById('cal2');

    var calendar2 = new FullCalendar.Calendar(calendarEl2, {
      plugins: [ 'interaction', 'dayGrid', 'timeGrid' ],
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      // defaultDate: {{date('Y-m-d')}},
      navLinks: true, // can click day/week names to navigate views
      selectable: true,
      selectMirror: true,
      eventClick: function(info) {
        // change the border color just for fun
        info.el.style.borderColor = 'red';
        info.el.remove();
        calendar2.getEventById( info.event.id ).remove();
      },
      select: function(arg) {

        var title = "Slab 2";
        // console.log(arg);
        var titles=calendar.getEvents();
        var exists=false;
        calendar2.addEvent({
          id:Date.now(),
          title: title,
          start: arg.start,
          end: arg.end,
          allDay: arg.allDay
        })
        calendar2.unselect()
      },
      editable: true,
      eventLimit: true, // allow "more" link when too many events
      
    });
    calendar2.render();
    calendar2.on('dateClick', function(info) {
      // console.log('clicked on ' + info.dateStr);
      console.log(Object.values(info));
      console.log(calendar2.getOption('locale'));
    });

$(".saveslab1").click(function(){
  var amount_slab1= $("#amount_slab1").val();
  var points_slab1= $("#points_slab1").val();
  var range1_slab1= $("#range1_slab1").val();
  var range2_slab1= $("#range2_slab1").val();
  var token= $("input[name='_token']").val();
  var allevents=calendar.getEvents();
  var evt=[];
  allevents.forEach(arr => {
    let mysqlstartdate=arr.start.getUTCFullYear() + '-' +
    ('00' + (arr.start.getUTCMonth()+1)).slice(-2) + '-' +
    ('00' + arr.start.getUTCDate()).slice(-2) + ' ' + 
    ('00' + arr.start.getUTCHours()).slice(-2) + ':' + 
    ('00' + arr.start.getUTCMinutes()).slice(-2) + ':' + 
    ('00' + arr.start.getUTCSeconds()).slice(-2);
    let mysqlenddate=arr.end.getUTCFullYear() + '-' +
    ('00' + (arr.end.getUTCMonth()+1)).slice(-2) + '-' +
    ('00' + arr.end.getUTCDate()).slice(-2) + ' ' + 
    ('00' + arr.end.getUTCHours()).slice(-2) + ':' + 
    ('00' + arr.end.getUTCMinutes()).slice(-2) + ':' + 
    ('00' + arr.end.getUTCSeconds()).slice(-2);
    evt.push({
      id:arr.id,
      title: arr.title,
      start: arr.start,
      end: arr.end,
      allDay: arr.allDay,
      mysqlstartdate: mysqlstartdate,
      mysqlenddate: mysqlenddate,
    })
  })

  if(amount_slab1!='' && points_slab1 != '' && range1_slab1!='' && range2_slab1!=''){
    $.ajax({
      type: "POST",
      url: "/super/saveslab1",
      data: {'allevents':evt,'amount':amount_slab1, 'points':points_slab1, 'range1':range1_slab1, 'range2':range2_slab1,'_token':token},
      success: function (response) {
        console.log(response)
        location.reload();
      }
    });
  }
  else{
    alert('Please fill all the details of slab 1')
  }
});

$(".saveslab2").click(function(){
  var amount_slab2= $("#amount_slab2").val();
  var points_slab2= $("#points_slab2").val();
  var range1_slab2= $("#range1_slab2").val();
  var range2_slab2= $("#range2_slab2").val();
  var token= $("input[name='_token']").val();
  var allevents=calendar2.getEvents();
  var evt=[];
  allevents.forEach(arr => {
    let mysqlstartdate=arr.start.getUTCFullYear() + '-' +
    ('00' + (arr.start.getUTCMonth()+1)).slice(-2) + '-' +
    ('00' + arr.start.getUTCDate()).slice(-2) + ' ' + 
    ('00' + arr.start.getUTCHours()).slice(-2) + ':' + 
    ('00' + arr.start.getUTCMinutes()).slice(-2) + ':' + 
    ('00' + arr.start.getUTCSeconds()).slice(-2);
    let mysqlenddate=arr.end.getUTCFullYear() + '-' +
    ('00' + (arr.end.getUTCMonth()+1)).slice(-2) + '-' +
    ('00' + arr.end.getUTCDate()).slice(-2) + ' ' + 
    ('00' + arr.end.getUTCHours()).slice(-2) + ':' + 
    ('00' + arr.end.getUTCMinutes()).slice(-2) + ':' + 
    ('00' + arr.end.getUTCSeconds()).slice(-2);
    
    evt.push({
      id:arr.id,
      title: arr.title,
      start: arr.start,
      end: arr.end,
      allDay: arr.allDay,
      mysqlstartdate: mysqlstartdate,
      mysqlenddate: mysqlenddate,
    })
  })

  if(amount_slab2 !='' && points_slab2 != '' && range1_slab2 !='' && range2_slab2 !=''){
    $.ajax({
      type: "POST",
      url: "/super/saveslab2",
      data: {'allevents':evt,'amount':amount_slab2, 'points':points_slab2, 'range1':range1_slab2, 'range2':range2_slab2,'_token':token},
      success: function (response) {
        console.log(response)
        location.reload();
      }
    });
  }
  else{
    alert('Please fill all the details of slab 2')
  }
});
$(".points_to_redeembutton").click(function(){
  var points= $(".points_to_redeem").val();
  var redemptionsystem_amount= $("#redemptionsystem_amount").val();
  var redemptionsystem_points= $("#redemptionsystem_points").val();
  var token= $("input[name='_token']").val();
  

  if(points !='' && redemptionsystem_amount!='' & redemptionsystem_points!=''){
    $.ajax({
      type: "POST",
      url: "/super/setminimumredemption",
      data: {'points':points,'redemptionsystem_amount':redemptionsystem_amount,'redemptionsystem_points':redemptionsystem_points,'_token':token},
      success: function (response) {
        
        location.reload();
      }
    });
  }
  else{
    alert('Please enter all the values to set redemption system')
  }
});
$(document).on("click",'.checkoutredeem', function(){
  var otp= $(".otp").val();
  var points= $(".points_to_redeem").val();
  var availablepoints= $(".available_points").text();
  var tip= $(".tip").val();
  var redval= $(".redval").val();
  var token= $("input[name='_token']").val();
  

  if(points!='' && otp!=''){
    if(parseInt(availablepoints) >= parseInt(redval)){
      $.ajax({
        type: "POST",
        url: "/redeempoints",
        data: {'points':points,'otp':otp,'tip':tip,'_token':token},
        success: function (response) {
          if(response[0]=='valid'){
            $(".points_redemption_div").hide()
            $(".otpresponse").html('');
            $(".redeemedamount").html(response[1]);
            $(".removeredeemedpoints").show();
          }
          else{
            $(".points_redemption_div").show();
            $(".otpresponse").html(response[1]);
            $(".redeemedamount").html('0');
            $(".removeredeemedpoints").hide();
          }
          $('.grand_total').html(response[2]);
          $('.grand_total').val(response[2]);
          if(parseFloat(response[2])==0){
            // $("input[name='paymenttype']").val('Cash');
            let name="paymenttype"
            let SelectdValue="Cash"
            let UnselectdValue="Online"
            $('input[name="' + name+ '"][value="' + SelectdValue + '"]').prop('checked', true);
            $('input[name="' + name+ '"][value="' + UnselectdValue + '"]').prop('checked', false).attr("disabled","disabled").removeAttr("checked");
            $("input[name='creditcardnumber']").val('');
            $("input[name='creditcardnumber']").removeAttr("required");
            $(".paynowbbutton").html("Proceed ($<span class='grand_total'>"+$(".grand_total").html()+"</span> Amount Payable)");
            $("select[name='month']").val('');
            $("select[name='month']").removeAttr("required");
            $("select[name='year']").val('');
            $("select[name='year']").removeAttr("required");
            $(".carddetails").hide(100);
            $(".carddetails").find('input').removeAttr("required");
            $(".carddetails").find('select').removeAttr("required");
            $(".carddetails").find('input').val("");
            $(".carddetails").find('select').val("");
          }
          else{
            let name="paymenttype"
            let SelectdValue="Cash"
            let UnselectdValue="Online"
            $('input[name="' + name+ '"][value="' + SelectdValue + '"]').prop('checked', false);
            $('input[name="' + name+ '"][value="' + UnselectdValue + '"]').prop('checked', true).removeAttr("disabled");
            $("input[name='creditcardnumber']").attr("required","required");
            $(".paynowbbutton").html("Pay now ($<span class='grand_total'>"+$(".grand_total").html()+"</span>)");
            $("select[name='month']").attr("required","required");
            $("select[name='year']").attr("required","required");
            $(".carddetails").show(100);
            $(".carddetails").find('input').attr("required","required");
            $(".carddetails").find('select').attr("required","required");
          }
        }
      });
    }
    else{
      alert('You need at least '+redval+' points to redeem');
    }
  }
  else{
    alert('Please enter OTP and points to redeem')
  }
});
$(document).on("click",'.removeredeemedpoints', function(){
  var tip= $(".tip").val();
  var token= $("input[name='_token']").val();

      $.ajax({
        type: "POST",
        url: "/removeredeemedpoints",
        data: {'tip':tip,'_token':token},
        success: function (response) {
          $(".redeemedamount").html('0');
          $(".removeredeemedpoints").hide();
          $(".redeemnow_sendotp").show();
          $('.grand_total').html(response);
          $('.grand_total').val(response);

        }
      });
});

// Schedule new
$(document).on("click",".showweekdates", function(){
  $(".showweekdates").removeClass('btn-secondary').addClass('btn-primary');
  $(".showmonthdates").removeClass('btn-primary').addClass('btn-secondary');
  $(".alldate").hide();
  $(".weekdates").show();
})
$(document).on("click",".showmonthdates", function(){
  $(".showweekdates").removeClass('btn-primary').addClass('btn-secondary');
  $(".showmonthdates").removeClass('btn-secondary').addClass('btn-primary');
  $(".alldate").show();
})
// $('.timepicker').timepicker();
// $('#timepicker_from1_19').timepicker({
  //   // template: false,
//   showInputs: false,
//   minuteStep: 5
// });
// $('.timepickerasd').timepicker({
//   template: false,
//   showInputs: false,
//   minuteStep: 5
// });
// Schedule new

$(document).on("click",".copypointsystemcalendar", function(){
  var evnt=calendar.getEvents();
  var evnt2=calendar2.getEvents();
  var init_id=Date.now();
  evnt2.forEach(el=>{
    // init_id++
    calendar2.getEventById( el.id ).remove();
  })
  evnt.forEach(el=>{
    init_id++
    calendar2.addEvent({
      id:init_id,
      title: "Slab 2",
      start: el.start,
      end: el.end,
      allDay: el.allDay
    })
  })
})

// cal3
// 2nd calendar
var calendarEl3 = document.getElementById('cal3');
if(calendarEl3!=undefined){

  var calendar3 = new FullCalendar.Calendar(calendarEl3, {
    plugins: [ 'interaction', 'dayGrid', 'timeGrid' ],
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    eventColor: '#ed0000',
    // defaultDate: {{date('Y-m-d')}},
    navLinks: true, // can click day/week names to navigate views
    selectable: true,
    selectMirror: true,
    // eventClick: function(info) {
    //   // change the border color just for fun
    //   info.el.style.borderColor = 'red';
    //   info.el.remove();
    //   calendar3.getEventById( info.event.id ).remove();
    // },
    // select: function(arg) {
  
    //   var title = "Not available";
    //   // console.log(arg);
    //   var titles=calendar.getEvents();
    //   var exists=false;
    //   calendar3.addEvent({
    //     id:Date.now(),
    //     title: title,
    //     start: arg.start,
    //     end: arg.end,
    //     allDay: arg.allDay
    //   })
    //   calendar3.unselect()
    // },
    editable: false,
    eventLimit: true, // allow "more" link when too many events
    
  });
  calendar3.render();
  calendar3.on('dateClick', function(info) {
    // console.log('clicked on ' + info.dateStr);
    console.log(Object.values(info));
    console.log(calendar3.getOption('locale'));
  });
}
// cal3

