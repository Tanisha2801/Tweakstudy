<?php
include("header.php");
$user_id=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$pid=isset($_REQUEST["pid"])?($_REQUEST["pid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$typ=isset($_REQUEST["typ"])?($_REQUEST["typ"] ?? ''):"";


function getmonth($mnth)
{
	
	if($mnth=="01")
	{
		$month="Jan";
	}
	else if($mnth=="02")
	{
		$month="Feb";
	}
	else if($mnth=="03")
	{
		$month="March";
	}
	else if($mnth=="04")
	{
		$month="April";
	}
	else if($mnth=="05")
	{
		$month="May";
	}else if($mnth=="06")
	{
		$month="June";
	}else if($mnth=="07")
	{
		$month="July";
	}
	else if($mnth=="08")
	{
		$month="Aug";
	}
	else if($mnth=="09")
	{
		$month="Sep";
	}
	else if($mnth=="10")
	{
		$month="Oct";
	}else if($mnth=="11")
	{
		$month="Nov";
	}else if($mnth=="12")
	{
		$month="Dec";
	}
	return $month;
}
?>
<style>
.td1 {
    
   border-width: 0px; !important;
   font-family:Verdana, Geneva, sans-serif;
   font-size:24px;
   padding:5px;
}

.table1 {
   width:80% !important; 
  margin-bottom: 15px;
  border-collapse: collapse;
  border-spacing: 0;
  padding: 10px;
text-align: center;
border-color: rgba(0, 0, 0, 0.07);
border-style: solid;
background-color: transparent;
}
table tr:nth-child(2n+1) td {
    background: rgba(0,0,0,0.02);
}
</style>
<!-- BIG TITLE HERE -->
<section class="title_container start-style">
  <div class="page-section-content overflow-hidden">
      <div class="container page-section ">
      
      	<?php
		if($typ=="fav")
		{
			$title="Favourite";
		}
		else
		{
			$title="Frequently Asked";
		}
		?>
          <h2 class="uppercase text-start"><?php echo $title?> Questions </h2>
          <div class=" dima-breadcrumbs breadcrumbs-end text-end">
              <span><a data-animated-link="fadeOut" href="index.php"  class="trail-begin">Home</a>
              </span>
              <span class="sep">\</span>
              <span><a data-animated-link="fadeOut" href="<?php echo ($_COOKIE["backurl_sub"] ?? '');?>" >Subject</a>
              </span>
              <span class="sep">\</span>
              <span>
              <span class="trail-end"><?php echo $title?> Questions</span>
              </span>
          </div>
      </div>
  </div>
</section>
<?php
$urldata=$_SERVER["REQUEST_URI"];
$cookie_name = "backurl";
$cookie_value = $urldata;
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
?>
                <!-- BIG TITLE HERE -->
<section class="section" id="features">
    <div class="page-section-content overflow-hidden boxed-blog blog-list">
                        <div class="container blog">
                             <div class="dima-container float-end">
                                <h4 class="uppercase"></h4>
                                
                                <?php
								if($typ=="freq")
								{
									
									
									$subqry="";
								?>
                                 <table border="0" class="table1">
									<tbody>
								<?php
								
								if($sid!="")
								{
									
									$subqry.=" and t.sub_id = '".$sid."'";
									
								}
								if($bid!="")
								{
									
									$subqry.=" and  s.b_id='".$bid."'";
									
								}
								
								if($uni!="")
								{
									
									$subqry.=" and  p.university='".$uni."'";
									
								}
								else if($yid!="" )
								{
									
									$subqry.=" and p.year='".$yid."'";

								}
								
                               $topicQuery="SELECT t.* FROM topic t,exm_paper p,exm_paper_que q,exm_paper_ans a,subject s WHERE q.paper_id=p.id and a.que_id=q.id and q.topic= t.id and t.sub_id=s.id and p.iscomplete='y' ".$subqry." group by t.id";
							
								
                                $topicResult = $db->select($topicQuery);
								$idsArray= array();
								$minimumMatch=80;
								$que_string="";
								$i=0;
                              if(mysqli_num_rows($topicResult)>0)
                                {
									while($topicRow = mysqli_fetch_array($topicResult))
									{
										
										$firstQuery="select que.*,p.month,p.year ,p.name as 'exampaper',s1.sem from exm_paper_ans as ans,exm_paper_que as que,exm_paper as p,topic as t,semester s1,branch b,university u,subject s where ans.que_id = que.id and que.topic=t.id and que.paper_id = p.id and p.term=s1.id and s.b_id=b.id and p.university=u.id and t.sub_id=s.id and que.topic = '".$topicRow["id"]."'".$subqry;

										$firstResult = $db->select($firstQuery);
										if(mysqli_num_rows($firstResult)>1)
										{
											while($firstRow = mysqli_fetch_array($firstResult))
											{
												if(!in_array($firstRow["id"],$idsArray))
												{					
													$secondQuery = "select que.*,p.month,p.year ,p.name as 'exampaper',s1.sem from exm_paper_ans as ans,exm_paper_que as que,exm_paper as p,topic as t,semester s1,branch b,university u,subject s where ans.que_id = que.id and que.topic=t.id and que.paper_id = p.id and p.term=s1.id and s.b_id=b.id and p.university=u.id and t.sub_id=s.id and que.topic = '".$topicRow["id"]."' and que.id!='".$firstRow["id"]."'".$subqry;
													//echo "sec==".$secondQuery."<br/>";
													$secondResult = $db->select($secondQuery);
													if(mysqli_num_rows($secondResult)>1)
													{
														while($secondRow = mysqli_fetch_array($secondResult))
														{
															if(!in_array($secondRow["id"],$idsArray))
															{
																
																
															similar_text($firstRow[2],$secondRow[2],$percentage);
															//echo $percentage."<br/>";
																if($percentage>$minimumMatch && $percentage<100)
																{
																	if(!in_array($firstRow["id"],$idsArray))
																	{
																		$idsArray[] = $firstRow["id"];
																		
																		$que_string="Q-".$firstRow["que_no"]."(".$firstRow["sub_que"].") ";
																		$mn=getmonth($firstRow["month"]);
																	?>
                                                                     
                                                                    <tr>
                                                                        <td style="width:15%;text-align:left" class="td1">
                                                                        <h5><?php echo $que_string;?> </h5>
                                                                        </td>
                                                                       <td style="width:75%;text-align:left" class="td1">
                                                                        <a href="freq_fav_answers.php?qid=<?php echo $firstRow[0]?>&cnt=<?php echo $i?>&typ=freq&sid=<?php echo $sid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&yid=<?php echo $yid ?>&pid=<?php echo $pid ?>"><h5><?php echo $firstRow["question"]?></h5></a>
                                                                        </td>
                                                                         <td style="width:5%;text-align:left" class="td1">
                                                                       
                                                                            <h5 style="font-style:italic"><?php echo "(".$firstRow["marks"].")"?></h5>
                                                                      
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                    <td style="width:15%;text-align:left" class="td1"> </td>
                                                                    <td style="width:75%;text-align:right" class="td1"><h5 style="font-style:italic"><?php echo "(".$firstRow["sem"]." - ".$mn." -"?></h5> </td>
                                                                    <td style="width:15%;text-align:left" class="td1"><h5 style="font-style:italic">
                                                                    <?php echo $firstRow["year"].")"?></h5>
                                                                        </td></tr>            
                                                                   
                                                                    <?php
																	$i++;		
																							
																	}
																}
															}
														}
														
													}
												}
															
											}
										}
									}
								}

								$_SESSION["qids"]=$idsArray;
								
								
						?>
                                </tbody>
                            </table>
                               
                               
                               <?php
								}
								else
								{
									$subqry="";
									if($sid!="" )
									{
										
										$subqry.=" and s.id = '".$sid."'";
										
									}
									 if($bid!="")
									{
										
										$subqry.=" and s.b_id='".$bid."' ";
										
									}
									
									 if($uni!="")
									{
										
										$subqry.="and  p1.university='".$uni."'";
										
									}
									else if($yid!="")
									{
										$subqry.="and p1.year='".$yid."'";
	
									}
									
									$fav_qry="select q1.id,q1.question,q1.que_no,q1.sub_que,q1.marks,q1.optional,q1.main_que_optional,p1.month,p1.year,s1.sem from favorite f1,exm_paper_que q1,exm_paper_ans a1,exm_paper p1,semester s1,subject s,branch b1 where a1.que_id=q1.id and q1.paper_id=p1.id and f1.qid=q1.id and p1.term=s1.id and s.b_id= b1.id and q1.subject=s.id and  p1.iscomplete='y' and f1.uid='".$user_id."'".$subqry;
									
								
									$res_fav=$db->select($fav_qry);
									if($num_qry=mysqli_num_rows($res_fav)>0)
									{
									?>
                                   <table>
	                                   <tbody>
        							<?php
									$j=0;
										while($favourite=mysqli_fetch_array($res_fav))
										{
											$que_string="Q-".$favourite["que_no"]."(".$favourite["sub_que"].") ";
											$mon=getmonth($favourite["month"]);
											?>
                                           <tr>
                                            <td style="width:15%;text-align:left" class="td1">
                                            <h5><?php echo $que_string;?> </h5>
                                            </td>
                                           <td style="width:75%;text-align:left" class="td1">
                                            <a href="freq_fav_answers.php?qid=<?php echo $favourite[0]?>&pid=<?php echo $pid ?>&cnt=<?php echo $j?>&typ=fav&sid=<?php echo $sid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>&yid=<?php echo $yid ?>"><h5><?php echo $favourite["question"]?></h5></a>
                                            </td>
                                             <td style="width:5%;text-align:left" class="td1">
                                           
                                                <h5 style="font-style:italic"><?php echo "(".$favourite["marks"].")"?></h5>
                                          
                                             </td>
                                           </tr>
                                          <tr>
                                          	<td style="width:15%;text-align:left" class="td1"> </td>
                                         	 <td style="width:75%;text-align:right" class="td1"><h5 style="font-style:italic"><?php echo "(".$favourite["sem"]." - ".$mon." -"?></h5> </td>
                                          	<td style="width:15%;text-align:left" class="td1"><h5 style="font-style:italic">
                                          		<?php echo $favourite["year"].")"?></h5>
                                              </td>
                                          </tr>            
                                                   
                                                    <?php
											$j++;							
										}
                                                               
                                   	?>
    	                               </tbody>
                                   </table>
								<?php
								}
								else
								{
									?>
                                    <div class="features-content" >
                                            <h2 class="features-title" style="color:#f63643;!important">No data found</h2>
                                           
                                        </div>
									<?php
								}
							}
								
							   ?>
                                <div class="clear"></div>
                            </div>
							<!-- SIDEBAR -->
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
                            <!--! SIDEBAR -->
                         </div>
                      </div>
                   </section>
<?php
include("footer.php");
// rachna
?>