<?php
include("header.php");
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$uni=isset($_REQUEST["uni"])?($_REQUEST["uni"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$yearqry="";
$yearres="";
$urldata=$_SERVER["REQUEST_URI"];
$cookie_name = "backurl_sub";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
$cookie_name = "logback";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
if($yid!="" && $uni=="" && $bid=="")
{
	
		$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.iscomplete='y' and p1.term = sem1.id and s1.b_id=b1.id and p1.university = u1.id  and p1.id=up.exm_paper_id group by s1.id";
	
	

}
else if($yid!="" && $uni!="" && $bid=="")
{
	
	$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id  from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.university='".$uni."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id and p1.id=up.exm_paper_id group by s1.id";
	
}
else if($yid!="" && $uni!="" && $bid!="")
{
		
		
		$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.university='".$uni."' and p1.iscomplete='y' and b1.id='".$bid."'and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id  and p1.id=up.exm_paper_id group by s1.id";

}
else if($yid!="" && $uni=="" && $bid!="")
{
	$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.iscomplete='y' and b1.id='".$bid."'and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id and p1.id=up.exm_paper_id group by s1.id";
	
}
//echo $yearqry;
$yearres=$db->select($yearqry);
//print_r($yearres);
?>
<style>
/*a {
     
	color: #828077 !important;
    text-decoration: none;
    outline: 0;
    line-height: inherit;
    max-width: 100%;
    max-width: none\9;
}
a:hover {
    color: #e62800 !important;
}*/
.pap,a {
     
	color: #828077 ;
    text-decoration: none;
    outline: 0;
    line-height: inherit;
    max-width: 100%;
    max-width: none\9;
}
.pap:hover {
    color: #3f51b5 !important;
}

.topaz-line.full {
    width: 100%; !important;
}
.topaz-line {
   
    margin-top: 0px !important;
    margin-bottom: 20px!important;
   
}

</style>
		 <div class="dima-main">
		 
			 <section class="title_container start-style">
                    <div class="page-section-content overflow-hidden">
                        <div class="container page-section ">
                       <!--     <h2 class="uppercase text-start"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>
-->
  <h2 data-animate="fadeInDown" data-delay="0"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>                           
						   <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                <span><a data-animated-link="fadeOut" href="#" title="Okab Theme Demo" class="trail-begin">Home</a>
                                </span>
                                
                                <span class="sep">\</span>
                                <span>
                                <span class="trail-end">Paper List</span>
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
                                        <a href="itopicyear.php?sid=<?php echo $sid?>&uid=<?php echo $uni ?>&bid=<?php echo $bid ?>&yid=<?php echo $yid ?>&type=imp_year"><i class="flat-icon icon-box-larg circle di-green-energy" data-color="#03A9F4"></i>	                      <h5>Important Topics</h5></a>
                                    </header>
                                    
                                </div>
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                    <header role="banner">
                                        <a href="freq_fav_questions.php?yid=<?php echo $yid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&typ=freq"><i class="flat-icon icon-box-larg circle di-watch" data-color="#E64A19"></i>
                                        <h5>Frequently Asked</h5></a>
                                    </header>
                                   
                                </div>
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                    <header role="banner">
                                        <a href="recentlyadded.php?yid=<?php echo $yid ?>&uni=<?php echo $uni?>&bid=<?php echo $bid ?>&sid=<?php echo $sid ?>&recent=recent_year"><i class="flat-icon icon-box-larg circle di-photos" data-color="#FF4081"></i>
                                        <h5>Recently Added</h5></a>
                                    </header>
                                    
                                </div>
                                <div class=" ok-md-3 ok-xsd-12 ok-sd-6 services text-center image">
                                 <?php
								 	if(isset($_SESSION["userid"]))
									{
									?>
                                    <header role="banner">
                                        <a href="freq_fav_questions.php?yid=<?php echo $yid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&typ=fav"><i class="flat-icon icon-box-larg circle di-heart" data-color="#8BC34A"></i>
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
					 
						 <aside class="dima-sidebar float-start hidden-xsd" role="complementary" >
                                <!-- CATEGORIES WIDGET -->
                             <div class="widget">
                                    <h5 class="widget-title uppercase">TOPIC</h5>
										<div class="widget-content"  >
						
											<ul class="dima-accordion" id="accordion1" >
												<?php
													$j=0;

													
													while($yearrow=mysqli_fetch_array($yearres))
													{		

													$subqry="select s1.id,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1, upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$yearrow[0]."' and p1.year='".$yid."' and p1.iscomplete='y' and p1.id=up.exm_paper_id  group by s1.id";

													
														$subres=$db->select($subqry);
														while($subfetch=mysqli_fetch_array($subres))
														{

															if($j%7==0 && $j>0)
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
														   <li class="panel dima-accordion-group dima-style">
																<div class="dima-accordion-header">
																	<a data-animated-link="fadeOut" class="dima-accordion-toggle collapsed uppercase" href="#collapse<?php echo $j?>" data-toggle="collapse" data-parent="#accordion1"><?php echo str_replace('_', '+', str_replace('*', '\'', $subfetch[1]));?> </a>
																</div>
																	<div id="collapse<?php echo $j ?>" class="dima-accordion-content collapse">
																	<?php 
												  
															   $topicqry="select t1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.id,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$subfetch[0]."' and p1.year='".$yid."' and p1.iscomplete='y'and p1.id=up.exm_paper_id group by t1.id";
																	   
																	 //  echo $topicqry; 
																	   $topicres=$db->select($topicqry);
																	   while($topicfetch=mysqli_fetch_array($topicres))
																		{ 
																	?>
																			<ul class="with-border categories-posts">
																				<li  style="padding: 10px 10px 10px 20px !important;">
																					<a data-animated-link="fadeOut" href="topicquestions.php?sid=<?php echo $topicfetch[5]?>&tid=<?php echo $topicfetch[0]?>&uid=<?php echo $uni?>&bid=<?php echo $bid ?>&yid=<?php echo $yid ?>">
																						<span  class="float-start text-start"><?php echo str_replace('*',"'",$topicfetch[1])?></span>
																					</a>
																				</li>
																			</ul>
																<?php	}
																		$j++;
																?>

																	</div>
															</li>
                          <?php
						  			$j++;
									
														}
										
								
														}
						  ?>                 
 											</ul>
										
								
										</div>
							</div>
						</aside>	
						  <div class="dima-container float-end">
							  <div class="ok-row">
								
								<!-- ok-md-12 ok-xsd-12-->
									<div class="ok-md-12 ok-xsd-12" data-animate="fadeInUp" data-delay="100">
									
										<div class="last-menu box box-with-marge">
                                      <?php  $subexec=$db->select($yearqry);
													while($subid=mysqli_fetch_array($subexec))
													{ 

														$subqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$subid[0]."' and p1.year='".$yid."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id";

														$namres=$db->select($subqry);
														$subrows=mysqli_num_rows($namres);
														if($subrows>0)
														{
										?>
											
                                            <h5 class="box-titel"><?php  echo str_replace('_', '+', str_replace('*', '\'', $subid[1])); ?> Paper List</h5>
												<?php
														while($pap=mysqli_fetch_array($namres))
														{	
														?>	
															<ul class="with-border dashed-border">
																<li class="pap">
                             										 <a  style="font-size:700;" data-animated-link="fadeOut" href="questions.php?sid=<?php echo $pap[5]?>&pid=<?php echo $pap[0] ?>&uid=<?php echo $uni?>&bid=<?php echo $bid ?>&yid=<?php echo $yid ?>">
                                                <span style="font-size:700;" class="float-start text-start">
												<?php echo $pap[1];
														echo " (".$pap[7]." ".$pap[8]." ".$pap[2]." )";
												     ?>
													 </span>

                                                </a>
                                                 <span  class="menu-price">
                                                <?php if (is_file(__DIR__."/admin/upload/papers/".($pap[5] ?? "")."/".($pap[9] ?? ""))) { ?><a href="admin/upload/papers/<?php echo $pap[5] ?>/<?php echo $pap[9] ?>"  target="_blank">
                                                <img src="images/download-button.png" width="5px" height="5px" />
                                                </a><?php } ?>
                                                
                                                </span>
                                                                
															
																</li>
                                                            </ul>
														<?php 
														
														}?>
														<div class="topaz-line full">
                                    <i class="di-separator"></i>
                                </div>
														<?php
														}
													}
											 ?>
										 </div>
									</div>
                             </div>
						  </div>
<!-- TOPICS DISPLAY -->
                                 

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
</body> 