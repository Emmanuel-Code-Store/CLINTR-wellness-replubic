<?php require_once 'connection/connection.php'?>
<?php require_once 'connection/session.php'?>
<?php require_once 'session-check.php'?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<?php require_once ("reference_page.php")?>
		<title><?php echo $companyName ?> - <?php  
		if ($role_id=='adm') 
		{ 
	echo 'Super Admin profile' ;
	} else{
		echo  'Staff Profile' ;
		} ?></title>		
	</head>
	<body>
		<div class="body-div">
			<?php include 'header.php' ?>
			<div class="container-div">
			<?php include 'dashboard.php' ?>
 
				<div class=" right_admin-div">
					<div class="right-inner-top registration-div">
						<div class="header-top-div">
									<div class="header-top-div-in-left registration_top_div_in_left">
									<?php
                                        if($role_id=='adm'){
                                            ?>	
											<p class="dashboard"><i class="fa fa-users"></i> Super Admin Profile</p>
										    <p><span>Super Administrative Portal</span></p>
                                         
									</div>
									
								</div>
							</div>		
							
					
							<div class="registration-content">
								<form method="POST" action="connection/code?action=admin_update" enctype="multipart/form-data">
								<div class="registration-content-in">
									<p>Personal Information</p><br>
									<div class="textbox-div">
									<div class="picture-div">
												<div class="picture-div-in">
												<label>
													<?php if ($picture==''){?>
                                    					<img src="images/profilepics.png" class="pics-pointer" id="profileDisplay1"/>
                               						<?php 
                                					}else{?>
                                    					<img src="connection/uploaded_images/<?=$userdata['picture']?>" class="pics-pointer" id="profileDisplay1"/>
                                					<?php } ?>
													<input type="file" class="profile-upload-button picture-click" name="uploadfile1" onchange="displayImage1(this)" id="uploadfile1"/>
													</label>

												</div>	
										</div>
									<div class="float_div">

										<div class="each-textbox-div">
										<label>First Name<span>*</span></label><br>
										<input type="text" class="textbox"  name="firstname" id="firstname"  value="<?php echo $firstname ?>" placeholder="Firstname"/>							
										</div>
										<div class="each-textbox-div">
										<label>Middle Name<span>*</span></label><br>
										<input type="text" class="textbox"  name="middlename" id="middlename"  value="<?php echo $middlename ?>"  placeholder="Middlename"/>							
										</div>
										<div class="each-textbox-div">
										<label>Last Name<span>*</span></label><br>
										<input type="text" class="textbox"  name="lastname" id="lastname"  value="<?php echo $lastname ?>" placeholder="LastName"/>							
										</div>
										<div class="each-textbox-div">
										<label>E-mail<span>*</span></label><br>
										<input type="email" class="textbox"  name="email" id="email"  value="<?php echo $email ?>" placeholder="Email"/>							
										</div>
										<div class="each-textbox-div">
										<label>Phone Number<span>*</span></label><br>
										<input type="text" class="textbox"  name="phone_number" id="phone_number" maxlength="11" value="<?php echo $phone_number ?>" placeholder="PhoneNumber"/>							
										</div>
										
										<?php if($role_id=='adm'){?>

											<div class="each-textbox-div select_textbox_balance_div">
											<label>Role<span>*</span></label><br> 
											<select class="textbox select_textbox_balance" name="role_id" id="role_id" required title="Role">	
										
											<option value="<?php echo $role_id ?>"><?php echo $role_name ?></option>
											<?php 
												if ($role_id=='stf'){
											?>
												<option value="adm">Admin</option>
												<?php
										}	else{
												?>
													<option value="stf">Staff</option>
												<?php
											}
										?>
										</select>
										</div>
											
											<div class="each-textbox-div select_textbox_balance_div">
											<label>Status<span>*</span></label><br>
											<select class="textbox select_textbox_balance" name="status_id" id="status_id" required title="Status">	

												<?php 
													if ($status_id=='SUSP'){
												?>
												<option value="SUSP"><?php echo $status_name ?></option>
												
													<option value="ACT">Active</option>
												<?php
													}else{
												?>
												<option value="ACT"><?php echo $status_name ?></option>
												
													<option value="SUSP">Suspended</option>
												<?php
												}
											?>
											</select>

											</div>
											<?php 
											}
											else
											{
											?>
											<div class="each-textbox-div select_textbox_balance_div">
											<label>Role<span>*</span></label><br>
											<label class="textbox" name="role_id" id="role_id" required title="Role"><p id="label_text_contain"><?php echo $adm_role_name ?></p></label>	
											</div>
											
											<div class="each-textbox-div select_textbox_balance_div">
											<label>Status<span>*</span></label><br>
											<label class="textbox" name="stf_status_id" id="stf_status_id" required title="Status"><p id="label_text_contain"><?php echo $stf_status_name ?></p></label>	
											</div>
											<?php
											}
											?>
											<div class="each-textbox-div">
										<label>Address<span>*</span></label><br>
										<input type="text" class="textbox"  name="address" id="address"  value="<?php echo $address ?>" placeholder="Address"/>							
										</div>  
										</div>
										                                                                     
									</div>
								</div>
								
								<input type="hidden" name="del_stud_image" value="<?php echo $userdata['picture']; ?>"/>							
								<button class="update_btn" type="submit" title="Update Member" name="upload"><i class="fa fa-cloud-upload"></i> UPDATE</button>

							</div>
										</form>
							<?php
                                        }
                                        
                                        ?>
						</div>
						
					</div>
					
				</div>

			</div>
		</div>
	</body>
</html>