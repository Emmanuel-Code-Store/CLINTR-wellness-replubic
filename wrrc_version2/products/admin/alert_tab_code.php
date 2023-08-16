<?php
    switch ($action){
    case "resetpassword2":
	$alert_query=mysqli_query($conn, "SELECT * FROM staff_tab WHERE staff_tab.email='$email'") or die('Cannot select alert!');
    $alert_details=mysqli_fetch_array($alert_query);

    $staff_id=$alert_details['staff_id'];
	$firstname=$alert_details['firstname'];
    $middlename=$alert_details['middlename'];
    $lastname=$alert_details['lastname'];
    $role=$alert_details['role'];

	$date_time= date('ymdhis');

    $alert_id='ALT_'.$date_time;
    $alert_details='Reset Password'.' '.'Done By'.' '.$firstname .$middlename .$lastname.' '.'('.$role.')';
	
	mysqli_query($conn, "INSERT INTO `alert_tab`(alert_id, alert_title_id,alert_details,staff_id, date_done) VALUES ('$alert_id','ALT1', '$alert_details','$staff_id',NOW())") or die ('Cannot Insert alert!');      
    break;
}
?>