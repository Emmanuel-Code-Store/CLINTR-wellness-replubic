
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
        var action='email_check';
        var dataString ='action='+ action+'&fullname='+ fullname+'&email='+ email+'&textarea='+ textarea;
        // alert(dataString);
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

                $('#sub_btn').html('<i class="fa fa-check"></i> Subscribe');
        } else{  
            $('#fullname').val('');
            $('#email').val('');
           $('#textarea').val('');

            $('#success-div').fadeIn(500).delay(5000).fadeOut(100);
            document.getElementById('sub_btn').disabled=false;

            $('#sub_btn').html('<i class="fa fa-check"></i> Subscribe');
        } 
    }
  });
}
   
   