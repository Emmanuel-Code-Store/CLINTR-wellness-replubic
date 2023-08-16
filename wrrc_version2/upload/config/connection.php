<?php
    //to update to latest php version
    
error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED ^ E_WARNING);
header("Access-Control-Allow-Origin"); // to call API   
    

    //database configuration
    $room ="localhost";
    $wardrobe_name ="root";
    $lock_key ="";

    //create connection
    $conn= mysqli_connect($room, $wardrobe_name, $lock_key) or die(mysqli_error()); //connection unit
    mysqli_select_db($conn, "wrrc");// database name

?>
