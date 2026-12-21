<?php
include("../db_connect.php");
$db=new DB_Connect();
if($_POST)
{
require('constant.php');
    
    $fname      = filter_var($_POST["fname"], FILTER_SANITIZE_STRING);
    $lname      = filter_var($_POST["lname"], FILTER_SANITIZE_STRING);
    $email     = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $mno     = filter_var($_POST["mno"], FILTER_SANITIZE_STRING);
    $cname   = filter_var($_POST["cname"], FILTER_SANITIZE_STRING);
    $uname   = filter_var($_POST["uname"], FILTER_SANITIZE_STRING);
    $b_date   = filter_var($_POST["b_date"], FILTER_SANITIZE_STRING);
    $pass   = filter_var($_POST["pass"], FILTER_SANITIZE_STRING);
    $gender   = filter_var(($_POST["gm"])?$_POST["gm"]:$_POST["gf"], FILTER_SANITIZE_STRING);
    $fileToUpload  = filter_var($_POST["fileToUpload"], FILTER_SANITIZE_STRING);
    $ip=getUserIpAddr();
    $type ="site -".$ip;
    require_once __DIR__ . '/../upload_check.php';
    $filename = ts_safe_name($uname, 'user');
    $FileN = $_FILES["fileToUpload"]["name"] ?? '';
    $target_dir = "uploads/profilePics/";
    $imageFileType = '';
    if($FileN != '')
    {
        $imageFileType = ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? '');
        if(!$imageFileType) {
            die(json_encode(array('type'=>'error', 'text' => 'Picture must be a JPG, PNG, GIF or WEBP up to 2 MB.')));
        }
    }
    $FileNameReal = $filename.".".$imageFileType;
    $target_file = $target_dir.$filename.".".$imageFileType;
    if(empty($fname)) {
		$empty[] = "<b>First Name</b>";
	}
     if(empty($lname)) {
         $empty[] = "<b>Last Name</b>";
     }
      if(empty($mno)) {
          $empty[] = "<b>contact Number</b>";
      }
      if(empty($cname)) {
     $empty[] = "<b>College Name</b>";
    }

	if(empty($email)) {
		$empty[] = "<b>Email</b>";
	}
	if(empty($uname)) {
		$empty[] = "<b>User Name</b>";
	}
	if(empty($b_date)) {
        $empty[] = "<b>Date of birth</b>";
    }
	if(empty($pass)) {
        $empty[] = "<b>Password</b>";
    }

	
	if(!empty($empty)) {
		$output = json_encode(array('type'=>'error', 'text' => implode(", ",$empty) . ' Required!'));
        die($output);
	}	
	
	if(!filter_var($email, FILTER_VALIDATE_EMAIL)){ //email validation
	    $output = json_encode(array('type'=>'error', 'text' => '<b>'.$email.'</b> is an invalid Email, please correct it.'));
		die($output);
	}
	
	//reCAPTCHA validation
	if (isset($_POST['g-recaptcha-response'])) {
		
		require('component/recaptcha/src/autoload.php');		
		
		$recaptcha = new \ReCaptcha\ReCaptcha(SECRET_KEY, new \ReCaptcha\RequestMethod\SocketPost());

		$resp = $recaptcha->verify($_POST['g-recaptcha-response'], $_SERVER['REMOTE_ADDR']);

		  if (!$resp->isSuccess()) {
				$output = json_encode(array('type'=>'error', 'text' => '<b>Captcha</b> Validation Required!'));
				die($output);				
		  }	
	}
	if($FileN == '')
    {
        $str="INSERT INTO reg(`fname`,`lname`,`userid`,`password`,`dob`,`email`,`clg_name`,`contact_no`,`device_id`, `warning_count`, `status`,`gender`,`confirmed`,`type`) VALUES ('".$fname."','".$lname."','".$uname."','".$pass."','".$b_date."','".$email."','".$cname."','".$mno."','','0', 'unblock','".$gender."','yes','".$type."')";

        if($db->insert($str))
        {
         //   header("location:index.php?msg=reg");
        }
        else
        {
        //    header("location:register.php?msg=fail");
        }
    }
    else
    {
        if (!file_exists($target_file))
        {

            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
            {


                $str="INSERT INTO reg(`fname`,`lname`,`userid`,`password`,`dob`,`email`,`clg_name`,`contact_no`,`image`,`device_id`, `warning_count`, `status`,`gender`,`confirmed`,`type`) VALUES ('".$fname."','".$lname."','".$uname."','".$pass."','".$b_date."','".$email."','".$cname."','".$mno."','".$FileNameReal."','','0', 'unblock','".$gender."','yes','".$type."')";

                if($db->insert($str))
                {
                 //   header("location:index.php?msg=reg");
                }
                else
                {

                    unlink($target_file);

                 //   header("location:register.php");

                }
            }
        }
        else
        {

            unlink($target_file);

          // header("location:register.php");

        }
    }
    echo $str;

/*
	if (mail($toEmail, "Contact Mail", $mailBody, $mailHeaders)) {
	    $output = json_encode(array('type'=>'message', 'text' => 'Hi '.$user_name .', thank you for the comments. We will get back to you shortly.'));
	    die($output);
	} else {
	    $output = json_encode(array('type'=>'error', 'text' => 'Unable to send email, please contact'.SENDER_EMAIL));
	    die($output);
	}*/
}


function getUserIpAddr(){
    if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }else{
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>