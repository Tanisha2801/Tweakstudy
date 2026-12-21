<?php
include("header.php");
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$uni=isset($_REQUEST["uni"])?($_REQUEST["uni"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$subqry="select * from subject where id='".$sid."'";
$subres=$db->select($subqry);
$subrow=mysqli_fetch_array($subres);
$urldata=$_SERVER["REQUEST_URI"];

$cookie_name = "backurl_sub";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
$cookie_name = "logback";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
?>
<style>
a {
     
	color: #828077 !important;
    text-decoration: none;
    outline: 0;
    line-height: inherit;
    max-width: 100%;
    max-width: none;
}
a:hover {
    color: #3f51b5 !important;
 
	}


</style>
		 <div class="dima-main">
		 
			 <section class="title_container start-style">
                    <div class="page-section-content overflow-hidden">
                        <div class="container page-section ">
                       

  <h3 data-animate="fadeInDown" data-delay="0"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h3>                           
						   <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                <span><a data-animated-link="fadeOut" href="index.php"  class="trail-begin" style="color:#FFF !important">Home</a>
                      </span>
                                
                                <span class="sep">\</span>
                                <span>
                                <span class="trail-end"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="double-clear"></div>
                <div class="container blog">
                <div class="ok-row">
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services  text-center image">
                               
                                    <header role="banner">
                                    	
                                        <a href="imptopic.php?sid=<?php echo $sid?>&uid=<?php echo $uni ?>&bid=<?php echo $bid ?>&type=imp_sub"><i class="flat-icon icon-box-larg circle di-green-energy" data-color="#03A9F4"></i>	                      <h5>Important Topics</h5></a>
                                    </header>
                                    
                                </div>
                                  <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                    <header role="banner">
                                        <a href="freq_fav_questions.php?sid=<?php echo $sid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&typ=freq"><i class="flat-icon icon-box-larg circle di-watch" data-color="#E64A19"></i>
                                        <h5>Frequently Asked</h5></a>
                                    </header>
                                   
                                </div>
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                    <header role="banner">
                                        <a href="recentlyadded.php?uni=<?php echo $uni?>&bid=<?php echo $bid ?>&sid=<?php echo $sid ?>&recent=recent_sub"><i class="flat-icon icon-box-larg circle di-photos" data-color="#FF4081"></i>
                                        <h5>Recently Added</h5></a>
                                    </header>
                                    
                                </div>
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                 <?php
											if(isset($_SESSION["userid"]))
											{
											
										?>
                                    <header role="banner">
                                        <a href="freq_fav_questions.php?sid=<?php echo $sid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&typ=fav"><i class="flat-icon icon-box-larg circle di-heart" data-color="#8BC34A"></i>
                                        <h5>Favourites</h5></a>
                                    </header>
                                    <?php
											}
											else
											{
											?>
                                            <header role="banner">
                                        <a href="javascript:showalert();"><i class="flat-icon icon-box-larg circle di-heart" data-color="#8BC34A"></i>
                                        <h5>Favourites</h5></a>
                                    </header>
											<?php	
											}
											
											?>
                                </div>
                            </div>
                            </div>
			<section class="section" id="features">
				<div class="page-section-content overflow-hidden boxed-blog blog-list">
					<div class="container blog">
						  <div class="dima-container float-end">
						  <div class="ok-row">
							
							<!-- ok-md-12 ok-xsd-12  ok-md-6 ok-xsd-12 -->
                                <div class="ok-md-12 ok-xsd-12" data-animate="fadeInUp" data-delay="100">
								
                                    <div class="last-menu box box-with-marge">
                  <h5 class="box-titel"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?> Paper List</h5>
                                        
                                        <?php
			
		
		
		//Only Subject
		$queqry="";
		$queres="";
		$que="";
		if($sid!="" && $uni=="" && $bid=="")
		{
			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$sid."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id";

		}
		else if($sid!="" && $uni!="" && $bid=="")
		{

			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$sid."'  and u1.id='".$uni."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id";

		}
		else if($sid!="" && $uni!="" && $bid!="")
		{

			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where s1.id='".$sid."'  and u1.id='".$uni."' and br.id='".$bid."' and p1.sub_id=s1.id and br.id=s1.b_id and br.uni_id=u1.id and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id   group by p1.id";


		}
		else if($sid!="" && $uni=="" && $bid!="")
		{
			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where p1.sub_id=s1.id and s1.id='".$sid."'  and br.id='".$bid."' and p1.iscomplete='y' and p1.term = sem1.id and p1.id=up.exm_paper_id and br.id=s1.b_id and br.uni_id=u1.id group by p1.id";

		}

		$queres=$db->select($queqry);
		while($que=mysqli_fetch_array($queres))
				{
					

					?>
								
									<ul class="with-border dashed-border">
                                   
                                	<!--	 
				<li><a style="text-decoration:none" href="questions.php?j=<?php echo $varq1?>"><?php echo $que[1]?></a></li>    
									href="questions.php?i=<?php echo $var?>"
									-->
										 <li>
                                               <!-- <h5>-->
                                                <a  style="font-size:18px"data-animated-link="fadeOut" href="questions.php?sid=<?php echo $que[5]?>&pid=<?php echo $que[0]?>&uid=<?php echo $uni?>&bid=<?php echo $bid ?>">
                                                <span style="font-size:16px;font-weight:700" class="float-start text-start">
												<?php echo $que[1];
														echo " (".$que[7]." ".$que[8]." ".$que[2]." )";
												     ?>
													 </span>

                                                </a>
                                                <span  class="menu-price">
                                                <?php if (is_file(__DIR__."/admin/upload/papers/".($que[5] ?? "")."/".($que[9] ?? ""))) { ?><a href="admin/upload/papers/<?php echo $que[5] ?>/<?php echo $que[9] ?>"  target="_blank">
                                                <img src="images/download-button.png" width="5px" height="5px" />
                                                </a><?php } ?>
                                                
                                                </span>

                                         </li>
									
									</ul>
							
				<?php
                            
                 }
                 ?>
                                      </div>
                                </div>
                               
							
								
                            </div>
						  </div>
<!-- TOPICS DISPLAY -->

				  
						  <aside class="dima-sidebar float-start hidden-xsd" role="complementary" >
                                <!-- CATEGORIES WIDGET -->
                                <div class="widget">
                                    <h5 class="widget-title uppercase">TOPIC</h5>
 									<div class="widget-content">
                                        <ul class="with-border categories-posts">
<?php 								
										if($sid!="" && $uni=="" && $bid=="")
										{
											$topicqry="select t1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.id,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.iscomplete='y' and p1.id=up.exm_paper_id group by t1.id";
										}
										else if($sid!="" && $uni!="" && $bid=="")
										{
			
								$topicqry="select t1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.id,s1.name,p1.id,p1.name,u1.abv from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,  university u1, semester sem1,upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and u1.id='".$uni."'  and p1.iscomplete='y'  and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by t1.id";	
										
										}
										else if($sid!="" && $uni!="" && $bid!="")
										{
			
								$topicqry="select t1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.id,s1.name,p1.id,p1.name,u1.abv from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,  university u1, semester sem1,upload_paper up, branch br where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and u1.id='".$uni."' and br.id='".$bid."' and p1.iscomplete='y'  and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id  and br.id=s1.b_id and br.uni_id=u1.id  group by t1.id";		
										
										}
										else if($sid!="" && $uni=="" && $bid!="")
										{
								$topicqry="select t1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.id,s1.name,p1.id,p1.name,br.b_name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1, semester sem1,upload_paper up, branch br where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and br.id='".$bid."' and p1.iscomplete='y' and p1.term = sem1.id and br.id=s1.b_id and p1.id=up.exm_paper_id group by t1.id";
										}
										//echo $topicqry;
										$topicres=$db->select($topicqry);
										$i=0;
										while($topic=mysqli_fetch_array($topicres))
										{
											if($i%7==0 && $i>0)
											{
											?>
												<li>
												
                              
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>-->
       									     <!-- tweak_frequent_fav_question -->
                                            <!--<ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                               
                               

												</li>
										<?php		
											}

												?>

												<li>
													<a data-animated-link="fadeOut"
													   href="topicquestions.php?sid=<?php echo $topic[5] ?>&tid=<?php echo $topic[0] ?>&uid=<?php echo $uni ?>&bid=<?php echo $bid ?>">
														<span
															class="float-start text-start"><?php echo str_replace('*', "'", $topic[1]) ?></span>

													</a>
												</li>
												<?php $i++;
											
										}
?>
                                           
                                        </ul>
                                    </div>
                                </div>
                               
                            </aside>
   
					
					</div>
				</div>
			</section>
		</div>
     <script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css">    
    <script>
	
	function showalert()
	{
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
include("footer.php");
?>
