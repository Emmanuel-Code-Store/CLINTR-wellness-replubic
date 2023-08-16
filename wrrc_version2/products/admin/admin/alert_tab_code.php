<?php
switch ($action){
	case "post_insert":
		$get_staff_details =$call_push_admin_cls-> _fetch_staff_details($conn,$s_staff_id);
        $staff_fetch_array = json_decode($get_staff_details, true);
        $firstname= $staff_fetch_array[0]['firstname'];
        $middlename= $staff_fetch_array[0]['middlename'];
        $lastname= $staff_fetch_array[0]['lastname'];
        $role_name= $staff_fetch_array[0]['role_name'];

		$date_time= date('ymdhis');
	
		$alert_id='ALT_'.$date_time;
		$alert_details='('.$post_id.')'.' was uploaded By '.$firstname.' '.$middlename.' '.$lastname.' ('.$role_name.') ';
		$call_push_admin_cls -> _duo_alert_query($conn, $alert_id, 'ALT2', $alert_details, $s_staff_id, $post_id, 'NOW()');
	break;
	case "post_update":
		$get_staff_details =$call_push_admin_cls-> _fetch_staff_details($conn,$s_staff_id);
        $staff_fetch_array = json_decode($get_staff_details, true);
        $firstname= $staff_fetch_array[0]['firstname'];
        $middlename= $staff_fetch_array[0]['middlename'];
        $lastname= $staff_fetch_array[0]['lastname'];
        $role_name= $staff_fetch_array[0]['role_name'];

	
		$date_time= date('ymdhis');
	
		$alert_id='ALT_'.$date_time;
		$alert_details=' ('.$post_id.') Post was Updated By '.$firstname.' '.$middlename.' '.$lastname.' ('.$role_name.')';
		$call_push_admin_cls -> _duo_alert_query($conn, $alert_id, 'ALT3', $alert_details, $s_staff_id, $post_id, 'NOW()');
		
	break;
	

	case "post_delete":
		$get_staff_details =$call_push_admin_cls-> _fetch_staff_details($conn,$s_staff_id);
        $staff_fetch_array = json_decode($get_staff_details, true);
        $firstname= $staff_fetch_array[0]['firstname'];
        $middlename= $staff_fetch_array[0]['middlename'];
        $lastname= $staff_fetch_array[0]['lastname'];
        $role_name= $staff_fetch_array[0]['role_name'];

		$date_time= date('ymdhis');
	
		$alert_id='ALT_'.$date_time;
		$alert_details='This '.$post_id.' was deleted by '.$firstname.' '.$middlename.' '.$lastname.' ('.$role_name.')';
		$call_push_admin_cls -> _duo_alert_query($conn, $alert_id, 'ALT4', $alert_details, $s_staff_id,$post_id,'NOW()');
	break;

	case "admin_update":
		$get_staff_details =$call_push_admin_cls-> _fetch_staff_details($conn,$s_staff_id);
        $staff_fetch_array = json_decode($get_staff_details, true);
        $firstname= $staff_fetch_array[0]['firstname'];
        $middlename= $staff_fetch_array[0]['middlename'];
        $lastname= $staff_fetch_array[0]['lastname'];
        $role_name= $staff_fetch_array[0]['role_name'];
	
		$date_time= date('ymdhis');
	
		$alert_id='ALT_'.$date_time;
		$alert_details='('.$s_staff_id.') Profile was Updated '.' By '.$firstname.' '.$middlename.' '.$lastname.' ('.$role_name.')';
		$call_push_admin_cls -> _duo_alert_query($conn, $alert_id, 'ALT5', $alert_details, $s_staff_id, $post_id, 'NOW()');
	break;
	
}
?>