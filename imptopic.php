<?php
include("header.php");
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$type=isset($_REQUEST["type"])?($_REQUEST["type"] ?? ''):"";


$subqry="select * from subject where id='".$sid."'";

$subres=$db->select($subqry);
$subrow=mysqli_fetch_array($subres);

?>
<style>
a {
     
	color: #828077 !important;
    text-decoration: none;
    outline: 0;
    line-height: inherit;
    max-width: 100%;
    
}
a:hover {
    color: #3f51b5 !important;
}


</style>
		 <div class="dima-main">
		 
			 <section class="title_container start-style">
                    <div class="page-section-content overflow-hidden">
                        <div class="container page-section ">
                       <!--     <h2 class="uppercase text-start"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h2>
-->
  <h3 data-animate="fadeInDown" data-delay="0"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?></h3>                           
						   <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                <span><a data-animated-link="fadeOut" href="index.php"  class="trail-begin" style="color:#FFF !important">Home</a>
                                </span>
                                <span class="sep">\</span>
                                <span><a data-animated-link="fadeOut" href="subjectpaper.php?sid=<?php echo $sid?>&bid=<?php echo $bid?>&uid=<?php echo $uni?>" style="color:#FFF !important">Subject</a>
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
						  <div class="dima-container float-end">
						  <div class="ok-row">
							
							<!-- ok-md-12 ok-xsd-12-->
                                <div class="ok-md-12 ok-xsd-12" data-animate="fadeInUp" data-delay="100">
								
                                    <div class="last-menu box box-with-marge">
                  <h5 class="box-titel"><?php  echo str_replace('_', '+', str_replace('*', '\'', ($subrow[1] ?? ''))); ?> Topic List</h5>
                                        
                                        <?php
			
		
		
		//Only Subject
		$topicqry="";
		$queres="";
		$que="";
		if($sid!="" && $uni=="" && $bid=="")
		{
			$topicqry="SELECT t.*,count(que.id) as 'noOfQuestion' FROM exm_paper p,topic t,subject s,exm_paper_que que,exm_paper_ans ans where p.id=que.paper_id and t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and p.iscomplete='y' group by t.id order by noOfQuestion desc ";
		}
		else if($sid!="" && $uni!="" && $bid=="")
		{
			$topicqry="SELECT t.*,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper e,university u where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and e.id=que.paper_id and e.university=u.id and u.id='".$uni."' and e.iscomplete='y' group by t.id order by noOfQuestion desc ";
			
		}
		else if($sid!="" && $uni=="" && $bid!="")
		{
			$topicqry="SELECT t.*,count(que.id) as 'noOfQuestion' FROM  exm_paper p,topic t,subject s,exm_paper_que que,exm_paper_ans ans,branch br where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and  br.id='".$bid."' and br.id=s.b_id and  p.id=que.paper_id and p.iscomplete='y' group by t.id order by noOfQuestion desc ";	
			
		}
		else if($sid!="" && $uni!="" && $bid!="")
		{
				$topicqry="SELECT t.*,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper e,university u,branch br where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."'  and  br.id='".$bid."' and br.id=s.b_id  and e.id=que.paper_id and e.university=u.id and u.id='".$uni."' and e.iscomplete='y' group by t.id order by noOfQuestion desc ";
			
		}
	
		$topicres=$db->select($topicqry);
		while($topic=mysqli_fetch_array($topicres))
				{
					
					
					?>
								
									<ul class="with-border dashed-border">
                                   
                                
										 <li>
                                               <!-- <h5>-->
                                                <a  style="font-size:700"data-animated-link="fadeOut" href="topicquestions.php?sid=<?php echo $sid?>&uid=<?php echo $uni ?>&bid=<?php echo $bid ?>&tid=<?php echo $topic[0] ?>&imp=sub&type=<?php echo $type ?>">
                                                <span style="font-size:700;" class="float-start text-start">
												<?php echo $topic[2];

												     ?>
												</span>

                                                </a>
                                                <span  class="menu-price">
										 <?php
                                               echo "No. of Questions: ".$topic[3];
                                               ?> 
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
                                
                                 <div style="width:350px;width:650px">
                                 <!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

                                            <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                               	</div>
                            </aside>
                            
   
					
					</div>
				</div>
			</section>
		</div>
 <?php
include("footer.php");
?>
</body> 