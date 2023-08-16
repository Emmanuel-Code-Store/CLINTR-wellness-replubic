
		<?php require_once ("control_page.php")?> 
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title><?php echo $company_name ?> - Notification Page</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <style>
	.alert_contentDiv{
		width:90%;
		min-height:100px;
		text-align:center;
		padding:20px;
	}
	.alert_contentDivIn{
		width:300px;
		min-height:auto;
		margin:5px;
		display:inline-block;
		vertical-align:top;
	}
  </style>
           
		<?php include 'reference_page.php'?>
		<?php require_once ("meta.php");?>
  </head>
  <body>
		
<!-----------------START OF menu_mobile-view-div----------------------->    
        <div class="overlay-div" onclick="_close_menu()"></div>
        <div class="sidemenu-div">
            <ul>
                   <a href="./index.php"><li>Home</li></a>                 
                    <a href="about_us.php"><li>About Us</li></a>
                    
					<li class="main_li"  onclick=" _open_menu();" title="Add to cart"><i class="fa fa-"></i></li>
            </ul>
        </div>
<!-----------------END OF menu_mobile-view-div----------------------->
    <header data-aos="fade-up" data-aos-duration="1000">
	<a href="../"><div class="img_div">
		<img src="<?php echo $logo_pics ?>" class="headerImg">
	</div>
</a>
                <ul class="main_ul">
                    <li class="main_li mobile_view_btn" style="padding:0px 20px;" onclick=" _open_menu();" title="Menu"><i style="line-height: 50px;" class="fa fa-ellipsis-h"></i></li>
					<a href="alert"><li type="button" class="btn btn-primary position-relative main_li" style="padding:0px 20px; border:none;color:rgba(0,100, 0);">
					<i style="line-height: 50px;" class="fa fa-bell"></i>
					<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
						99+
						<span class="visually-hidden">unread messages</span>
					  </span>
					</li></a>
					<li class="main_li"  onclick=" _open_menu();" style="padding:0px 20px;" title="Add to cart"><i class="fa fa-shopping-cart"></i></li>
                    <a href="about_us.php"><li class="main_li">About Us</li></a>

                    <a href="./index.php"><li class="main_li">Home</li></a>

                </ul>
        </header>
 
	<div id="back2Top" title="Back to top"  onclick="_back_to_top();">&#10148;</div>
		
	<div class="alert_contentDiv">
		<div class="alert_contentDivIn">
			<div class="alert alert-primary" role="alert">
			  A simple primary alert—check it out!
			</div>
		</div>
		<div class="alert_contentDivIn">
			<div class="alert alert-secondary" role="alert">
			  A simple secondary alert—check it out!
			</div>
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-success" role="alert">
			  A simple success alert—check it out!
			</div>
		</div>
		<div class="alert_contentDivIn">			 
			<div class="alert alert-danger" role="alert">
			  A simple danger alert—check it out!
			</div>
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-warning" role="alert">
			  A simple warning alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-warning" role="alert">
			  A simple warning alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-warning" role="alert">
			  A simple warning alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-warning" role="alert">
			  A simple warning alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-warning" role="alert">
			  A simple warning alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-info" role="alert">
			  A simple info alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-light" role="alert">
			  A simple light alert—check it out!
			</div>
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-dark" role="alert">
			  A simple dark alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-dark" role="alert">
			  A simple dark alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-dark" role="alert">
			  A simple dark alert—check it out!
			</div>			
		</div>
		<div class="alert_contentDivIn">
			 <div class="alert alert-dark" role="alert">
			  A simple dark alert—check it out!
			</div>			
		</div>
	</div>
    <!-- Example Code -->
    
    
   
    <!-- End Example Code -->
	<script type="text/javascript" src="js/aos.js"></script>
		<script>
		  AOS.init({
			easing: 'ease-in-out-sine'
		  });
		</script>	
		
  </body>
</html>