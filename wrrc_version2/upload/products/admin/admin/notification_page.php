<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php require_once ("session-check.php")?>
<?php include 'controlPage.php'?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" s"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php require_once ("reference_page.php")?>
<title><?php echo $companyName ?> - Notification Page</title>
</head>
    <body>   
        <div class="body-div">
                <?php include 'header.php' ?>
                <div class="container-div">

                    <?php include 'dashboard.php' ?>
                    <div class=" right_admin-div">
                        <div class="right-inner-top registration-div notification_user_div_bottom_space">

                                <div class="header-top-div">
                                        <div class="header-top-div-in-left registration_top_div_in_left">
                                            <p class="dashboard"><i class="fa fa-eye"></i> Notification List - Super Admin </p>
                                            <p><span>Super Administrative Portal</span></p>
                                        </div>
                                    </div>
                                </div>

                        
		
                        <div class="list-body-div">
                        
                        <div class="list-body-div-div-in">
                        <?php
                                    $no='0';
                                        $user_record_query=mysqli_query($conn, "SELECT alert_tab.alert_id,alert_title_tab.alert_title_name,alert_tab.alert_details,alert_tab.staff_id,alert_tab.date_done FROM `alert_tab`,`alert_title_tab` WHERE alert_tab.alert_title_id=alert_title_tab.alert_title_id ORDER BY alert_tab.date_done DESC") or die ("Cannot select alert!");    
                                    while ($userdata= mysqli_fetch_array($user_record_query)){
                                    $no++;
                                    $alert_id=$userdata['alert_id'];
                                    $alert_title=$userdata['alert_title_name'];
                                    $alert_details=$userdata['alert_details'];
                                    $staff_id=$userdata['staff_id'];
                                    $date_done=$userdata['date_done'];
                                ?>
                                    <div class="notification-user-div">
                                        <div class="notification-user-div-in">
                                                <h5><?php echo $alert_title?></h5>
                                                <hr>
                                                <p class="notification_details_div"><span class="user-status">Details:  </span><strong><?php echo $alert_details ?></strong></p>
                                                <p><span class="user-status">Date:  </span><?php echo $date_done ?></p>
                                                <p><span class="user-status">REF:  </span><?php echo $staff_id ?></p>
                                            </div>
                                    </div>
                                </a>

                                <?php }
                                if($no=='0'){
                            ?>    
                                <div class="report-feedback-div">       
                                    <h1>NO RECORD FOUND!</h1>
                                </div>
                            <?php } ?>

                             </div>
                        </div>
                    </div>
                </div>               
            </div>
            <br clear="all">
            
    
    </body>
</html>