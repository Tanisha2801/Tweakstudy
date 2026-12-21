<?php
include("header.php");
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$type=isset($_REQUEST["type"])?($_REQUEST["type"] ?? ''):"";

$yearqry="";
$yearres="";

if($yid!="" && $uni=="" && $bid=="")
{
		$yearqry= "select s.id,s.name,count(DISTINCT q.topic) as noOftopic,p.year from subject s,topic t,exm_paper_que q,exm_paper_ans a,exm_paper p where t.sub_id=s.id and q.subject=s.id and q.topic=t.id and a.que_id=q.id and q.paper_id=p.id and p.iscomplete='y' and p.year='".$yid."' group by s.id order by noOftopic DESC LIMIT 5";
	
	
	

}
else if($yid!="" && $uni!="" && $bid=="")
{
		$yearqry= "select s.id,s.name,count(DISTINCT q.topic) as noOftopic,p.year from subject s,topic t,exm_paper_que q,exm_paper_ans a,exm_paper p,university u where t.sub_id=s.id and q.subject=s.id and q.topic=t.id and a.que_id=q.id and q.paper_id=p.id  and p.year='".$yid."' and p.university='".$uni."'  and p.iscomplete='y' and u.id=p.university group by s.id order by noOftopic DESC LIMIT 5";
	

	

	
}
else if($yid!="" && $uni!="" && $bid!="")
{
		
		$yearqry= "select s.id,s.name,count(DISTINCT q.topic) as noOftopic,p.year from subject s,topic t,exm_paper_que q,exm_paper_ans a,exm_paper p,university u,branch br where t.sub_id=s.id  and p.iscomplete='y' and q.subject=s.id and q.topic=t.id and a.que_id=q.id and q.paper_id=p.id  and p.year='".$yid."' and p.university='".$uni."' and br.id='".$bid."' and br.id=s.b_id and u.id=p.university group by s.id order by noOftopic DESC LIMIT 5";
	

}
else if($yid!="" && $uni=="" && $bid!="")
{
	$yearqry= "select s.id,s.name,count(DISTINCT q.topic) as noOftopic,p.year from subject s,topic t,exm_paper_que q,exm_paper_ans a,exm_paper p,branch br where t.sub_id=s.id and q.subject=s.id and q.topic=t.id and a.que_id=q.id and q.paper_id=p.id  and p.year='".$yid."' and br.id='".$bid."' and br.id=s.b_id and u.id=p.university  and p.iscomplete='y' group by s.id order by noOftopic DESC LIMIT 5";
	
	
}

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
                                <span class="trail-end">Important topics</span>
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
                            
						</aside>	
						  <div class="dima-container float-end">
							  <div class="ok-row">
								
								<!-- ok-md-12 ok-xsd-12-->
									<div class="ok-md-12 ok-xsd-12" data-animate="fadeInUp" data-delay="100">
									
										<div class="last-menu box box-with-marge">
                                      <?php  $subexec=$db->select($yearqry);
													while($subid=mysqli_fetch_array($subexec))
													{ 

														$subqry="SELECT t.*,count(que.id) as 'noOfQuestion' FROM exm_paper e,topic t,subject s,exm_paper_que que,exm_paper_ans ans where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$subid[0]."' and e.id=que.paper_id and e.iscomplete='y' group by t.id order by noOfQuestion desc LIMIT 5 ";			
														//echo $subqry;
														$namres=$db->select($subqry);
														$subrows=mysqli_num_rows($namres);
													/*	if($subrows>0)
														{*/
										?>
											
                                     <h5 style="text-transform:uppercase" class="box-titel"><?php  echo str_replace('_', '+', str_replace('*', '\'', $subid[1])); ?> Topic List</h5>
												<?php
														while($pap=mysqli_fetch_array($namres))
														{	
														?>	
															<ul class="with-border dashed-border">
																<li style="padding:20px;" class="pap">
                             										 <a  style="font-size:700;" data-animated-link="fadeOut" href="topicquestions.php?sid=<?php echo $pap[1]?>&uid=<?php echo $uni ?>&bid=<?php echo $bid ?>&tid=<?php echo $pap[0] ?>&imp=year&yid=<?php echo $yid ?>&type=<?php echo $type?>">
                                                <span style="font-size:700; text-transform:uppercase" class="float-start text-start">
												<?php echo $pap[2];?>
													 </span>
                                            
                                                </a>
                                                 <span  class="menu-price">
										 <?php
                                               echo "No. of Questions: ".$pap[3];
                                               ?> 
                                                </span>
                                            
																</li>
                                                            </ul>
														<?php 
														
														}?>
														<div class="topaz-line full">
                                    <i class="di-separator"></i>
                                </div>
														<?php
													//	}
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
 <?php
include("footer.php");
?>
</body> 