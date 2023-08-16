function _open_menu(){
    $('.overlay-div').animate({'margin-left':'90%'},200);
    $('.sidemenu-div').animate({'margin-left':'0px'},400);
}
 
function _close_menu(){
    $('.overlay-div').animate({'margin-left':'-100%'},200);
    $('.sidemenu-div').animate({'margin-left':'-250px'},400);
}


function _back_panel(next_id){
    $('.next-div').hide();
    $('#'+next_id).fadeIn(1000);
}




function _login_div(next_id){
    var message= "Enter your details to Login!";
    var email =$('#email').val();
    var createpassword =$('#createpassword').val();
        if (next_id=='login_div'){ 
            if ((email=='') || (createpassword=='') ){
                alert(message);
}
}
}


function _reset_password1(next_id){
    var message= "Enter your Email to Change Password!";
    var email =$('#email').val();
        if (next_id=='resetpassword1'){ 
            if ((email=='')){
                alert(message);
}
}
}

function _reset_password2(next_id){
    var message= "Enter your New Password!";
    var createPassword =$('#createPassword').val();
    var confirmPassword =$('#confirmPassword').val();
        if (next_id=='resetpassword2'){ 
            if ((createPassword=='') || (confirmPassword=='')){
                alert(message);
}
}
}


function displayImage(e) {
    if (e.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#profileDisplay').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.files[0]);
    }
}


