<?php
include("header.php");
$userid=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$pid=isset($_REQUEST["pid"])?($_REQUEST["pid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$type=isset($_REQUEST["type"])?($_REQUEST["type"] ?? ''):"";
$qid=isset($_REQUEST["qid"])?($_REQUEST["qid"] ?? ''):"";
$cnt=isset($_REQUEST["cnt"])?($_REQUEST["cnt"] ?? ''):"";
$tid=isset($_REQUEST["tid"])?($_REQUEST["tid"] ?? ''):"";

$date=date("d/m/Y H:i");

 $urldata=$_SERVER["REQUEST_URI"];
$url=explode('?',$urldata);
$url2=explode('/',$urldata);

$cookie_name = "logback";
$cookie_value = $url2[1];
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_REQUEST["btn_comment"]) && ($_REQUEST["btn_comment"] ?? '')<>"")
{
	$topicid=($_REQUEST["topic"] ?? '');
	$comment=($_REQUEST["message"] ?? '');
	$papid=($_REQUEST["papid"] ?? '');
	$queid=($_REQUEST["queid"] ?? '');
	$cc=($_REQUEST["cc"] ?? '');
	
	$backurl=($_COOKIE["logback"] ?? '');
	$qry="insert into user_comment values(NULL,'".$papid."','".$topicid."','".$queid."','".$date."','".$comment."','".$userid."','1')";

	$resp=$db->insert($qry);

	header("location:$backurl");
}
if(isset($_REQUEST["flg"]) && ($_REQUEST["flg"] ?? '')=="del")
{
	
	$cid=($_REQUEST['cid'] ?? '');
	$c=($_REQUEST['cnt'] ?? '');
	$pid=($_REQUEST['pid'] ?? '');
	$qid=($_REQUEST['qid'] ?? '');
	$backurl=($_COOKIE["logback"] ?? '');
	$qry="delete from user_comment where id='".$cid."'";
	
    $db->delete($qry);
	
	
	header("location:$backurl&msg=del");
	
}

if(isset($_REQUEST["tid"]) && ($_REQUEST["tid"] ?? '')<>"")
{
	
	if($tid!="" && $uni=="" && $bid=="")
	{
	$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
	}
	else if($tid!="" && $uni!="" && $bid=="")
	{
	$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
	}
	else if($tid!="" && $uni=="" && $bid!="")
	{
	$que_qry="select q.*,s.sem,p.month,p.year,b.b_name from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,branch b,subject sub,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and  p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id   group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
	
	}
	else if($tid!="" && $uni!="" && $bid!="")
	{
	$que_qry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
	}

}
else
{
	
$que_qry="select q.* from exm_paper_que as q,exm_paper_ans a where  a.que_id=q.id and q.paper_id='".$pid."'  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id";
}

$res_que=$db->select($que_qry);
$total_que=mysqli_num_rows($res_que);

function getmonth($mnth)
{
    $month="";
	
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

<link rel="stylesheet" href="prettify.css" />
<script src="run_prettify.js"></script>
<!--<script type="text/javascript" src="source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="source/jquery.fancybox.css?v=2.1.5" media="screen" />-->
<style>
ol.linenums { margin-top: 0; margin-bottom: 0 } /* IE indents via margin-left */
li.L0,
li.L1,
li.L2,
li.L3,
li.L5,
li.L6,
li.L7,
li.L8 { list-style-type:decimal /* <<< remove this! */ }
 Alternate shading for lines 
li{ background: #FFF  !important}
#htmlXmp{
	margin:0px !important;
	padding:0px !important;

}
ol, ul.square, ul.circle, ul.disc {
    margin-left:0px !important;
}

code, pre {
    background: none !important
}
pre.prettyprint{
    width: auto;
    overflow: scroll;
    
	display:block;
	min-height:500px !important;
	height:500px ;

}
pre {
    background:none !important;
    padding:3px !important;
   box-shadow: inset 0 0 0 0 black !important;
    white-space: none !important;
 	line-height: none !important;
    border-width:0px !important;
    border-style: solid !important;
    font-family: font_lato  !important;
}
h5{
	color:#3f51b5 !important;
}
h2{
	word-wrap: break-word;
	width: 75%;
	word-break: break-all !important;
	line-height: 1em !important;
}
@font-face {
    font-family: "font_lato";
    src: url("admin/webservice/fonts_lato/Lato-Regular.ttf") format("truetype");
}
pre p,pre ul,pre li{
 font-size: 0.875rem !important;
line-height: 1.0rem !important;
letter-spacing: 0.01em !important;
word-spacing: 0.01em !important;
}

</style>
 <!-- BIG TITLE HERE -->
        <section class="title_container start-style">
          <div class="page-section-content ">
              <div class="container page-section ">
              	<?php
				$paperqry="select * from exm_paper where id='".$pid."'";
				$res_paper=$db->select($paperqry);
				$paper=mysqli_fetch_array($res_paper);
				if($tid!="")
				{
					$topicqry="select * from topic where id='".$tid."'";
					$res_topic=$db->select($topicqry);
					$topicnm=mysqli_fetch_array($res_topic);
					?>
                     <h3 class="uppercase text-start"><?php echo $topicnm["topic_name"]?>-Questions</h3>
                    <?php
				}
				else
				{
					$month=getmonth($paper["month"]);
				?>
                  <h3 class="uppercase text-start"><?php echo $paper[1].'-'.$month.'-'.$paper[3]?></h3>
                  <?php
				}
				?>
                  <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                      <span><a data-animated-link="fadeOut" href="index.php"  class="trail-begin">Home</a>
                      </span>
                      <span class="sep">\</span>
                      <span><a data-animated-link="fadeOut" href="<?php echo ($_COOKIE["backurl"] ?? '');?>" >Questions</a>
                      </span>
                      <span class="sep">\</span>
                      <span>
                      <span class="trail-end">Answers</span>
                      </span>
                  </div>
              </div>
          </div>
        </section>
        
                <!-- BIG TITLE HERE -->  
<section class="section" id="features">
	<div class="page-section-content overflow-hidden boxed-blog blog-list">
       
                <!-- NEXT AND PREVIOUS POST -->
                <nav  class="nav-slit">
                    <!-- PREVIOUS -->
                    <a class="prev" href="javascript: prev_btn()" id="prev" name="prev">
                    <span class="slit-wrap">
                    <i class="fa fa-angle-left"></i>
                    </span>
                   
                    </a>
                    <!--! PREVIOUS -->
                    <!-- NEXT -->
                    <a  class="next" href="javascript: next_btn()" id="next" name="next">
                    <span class="slit-wrap">
                    <i class="fa fa-angle-right"></i>
                    </span>
                   
                    </a>
                    <!--! NEXT -->
                </nav>
                <!--! NEXT AND PREVIOUS POST -->
                <!-- SECTION -->
        <div class="container blog">
                            <!-- POST CONTENTS -->
                            <div class="dima-container float-end">
                                <!-- POST -->
                                <div class="post ">
                                    <?php
										$ans_qry="select q1.*,a1.id,a1.ans from exm_paper_que q1,exm_paper_ans a1 where a1.que_id=q1.id and a1.que_id='".$qid."'";
										//echo $ans_qry;
										$res_ans=$db->select($ans_qry);
										$answer=mysqli_fetch_array($res_ans);
										
										if($answer["sub_que"]!="")
											{
												$questr="Q-".$answer["que_no"]."(".$answer["sub_que"].") ";
											}
											else 
											{
												$questr="Q-".$answer["que_no"]." ";
											}
											if($answer["optional"]=="true")
											{
												$questr="OR".$questr;
											}
											
											$ans=trim($answer["question"],"<p>");
											$ans=trim($ans,"</p>");
											
											//$mrk=trim($answer["marks"],"<p></p>");
									?>
                                    <div id="data1">
                                    <div class="post-meta box" id="que1">
                                    	<h5 ><?php echo $questr."".$ans?>
                                    	<span style="float:right;font-style:italic">
                                    	<?php echo "(".$answer["marks"]?>-Marks)</span> </h5>
                                    </div>
                                    <div class="post-content box" style="padding:0px !important;" id="ans">
                                    	 <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre  class="prettyprint linenums:1" >
											  <?php 
                                                echo $answer["ans"];
                                              ?> 
                                      		</pre>
                                         </body>
                                    </div>
                                    </div>
                                </div>
                                <input type="hidden" name="cnt" id="cnt" value="<?php echo $cnt?>"/>
                                <input type="hidden" name="p_id"  id="p_id" value="<?php echo $pid?>"/>
                                <input type="hidden" name="tid"  id="tid" value="<?php echo $tid?>"/>
                                <input type="hidden" name="bid"  id="bid" value="<?php echo $bid?>"/>
                                <input type="hidden" name="uni"  id="uni" value="<?php echo $uni?>"/>
                                <input type="hidden" name="num" id="num" value="<?php echo $total_que?>"/>
                                <!--! POST -->
                              <div style="text-align:center">
                                    <a href="javascript: first_btn()" class="button stroke" data-direction="down"><< First</a>    
                                    <a href="javascript: last_btn()" class="button stroke" data-direction="down">Last >></a>    
                                
                                   <button class="icon button stroke" data-direction="down" id="fsbutton" >Go Fullscreen</button>    
                                    <a href="alternate_ans.php?<?php echo $url[1];?>&page=<?php echo $url[0]?>" class="button stroke" data-direction="down">Got a better answer?</a>
                                </div>
                                <?php
								$alternate_qry="select ua.*,q1.question,r1.userid from user_answer ua,exm_paper_que q1,reg r1 where ua.qid=q1.id and ua.posted_by=r1.id and qid='".$qid."' and ua.status=1";
								//echo $alternate_qry;
								$res_alternate=$db->select($alternate_qry);
								$i=0;
								if(mysqli_num_rows($res_alternate)>0)
								{
								
								?>
                                <!-- AUTHOR -->
                                <div id="alternate"> 
                                <section class="dima-author-box box clearfix">
                                    
                                    <div class="dima-author-info">
                                      <div class="dima-container float-start" style="width:100%">
                                <!-- STYLE (1) -->
                                
                                <ul class="dima-accordion" id="accordion" >
                                <?php
									
									while($alternate=mysqli_fetch_array($res_alternate))
									{
										//$alternate_que1=trim($alternate["question"],"<p>");
										//$alternate_que2=trim($alternate_que1,"</p>");
								?>
                                
                                    <li class="panel dima-accordion-group">
                                        <div class="dima-accordion-header">
                                            <a data-animated-link="fadeOut" class="dima-accordion-toggle collapsed" href="#collapse<?php echo $i?>" data-toggle="collapse" data-parent="#accordion"><?php echo "Alternate answer -".($i+1)?><span style="float:right"><div><?php echo "Posted by-".$alternate["userid"]?></span></div><font size="-2" style="float:right"><?php echo $alternate["date"]?></font></a>	
                                        </div>
                                        <div id="collapse<?php echo $i?>" class="dima-accordion-content collapse">
                                            <p class="dima-accordion-inner">
                                            	<body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre  class="prettyprint linenums:1" >
											  <?php 
                                                echo $alternate["ans"];
                                              ?> 
                                      		</pre>
                                         </body>
                                            
                                            </p>
                                        </div>
                                    </li>
                                    <?php
									$i++;
										}
									?>
                                    
                                </ul>
                                <!--! STYLE (1) -->
                                
                                
                            </div> 
                                       
                                       
                                    </div>
                                </section>
                                </div>
                                <!--! AUTHOR -->
                               <?php
									}
									$comqry="select u1.*,r1.userid,r1.image,r1.type,r1.id from user_comment u1,reg r1 where u1.posted_by=r1.id and  que_id='".$qid."' order by u1.id DESC";
//								echo $comqry;
								$cmt=$db->select($comqry);
								$numcmt=mysqli_num_rows($cmt);
								
								?>
                                <!-- COMMENTS BOX -->
                                <div class="dima-comments-list box" >
									<div id="data2">
                                <?php
									
									if($numcmt>0)
									{
									
								?>
                                    <h5 class="h-comment">
                                    <span>
                                    <small>(<?php echo $numcmt?>)</small>COMMENTS</span>
                                    </h5>
                                    <!-- COMMENTS -->
                                    
                                    <ol class="dima-comment" >
                                    <?php
                                    while($comment=mysqli_fetch_array($cmt))
									{
									
									?>
                                        <!-- COMMENT (1) -->
                                        <li>
                                            <div class="content-comment">
                                                <div class="dima-comment-img hidden-xsd ">
                                               	<?php
												if($comment[9]!="")
												{
												
												  if($comment["type"]=="facebook")
												  {
												  ?>
													  <a data-animated-link="fadeOut" href=""><img src="<?php echo $comment[9]?>" alt=""> </a>
												  <?php	
												  }
												  else
												  {
												  ?>
													  <a data-animated-link="fadeOut" href=""><img src="images/<?php echo $comment[9]?>" alt=""> </a>
												  <?php	
												  }
												}
												else
												{?>
                                                	 <a data-animated-link="fadeOut" href=""><img src="images/user.svg" alt=""> </a>
												<?php	
												}
												?>
                                                    
                                                   
                                                </div>
                                                <div class="dima-comment-entry">
                                                    <ul class="user-comment-titel">
                                                        <li><a data-animated-link="fadeOut" href=""><h6><?php echo $comment[8]?></h6></a>
                                                        </li>
                                                        <li>
                                                      	  <time class="comment-time"><?php echo $comment[4]?></time>
                                                    	</li>
                                                   
                                                	</ul>
                                                <section class="comment-content">
                                                    <p><?php echo $comment[5]?></p>
                                                    <?php
													if($comment[11]==$userid)
													{
													?>
                                                    	<img src="images/Recycle_Bin_Full.png" alt="delete"  style="float:right;width:20px;height:20px"  onClick="delete_this('<?php echo $comment[0];?>')"/>
                                                    <?php	
													}
													?>
                                                    
                                                </section>
                                            </div>
                                        </div>
                                    </li>
                                    <!--! COMMENT (1) -->
                                    <?php
									}
									?>
                                                           
                </ol>
                <?php
									}
				?>
					</div>
                <!--! COMMENTS -->
                <!-- LEAVE A REPLY -->
                <h5 class="leave-reply">Leave a Comment</h5>
                <form action="#" method="post" class="form-small form" id="comment" novalidate>
                    
                    <div class="field">
                        <textarea id="message" name="message" class="textarea" placeholder="Comment" required aria-required="true"></textarea>
                    </div>
                    <input type="hidden" name="topic" id="topic" value="<?php echo $answer[4]?>"/>
                    <input type="hidden" name="papid"  id="papid" value="<?php echo $pid?>"/>
                    <input type="hidden" name="queid"  id="queid" value="<?php echo $qid?>"/>
                    <input type="hidden" name="cc" id="cc" value="<?php echo $cnt?>"/>
                    <input type="hidden" name="user" id="user" value="<?php echo $userid?>" />
                    <!-- BUTTON -->
                    <div class="text-center">
                        <input type="submit" value="POST COMMENT" class="button fill" name="btn_comment" id="btn_comment">
                    </div>
                    <!--! BUTTON -->
                </form>
                <!--! LEAVE A REPLY -->
            </div>
            <!--! COMMENTS BOX -->
        </div>
        <!--! POST CONTENTS -->
        <!-- SIDEBAR -->
       <div class="dima-sidebar float-start hidden-xsd">
                        <!-- CATEGORIES WIDGET -->
                        <div class="widget">
                            <h5 class="widget-title ">Questions</h5>
                            <div class="widget-content">
                                <ul class="with-border categories-posts">
                                    <?php
									$que_no="";$sub_que="";$opt="";$main_optional="";$marks="";$que_string="";
									$que_no1="";$sub_que1="";$opt1="";$main_optional1="";$marks1="";
									$i=0;
									$j=0;
										while($question=mysqli_fetch_array($res_que))
										{
											$que_no=$question["que_no"];
											$sub_que=$question["sub_que"];
											$opt=$question["optional"];
											$main_optional=$question["main_que_optional"];
											
											if($que_no==$que_no1 && $sub_que==$sub_que1 && $opt==$opt1 && $main_optional==$main_optional1)
											{
												
												$que_string="(".$sub_que.") ";
												
												$marks=$question["marks"];;
												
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
											
											if($que_no==$que_no1 && $question["main_que_optional"]=="true" && $i==0 )
											{
												?>
                                                <li>OR
                                        		
		                                    	</li>
                                                <?php
												$i++;
											}
											else
											{
												$i=0;
											}
											
											if($cnt==$j)
											{
											?>
                                            <li class="text" style="background: aliceblue none repeat scroll 0% 0%;" id="li<?php echo $j?>">
                                            <?php
											}
											else
											{
											?>
                                            <li class="text" id="li<?php echo $j?>">
                                            <?php
											}
										
										if($tid!="")
										{
										?>	
										 <a data-animated-link="fadeOut"  data-toggle="tooltip" data-placement="right" title="<?php echo $question["question"]?>" href="answer.php?qid=<?php echo $question[0]?>&pid=<?php echo $pid?>&cnt=<?php echo $j?>&tid=<?php echo $tid?>&bid=<?php echo $bid?>&uni=<?php echo $uni?>" style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:200px;display:inline-block;"><div style="font-size: 14px;height: 25px !important;line-height: 20px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $que_string."".trim($question["question"],'<p></p>')?></div></a>
										<?php	
										}
										else
										{
										?>
                                         <a data-animated-link="fadeOut"  data-toggle="tooltip" data-placement="right" title="<?php echo $question["question"]?>" href="answer.php?qid=<?php echo $question[0]?>&pid=<?php echo $pid?>&cnt=<?php echo $j?>" style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:200px;display:inline-block;"><div style="font-size: 14px;height: 25px !important;line-height: 20px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $que_string."".trim($question["question"],'<p></p>')?></div></a>
                                        <?php
										}
										?>
                                        
                                            
                                        	
                                            <?php
											$qryfav="select *from favorite where qid='".$question[0]."' and uid='".$userid."'";
											//echo $qryfav;
											$resfav=$db->select($qryfav);
											$numfav=mysqli_num_rows($resfav);
											$rowfav=mysqli_fetch_array($resfav);
											if(isset($_SESSION["userid"]))
											{
												$userid=$userid;
											}
											else
											{
												$userid="not";
											}
											if($question[0]==($rowfav[1] ?? null))
											{
											?>
                                           
                                       <span style="float:right;text-align:center" ><div id="fav<?php echo $j?>"><input type='image' src='images/heart.png' name='fav' id='fav' width='20' height='20' onClick="addfav(false,'<?php echo $question[0]?>','<?php echo $j?>','<?php echo $userid?>')" /></div><font style="font-style:italic;margin-right:2%"><?php echo $marks?>-Marks</font></span>
		                                    
                                            <?php	
											}
											else
											{
											?>
                                            
                                            <span style="float:right;text-align:center" ><div id="fav<?php echo $j?>"><input type='image' src='images/heart_outline-512.png' name='fav' id='fav' width='20' height='20' onClick="addfav(true,'<?php echo $question[0]?>','<?php echo $j?>','<?php echo $userid?>')" /></div><font style="font-style:italic"><?php echo $marks?>-Marks</font></span>
                                           
		                                   
                                            <?php
											}
											?>
                                           
                                             </li>    
                                        <?php
										
										$que_no1=$question["que_no"];
										$sub_que1=$question["sub_que"];
										$opt1=$question["optional"];
										$main_optional1=$question["main_que_optional"];
										$j++;
										}
									?>
                                    
                                    
                                </ul>
                            </div>
                        </div>
        <!--! SIDEBAR -->
    </div>        
             
	</div>
</section>
<!--script for dailogue box--> 
<script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css">
 <!-- script over-->
 
 
 <script src="js/jquery-1.10.2.js"></script>
<script type="text/javascript">

$(document).ready(function() {

		 $( "#ans" ).focus();
			
		var c=+$('#cnt').val();
	
		c+=1;
	
		var total_que=<?php echo $total_que?>;
	

		if(total_que==c)
		{
			$('#next').hide();
			$('#last').hide();
		}
		
		if(c==1)
		{
			$('#prev').hide();
			$('#first').hide();
			
		}
		
		$("#cmnt").hide();

	
	
	
	
	});
	
	
$( "#comment" ).submit(function( event ) {

var user=document.getElementById('user').value;


if(user=="")
{
	openloginalert();
	 event.preventDefault();
}
 
});
function prev_btn()
{
	 var c=+$('#cnt').val();
	// alert(c);
	 c-=1;
	 var pid=document.getElementById('p_id').value;
	 var tid=document.getElementById('tid').value;
	 var bid=document.getElementById('bid').value;
	 var uni=document.getElementById('uni').value;
		
	 var cnt_url=<?php echo $cnt?>;
	
	
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&pid="+pid+"&tid="+tid+"&uni="+uni+"&bid="+bid+"&typ=normal",
			success: function(resp){
		
			
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			
		
			 $('#next').show();
			 if(c==0)
			{
				$('#prev').hide();
			}
			PR.prettyPrint();
			}
			
			
		});
		var pre=c+1;
		
		$('#li'+cnt_url).css('background-color','transparent');
		$('#li'+pre).css('background-color',"transparent");
		$('#li'+c).css('background-color',"aliceblue");
		
	
}

function next_btn()
{
	var c=+$('#cnt').val();
	 
	 c+=1;
	 //alert(c);
	 var pid=document.getElementById('p_id').value;
	  var tid=document.getElementById('tid').value;
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 //alert(pid);
	
	  var cnt_url=<?php echo $cnt?>;
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&pid="+pid+"&tid="+tid+"&uni="+uni+"&bid="+bid+"&typ=normal",
			success: function(resp){
			
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			//alert(c);
			$('#full').html('');
			$('#full').append(data[3]);
			 $('#prev').show();
			$('#first').show();
			var total=+document.getElementById('num').value;
			//alert(total);
			if(c==total-1)
			{
				$('#next').hide();
			}
			PR.prettyPrint();
			}
		});
		var nxt=c-1;
		
		$('#li'+cnt_url).css('background-color','transparent');
		$('#li'+nxt).css('background-color',"transparent");
		$('#li'+c).css('background-color',"aliceblue");
}
function first_btn()
{
	 var c=0;
	
	 var pid=document.getElementById('p_id').value;
	  var tid=document.getElementById('tid').value;
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&pid="+pid+"&tid="+tid+"&uni="+uni+"&bid="+bid+"&typ=normal",
			success: function(resp){
			
			var data=resp.split('~');
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			//alert(c);
			
			 $('#prev').hide();
			 $('#next').show();
			 $('#last').show();
			
			PR.prettyPrint();
			}
		});
		$('#li'+cnt).css('background-color','transparent');
		
		$('#li'+c).css('background-color',"aliceblue");
}
function last_btn()
{
	 var c=+$('#num').val();
	
	 c-=1;
	 var pid=document.getElementById('p_id').value;
	  var tid=document.getElementById('tid').value;
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	 $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&pid="+pid+"&tid="+tid+"&uni="+uni+"&bid="+bid+"&typ=normal",
			success: function(resp){
			
			var data=resp.split('~');
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			//alert(c);
			$('#next').hide();
			$('#prev').show();
			$('#first').show();
			
			PR.prettyPrint();
			}
		});
		$('#li'+cnt).css('background-color','transparent');
		
		$('#li'+c).css('background-color',"aliceblue");
}
function addfav(flg,qid,j,userid)
{
	
	if(userid=="not")
	{
		openloginalert();
	}
	else
	{
		
	 $.ajax({
		 
		 type:"POST",
		 url:"ajaxdata.php?action=addfav",
		 data:"qid="+qid+"&flg="+flg+"&j="+j,
			success: function(resp){
			
			var data=resp.split('~');
		 	$('#fav'+j).html('');
			
			$('#fav'+j).append(data[0]);

			if(data[1]==1)
			{

			document.getElementById("que1").style.color = "red !important";

				
			}
	
			}
		 });
	}
}
function delete_this(id)
{
	
	var c=document.getElementById('cnt').value;
	var qid=<?php echo $qid?>;
	var pid=document.getElementById('p_id').value;
	if(confirm("Are you sure to delete data?"))
	{
		
		var loc="answer.php?flg=del&cnt="+c+"&cid="+id+"&qid="+qid+"&pid="+pid;
		
		window.location=loc;
	}
}
function openloginalert()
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
		  closeOnCancel: true,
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

<script>

/* 
Native FullScreen JavaScript API
-------------
Assumes Mozilla naming conventions instead of W3C for now
*/

(function() {
	var 
		fullScreenApi = { 
			supportsFullScreen: false,
			isFullScreen: function() { return false; }, 
			requestFullScreen: function() {}, 
			cancelFullScreen: function() {},
			fullScreenEventName: '',
			prefix: ''
		},
		browserPrefixes = 'webkit moz o ms khtml'.split(' ');
	
	// check for native support
	if (typeof document.cancelFullScreen != 'undefined') {
		fullScreenApi.supportsFullScreen = true;
	} else {	 
		// check for fullscreen support by vendor prefix
		for (var i = 0, il = browserPrefixes.length; i < il; i++ ) {
			fullScreenApi.prefix = browserPrefixes[i];
			
			if (typeof document[fullScreenApi.prefix + 'CancelFullScreen' ] != 'undefined' ) {
				fullScreenApi.supportsFullScreen = true;
				
				break;
			}
		}
	}
	
	// update methods to do something useful
	if (fullScreenApi.supportsFullScreen) {
		fullScreenApi.fullScreenEventName = fullScreenApi.prefix + 'fullscreenchange';
		
		fullScreenApi.isFullScreen = function() {
			switch (this.prefix) {	
				case '':
					return document.fullScreen;
				case 'webkit':
					return document.webkitIsFullScreen;
				default:
					return document[this.prefix + 'FullScreen'];
			}
		}
		fullScreenApi.requestFullScreen = function(el) {
			return (this.prefix === '') ? el.requestFullScreen() : el[this.prefix + 'RequestFullScreen']();
		}
		fullScreenApi.cancelFullScreen = function(el) {
			
			return (this.prefix === '') ? document.cancelFullScreen() : document[this.prefix + 'CancelFullScreen']();
			
		}		
	}
	
	// jQuery plugin
	if (typeof jQuery != 'undefined') {
		jQuery.fn.requestFullScreen = function() {
	
			return this.each(function() {
				var el = jQuery(this);
				if (fullScreenApi.supportsFullScreen) {
					fullScreenApi.requestFullScreen(el);
				}
			});
		};
	}

	// export api
	window.fullScreenApi = fullScreenApi;	
})();

</script>

<script>

// do something interesting with fullscreen support
var fsButton = document.getElementById('fsbutton'),
	fsElement = document.getElementById('ans');

if (window.fullScreenApi.supportsFullScreen) {
	//fsStatus.innerHTML = 'YES: Your browser supports FullScreen';
	//fsStatus.className = 'fullScreenSupported';
	
	// handle button click
	fsButton.addEventListener('click', function() {
		fsElement = document.getElementById('ans');
		window.fullScreenApi.requestFullScreen(fsElement);
		
	
	}, true);
	
	//
	
	document.addEventListener("fullscreenchange", function () {
		if(document.fullscreen==true)
		{
					
				$('.prettyprint').height('1000');				
			
		}
		else
		{
			
				
				$('.prettyprint').height('500');
				
		}

}, false);

document.addEventListener("mozfullscreenchange", function () {
			if(document.mozFullScreen==true)
			{
				
				
				
				$('.prettyprint').height('1000');
			}
			else
			{
				
				$('.prettyprint').height('500');
				
				
			}
    
}, false);

document.addEventListener("webkitfullscreenchange", function () {
		if(document.webkitIsFullScreen)
		{
			
				
				$('.prettyprint').height('1000');
		}
		else
		{
				
				$(".prettyprint").attr('style', 'height: 500px !important');
			
		}
}, false);

document.addEventListener("msfullscreenchange", function () {
	
}, false);
	
	
} else {

	
}

</script>
<?php
include("footer.php");
//rachna
?>
