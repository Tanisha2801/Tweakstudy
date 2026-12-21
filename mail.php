<?php
error_reporting(0);
ob_start();
require_once __DIR__ . '/config_load.php';
    require_once __DIR__ . '/mail_lib.php'; //library added in download source.

	$host='tweakstudy.com';
	$mailFromName='Tweak Study';
	$mailFrom=MAIL_FROM;
	$mailPassword=MAIL_PASSWORD;
	$mailSubject=urldecode($_REQUEST['name']);  //urldecode($_REQUEST['name']);
	$message=urldecode($_REQUEST['msg']);
	$mailTo='support@tweakstudy.com';

	$type=$_REQUEST['type'];
	
	if($type=='feedback')
	{ 	
   	   // smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo,"","");
   		$feedback=  smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo,"","");
		 if ($feedback == 1)
		{
			header("location:feedback.php?msg=success");	
		}
	}
	else if($type=='contact')
	{
		$contact=smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo);
		 if ($contact == 1)
		{
		header("location:contactus.php?msg=contact");	
		}
	}
	else if($type=='forget')
	{
		$mailTo= urldecode($_REQUEST['email']);
		$pass=smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo);
		if($pass == 1)
		{
			
			header("location:forgot_pass.php?msg=pass");
		}
	}
     
	
     
function smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo)
{		
		$mail = new \PHPMailer\PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPAuth = true; 
		$mail->SMTPSecure = 'ssl'; 
		$mail->SMTPKeepAlive = true;
		$mail->Mailer = "smtp";
		$mail->Host =$host;	
		$mail->Port = 465;  
		$mail->Username = $mailFrom;
		$mail->Password = $mailPassword;
		$mail->IsHTML(true);		
		$mail->SMTPDebug = 0; 
		$mail->From=$mailFrom;
		$mail->FromName=$mailFromName;
		$mail->Sender=$mailFrom;
		$mail->AddReplyTo($mailFrom, $mailFromName);
		$mail->Subject = $mailSubject." Tweak Study";
		$mail->Body = $message;

		$mail->AddAddress($mailTo);
		
                
		if(!$mail->Send())
		{						
			return false;
		}
		else
		{
			return true;
		}
}
  
?>