<?php
include("header.php");
$backurl=($_COOKIE["logback"] ?? '');

if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_REQUEST["submit_login"]) && ($_REQUEST['submit_login'] ?? '')<>"")
{
	$uname=($_REQUEST['uname'] ?? '');
	$pass=($_REQUEST['pass'] ?? '');
	
	$qry="select userid,`password`,id from reg where userid='".$uname."'and `password`='".$pass."'";
	$res=$db->select($qry);
	$row=mysqli_fetch_array($res);
	$num=mysqli_num_rows($res);
	
	if($num>0)
	{

			$_SESSION["login"]="true";
			$_SESSION["userid"]=$row[2];
			$_SESSION["user"] = str_replace('*', '\'', $uname);		

		if($backurl=="")
		{
		
			header("location:index.php");
		}
		else
		{
		
			header("location:".$backurl);
		}

		
	}
	else
	{
		header("location:login.php?msg=error_forgot");


	}
	
}
?>


<?php $fb_enabled = (FB_APP_ID !== '' && FB_APP_SECRET !== ''); // hide Facebook login if not configured ?>
<?php if ($fb_enabled) { ?>
<script>
    function statusChangeCallback(response) {  // Called with the results from FB.getLoginStatus().
        if (response.status === 'connected') {   // Logged into your webpage and Facebook.
            Loginwithfb();
        } else {                                 // Not logged into your webpage or we are unable to tell.
            document.getElementById('status').innerHTML = 'Please log ' +
                'into this webpage.';
        }
    }


    function checkLoginState() {               // Called when a person is finished with the Login Button.
        FB.getLoginStatus(function (response) {   // See the onlogin handler
            statusChangeCallback(response);
        });
    }


    window.fbAsyncInit = function () {
        FB.init({
            appId: '<?php echo htmlspecialchars(FB_APP_ID, ENT_QUOTES); ?>',
            cookie: true,                     // Enable cookies to allow the server to access the session.
            xfbml: true,                     // Parse social plugins on this webpage.
            version: '<?php echo htmlspecialchars(FB_GRAPH_VERSION, ENT_QUOTES); ?>'         // Use this Graph API version for this call.
        });


        FB.getLoginStatus(function (response) {   // Called after the JS SDK has been initialized.
            statusChangeCallback(response);        // Returns the login status.
        });
    };


    (function (d, s, id) {                      // Load the SDK asynchronously
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s);
        js.id = id;
        js.src = "https://connect.facebook.net/en_US/sdk.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));


    function Loginwithfb() {
        var auth = FB.getAuthResponse();
        if (!auth || !auth.accessToken) {
            return;
        }
        document.getElementById('status').innerHTML = 'Signing you in...';
        // Only the token is sent. The server asks Facebook who it belongs to.
        $.ajax({
            type: "POST",
            url: "ajaxdata1.php?action=login_with_facebook",
            data: { access_token: auth.accessToken },
            cache: false,
            success: function (resu) {
                resu = $.trim(resu);
                if (resu == "back") {
                    var logback = getCookie("logback");
                    // follow only links that stay on this site
                    if (logback && !/^([a-z][a-z0-9+.-]*:|\/\/)/i.test(logback)) {
                        window.location = logback;
                    } else {
                        window.location = "index.php";
                    }
                } else if (resu == "1") {
                    window.location = "index.php";
                } else {
                    window.location = "login.php?msg=error_forgot";
                }
            }
        });
    }
</script>
<script async defer src="https://connect.facebook.net/en_US/sdk.js"></script>
<?php } ?>
 

                             
                                 <section class="title_container start-style">
                                        <div class="page-section-content overflow-hidden">
                                            <div class="container page-section ">
                                           <!--     <h2 class="uppercase text-start"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>
                    -->
                      <h2 data-animate="fadeInDown" data-delay="0"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>                           
                                               <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                                    <span><a data-animated-link="fadeOut" href="index.php" title="Okab Theme Demo" class="trail-begin">Home</a>
                                                    </span>
                                                    <span class="sep">\</span>
                                                    <span><a data-animated-link="fadeOut" href="#" title="Shortcodes">Login</a>

                                                    </span>
                                                    
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </section>        
<section style="text-align:center"  class="section ">
                    <div class="page-section-content overflow-hidden">
                        <div  class="container">                  
				
                                     <div  style="margin-left:25%; margin-right:25%" class="ok-md-6 ok-xsd-12">
                                        <div class="box order-products ">
                                            <h4  align="center" class="box-titel">Login</h4>
                                           <form class="form-small form" method="post">
                                            <!-- USERNAME OR EMAIL -->
                                            <div class="field">
                                                <!--<label class="required">Username </label>-->
                                                <input name="uname" type="text" placeholder="Username" required="required" aria-required="true">
                                            </div>
                                            <!--! USERNAME OR EMAIL -->
                                            <!-- PASSWORD -->
                                            <div class="field">
                                               <!-- <label class="required">Password</label>
-->                                                <input name="pass" type="password" placeholder="Password" required="required" aria-required="true">
                                            </div>
                                            <!--! PASSWORD -->
                                            <!-- LOGIN -->
                                            <div align="center" class="field last">
                                            	<input type="submit" id="submit_login" name="submit_login" value="Sign in" class="button small fill uppercase" />
                                               
  										<!--<label> <input class=" checkbox" type="checkbox" data-show=".creete-acc" name="checkbox" value="value">Remember me</label>-->
                                            </div>
                                               <?php if ($fb_enabled) { ?>
<fb:login-button scope="public_profile,email"
                                                                onclick="checkLoginState();">
                                               </fb:login-button>

                                               <div id="status">
                                               </div>
<?php } ?>
											 <div align="center" class="field last">
                                            	Don't have an account?
                                                <a data-animated-link="fadeOut" href="register.php" class="lost-pass">SignUp</a>
  										<!--<label> <input class=" checkbox" type="checkbox" data-show=".creete-acc" name="checkbox" value="value">Remember me</label>-->	
                                        			 /
                                        		 <a data-animated-link="fadeOut" href="forgot_pass.php" class="lost-pass">Forgot Password?</a>
                                            </div>
                                            
                                                <!--! LOGIN -->
												 

                                           
                                    </div>
                         </div>
                         </div>
                        
  
                         </div>     
 </section>

<script>

    function getCookie(cname) {
        var name = cname + "=";
        var ca = document.cookie.split(';');
        for(var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
        return "";
    }
</script>
<?php


include("footer.php");
?> 						 
</body> 