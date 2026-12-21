<?php
require_once __DIR__ . '/../config_load.php';
    require_once __DIR__ . '/../mail_lib.php'; //library added in download source.
error_reporting(E_ALL);
    $msg  = 'Hello World';
    $subj = 'hello';
    $to   = 'info@tweakstudy.com';
    $from = 'info@tweakstudy.com';
    $name = 'test';

    echo smtpmailer($to,$from, $name ,$subj, $msg);
    
    function smtpmailer($to, $from, $from_name, $subject, $body)
    {
        global $error;
        $mail = new \PHPMailer\PHPMailer\PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true; 
        
		
        //$mail->SMTPSecure = 'ssl'; 
			$mail->SMTPKeepAlive = true;
			$mail->Mailer = "smtp";
			$mail->SMTPAuth = true;   
            $mail->Host = 'localhost';
            $mail->Port = 25 ;  
            $mail->Username = 'info@tweakstudy.com';  
            $mail->Password = MAIL_PASSWORD;   
        
      
        $mail->IsHTML(true);		
		$mail->SMTPDebug = 0; 
        $mail->From="info@tweakstudy.com";
        $mail->FromName="test";
        $mail->Sender=$from; // indicates ReturnPath header
        $mail->AddReplyTo('info@tweakstudy.com', $from_name); // indicates ReplyTo headers

        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AddAddress($to);
        if(!$mail->Send())
        {			
            $error = 'Mail error: '.$mail->ErrorInfo;
			echo $error;
            return true;
        }
        else
        {
            $error = 'Message sent!';
			echo $error;
            return false;
        }
    }
?>