			<div class="left_admin_div animated slideInLeft">
					<div class="left-inner">
						<div class="left-inner-top">
					<div class="pics-div">
					<?php if($role_id=='adm'){ ?>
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
					<div class="left_admin_div-title-div">
						<h1><?php echo"$firstname $lastname"?></h1>
						<p><i>STAFF-ID:</i><strong><?php echo $staff_id?></strong></p>
						<a href="admin-user-profile"><button class="top-button">View Profile</button></a>
				</div>
				</div>
					</div>
					<?php $curpagename = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>
						
					<div class="left-inner inner-bottom">
						<div class="left-inner-button-div">
							<ul>
							<a href="index"><li <?php if($curpagename == 'index.php'){ ?> class="active" <?php } ?>><i class="fa fa-tachometer"></i>  Dasboard</li></a>
							<a href="view-list?state_id=all"><li <?php if($curpagename == 'view_list'){ ?> class="active" <?php } ?>><i class="fa fa-hospital-o"></i>  TotaL Post</li></a>
							<a href="view-list?state_id=currnt"><li <?php if($curpagename == 'view_list'){ ?> class="active" <?php } ?>><i class="fa fa-hospital-o"></i>  Current Post</li></a>
							<a href="view-list?state_id=avlbe"><li <?php if($curpagename == 'view_list'){ ?> class="active" <?php } ?>><i class="fa fa-hospital-o"></i>  Available Product</li></a>
							<a href="view-list?state_id=sld"><a href="view-list?state_id=currnt"><li <?php if($curpagename == 'view_list' ){ ?> class="active" <?php } ?>><i class="fa fa-hospital-o"></i>  Sold Products </li></a>
							<a href="logout"><li>Sign-Out</li></a>
						</ul>
						</div>
					</div>
							<?php }
						?>
				</div>

