<?php
include("header.php");
//$userid=($_SESSION['userid'] ?? '');
error_reporting(E_ALL);

if(($_REQUEST['submit'] ?? '')<>"")
{
	$unm=($_REQUEST['uname'] ?? '');
	$mail=($_REQUEST['email'] ?? '');
	
	if($unm!="")
	{
	 $qry="SELECT * FROM `reg` WHERE userid='".$unm."'";	   
	}
	else
	{
	    $qry="SELECT * FROM `reg` WHERE email='".$mail."'";	
	}
	 
	
	  $res=$db->select($qry);
	 
	  $num=mysqli_num_rows($res);
	  
	   $row=mysqli_fetch_array($res);
	
		$uname=$row['fname']." ".$row['lname'];
		$pwd=$row['password'];
$email=$row['email'];	
		$uid=$row['userid'];
		
	$name="Message from Tweak Study";
	$subject="Password recovery mail";
	$msg="Hello ".$uname.",<br>As per your request your Login details are:<br>Username:".$uid."<br>Password:".$pwd;
	
	header("location:mail.php?msg=".urlencode($msg)."&type=forget&subject=".urlencode($subject)."&name=".urlencode($name)."&email=".$email);
	//$url="http://192.168.1.33:8080/gtu_final/mail.php?msg=".urlencode($msg)."&type=forget&subject=".urlencode($subject).
//	"&name=".urlencode($name)."&email=".$email;
	//echo $url;
	//exit();
		
	
	
	//$subject=($_REQUEST['subject'] ?? '')."<br> Email id:".$email."<br>Name :".$nm;
				
				//$url="http://192.168.1.33:8080/gtu_final/index1.php?uname=".urlencode($uname)."&type=forget";
/*
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch,CURL_POST,false);
				curl_setopt($ch,CURL_POSTFIELDS,$DATA);
				curl_setopt($ch,CURL_RETURNTRANSFER,1);
				// grab URL and pass it to the browser
				$r=curl_exec($ch);
				//echo $r;
					if($r=="1")
					{
						header("location:forgot.php?msg=forgot");
					//echo "Your password is sent to your registered email address";	
					}
					else
					{
						header("location:forgot.php?msg=error_forgot");
						//echo "Some error occured";
					}
					
	*/
}
?>

 

 <section class="title_container start-style">
                    <div class="page-section-content overflow-hidden">
                        <div class="container page-section ">
                            <h2 class="uppercase text-start">Forgot Password</h2>
                            <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                <span><a data-animated-link="fadeOut" href="index.php" title="" class="trail-begin">Home</a>
                                </span>
                                <span class="sep">\</span>
                                <span><a data-animated-link="fadeOut" href="" title="">Forgot Password</a>
                                </span>
                                                            </div>
                        </div>
                    </div>
                </section>
<section style="text-align:center"  class="section ">
     <div class="page-section-content overflow-hidden">
        <div style="margin-left:20%; margin-right:20%"  class="container">    
			<div class=" ok-md-10 ok-xsd-12">
                 <div class="box order-products ">
					<h4 class="box-titel">Forgot Passsword</h4>
					 <form id="forgot_pass" method="post" class="form-small form text-center">
						<div class="field">
                             <input name="uname" id="uname" type="text" placeholder="User Name" >
                <!--         <label style="display:none"  name="user_exists" id="user_exists" for="name" class="error" > Please insert valid Username!! </label> -->
                        </div>
						 <div class="topaz-line">
                                    <i> OR</i>
                                </div>
						
                        <div class="field">
                             <input name="email" id="email" type="text" placeholder="Email id"  >
                        </div>
						
						<input id="submit" name="submit" type="submit" value="SEND" class=" no-rounded button small fill">
					 </form>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script>
$(document).ready(function(e) {
    $('form').submit(function(e) {
       	var username= document.getElementById('uname').value;
		var emailid=document.getElementById('email').value;
		if(username == '' &&	 emailid == '')
		{
			//alert('1');
			swal("Please fill up Email/Username!")
			return false;
		}
		else
		{
			if(emailid != '')
			{
				if (validateEmail(emailid)) 
				{
					alert('Nice!! your Email is valid, now you can continue..');
					return true;
				}
				else 
				{
					alert('Invalid Email Address');
					e.preventDefault();
					swal("Invalid Email Address format.");
				}
			//return true;
			}
			else if (username!= '')
 			{
				return true;
			}
		}
		
    });
});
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
				$('#user_exists').hide();
				//$('#user_exists').show();
				//alert("Email id already exists");
				//window.location="register.php?msg=error_forgot";
			}
			else
			{
				$('#user_exists').show();
				//$('#user_exists').hide();
			}
			
		}
	});
}


function validateEmail(sEmail) {
var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
if (filter.test(sEmail)) {
return true;
}
else {
return false;
}
}



</script>
		<?php
include("footer.php");
//$userid=($_SESSION['userid'] ?? '');
?> 
