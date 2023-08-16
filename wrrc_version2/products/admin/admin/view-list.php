<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php include 'session-check.php'?>
<?php include 'controlPage.php'?>

<?php
$state_id =$_GET['state_id'];
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
<?php require_once ("reference_page.php")?>
<title><?php echo $companyName ?> - Post List Page</title>
</head>
<body>
        
<div class="body-div">
			<?php include 'header.php' ?>
			<div class="container-div">

            <?php include 'dashboard.php' ?>
				<div class="right_admin-div">
					<div class="right-inner-top registration-div">
							
							<div class="header-top-div">
									<div class="header-top-div-in-left registration_top_div_in_left">
										<p class="dashboard"><i class="fa fa-eye"></i> View List - Post</p>
										    <p><span>Super Administrative Portal</span></p>
									</div>
								</div>
							</div>
                        
						
                    <div class="list-body-div">
                            <div class="list-body-div-top"> 
                                <form method="POST" action="search_result_post" enctpye="multipart/form-data">
                                    <input type="search" class="search-textbox" name="search_textbox" id="search_textbox" placeholder="Type Here to Search..." required title="Search"/>
                                    <button type="submit" class="search-btn search_list_btn" title="Search"><i class="fa fa-search"></i> Search</button>
                                    <a href="registration"><button type="button" title="Register Member"><i class="fa fa-pencil-square-o"></i> Upload New Post</button></a>
                                </form>
                            </div>
                        <div class="list-body-div-div-in">
                            <?php 
                                $no='0';
                                if ($state_id=='sld'){
                                $user_record_query=mysqli_query($conn, "SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,  post_status_tab.post_status_value, post_tab.post_date FROM post_tab,post_status_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='sld'") or die ("Cannot select post details") ;
                            }

if ($state_id=='avlbe'){
                                    $user_record_query=mysqli_query($conn, "SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,  post_status_tab.post_status_value, post_tab.post_date FROM post_tab,post_status_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='avlbe' OR  post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='currnt'") or die ("Cannot select post details") ;

}    
if ($state_id=='all'){
                                    $user_record_query=mysqli_query($conn, "SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,  post_status_tab.post_status_value, post_tab.post_date FROM post_tab,post_status_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='avlbe' OR  post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='currnt' OR  post_status_tab.post_status_id = post_tab.post_status_id AND post_tab.post_status_id='sld'") or die ("Cannot select post details") ;

}
if ($state_id=='currnt'){
                                    $user_record_query=mysqli_query($conn, "SELECT post_tab.post_id, post_tab.post_title, post_tab.post_content, post_tab.quantity, post_tab.real_price, post_tab.post_pics1,  post_status_tab.post_status_value, post_tab.post_date FROM post_tab,post_status_tab WHERE post_status_tab.post_status_id = post_tab.post_status_id  AND post_tab.post_status_id='currnt'") or die ("Cannot select post details") ;

}        

                            while($userdata=mysqli_fetch_array($user_record_query)){
                                    $no++;
                                    $post_id=$userdata['post_id'];
                                    $post_title=$userdata['post_title'];
                                    $post_content=$userdata['post_content'];
                                    $quantity=$userdata['quantity'];
                                    $real_price=$userdata['real_price'];
                                    $post_status_value=$userdata['post_status_value'];
                                    $post_pics1=$userdata['post_pics1'];
                            ?>
                
                            <a href="profile?profile_id=<?php echo $post_id ?>">
                                
                                <div class="each-user-div animated fadeInUp" title="View Member Profile">
                                    <div class="each-user-div-in">
                                        <div class="img-div">
                                            <?php if($post_pics1!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/post_images/<?=$userdata['post_pics1']?>"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/profilepics.png"/></div> 
                                                <?php 
                                            }
                                            
                                            ?>                           
                                        </div>
                                        
                                        <div class="text-div">
                                            <div><h4><?php echo "$post_title "?></h4></div>
                                            <hr>
                                            <br clear="all">
                                            <div><p><?php echo "$post_content" ?></p></div>
                                            <div class="user-status"><?php echo $quantity ?></div>
                                            <p class="user-status"><?php echo $real_price ?></p>
                                            <br clear="all"/>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        
                            <?php }
                                if($no=='0'){
                            ?>    
                                <div class="report-feedback-div animated zoomIn">       
                                    <h1>NO RECORD FOUND!</h1>
                                </div>
                            <?php } ?>  
                        
                                </div>
                                

                     </div>
                    </div>
			</div>
        </div>
        <br clear="all"/>
    </body>
</html>