<?php include 'connection/connection.php';?>
<?php include 'connection/session.php';?>
<?php include 'session-check.php';?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<?php require_once ("reference_page.php")?>
		<title><?php echo $companyName ?> - Admin</title>		
		</head>
		<body>

		<div class="body-div">
							<div class="terms-div">
				<div class="terms-div-in">
					<div class="title-div">
						<h1>UPLOAD NOW!</h1>
					</div>
					<div class="terms-div-in-content">
					<p>Are you Sure want this post to go live?</p>
					<button type="submit" form="post_registration">Agree and Proceed</button>
					</div>
				</div>	
			</div>


		<div class="save-fund-div  close_div_btn" id="upload_post">
			<div class="save-fund-div-in">
                <div class="save-fund-div-in-content">
                <a class="close-btn-a-link" title="Close">
                	<div class="close-btn" onclick=" _close_panel()"><i class="fa fa-close"></i></div>
                </a>


			<form method="POST" id="post_registration" action="connection/code?action=post_insert" enctype="multipart/form-data" >
				<div class="next-div" id="div1">
								<div class="registration-content">
									<h2 style="text-align: center;">UPLOAD POST</h2>
									<div class="registration-content-in">
										
					<div class="textbox-div">
										<p style="text-align: left;">Post Information</p><br>
						
						<div class="each-textbox-div tripple_row_each-textbox-div">
							<label>Post Title<span>*</span></label><br>
							<input type="text" class="textbox"  name="post_title" id="post_title" placeholder="Post Title"  required title="Post Title"/>							
						</div>
											<div class="each-textbox-div tripple_row_each-textbox-div">
												<label>Post Product Address<span>*</span></label><br>
												<input type="text" class="textbox"  name="post_product_address" id="post_product_address" placeholder="Post Product Address"  required title="Post Product Address"/>							
											</div>
						<div class="each-textbox-div tripple_row_each-textbox-div">
							<label>Quantity<span>*</span></label><br>
							<input type="text" class="textbox" name="quantity" id="quantity" placeholder="Quantity"  required title="Quantity"/>							
						</div>
						<div class="each-textbox-div tripple_row_each-textbox-div">
						<label>Status<span>*</span></label><br>
						<select class="textbox" name="post_status_id" id="post_status_id" required title="Status">	
								<option value="">Select Post Status</option>
								<?php 
									$call_push_admin_cls-> _fetch_post_status($conn,$fetch_post_status_id);
								?>
						</select>
						                                             
					</div>

											<div class="each-textbox-div tripple_row_each-textbox-div">
											<label>Offer Category<span>*</span></label><br>
											<select class="textbox" name="offer_category_id" id="offer_category_id" required title="Offer Category">	
													<option value="">Select Offer Category</option>
													<?php 
														$call_push_admin_cls-> _fetch_offer_category($conn,$fetch_offer_category_id);
													?>
											</select>
											                                             
										</div>

											<div class="each-textbox-div tripple_row_each-textbox-div">
											<label>Product Category<span>*</span></label><br>
											<select class="textbox" name="product_category_id" id="product_category_id" required title="Product Category">	
													<option value="">Select Product Category</option>
													<?php 
														$call_push_admin_cls-> _fetch_product_category($conn,$fetch_product_category_id);
													?>
											</select>
											                                             
										</div>
						<div class="each-textbox-div tripple_row_each-textbox-div">
							<label>Price<span>*</span></label><br>
							<input type="text" class="textbox" name="price" id="price" placeholder="Price"  required title="Price"/>							
						</div>
						<div class="each-textbox-div tripple_row_each-textbox-div">
							<label>Post Content<span>*</span></label><br>
							<textarea type="text" class="textbox" name="post_content" id="post_content" placeholder="Post Content"   title="Post Content"></textarea>							
						</div>
					<div class="parent_pics_div">
						<p>Upload Picture Here:</p>
					<div class=" post_picture-div">
						<div class="post_picture-div-in">
							<label>
                                <img src="images/pic.png" class="pics-pointer"  id="profileDisplay1"/>

									
									<input type="file" class="profile-upload-button picture-click" name="uploadfile1" onchange="displayImage1(this)" id="uploadfile1"/>
									</label>
						</div>
						<div class="post_picture-div-in">
							<label>
                                <img src="images/pic.png" class="pics-pointer"  id="profileDisplay2"/>

									
									<input type="file" class="profile-upload-button picture-click" name="uploadfile2" onchange="displayImage2(this)" id="uploadfile2"/>
									</label>
						</div>
							<div class="post_picture-div-in">
							<label>
                                <img src="images/pic.png" class="pics-pointer"  id="profileDisplay3"/>

									
									<input type="file" class="profile-upload-button picture-click" name="uploadfile3" onchange="displayImage3(this)" id="uploadfile3"/>
									</label>
						</div>
						<div class="post_picture-div-in">
							<label>
                                <img src="images/pic.png" class="pics-pointer"  id="profileDisplay4"/>

									
									<input type="file" class="profile-upload-button picture-click" name="uploadfile4" onchange="displayImage4(this)" id="uploadfile4"/>
									</label>
						</div>
					</div>
					</div>

					<span onclick="_mem_next_div1()"> <button type="button" class="update_btn"><i class="fa fa-pencil-square-o"></i> Upload Post</button></span>
</div>
</div>
</div>
</div>
			</form>


		</div>

        </div>
    </div>

		<div class="body-div">
			<?php include 'header.php' ?>
			<div class="container-div">
			<?php include 'dashboard.php' ?>
				<div class=" right_admin-div">
					<div class="right-inner-top">
					
					<div class="header-top-div">
									<div class="header-top-div-in-left">
										<p class="dashboard"><i class="fa fa-tachometer"></i> Dashboard</p>
										<?php
                                        if($role_id=='adm'){
                                            ?>
                                            <p><span>Super Administrative Portal</span></p>
                                            <?php
                                        }
                                        ?>
									</div>
									<div class="header-top-div-in-right">		
									<p> <span>Current Time</span></p>
										<p class="time" id="clock"></p> <sup class="time" id="clock_time_type"></sup>
										<p id="daytime"></p>
									</div>
								</div>

<div class="header-bottom-div">
		<div class="header-profilepics-div">
											<div class="header-profilepics-div-img">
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
										<div class="header-bottom-right-div">
											<h4>Welcome Back!</h4>
											<p><strong><?php echo "$firstname $lastname" ?></strong></p>
											<p class="date"><span><strong><i class="fa fa-clock-o"></i> Last Login Date </strong></span>| <span><strong><?php echo $last_login_date ?></strong></span></p>
										</div>
							</div>
							</div>

							<div class="right-inner-bottom">
									
									<?php
									if($role_id=='adm'){
									?>
									<?php
										$query=mysqli_query($conn,"SELECT COUNT(post_id) AS counter_value FROM post_tab") or die('Cannot select All Products count!');
										$counter_value=mysqli_fetch_array($query);
										$COUNTER_VALUE=$counter_value['counter_value'];
									?>
												<div class="counter-div animated fadeInUp" style="background:rgba(51,153,153,.7)">
												<div class="counter-div-in">		
													
												<i class="fa fa-users" id="icon"></i>
												<span class="number_count"><?php echo $COUNTER_VALUE?></span><br clear="all">
															<span class="active_class">TOTAL POST</span>
														
										</div>		
												</div>
									<?php
										$query=mysqli_query($conn,"SELECT COUNT(post_id) AS counter_value FROM post_tab WHERE post_tab.post_status_id='currnt'") or die('Cannot select staff count');
										$counter_value=mysqli_fetch_array($query);
										$COUNTER_VALUE=$counter_value['counter_value'];
									?>
												<div class="counter-div animated fadeInUp" style="background:rgba(151,153,0,.7)">
												<div class="counter-div-in">			
													
												<i class="fa fa-users" id="icon"></i>
												<span class="number_count"><?php echo $COUNTER_VALUE?> </span><br clear="all">
												<span class="active_class">CURRENT POST</span>
														</div>
													</div>

										<?php
											$query=mysqli_query($conn,"SELECT COUNT(post_id) AS counter_value FROM post_tab WHERE post_tab.post_status_id='avlbe' OR post_tab.post_status_id='currnt'") or die('Cannot Check available products!');
											$counter_value=mysqli_fetch_array($query);
											$COUNTER_VALUE=$counter_value['counter_value'];
										?>
											<div class="counter-div animated fadeInUp" style="background:rgba(153,153,102, .7)">
												<div class="counter-div-in">			
													
												<i class="fa fa-area-chart" id="icon"></i>
												<span class="number_count"><?php echo $COUNTER_VALUE?></span><br clear="all">
												<span class="active_class">AVAILABLE PRODUCTS</span>
														
													</div>	
												</div>
										<?php
											$query=mysqli_query($conn,"SELECT COUNT(post_id) AS counter_value FROM post_tab WHERE post_tab.post_status_id='sld'");
											$counter_value=mysqli_fetch_array($query);
											$COUNTER_VALUE=$counter_value['counter_value'];
										?>	

												<div class="counter-div animated fadeInUp" style="background:rgba(204,102,204, .7)">
												<div class="counter-div-in">	
													
												<i class="fa fa-sitemap" id="icon"></i>		
												<span class="number_count"><?php echo $COUNTER_VALUE?></span><br clear="all">
												<span class="active_class">SOLD PRODUCTS</span>
														</div>	
													</div>
										<?php
									}
									?>
					<?php if($role_id=='adm'){?>
						<div class="dashboard-transaction_button_container_div animated fadeInUp">

						<a href="view-list?state_id=all"><button><i class="fa fa-pencil-square-o"></i>  TOTAL POST</button></a>
						<a href="view-list?state_id=currnt"><button><i class="fa fa-pencil-square-o"></i>  CURRENT POST </button></a>
						<a href="view-list?state_id=avlbe"><button><i class="fa fa-plus-square"></i>  AVAILABLE POST </button></a>
						<a href="admin-view-list"><button><i class="fa fa-minus-square"></i>  STAFF LIST</button></a>
						<button onclick=" _account_div('upload_post')"><i class="fa fa-plus-square"></i>  UPLOAD POST </button>
						<a href="view-list.php?state_id=all"><button><i class="fa fa-minus-square"></i>  DELETE POST</button></a>
						<a href="view-list.php?state_id=all"><button><i class="fa fa-plus-square"></i>  UPDATE POST</button></a>
						<a href="report_view.php"><button><i class="fa fa-hospital-o"></i>  POST REORT VIEW </button></a>

					</div>
					<?php
					}
				
					?>
		</div>		<br clear="all">
	</div>

				</div>

		
						</div>
			
		</div>

</div>

	</body>
</html>