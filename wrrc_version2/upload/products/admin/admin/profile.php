<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php include 'session-check.php'?>
<?php include 'controlPage.php'?>


<?php $profile_id=$_GET['profile_id']; ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<?php require_once ("reference_page.php")?>
		<title><?php echo $companyName ?> - Post Profile</title>		
	</head>
	<body>

	<div class="body-div">
	<div class="terms-div2">
				<div class="terms-div-in">
					<div class="title-div">
						<h1>UPDATE NOW!</h1>
					</div>
					<div class="terms-div-in-content">
					<p>Are you Sure want to update this post?</p>
					<button type="submit" form="update_post">Agree and Proceed</button>
					</div>
				</div>	
			</div>				

						<div class="terms-div3">
				<div class="terms-div-in">
					<div class="title-div">
						<h1>DELETE NOW!</h1>
					</div>
					<div class="terms-div-in-content">
					<p>Are you Sure want to delete this post from live?</p>
					<a href="connection/code?action=post_delete&post_id=<?php echo$profile_id?>"><button>Agree and Proceed</button></a>
					</div>
				</div>	
			</div>				

			<?php include 'header.php' ?>
			<div class="container-div">
			<?php include 'dashboard.php' ?>

				<div class="right_admin-div">
					<div class="right-inner-top registration-div">
							
						<div class="header-top-div">
								
									<div class="header-top-div-in-left registration_top_div_in_left">
										<p class="dashboard"><i class="fa fa-users"></i>  Post Profile</p>
										<?php
                                        if($adm_role_id=='adm'){
                                            ?>
                                            <p><span>Administrative Portal</span></p>
                                            <?php
                                        }
                                        else {
                                            ?>
                                            <p><span>Staff Portal</span></p> 
                                            <?php
                                        }
                                        ?>
									</div>
									</div>	
								</div>
						

			<?php 
					 $user_record_query=mysqli_query($conn, "SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,post_tab.post_pics2,post_tab.post_pics3,post_tab.post_pics4,  post_tab.post_status_id,post_status_tab.post_status_value,offer_category_tab.offer_category_id,offer_category_tab.offer_category_name,product_category_tab.product_category_id,product_category_tab.product_category_name, post_tab.post_date FROM post_tab,post_status_tab,offer_category_tab,product_category_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND offer_category_tab.offer_category_id = post_tab.offer_category_id AND product_category_tab.product_category_id = post_tab.product_category_id AND post_tab.post_id='$profile_id'") or die ("Cannot select post details");
					 		$userdata = mysqli_fetch_array($user_record_query);
                                    $post_id=$userdata['post_id'];
                                    $post_title=$userdata['post_title'];
                                    $post_content=$userdata['post_content'];
                                    $quantity=$userdata['quantity'];
                                    $real_price=$userdata['real_price'];
                                    $fetch_post_status_id=$userdata['post_status_id'];
                                    $fetch_offer_category_id=$userdata['offer_category_id'];
                                    $fetch_product_category_id=$userdata['product_category_id'];
                                    $post_status_value=$userdata['post_status_value'];
                                    $offer_category_name=$userdata['offer_category_name'];
                                    $product_category_name=$userdata['product_category_name'];
                                    $post_pics1=$userdata['post_pics1'];
                                    $post_pics2=$userdata['post_pics2'];
                                    $post_pics3=$userdata['post_pics3'];
                                    $post_pics4=$userdata['post_pics4'];
                            ?>
				<form method="POST" id="update_post" action="connection/code?action=post_update" enctype="multipart/form-data">
				<input type="hidden" class="textbox"  name="post_id" id="post_id" value="<?php echo $post_id ?>"/>							
		<div class="registration-content">
									<p>VIEW POST</p>
									<div class="registration-content-in">
										<p>Post Information</p><br>
											
										<div class="textbox-div">
											
											<div class="each-textbox-div tripple_row_each-textbox-div">
												<label>Post Title<span>*</span></label><br>
												<input type="text" class="textbox"  name="post_title" id="post_title" placeholder="Post Title" value="<?php echo $post_title ?>" required title="Post Title"/>							
											</div>
											<div class="each-textbox-div tripple_row_each-textbox-div">
												<label>Quantity<span>*</span></label><br>
												<input type="text" class="textbox" name="quantity" id="quantity" placeholder="Quantity" value="<?php echo $quantity ?>" required title="Quantity"/>							
											</div>
											<div class="each-textbox-div tripple_row_each-textbox-div">
											<label>Post Status<span>*</span></label><br>
											<select class="textbox select_textbox_balance" name="post_status_id" id="post_status_id" required title="Post Status">	

													<option value="<?php echo $fetch_post_status_id ?>"><?php echo $post_status_value ?></option>
											
											<?php 
														$call_push_admin_cls-> _fetch_post_status($conn,$fetch_post_status_id);
													?>
											</select>

                             
										</div>

										<div class="each-textbox-div tripple_row_each-textbox-div">
											<label>Offer Category<span>*</span></label><br>
											<select class="textbox" name="offer_category_id" id="offer_category_id" required title="Offer Category">	
													<option value="<?php echo $fetch_offer_category_id ?>"><?php echo $offer_category_name ?></option>
											<?php 
														$call_push_admin_cls-> _fetch_offer_category($conn,$fetch_offer_category_id);
													?>
											</select>
											                                             
										</div>

											<div class="each-textbox-div tripple_row_each-textbox-div">
											<label>Product Category<span>*</span></label><br>
											<select class="textbox" name="product_category_id" id="product_category_id" required title="Product Category">	
													<option value="<?php echo $fetch_product_category_id ?>"><?php echo $product_category_name ?></option>
											<?php 
														$call_push_admin_cls-> _fetch_product_category($conn,$fetch_product_category_id);
													?>
											</select>
											                                             
										</div>

											<div class="each-textbox-div tripple_row_each-textbox-div">
												<label>Price<span>*</span></label><br>
												<input type="text" class="textbox" name="price" id="price" placeholder="Price" value="<?php echo $real_price ?>"  required title="Price"/>							
											</div>
											<div class="each-textbox-div tripple_row_each-textbox-div">
												<label>Post Content<span>*</span></label><br>
												<textarea type="text" class="textbox" name="post_content" id="post_content" placeholder="Post Content"    title="Post Content"><?php echo $post_content ?></textarea>							
											</div>
										<div class="parent_pics_div">
											<p>Upload Post Picture:</p>
										<div class=" post_picture-div">
											<div class="post_picture-div-in">
												<label>
                                                    <?php if($post_pics1!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/post_images/<?=$userdata['post_pics1']?>" id="profileDisplay1"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/pic.png"/></div> 
                                                <?php 
                                            }
                                            
                                            ?>
														
														<input type="file" class="profile-upload-button picture-click" name="uploadfile1" onchange="displayImage1(this)" id="uploadfile1"/>
														</label>
											</div>
											<div class="post_picture-div-in">
												<label>
													<?php if($post_pics2!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/post_images/<?=$userdata['post_pics2']?>" id="profileDisplay2"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/pic.png"/></div> 
                                                <?php 
                                            }
                                            
                                            ?>
														<input type="file" class="profile-upload-button picture-click" name="uploadfile2" onchange="displayImage2(this)" id="uploadfile2"/>
														</label>
											</div>
												<div class="post_picture-div-in">
												<label>
                                             <?php if($post_pics3!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/post_images/<?=$userdata['post_pics3']?>" id="profileDisplay3"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/pic.png"/></div> 
                                                <?php 
                                            }
                                            
                                            ?>
														
														<input type="file" class="profile-upload-button picture-click" name="uploadfile3" onchange="displayImage3(this)" id="uploadfile3"/>
														</label>
											</div>
											<div class="post_picture-div-in">
												<label>
													<?php if($post_pics4!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/post_images/<?=$userdata['post_pics4']?>" id="profileDisplay4"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/pic.png"/></div> 
                                                <?php 
                                            }
                                            
                                            ?>
														<input type="file" class="profile-upload-button picture-click" name="uploadfile4" onchange="displayImage4(this)" id="uploadfile4"/>
														</label>
											</div>
										</div>
										
									</div>
									</div>
										<span onclick="_mem_next_div2()"> <button type="button" class="update_btn"><i class="fa fa-pencil-square-o"></i> Update Post</button></span>
										<span onclick="_mem_next_div3()"> <button type="button" class="update_btn"><i class="fa fa-pencil-square-o"></i> Delete Post</button></span>

									</div>
								</form>
							<br clear="all">							</div>
						</form>
						</div>
					</div>
						

					</div>
	</body>
</html>