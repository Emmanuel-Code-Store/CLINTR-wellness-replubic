					
<div class="mobile_overlay-div" onclick="_mobile_close_menu()"></div>
	<div class="mobile_sidemenu-div">
	<?php if($role_id=='adm'){ 
		 $curpagename = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);	
	?>
	<ul>
							<a href="index"><li <?php if($curpagename == 'index.php'){ ?> class="active" <?php } ?>><i class="fa fa-tachometer"></i>  Dasboard</li></a>
							<a href="admin-user-profile"><li <?php if($curpagename == 'admin-user-profile.php'){ ?> class="active" <?php } ?>><i class="fa fa-eye"></i>  My Profile</li></a>

						<a href="view-list?state_id=all"><li><i class="fa fa-pencil-square-o"></i>  TOTAL POST</li></a>
						<a href="view-list?state_id=currnt"><li><i class="fa fa-pencil-square-o"></i>  CURRENT POST </button></a>
						<a href="view-list?state_id=avlbe"><li><i class="fa fa-plus-square"></i>  AVAILABLE POST </li></a>
						<a href="view-list?state_id=sld"><li><i class="fa fa-minus-square"></i>  SOLD POST</li></a>

							<a href="connection/code?action=logout"><li title="Sign Out"><i class="fa fa-sign-out"></i> Sign-Out</li></a>
						</ul>
	</div>

<header class="animated slideInDown">
			<div class="header-div-in-left">
				<div class="logo-div">
					<div class="logo-container">
					<img src="images/logo.png"/>
					</div>
				</div>
			
						
					<?php $curpagename = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>
				<ul>
				<a href="../admin/index"> <li id="user_dashboard_mobile_display" <?php if($curpagename == 'index.php'){ ?> class="active" <?php } ?>><i class="fa fa-tachometer"></i> Dashboard</li></a>
				<a href="../admin/admin-user-profile" > <li id="user_profile_mobile_display" <?php if($curpagename == 'admin-user-profile.php'){ ?> class="active" <?php } ?>><i class="fa fa-user-circle"></i>  My Profile</li></a>
				</ul>
			</div>
			
			<div class="header-div-in-right">
				<div class="div-in">
					<div class="logo-container">
						<?php
						$query = mysqli_query($conn, "SELECT * FROM alert_tab") or die ('Cannot select alert!');
						$count = mysqli_num_rows($query);
						if($count < 10){
							?>
							<a href="notification_page"><i class="fa fa-bell"></i><div class="notify"><sup><strong><?php echo $count ?></strong></sup></div></a>
						<?php
						}else{
						?>
							<a href="notification_page"><i class="fa fa-bell"></i><div class="notify"><sup><strong>10+</strong></sup></div></a>
					<?php }?>
						</div>
						<ul>
						<li title="Join Us Now" onclick=" _mobile_open_menu()" class="active"><i class="fa fa-ellipsis-h" ></i></li>
					</ul>
					
					<div class="logo-container pics-div" onclick="_logout_open_menu('open_logout')">
						<div class="logo-container-in">
						<?php if($picture==''){
							?>
							<img src="images/profilepics.png"/>
							<?php
						}
						else
						{
							?>
						<img src="connection/uploaded_images/<?=$picture?>"/>
						<?php
					}
					?>
						</div>
					
					</div>
				</div>
				 
				<div class="header-logout-each-user-div" id="open_logout">
					<div class="header-logout-each-user-div-in">
						<div class="header-logout-img-div">
							<?php if($picture!=''){?>
								<div class="header-logout-pics-div"><img src="connection/uploaded_images/<?=$userdata['picture']?>"/></div>
							<?php } else{?>
							<div class="header-logout-pics-div"><img src="images/profilepics.png"/></div> 
							<?php }?>                           
						</div>
						
						<div class="header-logout-text-div">
							<div class="header-logout-text-info"><h4><?php echo "$firstname  $lastname" ?></h4></div>
							<hr>
							<div class="header-logout-text-info"><p><?php echo "$email" ?></p></div>
							<div class="header-logout-text-info"><p><?php echo "$staff_id" ?></p></div>
							<br clear="all">
						</div>
						<br clear="all"/>
						<div class="header-logout-button-div">
							<a href="connection/code?action=logout"><button><i class="fa fa-sign-out"></i> Logout</button></a>
						</div>
					</div>
            	</div>
				</div>	
</header>
<?php
					}
					?>
