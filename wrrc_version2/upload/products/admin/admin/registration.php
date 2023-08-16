<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php include 'session-check.php'?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<?php require_once ("reference_page.php")?>
		<title><?php echo $companyName ?> - Registration Page</title>		
	</head>
	<body>
		<div class="body-div">
			<?php include 'header.php' ?>
			<div class="container-div">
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

			<?php include 'dashboard.php' ?>

				<div class="right_admin-div">
					<div class="right-inner-top registration-div">
						
							<div class="header-top-div">
									<div class="header-top-div-in-left registration_top_div_in_left">
										<p class="dashboard"><i class="fa fa-pencil-square-o"></i> Member Registration</p>
										<?php
                                        if($role=='Admin'){
                                            ?>
                                            <p><span>Administrative Portal</span></p>
                                            <?php
                                        }
                                        else {
                                            ?>
                                            <p><span>Super Admin Portal</span></p> 
                                            <?php
                                        }
                                        ?>
									</div>
									
								</div>
							</div>
								<form method="POST" id="post_registration" action="connection/code?action=post_insert" enctype="multipart/form-data" >
								<div class="next-div" id="div1">
								<div class="registration-content">
									<p>UPLOAD POST</p>
									<div class="registration-content-in">
										<p>Post Information</p><br>
											
										<div class="textbox-div">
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
									</div>
										<span onclick="_mem_next_div1()"> <button type="button" class="update_btn"><i class="fa fa-pencil-square-o"></i> Upload Post</button></span>

									</div>
								</form>
							<br clear="all">
					</div>
				</div>

			</div>
		</div>
	</body>
</html>