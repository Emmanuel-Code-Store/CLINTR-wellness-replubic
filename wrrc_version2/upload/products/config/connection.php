
<?php
error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED ^ E_WARNING);
header("Access-Control-Allow-Origin"); // to call API   

    //database configuration
    $main_server= "localhost";
    $server_username = "root";
    $server_password="";


    //create connection
    $conn = mysqli_connect($main_server, $server_username, $server_password) or die("Connection Error");
    mysqli_select_db($conn, "privateecommercedb");
?>
  
