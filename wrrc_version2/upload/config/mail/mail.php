<?php 
$smtp_host=$host;
$smtp_username=$username;
$smtp_password=$password_val;
$smtp_port=465;
$sender_name=$fullname;

require 'mail/PHPMailer/PHPMailerAutoload.php';

$mail = new PHPMailer;
$mail->SMTPDebug = 0;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = $smtp_host;  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = $smtp_username;                 // SMTP username
$mail->Password = $smtp_password;                           // SMTP password
$mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = $smtp_port;                                    // TCP port to connect to

$mail->SMTPOptions = array(
'ssl' => array(
'verify_peer' => false,
'verify_peer_name' => false,
'allow_self_signed' => true
)
);
$mail->WordWrap = 50;   
$mail->isHTML(true);                                  // Set email format to HTML

?>




















<?php 

$reciever_name="Admin - Wellness Republic Resource Concept";	
$textarea=$textarea.'<br>('.$email.')';		  
$message='
<div style="width:70%; margin:auto; height:auto; min-width:300px;">
<div style="text-align:center">
<img src="cid:Admin" width="150px" height="150px" display:"inline-block" vertical-align:"top">
</div>
<div style="padding:15px; font-family:16px;">
<p>
Dear <strong >'.$reciever_name.'</strong>,<br>
'.$textarea.'
</p>
</div>
<div  style="min-height:30px;background:#333;text-align:left;color:#FFF;line-height:20px; padding:20px 10px 20px 50px;">
&copy; All Right Reserved.</div>
</div>
';

$send_to=$smtp_username;
$subject=$subject;

$mail->setFrom($smtp_username, $sender_name);
$mail->AddAddress($send_to, $reciever_name);

$mail->AddAddress("emmanuelodueso7@gmail.com", "Emmex Softwares Incoporation");

$mail->addReplyTo($email, $sender_name); // reply to the sender email

$mail->Subject = $subject;
$mail->addEmbeddedImage('mail/img/Admin.jpg', 'Admin');
$mail->Body = $message;
$mail->AltBody = strip_tags($message);

if(!$mail->send()){
	$check = 1;
	echo 'this email not sent';
}

?>


