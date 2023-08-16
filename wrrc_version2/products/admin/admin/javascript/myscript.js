function _open_menu(){
    $('#blackbackground').fadeIn(1000);
    $('#contentdiv').fadeIn(3000);
}

function _close_menu(){
    $('#blackbackground').fadeOut(1000);
    $('#contentdiv').fadeOut(500);
}


function _mobile_open_menu(){
    $('.mobile_overlay-div').animate({'margin-left':'0%'},200);
    $('.mobile_sidemenu-div').animate({'margin-left':'0px'},400);
}

function _mobile_close_menu(){
    $('.mobile_overlay-div').animate({'margin-left':'-100%'},200);
    $('.mobile_sidemenu-div').animate({'margin-left':'-250px'},400);
}


function _back_panel(next_id){
    $('.next-div').hide();
    $('#'+next_id).fadeIn(1000);
}


function _next_panel(next_id){  
    if (next_id=='next2'){
    var message= "Fill All Fields to move to the next page!";
    var amount =$('#amount').val();
    var duration =$('#duration').val();
    var interestrate =$('#interestrate').val();
    var payment_mode =$('#payment_mode').val();
     
            if ((amount=='') || (duration=='') || (interestrate=='') || (payment_mode=='')){
                alert(message);
}
else{
    $('.save-div').hide();
    $('#'+next_id).fadeIn(1000);
}
}
else{
    $('.save-div').hide();
    $('#'+next_id).fadeIn(1000);

}

}

function _close_panel(){
    $('.close_div_btn').hide();
}



function _reset_password1(next_id){
    var message= "Enter your Phone Number to Change Password!";
    var phone_number =$('#phone_number').val();
        if (next_id=='resetpassword1'){ 
            if ((phone_number=='')){
                alert(message);
}
}
}

function _reset_password2(next_id){
    var message= "Enter your New Password!";
    var createpassword =$('#createpassword').val();
    var confirmpassword =$('#confirmpassword').val();
        if (next_id=='resetpassword2'){ 
            if ((createpassword=='') || (confirmpassword=='')){
                alert(message);
}
}
}

function _login_div(next_id){
    var message= "Enter your New Password!";
    var phone_number =$('#phone_number').val();
    var password =$('#assword').val();
        if (next_id=='login_id'){ 
            if ((phone_number=='') || (password=='')){
                alert(message);
}
}
}


function _mem_next_div1(){
    $('.terms-div').fadeIn(500);
}


function _mem_next_div2(){
    $('.terms-div2').fadeIn(500);
}
function _mem_next_div3(){
    $('.terms-div3').fadeIn(500);
}

function _account_div(next_id){
$('#'+next_id).fadeIn(500);
}


function _staff_next_div1(next_id){
    var message= "Fill all fields to Register!";
    
    var firstname =$('#firstname').val();
    var middlename =$('#middlename').val();
    var lastname =$('#lastname').val();
    var address =$('#address').val();
    var phone_number =$('#phone_number').val();
        if (next_id=='div2'){ 
            if ((firstname=='') || (middlename=='') || (lastname=='')  ||(address=='') ||(phone_number==''))  {
                alert(message);
}else{
    $('.next-div').hide();
    $('#'+next_id).fadeIn(1000);
}
}
}

function _staff_next_div2(next_id){
    var message= "Fill all fields to Register!";
    
    var email =$('#email').val();
    var role_id =$('#role_id').val();
    var stf_status_id =$('#stf_status_id').val();
    var marital_status_id =$('#marital_status_id').val();
    var gender_id =$('#gender_id').val();
        if (next_id=='div2'){ 
            if ((email=='') ||(role_id=='')||(stf_status_id=='')||(marital_status_id=='')||(gender_id==''))  {
                alert(message);
}
}
}


function displayImage1(e) {
    if (e.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#profileDisplay1').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.files[0]);
    }
}


function displayImage2(e) {
    if (e.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#profileDisplay2').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.files[0]);
    }
}

function displayImage3(e) {
    if (e.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#profileDisplay3').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.files[0]);
    }
}

function displayImage4(e) {
    if (e.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#profileDisplay4').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(e.files[0]);
    }
}

function windowpop(url) {
	newwindow=window.open(url,'name','height=500,width=950, directories=no, titlebar=no, toolbar=no, manubar=no, left='+((screen.width/2)-(950/2))+', top='+((screen.height/2)-(500/2))+', directories=no, location=no');
	if (window.focus) {newwindow.focus()}
	return false;
}
                                              
function inputcheck(){
    var e = window.event;
    var key = e.keyCode || e.which;

    if (!((key >= 48) && (key <=57) || (key==46))){
        if(e.preventDefault){
             e.preventDefault();
        }
        else{
        e.returnvalue = false;
        }
    }
}

function phone_number_check(){
    var e = window.event;
    var key = e.keyCode || e.which;

    if (!((key >= 48) && (key <=57))){
        if(e.preventDefault){
             e.preventDefault();
        }
        else{
        e.returnvalue = false;
        }
    }
}


function _dashboard_button_toggle(toggle_li_class){
    $('.'+toggle_li_class).toggle(500);
}


function _logout_open_menu(div_in){
    $('#'+div_in).toggle(700).delay(3000).fadeOut(1000);
}



// A $( document ).ready() block.
$( document ).ready(function() {
	currentTime();
});



function currentTime() {
	let date = new Date(); 
	let hh = date.getHours();
	let mm = date.getMinutes();
	let ss = date.getSeconds();
	sup = 'AM';

	if(hh == 0){
		hh = 12;
	}
	if(hh > 12){
		hh = hh - 12;
	
		sup ='PM';
	 }
  
	 hh = (hh < 10) ? "0" + hh : hh;
	 mm = (mm < 10) ? "0" + mm : mm;
	 ss = (ss < 10) ? "0" + ss : ss;
	  
	 let time = hh + ":" + mm + ":" + ss + " " ;
  
	document.getElementById("clock").innerText = time; 
    
	document.getElementById("clock_time_type").innerText = sup;

	let t = setTimeout(function(){ currentTime() }, 1000);
  }

  
///////////////////////////////////////////////....DATE......///////////////////////////////////////
// A $( document ).ready() block.
$( document ).ready(function() {
	currentDate();
});

function currentDate() {
  var objToday = new Date();
	weekday = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
	dayOfWeek = weekday[objToday.getDay()];
	domEnder = function() { var a = objToday; if (/1/.test(parseInt((a + "").charAt(0)))) return "th"; a = parseInt((a + "").charAt(1)); return 1 == a ? "st" : 2 == a ? "nd" : 3 == a ? "rd" : "th" }();
	dayOfMonth = today + ( objToday.getDate() < 10) ? '0' + objToday.getDate() + domEnder : objToday.getDate() + domEnder;
	months = new Array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
	curMonth = months[objToday.getMonth()];
	curYear = objToday.getFullYear();
	//////curHour = objToday.getHours() > 12 ? objToday.getHours() - 12 : (objToday.getHours() < 10 ? "0" + objToday.getHours() : objToday.getHours()),
	/////curMinute = objToday.getMinutes() < 10 ? "0" + objToday.getMinutes() : objToday.getMinutes(),
	//////curSeconds = objToday.getSeconds() < 10 ? "0" + objToday.getSeconds() : objToday.getSeconds(),
	/////curMeridiem = objToday.getHours() > 12 ? "PM" : "AM";
	/////curHour + ":" + curMinute + "." + curSeconds + curMeridiem + " " + 
	///////document.getElementsByTagName('h1')[0].textContent = today;
var today = dayOfWeek + " " + dayOfMonth + " of " + curMonth + ", " + curYear;
document.getElementById("daytime").innerText = today;
}





 