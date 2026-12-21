<?php
include("xcrud/xcrud_config.php");
//function.php
class Functions
{
	public static $Connect;	
//	public static $ImagePath="http://pragmanxt.com/apps/Travellers_Bucket/uploads/";
	
	function __construct() {		
	   	self::$Connect = mysqli_connect(Xcrud_config::$dbhost,Xcrud_config::$dbuser,Xcrud_config::$dbpass,Xcrud_config::$dbname);
		if (!self::$Connect) 
		{
			echo "Error: Unable to connect to MySQL." . PHP_EOL;
			echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
			exit;
		}
		else
		{
			//echo "connection Success";			
		}		 
	}
	
	public static function insert_id($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return mysqli_insert_id(self::$Connect);
		}		
		return false;		
	}
	
	public static function insert($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return $Result;
		}		
		return false;		
	}
	
	public static function update_id($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return mysqli_insert_id(self::$Connect);
		}		
		return false;		
	}
	
	public static function update($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return $Result;
		}		
		return false;		
	}
	
	public static function delete($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return $Result;
		}		
		return false;		
	}
	public static function executeQuery($Query)
	{
		if($Result=mysqli_query(self::$Connect,$Query))
		{
			return true;
		}
		else
		{
			return false;
		}		
	}
		
	public static function select($Query)
	{
		if($Result = mysqli_query(self::$Connect,$Query))
		{
			return $Result;
		}
		else
		{
			return $Query;
		}
	}
	public static function smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo,$mailCC,$filePath)
	{		
		$mail = new \PHPMailer\PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPAuth = true; 
		$mail->SMTPSecure = 'ssl'; 
		$mail->SMTPKeepAlive = true;
		$mail->Mailer = "smtp";
		$mail->Host = $host;	
		$mail->Port = 465;  
		$mail->Username = $mailFrom;
		$mail->Password = $mailPassword;
		$mail->IsHTML(true);		
		$mail->SMTPDebug = 0; 
		$mail->From=$mailFrom;
		$mail->FromName=$mailFromName ;
		$mail->Sender=$mailFrom;
		$mail->AddReplyTo($mailFrom, $mailFromName);
		$mail->Subject = $mailSubject;
		$mail->Body = $message;
        if($filePath!="")
        {
		    $mail->AddAttachment($filePath);
        }
		$mail->AddAddress($mailTo);
		if($mailCC!="")
		{
          	$mail->AddCC($mailCC);
        }
		if(!$mail->Send())
		{						
			return false;
		}
		else
		{
			return true;
		}
	}	
}
?>