<?php include 'control_page.php'?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" s"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php require_once ("reference_page.php")?>
<title><?php echo $companyName ?> - Login Page</title>
<body>
    
    
    <!-----------------START OF login-div----------------------->
    <div class="body-div">
   <div class="login-div">      
        
   <div class="next-div" id="login_div">
 <div class="login-content  animated zoomIn">
                <form method=POST action="connection/code.php?action=login" enctype="multipart/form-data">
                <div class="login-content-div-in">   
                
                    <div class="title-top-div">
                        <div class="title_img_div">
                            <a href="../"><img src="images/logo.png"></a>
                        </div>
                        <div class="title_text_div">  
                            <div class="center_text_div">
                                <h1>Log In</h1>
                                <p>Login to your account now!</p>
                            </div>
                        </div>
                    </div>
                    <div class="bottom_div">
                        <label>Email Address<span>*</span></label><br>
                        <input type="email" class="textbox" name="email" id="email" required title="Email"  placeholder="Enter your Email Address..."> <br>
                        <label>Password<span>*</span></label><br>
                        <input type="password" class="textbox" name="createpassword" id="createpassword" required title="password"  placeholder="Enter your Password..."> <br>
                        <div class="reset-div"><p>Have you forgoten your Password? <span onclick="_back_panel('resetpassword1')">RESET PASSWORD</span></p></div>

                        <span onclick="_login_div('login_div')"><button type="submit" class="button-class">Login</button></span><br>
                        <div class="font-size-id">
                        <p>By Clicking Register, you agree to PUSH's <strong>Terms and <br>condition</strong> Capital at Risk:Please read the <u><strong>Key Risks</strong></u> before StartUp.</p>
                    </div>
                    </div>
                </div>
                <a href="index"><p>Go to home page <i class="fa fa-home"></i> CLICK HERE</p></a>
                </form> 
</div>
</div>   

            





<div class="next-div" id="resetpassword1">
 <div class="login-content  animated zoomIn">
                <form method=POST action="connection/code.php?action=resetpassword1" enctype="multipart/form-data">
                <div class="login-content-div-in">   
                    <div class="title-top-div">
                    <h2>Reset Password Here</h2>
                    </div>

                    <div class="reset-div margin-left-div"><p>Kindly provide your Email Address and proceed to reset your Password</p></div>
                            
                        <label>Email Address<span>*</span></label><br>
                        <input type="email" class="textbox" name="email" id="email" required title="Email"  placeholder="Enter your Email Address..."> <br>
                        
                        <div class="reset-div"><p id="changepassword otpspacing">An OTP would be sent to your Email</p></div>
                        
                        <button type="submit" class="button-class proceedtopspace">PROCEED</button><br>
                        <div class="login-div-btn">
                             <a href="login"><p>Existing User? LOGIN HERE</p></a>
                         </div>
                        
                </div>
                <a href="index"><p>Go to home page <i class="fa fa-home"></i> CLICK HERE</p></a>
                </form> 
</div>
</div>   


        </div>
            
    </div>
</div>
    <!-----------------END OF login-div----------------------->
            
<script src="javascript/superplaceholder.js"></script> 
<script>
		superplaceholder({
			el: email,
				sentences: [ 'Enter your Email Address', 'e.g emmex@gmail.com', 'info@pec.com.ng', 'king123@hotmail.com', 'william@gmail.com' ],
				options: {
				letterDelay: 80,
				loop: true,
				startOnFocus: false
			}
		});
</script>

</body>
</html>