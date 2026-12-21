<?php
include("header.php");

$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$recent=isset($_REQUEST["recent"])?($_REQUEST["recent"] ?? ''):"";

$yearqry="";
$yearres="";

if($yid!="" && $uni=="" && $bid=="")
{
	
		$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.iscomplete='y' and p1.term = sem1.id and s1.b_id=b1.id and p1.university = u1.id  and p1.id=up.exm_paper_id group by s1.id order by p1.year DESC ";
	
	

}
else if($yid!="" && $uni!="" && $bid=="")
{
	
	$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id  from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.university='".$uni."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id and p1.id=up.exm_paper_id group by s1.id order by p1.year DESC";
	
}
else if($yid!="" && $uni!="" && $bid!="")
{
		
		
		$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.university='".$uni."' and p1.iscomplete='y' and b1.id='".$bid."'and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id  and p1.id=up.exm_paper_id group by s1.id order by p1.year DESC";

}
else if($yid!="" && $uni=="" && $bid!="")
{
	$yearqry="select s1.id,s1.name,s1.sub_code,p1.iscomplete,b1.b_name,u1.abv,p1.year,b1.id from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch b1 where p1.sub_id=s1.id and p1.year='".$yid."' and p1.iscomplete='y' and b1.id='".$bid."'and p1.university = u1.id and p1.term = sem1.id and s1.b_id=b1.id and p1.id=up.exm_paper_id group by s1.id order by p1.year DESC";
	
}
//echo $yearqry;
$yearres=$db->select($yearqry);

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
    color: #e62800 !important;
}

.topaz-line.full {
    width: 100%; !important;
}
.topaz-line {
   
    margin-top: 0px !important;
    margin-bottom: 20px!important;
   
}
h2{
	word-wrap: break-word;
	width: 75%;
	word-break: break-all !important;
	line-height: 1em !important;
}

</style>
		 <div class="dima-main">
		 
			 <section class="title_container start-style">
                    <div class="page-section-content overflow-hidden">
                        <div class="container page-section ">
                        <h3 class="uppercase text-start">Recently Added papers</h3>

                          
						   <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                <span><a data-animated-link="fadeOut" href="index.php"  class="trail-begin">Home</a>
                                </span>
                                <span class="sep">\</span>
                                <span><a data-animated-link="fadeOut" href="<?php echo ($_COOKIE["backurl_sub"] ?? '');?>" >
                                <?php
									if($recent=="recent_sub")
									{
										echo "subject";
									}
									else
									{
										echo "year";
									}
								?>
                               </a>
                                </span>
                                <span class="sep">\</span>
                                <span>
                                <span class="trail-end">Recent paper list</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
     
			<section class="section" id="features">
				<div class="page-section-content overflow-hidden boxed-blog blog-list">
					<div class="container blog">
						 <aside class="dima-sidebar float-start hidden-xsd" role="complementary" >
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
						  <div class="dima-container float-end">
							  <div class="ok-row">
								
								<!-- ok-md-12 ok-xsd-12-->
								<?php 	if($recent == "recent_year")
										{
											//echo "year";
								?>
									<div class="ok-md-12 ok-xsd-12" data-animate="fadeInUp" data-delay="100">
									
										<div class="last-menu box box-with-marge">
                                      <?php  $subexec=$db->select($yearqry);
													while($subid=mysqli_fetch_array($subexec))
													{ 

														$subqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$subid[0]."' and p1.year='".$yid."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC LIMIT 4";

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
                             										 <a  style="font-size:700;" data-animated-link="fadeOut" href="questions.php?sid=<?php echo $pap[5]?>&pid=<?php echo $pap[0] ?>&uid=<?php echo $uni?>&bid=<?php echo $bid ?>&yid=<?php echo $yid ?>&type=<?php echo $recent?>">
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
									<?php 
									}
									else
									{
										$subqry="select * from subject where id='".$sid."'";
										$subres=$db->select($subqry);
										$subrow=mysqli_fetch_array($subres);
									?>
									
									<!-- Recently added subject papers-->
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
			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$sid."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC LIMIT 5";

			
		}
		else if($sid!="" && $uni!="" && $bid=="")
		{

			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up where p1.sub_id=s1.id and s1.id='".$sid."'  and u1.id='".$uni."' and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id group by p1.id order by p1.year DESC LIMIT 5";

		}
		else if($sid!="" && $uni!="" && $bid!="")
		{

		
			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where s1.id='".$sid."'  and u1.id='".$uni."' and br.id='".$bid."' and p1.sub_id=s1.id and br.id=s1.b_id and br.uni_id=u1.id and p1.iscomplete='y' and p1.university = u1.id and p1.term = sem1.id and p1.id=up.exm_paper_id   group by p1.id order by p1.year DESC LIMIT 5";


		}
		else if($sid!="" && $uni=="" && $bid!="")
		{
			$queqry="select p1.id,p1.name,p1.year,p1.month,p1.iscomplete,p1.sub_id,s1.image, u1.abv, sem1.sem, up.link from exm_paper p1,subject s1, university u1, semester sem1,upload_paper up,branch br where p1.sub_id=s1.id and s1.id='".$sid."'  and br.id='".$bid."' and p1.iscomplete='y' and p1.term = sem1.id and p1.id=up.exm_paper_id and br.id=s1.b_id and br.uni_id=u1.id group by p1.id order by p1.year DESC LIMIT 5";

		}

		$queres=$db->select($queqry);
		while($que=mysqli_fetch_array($queres))
				{
					

					?>
								
									<ul class="with-border dashed-border">
										 <li>
                                               <!-- <h5>-->
                                                <a  style="font-size:700"data-animated-link="fadeOut" href="questions.php?sid=<?php echo $que[5]?>&pid=<?php echo $que[0]?>&uid=<?php echo $uni?>&bid=<?php echo $bid ?>&type=<?php echo $recent?>">
                                                <span style="font-size:700;" class="float-start text-start">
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
							<?php } ?>
										
                              </div>
						  </div>
<!-- TOPICS DISPLAY -->
						
						
                                 

					</div>
				</div>
			</section>
		</div>
 <?php
include("footer.php");
?>
</body> 