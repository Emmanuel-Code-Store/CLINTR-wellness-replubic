<?php 
require_once('connection.php');
require_once('session.php');

$action = $_POST['action'];?>


<?php 
if ($action=='email_check') {// for user login
				
	
	$s_query=mysqli_query($conn,"SELECT host, username, password_val FROM pad_name ")or die (mysqli_error($conn));
        $s_sel=mysqli_fetch_array($s_query);
        $host=$s_sel['host'];
        $username=$s_sel['username'];
        $password_val=$s_sel['password_val'];
    
             $check=2;
                        
	$fullname=str_replace("'", "\'",trim(ucwords(strtolower($_POST['fullname']))));
	$email=str_replace("'", "\'",trim(ucwords(strtolower($_POST['email']))));
	$subject="Website Visitor - (Wellness Republic Resource Concept)";
	$textarea=str_replace("'", "\'",trim(ucwords(strtolower($_POST['textarea']))));

  include 'mail/mail.php';
  
   echo json_encode(array("check" => $check)); 
    
				
}				              
?>
