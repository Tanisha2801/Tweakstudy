<?php
include("header.php");
$user_id=isset($_SESSION["user_id"])?($_SESSION["user_id"] ?? ''):"";
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$pid=isset($_REQUEST["pid"])?($_REQUEST["pid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$tid=isset($_REQUEST["tid"])?($_REQUEST["tid"] ?? ''):"";
$imp=isset($_REQUEST["imp"])?($_REQUEST["imp"] ?? ''):"";
$type=isset($_REQUEST["type"])?($_REQUEST["type"] ?? ''):"";
$que_qry="";

 if($yid!="")
{

if($tid!="" && $uni=="" && $bid=="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and p.year='".$yid."' and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id group  by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}
else if($tid!="" && $uni!="" && $bid=="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and p.year='".$yid."' and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id group  by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}
else if($tid!="" && $uni=="" && $bid!="")
{
$que_qry="select q.*,s.sem,p.month,p.year,b.b_name from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,branch b,subject sub,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and p.year='".$yid."' and  p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";

}
else if($tid!="" && $uni!="" && $bid!="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and p.year='".$yid."' and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}

}
else 
{


if($tid!="" && $uni=="" && $bid=="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id group  by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}
else if($tid!="" && $uni!="" && $bid=="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id group  by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}
else if($tid!="" && $uni=="" && $bid!="")
{
$que_qry="select q.*,s.sem,p.month,p.year,b.b_name from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,branch b,subject sub,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and  p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";

}
else if($tid!="" && $uni!="" && $bid!="")
{
$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and q.subject='".$sid."' and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}

}


//echo $que_qry;
$res_que=$db->select($que_qry);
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
          <h2 class="uppercase text-start">Questions </h2>
          <div class=" dima-breadcrumbs breadcrumbs-end text-end">
              <span><a data-animated-link="fadeOut" href="index.php" title="Okab Theme Demo" class="trail-begin">Home</a>
              </span>
              <span class="sep">\</span>
              <span><a data-animated-link="fadeOut" href="" title="Shortcodes">Topics</a>
              </span>
              <span class="sep">\</span>
              <span>
              <span class="trail-end">Questions</span>
              </span>
          </div>
      </div>
  </div>
</section>
                <!-- BIG TITLE HERE -->
<section class="section" id="features">
    <div class="page-section-content overflow-hidden boxed-blog blog-list">
                        <div class="container blog">
                             <div class="dima-container float-end">
                                <h4 class="uppercase">
                                <?php
								
								
							
								$tpcqry="select t1.* from topic t1 where t1.id='".$tid."'";

								$res_tpc=$db->select($tpcqry);
								$tpcname=mysqli_fetch_array($res_tpc);

								echo $tpcname[2];

								?>
                                </h4>
                                <div class="hr-start"><i class="di-separator-s"></i>
                                </div>
                               <table border="0" class="table1">
									<tbody>
                                   
                                    <?php
									$i=0;
									$flag=0;
									$que_no="";$sub_que="";$opt="";$main_optional="";$marks="";$que_string="";
									$que_no1="";$sub_que1="";$opt1="";$main_optional1="";$marks1="";
									$cnt=0;
                                    while($question=mysqli_fetch_array($res_que))
                                    {							
										$mn1=getmonth($question[11]);		
										$que_no=$question["que_no"];
										$sub_que=$question["sub_que"];
										$opt=$question["optional"];
										$main_optional=$question["main_que_optional"];
										
										if($que_no==$que_no1 && $sub_que==$sub_que1 && $opt==$opt1 && $main_optional==$main_optional1)
										{
											$que_string="";
											$marks="";
											
										}
										else
										{
											if($question["sub_que"]!="")
											{
												$que_string="Q-".$que_no."(".$sub_que.") ";
											}
											else 
											{
												$que_string="Q-".$que_no." ";
											}
											if($question["optional"]=="true")
											{
												$que_string="OR".$que_string;
											}
											$marks=$question["marks"];
										}
										
										if($que_no==$que_no1 && $question["main_que_optional"]=="true" && $cnt==0 )
										{
											
										?>
                                        	<tr>
                                            	<td style="width:15%;text-align:left" class="td1"></td>
                                            	<td style="width:75%;text-align:center" class="td1">
                                                    <h5><?php echo "OR"?></h5>
                                                    </td>
                                                    <td style="width:5%;text-align:left" class="td1"></td>
                                            </tr>
                                        <?php
										$cnt++;
										}
										else
										{
											$cnt=0;
										}
										
									?>
                                    <tr>
										<td style="width:15%;text-align:left" class="td1">
                                        <h5><?php echo $que_string;?> </h5>
                                        </td>
                                        <td style="width:75%;text-align:left" class="td1">
                                        
                                        <a href="answer.php?qid=<?php echo $question[0]?>&pid=<?php echo $pid?>&cnt=<?php echo $i?>&bid=<?php echo $bid ?>&uni=<?php echo $uni?>&yid=<?php echo $yid ?>&typ=<?php echo $type ?>&tid=<?php echo $tid?>"><h5><?php echo $question["question"]?></h5></a>
                                        </td>
                                        <td style="width:5%;text-align:left" class="td1">
                                        <?php
                                        if($marks!="")
                                        {
										?>
                                        	<h5 style="font-style:italic"><?php echo "(".$marks.")"?></h5>
                                        <?php
                                        }
										?>
                                        
                                        </td>
                                        
                                    </tr>
                                    <?php 
											if($yid=="")
											{
									?>
                                    <tr>
                                     <td style="width:15%;text-align:left" class="td1">
                                     </td>
                                     <td style="width:75%;text-align:right" class="td1">
                                     		 	<h5 style="font-style:italic"><?php echo "(".$question[10]." - 	".$mn1." -"?></h5>
                                     </td>
                                    
                                     <td style="width:5%;text-align:left" class="td1">
                                        
                                        	<h5 style="font-style:italic"><?php echo $question[12].")"?></h5>
                                        
                                        
                                        </td>
                                    </tr>
                                                    
                                    <?php
											}
										$que_no1=$question["que_no"];
										$sub_que1=$question["sub_que"];
										$opt1=$question["optional"];
										$main_optional1=$question["main_que_optional"];
										$i++;
                                    }
                                    ?>
                                    
                                    </tbody>
								</table>
                                <div class="topaz-line full">
                                    <i class="di-separator"></i>
                                </div>
                               
                               
                               
                                <div class="clear"></div>
                            </div>
							<!-- SIDEBAR -->
                            <aside class="dima-sidebar float-start hidden-xsd" role="complementary" >
                                <!-- CATEGORIES WIDGET -->
                                <div class="widget">
                                    <h5 class="widget-title uppercase">
                                    <?php
										$subjectqry="select id,name from subject where id='".$sid."'";
										$sub_res=$db->select($subjectqry);
										$subject=mysqli_fetch_array($sub_res);
										echo str_replace('_','+',$subject[1]);
									?>
                                    
                                    </h5>
                                    <div class="widget-content">
                                        <ul class="with-border categories-posts">
                                            <?php
												
if($imp!="")
{
	if($imp=="sub")
	{
	
		
	
			if($sid!="" && $uni=="" && $bid=="")
		{
			$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper e where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."'  and t.id!='".$tid."' and e.id=que.paper_id and e.iscomplete='y' group by t.id order by noOfQuestion desc ";
		}
		else if($sid!="" && $uni!="" && $bid=="")
		{
			$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper e,university u where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id  and t.id!='".$tid."' and s.id='".$sid."' and e.id=que.paper_id and e.university=u.id and u.id='".$uni."' and e.iscomplete='y' group by t.id order by noOfQuestion desc ";
			//echo $topicqry;
		}
		else if($sid!="" && $uni=="" && $bid!="")
		{
			$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,branch br,exm_paper e where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."'  and t.id!='".$tid."' and  br.id='".$bid."' and br.id=s.b_id  and e.id=que.paper_id and e.iscomplete='y'  group by t.id order by noOfQuestion desc ";	
			//echo $topicqry."branch";
		}
		else if($sid!="" && $uni!="" && $bid!="")
		{
				$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper e,university u,branch br where t.sub_id=s.id and ans.que_id = que.id  and t.id!='".$tid."' and que.topic=t.id and s.id='".$sid."'  and  br.id='".$bid."' and br.id=s.b_id  and e.id=que.paper_id and e.university=u.id and u.id='".$uni."' and e.iscomplete='y' group by t.id order by noOfQuestion desc ";

		}
	
	
	}
	else if ($imp=="year")
	{
	
		
		if($tid!="" && $uni=="" && $bid=="")
{
		$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper p where p.sub_id=s.id and p.year='".$yid."' and p.id=que.paper_id and p.iscomplete = 'y' and t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and t.id!='".$tid."' group by t.id order by noOfQuestion desc  ";
		
}
else if($tid!="" && $uni!="" && $bid=="")
{
		$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper p,university u where p.sub_id=s.id and p.year='".$yid."' and t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and t.id!='".$tid."' and p.university =u.id and p.university='".$uni."' and p.id=que.paper_id and p.iscomplete = 'y' group by t.id order by noOfQuestion desc  ";


}
else if($tid!="" && $uni=="" && $bid!="")
{
	$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper p,branch b where p.sub_id=s.id and p.year='".$yid."'  and p.id=que.paper_id and p.iscomplete = 'y' and t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and t.id!='".$tid."' and s.b_id='".$bid."' and s.b_id =b.id group by t.id order by noOfQuestion desc  ";


}
else if($tid!="" && $uni!="" && $bid!="")
{
$topicqury="SELECT t.id,s.id,t.topic_name,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans,exm_paper p,university u,branch b where p.sub_id=s.id and p.year='".$yid."' and t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id='".$sid."' and t.id!='".$tid."' and p.university =u.id and p.university='".$uni."' and s.b_id='".$bid."' and s.b_id =b.id  and p.id=que.paper_id and p.iscomplete = 'y' group by t.id order by noOfQuestion desc  ";


	
}			

	}
	
}
else
{
 if($yid!="")
{
											
if($tid!="" && $uni=="" && $bid=="")
{

$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.year='".$yid."' and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";


}
else if($tid!="" && $uni!="" && $bid=="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,university u where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.year='".$yid."' and p1.university='".$uni."' and p1.university =u.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";
}
else if($tid!="" && $uni=="" && $bid!="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,branch b where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.year='".$yid."' and s1.b_id='".$bid."' and s1.b_id =b.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";
}
else if($tid!="" && $uni!="" && $bid!="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,university u,branch b where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.year='".$yid."' and p1.university='".$uni."' and p1.university =u.id  and s1.b_id='".$bid."' and s1.b_id =b.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";	
	
}
}
else 
{

if($tid!="" && $uni=="" && $bid=="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."'  and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";
}
else if($tid!="" && $uni!="" && $bid=="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,university u where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and p1.university='".$uni."' and p1.university =u.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";
}
else if($tid!="" && $uni=="" && $bid!="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,branch b where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."' and s1.b_id='".$bid."' and s1.b_id =b.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";
}
else if($tid!="" && $uni!="" && $bid!="")
{
$topicqury="select t1.id,s1.id,t1.topic_name,a1.id,a1.que_id,ep.subject,s1.name,p1.id,p1.name from exm_paper_ans a1,exm_paper_que ep,subject s1,topic t1,exm_paper p1,upload_paper up,university u,branch b where a1.que_id=ep.id and ep.subject=s1.id and ep.topic=t1.id and p1.sub_id=s1.id and s1.id='".$sid."'  and p1.university='".$uni."' and p1.university =u.id  and s1.b_id='".$bid."' and s1.b_id =b.id and p1.iscomplete='y' and p1.id=up.exm_paper_id and t1.id!='".$tid."' group by t1.id";	
	
}
}
}
											
												$paperres=$db->select($topicqury);
												$i=0;
												while($paper=mysqli_fetch_array($paperres))
												{
													if($i%7==0 && $i>0)
														{
														?>
															<li>
															
			                              
														<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>-->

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
                                                <a data-animated-link="fadeOut" href="topicquestions.php?tid=<?php echo $paper[0]?>&sid=<?php echo $paper[1]?>&bid=<?php echo $bid ?>&uid=<?php echo $uni?>&yid=<?php echo $yid ?>&imp=<?php echo $imp ?>&type=<?php echo $type ?>">
                                                
                                                <span class="float-start text-start"><?php echo $paper[2]?></span>
                                                <span class="float-end text-end"><?php //echo $paper[9]."-".$mn."-".$paper[3]?></span>
                                                </a>
                                            </li>
                                            	<?php
											$i++;	
												}
											?>
                                          
                                        </ul>
                                    </div>
                                </div>

                            </aside>
                            <!--! SIDEBAR -->
                         </div>
                      </div>
                   </section>
<?php
include("footer.php");
?>