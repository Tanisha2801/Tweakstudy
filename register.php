<?php
include("header.php");
require('captcha/constant.php');
$urldata=$_SERVER["REQUEST_URI"];
$url=isset($urldata)?explode('?',$urldata):"";
$backurl=isset($_COOKIE["logback"])?($_COOKIE["logback"] ?? ''):"";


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
//if (isset($_REQUEST["submit_reg"]) && ($_REQUEST["submit_reg"] ?? '')<>"")
require_once __DIR__ . '/captcha_verify.php';
$is_post = (($_SERVER['REQUEST_METHOD'] ?? '')==='POST');
// the captcha is verified with Google on the server; a cookie or form field can not replace it
$captcha_passed = $is_post && ts_recaptcha_ok();
if ($is_post && ($_POST['mode'] ?? '')==='insert' && !$captcha_passed)
{
	header("location:register.php?msg=captcha");
	exit;
}
if ($captcha_passed)
{
	
	$mode=($_REQUEST["mode"] ?? '');
	$fname= str_replace('\'','*',($_REQUEST["fname"] ?? ''));
	$lname= str_replace('\'','*',($_REQUEST["lname"] ?? ''));
	$uname= str_replace('\'','*',($_REQUEST["uname"] ?? ''));
	$pass = str_replace('\'','*',($_REQUEST["pass"] ?? ''));
	$dob = ($_REQUEST["b_date"] ?? '');
	$email = ($_REQUEST["email"] ?? '');
	$cname = ($_REQUEST["cname"] ?? '');
//	$other = ($_REQUEST["other"] ?? '');
	$mno = ($_REQUEST["mno"] ?? '');
	$gender = ($_REQUEST["gender"] ?? '');
	
	require_once __DIR__ . '/upload_check.php';
	$filename= ts_safe_name($_REQUEST["uname"] ?? '', 'user');
	$FileN = $_FILES["fileToUpload"]["name"] ?? '';
	$target_dir = "uploads/profilePics/";
	$imageFileType = '';
	if($FileN != '')
	{
		// judge the file by its real content, not its name
		$imageFileType = ts_upload_image($_FILES["fileToUpload"]["tmp_name"] ?? '');
		if(!$imageFileType)
		{
			unset($_COOKIE['captcha_check']);
			setcookie('captcha_check', '', time() - 3600, '/');
			header("location:register.php?msg=badfile");
			exit;
		}
	}
	$FileNameReal = $filename.".".$imageFileType;
	$target_file = $target_dir.$filename.".".$imageFileType;
	//echo $target_file."";
    $ip=getUserIpAddr();
    $type ="site -".$ip;

	$uploadOk = 1;
	$existOk=0;
	$upld=0;	
		

	$d_id="";
	if($mode=='insert')
	{
		if($FileN == '')
		{
			$str="INSERT INTO reg(`fname`,`lname`,`userid`,`password`,`dob`,`email`,`clg_name`,`contact_no`,`image`,`device_id`, `warning_count`, `status`,`gender`,`confirmed`,`type`) VALUES ('".htmlentities($fname)."','".htmlentities($lname)."','".htmlentities($uname)."','".htmlentities($pass)."','".htmlentities($dob)."','".htmlentities($email)."','".htmlentities($cname)."','".htmlentities($mno)."','','".htmlentities($d_id)."','0', 'unblock','".htmlentities($gender)."','yes','".htmlentities($type)."')";	
			
			if($db->insert($str))
					{
					    
unset($_COOKIE['captcha_check']);
    setcookie('captcha_check', '', time() - 3600, '/'); 
					    
						header("location:index.php?msg=reg");
					}
					else
					{
					    
unset($_COOKIE['captcha_check']);
    setcookie('captcha_check', '', time() - 3600, '/'); 
						header("location:register.php?msg=regfail");
					}
		}
		else
		{
			if (!file_exists($target_file)) 
			{

				if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
				{

					
					$str="INSERT INTO reg(`fname`,`lname`,`userid`,`password`,`dob`,`email`,`clg_name`,`contact_no`,`image`,`device_id`, `warning_count`, `status`,`gender`,`confirmed`,`type`) VALUES ('".htmlentities($fname)."','".htmlentities($lname)."','".htmlentities($uname)."','".htmlentities($pass)."','".htmlentities($dob)."','".htmlentities($email)."','".($cname)."','".htmlentities($mno)."','".htmlentities($FileNameReal)."','".htmlentities($d_id)."','0', 'unblock','".htmlentities($gender)."','yes','".htmlentities($type)."')";				
			
					if($db->insert($str))
					{

unset($_COOKIE['captcha_check']);
    setcookie('captcha_check', '', time() - 3600, '/'); 
						
						header("location:index.php?msg=reg");
					}
					else
					{
					    
unset($_COOKIE['captcha_check']);
    setcookie('captcha_check', '', time() - 3600, '/'); 
						
						unlink($target_file);

						header("location:register.php?msg=regfail");
						
					}
				}
		}
		else
		{
		    
unset($_COOKIE['captcha_check']);
    setcookie('captcha_check', '', time() - 3600, '/'); 
			
			unlink($target_file);

			header("location:register.php?msg=regfail");
			
			
		//	header("location:tempcon.php?msg2=ex");	
		}
	}
}

}
?>

<!--<script src='https://www.google.com/recaptcha/api.js'></script>-->
<script src='https://www.google.com/recaptcha/api.js'></script>
<script src="lib/jquery.min.js"></script>
    <script src="lib/jquery.timepicker.js"></script>

    <script src="lib/bootstrap-datepicker.js"></script>
   <link rel="stylesheet" type="text/css" href="lib/bootstrap-datepicker.standalone.css" />

   <script src="lib/moment.min.js"></script>
    <script src="lib/site.js"></script>

    <script src="dist/datepair.js"></script>
    <script src="dist/jquery.datepair.js"></script>
  <!-- REGISTER -->
                       <div class="dima-main">
                             
                                 <section class="title_container start-style">
                                        <div class="page-section-content overflow-hidden">
                                            <div class="container page-section ">
                                           <!--     <h2 class="uppercase text-start"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>
                    -->
                      <h2 data-animate="fadeInDown" data-delay="0"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>                           
                                               <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                                    <span><a data-animated-link="fadeOut" href="index.php" title="" class="trail-begin">Home</a>
                                                    </span>
                                                    <span class="sep">\</span>
                                                    <span><a data-animated-link="fadeOut" href="#" title="Shortcodes">Register</a>
                                                    </span>
                                               </div>
                                            </div>
                                        </div>
                                    </section>        
<section class="section ">
                    <div class="page-section-content overflow-hidden">
                    <div style="width:100%;margin:1%">                   
				<div style="width:300px;height:650px;    float: left;">
                                <!-- SHARE WIDGET -->
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

                                            <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                                <!--! SHARE WIDGET -->
                                </div>
                                
                                     <div class=" ok-md-6 ok-xsd-8" style="    float: left;">
                                        <div class="box order-products ">
                                            <h4 class="box-titel">Register</h4>
                                            <form class="form-small form" method="post" enctype="multipart/form-data" id="reg_form" >
                                                <!-- FIRSTNAME -->
                                                <div class="field">
                                              
                                                    <input name="fname" id="fname" type="text" placeholder="First name" aria-required="true"  required>
                                                </div>
                                                    <input type="hidden" id="hidden1" value=""/>
                                                <!--! FIRSTNAME -->
                                                 <!-- LASTNAME -->
                                                <div class="field">
                                                  
                                                    <input name="lname" id="lname" type="text" placeholder="Last name" required aria-required="true"  required>
                                                </div>
                                                <!--! LASTNAME -->
												 <!-- LASTNAME -->
                                               
												<div id="dateOnlyExample" class="field">
													<!--	<p id="dateOnlyExample">-->
															<input name="b_date" id="b_date" type="text" class="date start" placeholder="Birth Date" /> 
													<!--	</p>-->
											</div>
											<script>
												$('#dateOnlyExample .date').datepicker({
													'format': 'dd/mm/yyyy',
													'autoclose': true
												});
											</script>

                                                <!--! LASTNAME -->
												 <!-- USERNAME -->
                                                <div class="field">
                                                   
                                                    <input name="email" id="email" type="email" placeholder="Email ID" required aria-required="true"  required>
                                                </div>
                                                <!--! USERNAME -->
												 <!-- USERNAME -->
                                                <div class="field">
                                                    
                                                
                                                    <input name="cname" id="cname" type="text" placeholder="College Name" required aria-required="true"  required>
                                                
                                                
                                                </div>
                                                <!--! USERNAME -->
                                                 <!-- USERNAME -->
                                                <div class="field">
                                                    
                                                    <input name="mno"  pattern="[0-9]{10,10}" id="mno"  maxlength="10" minlength="10"  onChange="checkmobile()" type="text" placeholder="Contact No" required aria-required="true"  required="required">
                                              
                                              
                                               <label style="display:none"  name="user_number" id="user_number" for="name" class="error" > This phone number format is not recognised. Please check the number. </label> 
                                                </div>
                                                <!--! USERNAME -->
                                                 <!-- USERNAME -->
                                                <div class="field">
                                                    
                                                    <input name="uname" id="uname" onChange="getuserid()" type="text" placeholder="Username" required aria-required="true"  required>
                                                    <label style="display:none"  name="user_exists" id="user_exists" for="name" class="error" > Someone already has that username. Try another? </label> 

                                                </div>
                                                <!--! USERNAME -->
												 <!-- PASSWORD -->
                                                <div class="field">
                                                    
                                                    <input name="pass" id="pass" type="password" onchange="checkp()" placeholder="Password" required aria-required="true"  required>
                                                </div>
                                                <!--! PASSWORD -->
												 <!-- PASSWORD -->
                                                <div class="field">
                                                   
                                                    <input name="c_pass" id="c_pass" type="password" onchange="check_pass()" placeholder="Confirm Password" required aria-required="true"  required>
                                                 <label style="display:none"  name="user_pass" id="user_pass" for="name" class="error" > Password doesnt match. Try again? </label> 
                                                
                                                
                                                </div>
                                                <!--! PASSWORD -->
												 <div class="field">
                                                   	
                                                   <input id="gm" name="gender" value="male" type="radio" checked  required aria-required="true"  required> Male
 <input id="gf" name="gender" type="radio" value="female"  required aria-required="true"  required> Female 

                                               </div>
                                               
                                               <div class="field">
                                               
                                               
                                                <input id="fileToUpload" name="fileToUpload" type="file" multipleclass="wpcf7-form-control wpcf7-text wpcf7-validates-as-required"  aria-invalid="false"  >
 <input type="hidden" id="type" name="type" value="login" >                                      
 <input type="hidden" id="mode" name="mode" value="insert" >
 												</div>
 												
 												
 												<!--<script src='https://www.google.com/recaptcha/api.js'></script>
												<div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>-->
                                                <div class="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
                                                <div id="mail-status"></div>

                                                <div class="no-bottom-margin field">
                                       
										<input type="submit" id="submit_reg" name="submit_reg" value="Register" class="button fill"/>
                                    </div>
                                              <!--  <a data-animated-link="fadeOut" href="#" class="button small fill uppercase">Register</a>-->
                                            </form>
                                        </div>
                                    </div>
					<div style="width:300px;height:650px; float: left;">
                                <!-- SHARE WIDGET -->
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

                                            <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                                <!--! SHARE WIDGET -->
                                </div>				
                        </div>
                         </div>
                         </section>
                         </div>          

                                    <!--! REGISTER -->
<script> 

function check_pass()
{
	
	var pass=document.getElementById('pass').value;
	var pass1=document.getElementById('c_pass').value;
	//$('#user_pass').hide();
	if(pass!=pass1)
	{
		//alert("hi");
		$('#user_pass').show();
		//alert("Password Not Matched");		
		document.getElementById('submit_reg').disabled=true;
	}
	else
	{
		$('#user_pass').hide();
		//alert("Password Not Matched");		
		document.getElementById('submit_reg').disabled=false;
	}
}
function checkp()
{
	//alert("hi");	
	var pass2=document.getElementById('c_pass').value;
	
	if(pass2!="")
	{
		//var pass=document.getElementById('pass').value;
		//var pass1=document.getElementById('c_pass').value;
		$('#user_pass').hide();	
		document.getElementById('c_pass').value="";
		//if(pass!=pass1)
		{
			//alert("hi");
			//alert("Password Not Matched");		
			//document.getElementById('c_pass').value="";	
			//document.getElementById('btnsubmit').disabled=true;
		}
	}
	
}


function checkmobile()
{
	var mob = document.getElementById("mno").value;
	
	if(isNaN(mob))
	{
		$('#user_number').show()
		document.getElementById('submit_reg').disabled=true;
		//alert("Please Enter Mobile Correctly...!");
	}
	else
	{
		$('#user_number').hide();
		//alert("Password Not Matched");		
	document.getElementById('submit_reg').disabled=false;
	}	
}
function enablebutton()
{
	document.getElementById('submit_reg').disabled=false;
}
function getuserid()
{	
	var sd = document.getElementById("uname").value;
		//alert(sd);
		var a="exist";
	//var dataStr = 'usr='+sd;
	$.ajax({
		type: "POST",
		url: "ajaxdata1.php?action=checkUserExist",
		data: "user="+sd,
		cache: false,
		success: function(resu){
			//alert(resu);
		//	var a='exist';
			if(resu==a)
			{
				$('#user_exists').show();
				//alert("Email id already exists");
				//window.location="register.php?msg=error_forgot";
			}
			else
			{
				$('#user_exists').hide();
			}
			
		}
	});
}


                
                
                $( "#reg_form" ).submit(function( event ) {
                    
 if(grecaptcha.getResponse()!="")
{
   
    	document.cookie = "captcha_check=done";




          //  $("#mail-status").hide();
         //   $('#send-message').hide();
          //  $('#loader-icon').show();
        /*    $.ajax({
                url: "captcha/contact.php",
                type: "POST",
                dataType:'json',
                data: {
                    "fname":$('input[name="fname"]').val(),
                    "lname":$('input[name="lname"]').val(),
                    "b_date":$('input[name="b_date"]').val(),
                    "email":$('textarea[name="email"]').val(),
                    "cname":$('textarea[name="cname"]').val(),
                    "mno":$('textarea[name="mno"]').val(),
                    "uname":$('textarea[name="uname"]').val(),
                    "pass":$('textarea[name="pass"]').val(),
                    "gm":$('textarea[name="gm"]').val(),
                    "gf":$('textarea[name="gf"]').val(),
                    "fileToUpload":$('textarea[name="fileToUpload"]').val(),
                    "g-recaptcha-response":$('textarea[id="g-recaptcha-response"]').val()},
                success: function(response){
                    $("#mail-status").show();
                    $('#loader-icon').hide();
                    if(response.type == "error") {
                        $('#send-message').show();
                        $("#mail-status").attr("class","error");
                    } else if(response.type == "message"){
                        $('#send-message').hide();
                        $("#mail-status").attr("class","success");
                    }
                    $("#mail-status").html(response.text);
                },
                error: function(){}
            });*/
	return true;
}
else
{
	alert("Please check captcha first.");
	return false;
}
    
});
function submitform()
{


if(grecaptcha.getResponse()!="")
{
document.forms["reg_form"]["hidden1"].value = grecaptcha.getResponse() ;

	document.getElementById("reg_form").submit();
	return true;
}
else
{
	alert("Please check captcha first.");
	return false;
}
    


}
        
</script>
<!--
<script type="text/javascript">
  var onloadCallback = function() {
    alert("grecaptcha is ready!");
  };
</script>-->
<script>
  /*  $(document).ready(function (e){
        $("#frmContact").on('submit',(function(e){
            e.preventDefault();
            console.log("called");
            $("#mail-status").hide();
            $('#send-message').hide();
            $('#loader-icon').show();
            $.ajax({
                url: "captcha/contact.php",
                type: "POST",
                dataType:'json',
                data: {
                    "fname":$('input[name="fname"]').val(),
                    "lname":$('input[name="lname"]').val(),
                    "b_date":$('input[name="b_date"]').val(),
                    "email":$('textarea[name="email"]').val(),
                    "cname":$('textarea[name="cname"]').val(),
                    "mno":$('textarea[name="mno"]').val(),
                    "uname":$('textarea[name="uname"]').val(),
                    "pass":$('textarea[name="pass"]').val(),
                    "gm":$('textarea[name="gm"]').val(),
                    "gf":$('textarea[name="gf"]').val(),
                    "fileToUpload":$('textarea[name="fileToUpload"]').val(),
                    "g-recaptcha-response":$('textarea[id="g-recaptcha-response"]').val()},
                success: function(response){
                    $("#mail-status").show();
                    $('#loader-icon').hide();
                    if(response.type == "error") {
                        $('#send-message').show();
                        $("#mail-status").attr("class","error");
                    } else if(response.type == "message"){
                        $('#send-message').hide();
                        $("#mail-status").attr("class","success");
                    }
                    $("#mail-status").html(response.text);
                },
                error: function(){}
            });
        }));
    });*/
</script>

 <?php
 if(isset($_REQUEST["msg"]) && ($_REQUEST["msg"] ?? '')=="captcha")
{
?>
  <div class="dima-alert dima-alert-error">
      <button type="button" class="close" data-dismiss="alert">×</button>
      <h4 class="header-alert">Captcha not verified</h4>
      <p>Please tick "I'm not a robot" and try again.</p>
  </div>
  <script>
  if (window.history && history.replaceState) { history.replaceState(null, '', location.pathname); }
  </script>
<?php
}
 if(isset($_REQUEST["msg"]) && ($_REQUEST["msg"] ?? '')=="badfile")
{
?>
  <div class="dima-alert dima-alert-error">
      <button type="button" class="close" data-dismiss="alert">×</button>
      <h4 class="header-alert">Picture not accepted</h4>
      <p>Please choose a JPG, PNG, GIF or WEBP picture up to 2 MB, or leave the picture empty.</p>
  </div>
  <script>
  if (window.history && history.replaceState) { history.replaceState(null, '', location.pathname); }
  </script>
<?php
}
 if(isset($_REQUEST["msg"]) && ($_REQUEST["msg"] ?? '')=="regfail")
{
?>
  <div class="dima-alert dima-alert-error">
      <button type="button" class="close" data-dismiss="alert">×</button>
      <h4 class="header-alert">Registration failed</h4>
      <p>Registration failed. The username may already exist, or there was a problem saving your data. Please try again.</p>
  </div>
  <script>
  // remove ?msg=regfail from the address bar so a refresh does not show the message again
  if (window.history && history.replaceState) { history.replaceState(null, '', location.pathname); }
  </script>
<?php
}
 if(isset($_REQUEST["msg"]) && ($_REQUEST["msg"] ?? '')=="error_forgot")
{
?>
  <div id="contactError" class="dima-alert dima-alert-error">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <i class="fa fa-times "></i>
                                    <h4 class="header-alert">Error!</h4>
                                    <p> There was an error sending your message.</p>
                                </div>




	
    

<?php
    // recaptcha
}
include("footer.php");
?>                                