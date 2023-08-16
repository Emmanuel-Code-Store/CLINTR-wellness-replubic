

<?php

$staff_record_query=mysqli_query($conn, "SELECT * FROM staff_tab WHERE staff_tab.staff_id = '$s_staff_id'") or die ("Cannot Select Admin Login details!");

$userdata= mysqli_fetch_array($staff_record_query); 
$staff_id=$userdata['staff_id'];
$stf_status_id=$userdata['stf_status_id'];
$stf_role_id=$userdata['role_id'];


if($staff_id==''||$stf_status_id=='SUSP'||$stf_role_id!='adm'){

    session_destroy();
    ?>
    <script>
        window.parent(location="../");
</script>
        <?php
}
else{
						
        $get_staff_details =$call_push_admin_cls-> _fetch_staff_details($conn,$s_staff_id);
        $staff_fetch_array = json_decode($get_staff_details, true);
        $firstname= $staff_fetch_array[0]['firstname'];
        $middlename= $staff_fetch_array[0]['middlename'];
        $lastname= $staff_fetch_array[0]['lastname'];
        $religion= $staff_fetch_array[0]['religion'];
        $phone_number= $staff_fetch_array[0]['phone_number'];
        $email= $staff_fetch_array[0]['email'];
        $address= $staff_fetch_array[0]['address'];
        $status_id= $staff_fetch_array[0]['status_id'];
        $status_name= $staff_fetch_array[0]['status_name'];
        $role_id= $staff_fetch_array[0]['role_id'];
        $role_name= $staff_fetch_array[0]['role_name'];
        $last_login_date= $staff_fetch_array[0]['last_login_date'];
        $picture= $staff_fetch_array[0]['picture'];
        $date= $staff_fetch_array[0]['date'];

}
?>