<?php

include("header.php");
?>
<style>
.page-section-content {
    padding: 0.25em 0;
}
	select {
	padding: 7px !important;
	}
.filters{
	margin-bottom: 30px !important;
}
.boxed-blog .post .post-meta ul {
    text-align: center !important;
}
</style>
<section class="section section-colored" data-bg="#fafafa">
	<div class="overflow-hidden">
    	<div class="double-clear"></div>
        
        <div class="container">
        
                <div class="ok-row" style="margin: 0% 0% 0% 22%;width: 80%">
                    
                  <div style="text-align:center !important">
                    <div class="ok-md-4 ok-xsd-12 ok-sd-12">
                      	<div class="field">
                         	<select name="univ" id="univ" onChange="get_filtered_data()">
                            <option value="">--Select University--</option>
                        <?php
						$university_qry="select * from university";
						$res_university=$db->select($university_qry);
						while($university=mysqli_fetch_array($res_university))
						{
						?>
                           
                                <option value="<?php echo $university[0]?>"><?php echo str_replace('*',"'",$university[2])?></option>
                               
                        <?php
						}
						?>
                            </select>
                        </div>
                   	</div>
                    <div class="ok-md-4 ok-xsd-12 ok-sd-12">
                         <div class="field">
                             <select name="branch" id="branch" onChange="get_filtered_data()">
                             	<option value="">--Select branch--</option>
                                
                             	<?php
									$branch_qry="select * from branch";
									$res_branch=$db->select($branch_qry);
									while($branch=mysqli_fetch_array($res_branch))
									{
									?>
									   
											<option value="<?php echo $branch[0]?>"><?php echo str_replace('*',"'",$branch[1])?></option>
										   
									<?php
									}
								?>  
                                
                             </select>
                          </div>
                    </div>
                  
                  </div>
             </div>
        	</div>
    	<div class="double-clear"></div>
	</div>
</section>
		 
         
<section class="container section"  style="min-height:400px">
    <div class="page-section-content overflow-hidden boxed-blog blog-list ">
        <div class="page-section-content overflow-hidden">
            <div class="container">
            <!-- Ajax  -->
                <div class="portfolio-ajax-expanded">
					<div class="portfolio-ajax-item"></div>
                </div>
                <div id="ajax-loader"></div>
				<!--! Ajax  -->
				<div class="section text-center">
					<!-- FILTER MENU -->
					<nav role="navigation" class="filters-box filters" id="filters">
						<ul>
							<li style="width: 14%;"><a href="#subjects" onclick="display_subjects()" style="border-radius:30px;">Subjects</a></li>
							<li style="width: 14%;"><a href="#year" onclick="display_year()" style="border-radius:30px">Year</a></li>
						</ul>
					</nav>
					<!-- FILTER MENU -->
					<div id="subjects" class="dima-isotope-container masonry isotope-with-margin boxed-protfolio " >
                   
                    	<?php
							
							//$subject_qry="select s.* from subject s,exm_paper ep,exm_paper_que q,exm_paper_ans a where s.id=ep.sub_id and a.que_id=q.id and q.paper_id=ep.id and ep.iscomplete='y' group by s.id";
							$subject_qry="select s1.* from subject s1,exm_paper p1,university u1,upload_paper up,exm_paper_que q,exm_paper_ans a where p1.sub_id=s1.id and p1.university=u1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id and p1.iscomplete='y'  group by s1.id";
//							echo $subject_qry;
							$res_subject=$db->select($subject_qry);
							
						?>
          
						<!-- POST  -->
						<?php
						$i=0;
                        while($subject=mysqli_fetch_array($res_subject))
                        {
							if($i%4==0 && $i>0)
							{
						?>	
							<article role="article" class="isotope-item post ok-md-3 ok-xsd-12 ok-sd-6 ">
							<div class="post-img ">
								 <div style="width:350px;height:650px">
                                <!-- SHARE WIDGET -->
											<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
       									     <!-- tweak_frequent_fav_question -->
                                            <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>
                                <!--! SHARE WIDGET -->
                                </div>
	  						</div>	
	  						
							</article>
                        <?php		
							}
							else
							{
							
						?>
                        
                        <?php	
							}
                        ?>
							<article role="article" class="isotope-item post ok-md-3 ok-xsd-12 ok-sd-6 ">
								<div class="post-img ">
									<?php
									if($subject[3]=="")
									{
		
									?>
										<a href="subjectpaper.php?sid=<?php echo $subject[0]?>"><img src="admin/images/pragma.jpg" alt="Pragma"></a>
									<?php
									}
									else
									{
		
									?>
										<a href="subjectpaper.php?sid=<?php echo $subject[0]?>"><img src="admin/images/<?php echo $subject[3]?>" alt="<?php echo $subject[1]?>"></a>
									<?php
									}
									?>
									
								</div>
								<div class="post-meta box">
									<ul>
										<h6><a data-animated-link="fadeOut"  href="subjectpaper.php?sid=<?php echo $subject[0]?>"><?php echo str_replace('_','+',$subject[1])?></a></h6>
	  
									</ul>
								</div>
	  
							</article>
                         <?php
						 $i++;
                        }
                        ?>
  
                      <!--! POST -->
						
					</div>
                    
                  
                     <div id="year" class="dima-isotope-container isotope-with-margin column-4" style="display:none">
                         <div class="boxed-protfolio">
                    	<?php
							//$year_qry="select year,id from exm_paper group by year order by year DESC";
							$year_qry="select p.year,p.id from exm_paper p,upload_paper up,exm_paper_que q,exm_paper_ans a where up.exm_paper_id=p.id and a.que_id=q.id and q.paper_id=p.id and p.iscomplete='y' group by p.year order by p.year DESC";
							
							$res_year=$db->select($year_qry);
							//$count=mysqli_num_rows($res_year);
						?>
						<!-- POST  -->
						<?php
						$i=0;
						$dima=array('75','100','111');
							
						$color=array("#2196f3","#ff5733","#00bcd4","#e91e63","#cddc39","#3f51b5","#c51162","#ffc107","#673ab7","#880e4f","#009688");
						
							
                        while($year=mysqli_fetch_array($res_year))
                        {
							
							if($i%4==0 && $i>0)
							{
							?>
                            	 <div class="isotope-item ok-md-3 ok-xsd-12 ok-sd-6 Graphics Prints">
                                      
                                    </div>
                            <?php	
							}
							else
							{
							
						
							
							
							if($i>=sizeof( $color))
							{
								$i=0;
							}
							$random_class=array_rand($dima,1);
							//$random_color=array_rand($color,1);
						
                        ?>
                       
                                    <!-- WORK (1) -->
                                    <div class="isotope-item ok-md-3 ok-xsd-12 ok-sd-6 Graphics Prints">
                                      <a href="yearpaper.php?yid=<?php echo $year[0]?>" style="color:#FFF">
                                        <div class="work-item ">
                                       
                          			        <div class="dima-masonry-<?php echo $dima[$random_class]?>" style="background-color:<?php echo $color[$i]?>; " >
                                             
                                                     <div  style="color:#FFF;font-family:'Arial Black', Gadget, sans-serif;display:table-cell;vertical-align: middle;position: absolute;top: 50%;text-align: center;width: 100%;font-size:large">
                                                       <?php echo $year[0]." Paper list"?>
                                                    </div>
                                            </div>
                                           
                                          </div>
                                           </a>
                                    </div>
                                    <!--! WORK (1) -->
                                    
                         <?php
						 $i++;
                        	}
						}
                        ?>
   								 <!--! POST -->	
                            </div>
                     

					</div>
                    
				</div>
			</div>
		</div>
	</div>
</section>
<script>
function display_year()
{
	$('#year').show();
	$('#subjects').hide();
}
function display_subjects()
{
	$('#subjects').show();
	$('#year').hide();
}
function get_filtered_data()
{
	var univ=document.getElementById("univ").value;
	var branch=document.getElementById("branch").value;
	if(univ=="" && branch=="")
	{
		window.location="index.php";
	}
	$.ajax({
			
			
			type:"POST",
			url:"ajaxdata.php?action=get_filtered_data",
			data:"univ="+univ+"&branch="+branch,
			
			success: function(resu){
			
			var data=resu.split('~');
			$('#subjects').html('');
			$('#subjects').html(data[0]);
			$('#year').html('');
			$('#year').html(data[1]);
			//alert(st[1]);
		
			
			}
		});
	
}
</script>

<?php
include("footer.php");
?>