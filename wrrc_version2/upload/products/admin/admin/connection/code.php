<?php include '../connection/connection.php'?>
<?php include '../connection/session.php'?>

<?php $action=$_GET['action'];//$_GET perform function on the URL?>


<?php 

//registration code
if  ($action=='post_insert'){ //start check 1
  
    $counter_id='currnt';

    $filename1=$_FILES['uploadfile1']['name'];
    $filename2=$_FILES['uploadfile2']['name'];
    $filename3=$_FILES['uploadfile3']['name'];
    $filename4=$_FILES['uploadfile4']['name'];

    if($filename1 !='' || $filename2 !='' || $filename3 !='' || $filename4 !=''){
        $datetime=date("Ymdhis");	
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
            
        $filename1=$_FILES['uploadfile1']['name'];
        $filename2=$_FILES['uploadfile2']['name'];
        $filename3=$_FILES['uploadfile3']['name'];
        $filename4=$_FILES['uploadfile4']['name'];
        $extension1 = pathinfo($_FILES['uploadfile1']['name'], PATHINFO_EXTENSION);
        $extension2 = pathinfo($_FILES['uploadfile2']['name'], PATHINFO_EXTENSION);
       $extension3 = pathinfo($_FILES['uploadfile3']['name'], PATHINFO_EXTENSION);
       $extension4 = pathinfo($_FILES['uploadfile4']['name'], PATHINFO_EXTENSION);
          
    $counter_id_query=mysqli_query($conn, "SELECT counter_value+1 AS counter_value FROM counter_tab WHERE counter_id='$counter_id' FOR UPDATE") or die ('Cannot count value!');
    $counter_id_fetch=mysqli_fetch_array($counter_id_query);

    $counter_value=$counter_id_fetch['counter_value'];

    $post_id_time= date('y/');
    $post_const_id='simao_groups/POST_INSERT/';
    $post_id=$post_const_id.$post_id_time.$counter_value;
   
                        //include 'subcribers_mail/mail.php'
                        ?>
                        <?php
    mysqli_query($conn, "UPDATE counter_tab SET counter_value='$counter_value' WHERE counter_id='$counter_id'");     
                
  
    $datetime=date("Ymdhis");


        if (in_array($extension1, $allowedExts)){				  
            $filename1 = $datetime.'_'.$filename1;
  
            move_uploaded_file($_FILES["uploadfile1"]["tmp_name"],"post_images/" .$filename1);
              }

        if (in_array($extension2, $allowedExts)){                 
            $filename2 = $datetime.'_'.$filename2;
  
            move_uploaded_file($_FILES["uploadfile2"]["tmp_name"],"post_images/" .$filename2);
              }

        if (in_array($extension3, $allowedExts)){                 
            $filename3 = $datetime.'_'.$filename3;
  
            move_uploaded_file($_FILES["uploadfile3"]["tmp_name"],"post_images/" .$filename3);
              }

        if (in_array($extension4, $allowedExts)){                 
            $filename4 = $datetime.'_'.$filename4;
  
            move_uploaded_file($_FILES["uploadfile4"]["tmp_name"],"post_images/" .$filename4);
              }

    mysqli_query($conn,"INSERT INTO `post_tab`(`post_id`, `post_title`,`post_product_address`, `post_content`, `quantity`, `real_price`, `product_category_id`, `offer_category_id`,  `post_pics1`, `post_pics2`, `post_pics3`, `post_pics4`, `post_status_id`, `post_date`) VALUES 
    ('$post_id','$post_title','$post_product_address','$post_content','$quantity','$price','$product_category_id','$offer_category_id','$filename1','$filename2','$filename3','$filename4', '$post_status_id', NOW())") or die ('post error');
    require_once ("../alert_tab_code.php");
?>
    <script>
        window.parent(location="../registration-successful");
    </script>
<?php
    }

}


?>

<?php
//update code
if  ($action=='post_update'){ //start check 1
 
    $filename1=$_FILES['uploadfile1']['name'];
    $filename2=$_FILES['uploadfile2']['name'];
    $filename3=$_FILES['uploadfile3']['name'];
    $filename4=$_FILES['uploadfile4']['name'];

    if($filename1 !=''){
        $datetime=date("Ymdhis");   
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
            
        $filename1=$_FILES['uploadfile1']['name'];
        $extension1 = pathinfo($_FILES['uploadfile1']['name'], PATHINFO_EXTENSION);
          
                        //include 'subcribers_mail/mail.php'
                        ?>
                        <?php

        if (in_array($extension1, $allowedExts)){                 
            $filename1 = $datetime.'_'.$filename1;
  
            move_uploaded_file($_FILES["uploadfile1"]["tmp_name"],"post_images/" .$filename1);
              }
        
    mysqli_query($conn,"UPDATE `post_tab` SET  `post_title`='$post_title', `post_product_address`='$post_product_address',`post_content`='$post_content', `quantity`='$quantity', `real_price`='$price',`offer_category_id`='$offer_category_id',`product_category_id`='$product_category_id',  `post_pics1`='$filename1', `post_status_id`='$post_status_id' WHERE post_id='$post_id'")  or die ('post error');
}

if($filename1 =='' || $filename2 =='' || $filename3 =='' || $filename4 ==''){

    mysqli_query($conn,"UPDATE `post_tab` SET  `post_title`='$post_title',`post_product_address`='$post_product_address', `post_content`='$post_content', `quantity`='$quantity', `real_price`='$price', `offer_category_id`='$offer_category_id',`product_category_id`='$product_category_id', `post_status_id`='$post_status_id' WHERE post_id='$post_id'")  or die ('post error');
}

    if($filename2 !=''){
        $datetime=date("Ymdhis");   
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
            
        $filename2=$_FILES['uploadfile2']['name'];
        $extension2 = pathinfo($_FILES['uploadfile2']['name'], PATHINFO_EXTENSION);
          
                        //include 'subcribers_mail/mail.php'
                        ?>
                        <?php

        if (in_array($extension2, $allowedExts)){                 
            $filename2 = $datetime.'_'.$filename2;
  
            move_uploaded_file($_FILES["uploadfile2"]["tmp_name"],"post_images/" .$filename2);
              }

    mysqli_query($conn,"UPDATE `post_tab` SET  `post_title`='$post_title',`post_product_address`='$post_product_address', `post_content`='$post_content', `quantity`='$quantity', `real_price`='$price', `offer_category_id`='$offer_category_id',`product_category_id`='$product_category_id', `post_pics2`='$filename2', `post_status_id`='$post_status_id' WHERE post_id='$post_id'")  or die ('post error');
}
    if($filename3 !=''){
        $datetime=date("Ymdhis");   
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
            
        $filename3=$_FILES['uploadfile2']['name'];
        $extension3 = pathinfo($_FILES['uploadfile3']['name'], PATHINFO_EXTENSION);
          
                        //include 'subcribers_mail/mail.php'
                        ?>
                        <?php

        if (in_array($extension3, $allowedExts)){                 
            $filename3 = $datetime.'_'.$filename3;
  
            move_uploaded_file($_FILES["uploadfile3"]["tmp_name"],"post_images/" .$filename3);
              }

    mysqli_query($conn,"UPDATE `post_tab` SET  `post_title`='$post_title',`post_product_address`='$post_product_address', `post_content`='$post_content', `quantity`='$quantity', `real_price`='$price', `offer_category_id`='$offer_category_id',`product_category_id`='$product_category_id', `post_pics2`='$filename3', `post_status_id`='$post_status_id' WHERE post_id='$post_id'")  or die ('post error');
}
    if($filename4 !=''){
        $datetime=date("Ymdhis");   
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
            
        $filename4=$_FILES['uploadfile4']['name'];
        $extension4 = pathinfo($_FILES['uploadfile4']['name'], PATHINFO_EXTENSION);
          
                        //include 'subcribers_mail/mail.php'
                        ?>
                        <?php

        if (in_array($extension4, $allowedExts)){                 
            $filename4 = $datetime.'_'.$filename4;
  
            move_uploaded_file($_FILES["uploadfile4"]["tmp_name"],"post_images/" .$filename2);
              }

    mysqli_query($conn,"UPDATE `post_tab` SET  `post_title`='$post_title',`post_product_address`='$post_product_address', `post_content`='$post_content', `quantity`='$quantity', `real_price`='$price', `offer_category_id`='$offer_category_id',`product_category_id`='$product_category_id', `post_pics2`='$filename4', `post_status_id`='$post_status_id' WHERE post_id='$post_id'")  or die ('post error');
}

    require_once ("../alert_tab_code.php");

?>
    <script>
        window.parent(location="../update-successful");
    </script>
<?php
    }
?>


<?php
//registration code
if  ($action=='post_delete'){ //start check 1
 $post_id=$_GET['post_id'];
    mysqli_query($conn,"DELETE FROM post_tab WHERE post_id='$post_id'")  or die ('post error');
    require_once ("../alert_tab_code.php");

?>
    <script>
        window.parent(location="../delete-successful");
    </script>
<?php
    

}

?>

<?php
//update code3 

if($action=='admin_update'){ 
   
        $stud_image = $_POST['del_stud_image'];
        $filename1 = $_FILES["uploadfile1"]["name"];
        
    if($filename1 !=''){
        $datetime=date("Ymdhis");	
        $allowedExts = array("jpg", "jpeg", "JPEG", "JPG", "gif", "png");
        $filename1=$_FILES['uploadfile1']['name'];
        $extension1 = pathinfo($_FILES['uploadfile1']['name'], PATHINFO_EXTENSION);
            if (in_array($extension1, $allowedExts)){				  
          $filename1 = $datetime.'_'.$filename1;

          unlink("uploaded_images/".$stud_image); 
          move_uploaded_file($_FILES["uploadfile1"]["tmp_name"],"uploaded_images/" .$filename1);

        $user_record_query=mysqli_query($conn," UPDATE `staff_tab` SET `firstname`='$firstname',`middlename`='$middlename',
        `lastname`='$lastname',`address`='$address',`email`='$email',`phone_number`='$phone_number',`picture`='$filename1' WHERE `staff_id`='$s_staff_id'") or die('Cannot Update Staff Profile!');

            }
        }
        else
        {  
            
    $user_record_query=mysqli_query($conn," UPDATE `staff_tab` SET `firstname`='$firstname',`middlename`='$middlename',
    `lastname`='$lastname',`address`='$address',
    `email`='$email',`phone_number`='$phone_number' WHERE `staff_id`='$s_staff_id'") or die('Cannot Update Staff Profile!');
        }
        if($user_record_query){
            require_once ("../alert_tab_code.php")
?>
        <script>
            window.parent(location="../update-successful");
        </script>
        <?php
        } else{
            ?>
            <script>
            window.parent(location="../update-failed");
        </script>
        <?php
        }
        
    }
    ?>



<?php
//session-destroy
if ($action=='logout'){
    session_destroy();
    
 ?>
    <script>
                window.parent(location="../logout");
    </script>
<?php
}
?> 
