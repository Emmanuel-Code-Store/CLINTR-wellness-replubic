<?php include '../connection/connection.php'?>
<?php include '../admin/connection/session.php'?>

<?php $action=$_GET['action'];//$_GET perform function on the URL?>

    

<?php 
//login code    

if  ($action=='login'){ //start check 1
    

    $query=mysqli_query($conn,"SELECT * FROM `staff_tab` WHERE email='$email' AND createpassword='$createpassword'") or die('Invalid Login Details!');
    $userlogin=mysqli_num_rows($query);

    if ($userlogin > 0) {
        $userdata=mysqli_fetch_array($query);
        $staff_id=$userdata['staff_id'];

        if ($createpassword==$staff_id) {
            ?>
            <script>
                window.parent(location="../reset_password?email=<?php echo $email ?>");
            </script>
                <?php
        }
        else{
        $query=mysqli_query($conn,"SELECT * FROM `staff_tab` WHERE staff_id='$staff_id' AND stf_status_id='ACT'") or die('Cannot Login!');
        $new_userlogin=mysqli_num_rows($query);
        
        if ($new_userlogin > 0) {

        $_SESSION['staff_id']= $staff_id;
        $staff_id=$_SESSION['staff_id'];
        $query=mysqli_query($conn, "UPDATE staff_tab SET last_login_date=NOW() WHERE staff_id='$staff_id'") or die('Cannot Update staff last login date!');
    ?> 
    <script>
        window.parent(location="../admin/");
    </script> 
<?php
        }
        else{
            ?>
        <script>
            alert('Staff Suspended!');
            window.parent(location="../");

        </script> 

<?php

        }
    }
    }else{
?>
        <script>
            alert('Invalid Login Details!');
            window.parent(location="../");

        </script> 

<?php
    }// end check 3
    }
?>







<?php 
//reset code1
if  ($action=='resetpassword1'){ //start check 1
    $query=mysqli_query($conn,"SELECT * FROM `staff_tab` WHERE email='$email'") or die('Cannot Check Email for Reset Password!');
    $userlogin=mysqli_num_rows($query);
    if ($userlogin>0){ //start check 2
    ?>
    <script>
        window.parent(location="../reset_password?email=<?php echo $email ?>"); 
    </script>
<?php
    }else {
?>
    <script>
        alert('Invalid Email');
        window.parent(location="../");
    </script>
<?php
}
}
?>



<?php 

//reset code2
if  ($action=='resetpassword2'){ //start check 1
    $email=$_GET['email'];

    $query=mysqli_query($conn,"SELECT staff_tab.otp FROM `staff_tab` WHERE email='$email'") or die('Cannot Check Email for Reset Password!');
    $userlogin=mysqli_fetch_array($query);
    $otp= $userlogin['otp'];
    
    if ($createpassword!=$confirmpassword){ //start check 2
    ?>
    <script>
       alert('Password not Match!');
       window.parent(location="../reset_password?email=<?php echo $email ?>");
    </script>    
<?php
    }else{ 
        if($otp==$otp_name){
    mysqli_query($conn,"UPDATE `staff_tab` SET `createpassword`='$createpassword' WHERE `email`='$email'") or die('Cannot Reset Password!');
    require_once ("../alert_tab_code.php")
?>
        <script>
            window.parent(location="../resetsuccess");
        </script>
<?php
        }
        else{
        ?>
    <script>
       alert('Incorrect OTP!');
       window.parent(location="../reset_password?email=<?php echo $email ?>");
    </script>    
<?php
        }
    }
    }
?>

