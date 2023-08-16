<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php include 'session-check.php'?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" s"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php require_once ("reference_page.php")?>
<title><?php echo $companyName ?> - List Page</title>
</head>
    <body>   
    <div class="admin-registration-hover-div overlay_div" onclick="_close_menu()" id="blackbackground"></div>
        <div class="staff_right-div" id="contentdiv">
        <form method="POST" action="connection/code?action=admin_signup" enctype="multipart/form-data">
                <div class="next-div " id="div1">
                    <div class="next-div-header-div">
                        <h1><i class="fa fa-pencil-square-o"></i> Registration Page</h1>
                    </div>
                    <div class="next-div-content">
                        <div class="next-div-content-in">
                            <label>First Name<span>*</span></label><br>
                            <input type="text" class="next-div-textbox" required title="FirstName" name="firstname" id="firstname" placeholder="Enter your FirstName"/>
                            <label>Middle Name<span>*</span></label><br>
                            <input type="text" class="next-div-textbox" required title="Other Name" name="middlename" id="middlename" placeholder="Enter your Other Name"/>
                            <label>Last Name<span>*</span></label><br>
                            <input type="text" class="next-div-textbox" required title="Last Name" name="lastname" id="lastname" placeholder="Enter your Last Name"/>
                            <label>Address<span>*</span></label><br>
                            <input type="text" class="next-div-textbox" required title="address" name="address" id="phone_number" placeholder="Enter your Address"/>
                            <label>Phone Number<span>*</span></label><br>
                            <input type="text" class="next-div-textbox" onkeypress="inputcheck()"  required title="Phone Number" maxlength="11" name="phone_number" id="phone_number" placeholder="Enter your Phone Number"/>
                            <div class="next-div-navigation-div">
                                <span id="nav-div-right" onclick=" _staff_next_div1('div2')"><i class="fa fa-long-arrow-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="next-div " id="div2">
                    <div class="next-div-header-div">
                        <h1><i class="fa fa-pencil-square-o"></i> Registration Page</h1>
                    </div>
                    <div class="next-div-content">
                        <div class="next-div-content-in">
                            <label>Email Address<span>*</span></label><br>
                            <input type="email" class="next-div-textbox" required title="Email Address" name="email" id="email" placeholder="Enter your Email Address"/>
                            <label>Role<span>*</span></label><br>
                            <select class="next-div-textbox" name="role" id="role"  required title="Staff Status">
                                <option value="">Choose Staff Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Staff">Staff</option>
                            </select>
                            <label>Status<span>*</span></label>
                            <select class="next-div-textbox" name="staff_status" id="staff_status"  required title="Staff Status">
                                <option value="">Choose Staff Status</option>
                                <option value="ACT">Active</option>
                                <option value="SUSP">Suspended</option>
                            </select>
                            <div class="next-div-navigation-div">
                                <span id="nav-div-left" onclick="  _back_panel('div1')"><i class="fa fa-long-arrow-left"></i></span>
                            </div>
                            <span onclick="_staff_next_div2('div2')"><button type="submit" class="next-div-button"><i class="fa fa-pencil-square-o"></i> REGISTER</button></span>

                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="body-div">
                <?php include 'header.php' ?>
                <div class="container-div">

                    <?php include 'dashboard.php' ?>
                    <div class=" right_admin-div">
                        <div class="right-inner-top registration-div">

                                <div class="header-top-div">
                                        <div class="header-top-div-in-left registration_top_div_in_left">
                                            <p class="dashboard"><i class="fa fa-eye"></i> View List - Admin & Staff</p>
                                            <p><span>Administrative Portal</span></p>
                                        </div>
                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     
                        </div>
                        
                        <div class="list-body-div">
                            <div class="list-body-div-top"> 
                                <form method="POST" action="search_result_admin" enctpye="multipart/form-data">
                                <input type="search" class="search-textbox" name="search_textbox" id="search_textbox" placeholder="Type here to Search...." required title="Search"/>
                                    <button type="submit" class="search-btn search_list_btn"><i class="fa fa-search"></i> Search</button>
                                    <span ><button type="button" onclick="_open_menu()"><i class="fa fa-pencil-square-o"></i> Register New Admin</button></span>
                                </form>
                            </div>
                            <div class="list-body-div-div-in animated zoomIn">
                                <?php
                                    $no='0';
                                    $user_record_query=mysqli_query($conn, "SELECT staff_tab.staff_id,staff_tab.firstname,staff_tab.middlename,staff_tab.lastname,staff_tab.email,staff_tab.phone_number,staff_tab.picture,status_tab.status_name FROM `staff_tab`, `status_tab` WHERE `firstname` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='ACT' OR `middlename` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='ACT' OR `lastname` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='ACT' OR `status_name` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='ACT' AND  staff_tab.staff_id!='$s_staff_id' OR `firstname` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='SUSP' OR `middlename` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='SUSP' OR `lastname` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='SUSP' OR `status_name` LIKE '$search_textbox%' AND status_tab.status_id=staff_tab.stf_status_id AND staff_tab.stf_status_id='SUSP' AND staff_tab.stf_status_id='SUSP' AND  staff_tab.staff_id!='$s_staff_id'") or die ("Cannot select staff details");
                                    while ($userdata= mysqli_fetch_array($user_record_query)){
                                    $no++;
                                    $staff_id=$userdata['staff_id'];
                                    $firstname=$userdata['firstname'];
                                    $middlename=$userdata['middlename'];
                                    $lastname=$userdata['lastname'];
                                    $email=$userdata['email'];
                                    $phone_number=$userdata['phone_number'];
                                    $staff_status=$userdata['status_name'];
                                    $picture=$userdata['picture'];
                                ?>

                                <a href="admin-profile?staff_id=<?php echo $staff_id ?>">
                            
                                    <div class="each-user-div animated zoomIn">
                                        <div class="each-user-div-in">
                                            <div class="img-div">
                                                <div class="pics-div">
                                                <?php if($picture!=''){
                                                ?>
                                                    <div class="pics-div"><img src="connection/uploaded_images/<?=$userdata['picture']?>"/></div>
                                                <?php 
                                            }else{
                                                ?>
                                                <div class="pics-div"><img src="images/profilepics.png"/></div> 
                                                <?php 
                                            }
                                            ?>                                   
                                            </div> 
                                            </div>
                                            
                                            <div class="text-div">
                                                <div class="text-info"><h4><?php echo "$firstname $middlename $lastname"?></h4></div>
                                                <hr>
                                                <br clear="all">
                                                <div class="text-info"><P><?php echo $email ?></P></div>
                                                <div class="text-info"><P><?php echo $phone_number ?></P></div>
                                                <div class="text-info user-status"><?php echo $staff_status ?></div>
                                                <br clear="all"/>
                                            </div>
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