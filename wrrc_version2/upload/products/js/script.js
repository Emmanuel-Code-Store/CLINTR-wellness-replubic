$(document).ready(function() {
	function trim(s) {
            return s.replace( /^\s*/, "" ).replace( /\s*$/, "" );
        }
$("#dsk_vw_id").keydown(function(e){
	if(e.keyCode==13){
$('.success-div').hide();
			var fullname = $('#fullname').val();
			var email = $('#email').val();
			var textarea = $('#textarea').val();

			if ((fullname=='')||(email=='')||(textarea=='')){
                $('#warning-div').fadeIn(500).delay(5000).fadeOut(100);
            } 
            else{
                mem_sub(fullname,email,textarea);
                document.getElementById('sub_btn').disabled=true;
            }
	}
});
                     
             $('#fullname').val('');
             $('#email').val('');
            $('#textarea').val('');
         
});

function mem_sub_onclick(){
        
	$('.success-div').hide();

            var fullname = $('#fullname').val();
            var email = $('#email').val();
            var textarea = $('#textarea').val();

            if ((fullname=='')||(email=='')||(textarea=='')){
                $('#warning-div').fadeIn(500).delay(5000).fadeOut(100);
            } 
            else{
				mem_sub(fullname,email,textarea);
                document.getElementById('sub_btn').disabled=true;
            }
} 

    function mem_sub(fullname,email,textarea){
        var action='login_check';
        var dataString ='action='+ action+'&fullname='+ fullname+'&email='+ email+'&textarea='+ textarea;
        alert(dataString);
       $('#sub_btn').html('<img src="img/loader.gif" style="width:20px; height:20px; float:left; margin:5px 10px"/> <p style="font-size:15px; float:left;">Sending</p>');
       $.ajax({
        type: "POST",
        url: "config/code.php",
        data: dataString,
        dataType: 'json',
        cache: false,
        success: function(data){ 	
           var scheck = data.check;
           if(scheck==1){
                $('#fullname').val('');
                $('#email').val('');
               $('#textarea').val('');

                $('#not-success-div').fadeIn(500).delay(5000).fadeOut(100);
		        document.getElementById('sub_btn').disabled=false;

                $('#sub_btn').html('<i class="fa fa-check"></i> Send');
        } else{  
            $('#fullname').val('');
            $('#email').val('');
           $('#textarea').val('');

            $('#success-div').fadeIn(500).delay(5000).fadeOut(100);
            document.getElementById('sub_btn').disabled=false;

            $('#sub_btn').html('<i class="fa fa-check"></i> Send');
        } 
    }
  });
}
   
   

function _open_menu(){
    $('.overlay-div').animate({'margin-left':'0%'},200);
    $('.sidemenu-div').animate({'margin-left':'0px'},400);
}
 
function _close_menu(){
    $('.overlay-div').animate({'margin-left':'-100%'},200);
    $('.sidemenu-div').animate({'margin-left':'-250px'},400);
}

function _show_this(content){
    $("."+content).fadeIn(1000);
}

function _close_panel(view_content){
    $('#'+view_content).html('').fadeOut(1000);
}

function _back_to_top(){
    event.preventDefault();
    $("html, body").animate({ scrollTop: 0 }, "slow");
    _close_menu();
    return false;
}

function scrolltodiv(divid, margintop){
    $('html, body').animate({
    scrollTop: $("#"+divid).offset().top - margintop}, 500);
    _close_menu();
    }


function _side_li_toggle(toggle_li_class){
    $('.'+toggle_li_class).toggle(500);
}

function _show_this(){
    $(".view_details_overlay-div").fadeIn(1000);
    $(".view_details_content-div").fadeIn(1000);
}

function _close_panel(){
    $(".view_details_overlay-div").fadeOut(1000);
    $(".view_details_content-div").fadeOut(1000);
}

function _back_to_top(){
    event.preventDefault();
    $("html, body").animate({ scrollTop: 0 }, "slow");
    _close_menu();
    return false;
}

function scrolltodiv(divid, margintop){
    $('html, body').animate({
    scrollTop: $("#"+divid).offset().top - margintop}, 500);
    _close_menu();
    }


function _view_product_details(toggle_li_class){
    $('.'+toggle_li_class).toggle(500);
}

function reduceCartCount(id){
	var count = document.getElementById(id).innerText;
	if (count=='0'){}else{count--; document.getElementById(id).innerText= count;}	
}

function increaseCartCount(id){
	var count = document.getElementById(id).innerText;
	count++; 
	document.getElementById(id).innerText= count;
}

function mem_subscribe_onclick(){
        
	$('.success-div').hide();

            var email = $('#subcribe_email').val();

            if ((email=='')){
                $('#warning-div').fadeIn(500).delay(5000).fadeOut(100);
            } 
            else{
				mem_subscribe(email);
                document.getElementById('subcribe_btn_dv').disabled=true;
            }
} 

    function mem_subscribe(email){
        var action='mem_subscribe_check';
        var dataString ='action='+ action+'&email='+ email;
        alert(dataString);
       $('#subcribe_btn_dv').html('<img src="img/loader.gif" style="width:20px; height:20px; float:left; margin:5px 10px"/> <p style="font-size:15px; float:left;">Sending</p>');
       $.ajax({
        type: "POST",
        url: "config/code.php",
        data: dataString,
        dataType: 'json',
        cache: false,
        success: function(data){ 	
           var scheck = data.check;
           if(scheck==1){
                $('#subcribe_email').val('');

                $('#not-success-div').fadeIn(500).delay(5000).fadeOut(100);
		        document.getElementById('subcribe_btn_dv').disabled=false;

                $('#subcribe_btn_dv').html('<i class="fa fa-check"></i> Subscribe');
        } else{  
            $('#subcribe_email').val('');
           
            $('#success-div').fadeIn(500).delay(5000).fadeOut(100);
            document.getElementById('subcribe_btn_dv').disabled=false;

            $('#subcribe_btn_dv').html('<i class="fa fa-check"></i> Subscribe');
        } 
    }
  });
}