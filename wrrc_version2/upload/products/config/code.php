<?php include './connection.php'?>

<?php $action=$_GET['action'];//$_GET perform function on the URL?>


<?php 

//subscription code
// if  ($action=='mem_subscribe_check'){ 
  
$subcribe_email=trim($_POST['subcribe_email']);
    mysqli_query($conn,"INSERT INTO `subscribertab`(`subcriberEmail`, `datedone`) VALUES ('$subcribe_email',NOW())") or die ('post error');
 $check=0;
 echo json_encode(array("check" => $check)); 
    
				
// }


?>
