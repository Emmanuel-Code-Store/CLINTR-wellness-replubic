<?php
session_start();
$s_staff_id=$_SESSION['staff_id'];
    
?>


<?php 
    class push_admin_cls{

        function _duo_alert_query($conn, $alert_id, $alert_title_id, $alert_details, $s_staff_id, $post_id, $date_done){
            mysqli_query($conn, "INSERT INTO `alert_tab`(alert_id, alert_title_id, alert_details, staff_id, post_id, date_done) VALUES ('$alert_id','$alert_title_id','$alert_details','$s_staff_id','$post_id',$date_done)") or die ('Cannot Insert alert!');      
        }
        function _fetch_post_status($conn,$fetch_post_status_id){
            $s_query=mysqli_query($conn,"SELECT post_status_id,post_status_value FROM post_status_tab")or die ('cannot select post status!');
                while($s_sel=mysqli_fetch_array($s_query)){
                $post_status_id=$s_sel['post_status_id'];
                $post_status_value=$s_sel['post_status_value'];

                ?>
            <option value="<?php echo $post_status_id ?>" <?php if ($post_status_id==$fetch_post_status_id){ ?>style="display:none;" <?php }?> ><?php echo $post_status_value ?></option>   
        <?php 
        }   
        }
    function _fetch_status($conn){
        $s_query=mysqli_query($conn,"SELECT status_id,status_name FROM status_tab")or die ('cannot select status!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $status_id=$s_sel['status_id'];
            $status_name=$s_sel['status_name'];
            ?>
        <option value="<?php echo $status_id ?>"><?php echo $status_name ?></option>   
    <?php 
    }   
    }
  function _fetch_role($conn){
        $s_query=mysqli_query($conn,"SELECT role_id,role_name FROM adm_role_tab")or die ('cannot select role!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $role_id=$s_sel['role_id'];
            $role_name=$s_sel['role_name'];
            ?>
        <option value="<?php echo $role_id ?>"><?php echo $role_name ?></option>   
    <?php 
    }   
    }
    function _fetch_marital_status($conn){
        $s_query=mysqli_query($conn,"SELECT marital_status_id,marital_status_name FROM marital_status_tab")or die ('cannot select marital status!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $marital_status_id=$s_sel['marital_status_id'];
            $marital_status_name=$s_sel['marital_status_name'];
            ?>
        <option value="<?php echo $marital_status_id ?>"><?php echo $marital_status_name ?></option>   
    <?php 
    }   
    }
    function _fetch_gender($conn){
        $s_query=mysqli_query($conn,"SELECT gender_id,gender_name FROM gender_tab")or die ('cannot select gender!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $gender_id=$s_sel['gender_id'];
            $gender_name=$s_sel['gender_name'];
            ?>
        <option value="<?php echo $gender_id ?>"><?php echo $gender_name ?></option>   
    <?php 
    }   
    }
    function _fetch_offer_category($conn,$fetch_offer_category_id){
        $s_query=mysqli_query($conn,"SELECT offer_category_id,offer_category_name FROM offer_category_tab")or die ('cannot select offer category!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $offer_category_id=$s_sel['offer_category_id'];
            $offer_category_name=$s_sel['offer_category_name'];
            ?>
        <option value="<?php echo $offer_category_id ?>" <?php if ($offer_category_id==$fetch_offer_category_id){ ?>style="display:none;" <?php }?> ><?php echo $offer_category_name ?></option>   
    <?php 
    }   
    }


    function _fetch_product_category($conn,$fetch_product_category_id){
        $s_query=mysqli_query($conn,"SELECT product_category_id,product_category_name FROM product_category_tab")or die ('cannot select product category!');
            while($s_sel=mysqli_fetch_array($s_query)){
            $product_category_id=$s_sel['product_category_id'];
            $product_category_name=$s_sel['product_category_name'];
            ?>
        <option value="<?php echo $product_category_id ?>" <?php if ($product_category_id==$fetch_product_category_id){ ?>style="display:none;" <?php }?>><?php echo $product_category_name ?></option>   
    <?php 
    }   
    }    
    function _fetch_staff_details($conn,$s_staff_id){
        $user_record_query=mysqli_query($conn, "SELECT staff_tab.firstname, staff_tab.middlename, staff_tab.lastname, staff_tab.address, staff_tab.role_id,role_tab.role_name, staff_tab.stf_status_id, status_tab.status_name, staff_tab.email, staff_tab.phone_number, staff_tab.picture, staff_tab.date, staff_tab.last_login_date FROM role_tab,staff_tab,status_tab WHERE  role_tab.role_id=staff_tab.role_id AND status_tab.status_id=staff_tab.stf_status_id AND `staff_id` = '$s_staff_id'") or die ("Cannot select staff detail");
        $userdata= mysqli_fetch_array($user_record_query);
            
        $firstname=$userdata['firstname'];
        $middlename=$userdata['middlename'];
        $lastname=$userdata['lastname'];
        $address=$userdata['address'];       
        $religion=$userdata['religion'];
        $dob=$userdata['dob'];
        $phone_number=$userdata['phone_number'];
        $role_id=$userdata['role_id'];
        $role_name=$userdata['role_name'];
        $status_id=$userdata['status_id']; 
        $status_name=$userdata['status_name'];  
        $email=$userdata['email'];
        $picture=$userdata['picture'];
        $date=$userdata['date'];
        $last_login_date=$userdata['last_login_date'];

        return '[{"firstname":"'.$firstname.'","middlename":"'.$middlename.'","lastname":"'.$lastname.'","role_id":"'.$role_id.'","picture":"'.$picture.'","religion":"'.$religion.'","gender_name":"'.$gender_name.'","phone_number":"'.$phone_number.'","email":"'.$email.'","address":"'.$address.'","status_name":"'.$status_name.'","role_name":"'.$role_name.'","last_login_date":"'.$last_login_date.'","date":"'.$date.'"}]';  
  
    }
  
  }  
  $call_push_admin_cls= new push_admin_cls();
?>