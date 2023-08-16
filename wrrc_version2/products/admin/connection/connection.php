
<?php
error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED ^ E_WARNING);
header("Access-Control-Allow-Origin"); // to call API   

    //database configuration
    $main_server= "localhost";
    $server_username = "root";
    $server_password="";


    //create connection
    $conn = mysqli_connect($main_server, $server_username, $server_password) or die("Connection Error");
    mysqli_select_db($conn, "privateEcommercedb");
?>
  

  <?php
 //variable declaration
 $email=trim($_POST['email']);
$otp_name=trim($_POST['otp_name']);
$createpassword=trim($_POST['createpassword']);
$confirmpassword=trim($_POST['confirmpassword']);
?>