<?php
include("header.php");
$userid=($_SESSION['userid'] ?? '');

if(isset($_REQUEST["submit"]) && ($_REQUEST['submit'] ?? '')<>"")
{
		if(isset($_POST['g-recaptcha-response'])){
          $captcha=($_POST['g-recaptcha-response'] ?? '');
        }
        if(!$captcha){
          echo '<h2>Please check the the captcha form.</h2>';
          exit;
        }	
		
		
		$secretKey = RECAPTCHA_SECRET_KEY;
        $ip = $_SERVER['REMOTE_ADDR'];
        // post request to server
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
        $response = file_get_contents($url);
        $responseKeys = json_decode($response,true);
        // should return JSON with success as true
        if($responseKeys["success"]) {
                
				
					if(isset($userid))
				{
									
					$uid = $userid;
	 
				$nm=($_REQUEST['uname'] ?? '');
				//echo $nm."<br/>";
				$email=($_REQUEST['email'] ?? '');
				//echo $email."<br/>";
				$msg=($_REQUEST['message'] ?? '');
				$subject=($_REQUEST['subject'] ?? '');
				//$msg=($_REQUEST['message'] ?? '')."<br>Email Id : ".$email."<br>Number : ".$numb."<br>Website : ".$sub;
				
				$qry="SELECT * FROM `reg` WHERE id='".$uid."'";	

	 			 $res=$db->select($qry);
	 
	 			 $num=mysqli_num_rows($res);

	  			$row=mysqli_fetch_array($res);
				$subject=$subject." from: " .$row["fname"];

				
				header("location:mail.php?msg=".urlencode($msg."<br>Username: ".$row["userid"]."<br>Email: ".$email)."&type=contact&subject=".urlencode($subject)."&name=".urlencode("Contact Inquiry"));
				//$subject=($_REQUEST['subject'] ?? '')."<br> Email id:".$email."<br>Name :".$nm;
				
				//$url="http://192.168.1.33:8080/gtu_final/mail.php?msg=".urlencode($msg."<br>Email: ".$row["email"] )."&type=contact&subject=".urlencode($subject)."&name=".urlencode("Contact Inquiry from Tweak-Study App");
				}
				else
				{
						header("location:contactus.php?msg=log");
					
				}
				
				
        } else {
                echo '<h2>You are spammer ! Get the @$%K out</h2>';
				header("location:contactus.php?msg=log2");
        }
	
			
		
	
}
	  



?>
<style>

	footer{
			position: absolute;
    width: 100%;
    bottom: 0;
		}
</style>
<script src='https://www.google.com/recaptcha/api.js'></script>
<section class="title_container start-style">
<div class="page-section-content overflow-hidden">
                                            <div class="container page-section ">
                                              <h2 class="uppercase text-start">Contact Us</h2>
                                           
                                               <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                                    <span><a data-animated-link="fadeOut" href="index.php" class="trail-begin">Home</a>
                                                    </span>
                                                    <span class="sep">\</span>
                                                    <span><a data-animated-link="fadeOut" href="#" title="">Contact Us</a>
                                                    </span>
                                                    
                                                </div>
                                            </div>
                                        </div>
 </section>  
 <section style="text-align:center"  class="section ">
     <div class="page-section-content overflow-hidden">
        <div style="margin-left:20%; margin-right:20%"  class="container">    
			 		
						 <form id="" method="post" class="form-small form text-center">
													<div class="ok-row">
														<div class="post ok-md-4 ok-xsd-6  ">
															<div class="field">
																<input id="uname" name="uname" type="text" placeholder="Name" required>
															</div>
														</div>
														<div class="post ok-md-4 ok-xsd-6  ">
															<div class="field">
																<input id="email" name="email" type="email" placeholder="Email" required>
															</div>
														</div>
														<div class="post ok-md-4 ok-xsd-6  ">
															<div class="field">
																<input id="subject" name="subject" type="text" placeholder="Subject" required>
															</div>
														</div>
													</div>
													<div class="field  ">
														<textarea id="message" name="message" class="  textarea" placeholder="Message" required></textarea>
													</div>
													 <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES); ?>"></div>
													<input id="submit" name="submit" type="submit" value="SEND" class=" no-rounded button small fill">
												</form>


		</div>
	</div>												
</section>
					
<?php


include("footer.php");
?>