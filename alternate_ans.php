<?php
include("header.php");
$userid=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$qid=isset($_REQUEST["qid"])?($_REQUEST["qid"] ?? ''):"";
$date=date("d/m/Y H:i");
$que_qry="select * from exm_paper_que where id='".$qid."'";
$res_que=$db->select($que_qry);
$question=mysqli_fetch_array($res_que);
$urldata=$_SERVER["REQUEST_URI"];
$page=($_REQUEST["page"] ?? '');
$url=explode('?',$urldata);
$url2=explode('/',$urldata);
 $cookie_name = "logback";
 $cookie_value = $url2[2];
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

?>
   <script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css">
<script type="text/javascript">
function showalert()
	{
		
		var urldata=window.location.href;
		
		swal({
		  title: "Please Login/Register!",
		 
		  type: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  confirmButtonText: "Login",
		  cancelButtonText: "Register",
		  cancelButtonColor: "#3085d6",
		  closeOnConfirm: false,
		  closeOnCancel: true
		},
		function(isConfirm){
		  if (isConfirm) {
			window.location="login.php";
		  } else {
			  window.location="register.php";
		  }
		});
	}
</script>
<?php
if(!isset($_SESSION["userid"]))
{
	
	?>
	<script type="text/javascript">
	
	showalert();
	
	</script>
    <?php
}
if($question["sub_que"]!="")
  {
	  $questr="Q-".$question["que_no"]."(".$question["sub_que"].") ";
  }
  else 
  {
	  $questr="Q-".$question["que_no"]." ";
  }
  if($question["optional"]=="true")
  {
	  $questr="OR".$questr;
  }
  
  $que=trim($question["question"],"<p>");
  $que=trim($que,"</p>");



if(isset($_REQUEST["btn_submit"]) && ($_REQUEST["btn_submit"] ?? '')<>"")
{
	$ans=($_REQUEST["ans"] ?? '');
echo	$ansqry="insert into user_answer values(NULL,'".$qid."','".$ans."','".$date."','".$userid."','0')";
	
	if($db->select($ansqry))
	{
		
		
		header("location:".$page."?msg=in&$url[1]");
		//header("location:answer.php?msg=in&$url[1]");
	}
}


?>

<style>

h5{
	color:#3f51b5; !important;
}
h2{
	word-wrap: break-word;
	width: 75%;
	word-break: break-all !important;
	line-height: 1em !important;
}
#cke_1_contents{
min-height:400px ;
}





</style>
<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script src="admin/ckeditor/ckeditor.js"></script>
<script src="admin/ckeditor/samples/js/sample.js"></script>

<link rel="stylesheet" href="admin/ckeditor/css/samples.css">
<link rel="stylesheet" href="admin/ckeditor/toolbarconfigurator/lib/codemirror/neo.css">
    
    
    <section class="title_container start-style">
          <div class="page-section-content ">
              <div class="container page-section ">
              	
                  <h3 class="uppercase text-start">Alternative Answer</h3>
                  
                  <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                      <span><a data-animated-link="fadeOut" href="#" title="Okab Theme Demo" class="trail-begin">Home</a>
                      </span>
                      <span class="sep">\</span>
                      <span><a data-animated-link="fadeOut" href="#" title="Shortcodes">Questions</a>
                      </span>
                      <span class="sep">\</span>
                      <span>
                      <span class="trail-end">Answers</span>
                      </span>
                  </div>
              </div>
          </div>
        </section>

    <section class="section ">
        <div class="page-section-content overflow-hidden boxed-blog blog-list">
            <div class="container blog">
                <div class="dima-container float-start">

                    <!-- ZOOM POST -->
                    <article role="article" class="post " style="min-height:400px !important">
                       
                        <div class="post-meta box">
                            <h5><?php echo $questr."".$que?>
                                    	<span style="float:right;font-style:italic">
                                    	<?php echo "(".$question["marks"]?>-Marks)</span> </h5>
                        </div>
                        <div class="post-content text-start box" style="padding:0px !important;">
                            
                            <p>
                                <form  method="post">
                                	<textarea id="editor" name="ans"    minlength="2" type="text" rows="16" required ></textarea>
                                
                            </p>
                        </div>
                    </article>
                    <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="button fill"></button>
                    <!--! ZOOM POST -->

					</form>

                </div>
                <!-- SIDEBAR -->
                <aside role="complementary" class="dima-sidebar hidden-xsd float-end">
	          <div style="width:350px;height:650px">
                                <!-- SHARE WIDGET -->
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>-->
       									     <!-- tweak_frequent_fav_question -->
                                            <!--<ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                                <!--! SHARE WIDGET -->
                                </div>

                </aside>
                <!--! SIDEBAR -->
               
            </div>
        </div>
    </section>
 

<!-- for IE support -->
<!--<script src="bower_components/es6-promise/promise.min.js"></script>-->
<script type="text/javascript">
	initSample();
	
	
</script>
<?php
include("footer.php");
//rachna
?>