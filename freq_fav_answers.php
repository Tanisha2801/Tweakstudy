<?php
include("header.php");

$userid=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$pid=isset($_REQUEST["pid"])?($_REQUEST["pid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$typ=isset($_REQUEST["typ"])?($_REQUEST["typ"] ?? ''):"";
$qid=isset($_REQUEST["qid"])?($_REQUEST["qid"] ?? ''):"";
$cnt=isset($_REQUEST["cnt"])?($_REQUEST["cnt"] ?? ''):"";

$qids=isset($_SESSION["qids"])?($_SESSION["qids"] ?? ''):"";

$urldata=$_SERVER["REQUEST_URI"];
 $url=explode('?',$urldata);
$url2=explode('/',$urldata);
$cookie_name = "logback";
$cookie_value = $url2[1];
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

$date=date("d/m/Y H:i");

if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_REQUEST["btn_comment"]) && ($_REQUEST["btn_comment"] ?? '')<>"")
{
	$topicid=($_REQUEST["topic"] ?? '');
	$comment=($_REQUEST["message"] ?? '');
	$papid=($_REQUEST["papid"] ?? '');
	$queid=($_REQUEST["queid"] ?? '');
	$cc=($_REQUEST["cc"] ?? '');
	$sid=($_REQUEST["sid"] ?? '');
	$typ=($_REQUEST["typ"] ?? '');
	$backurl=($_COOKIE["logback"] ?? '');

	
	$qry="insert into user_comment values(NULL,'".$papid."','".$topicid."','".$queid."','".$date."','".$comment."','".$userid."','1')";

	$resp=$db->insert($qry);
	//$xy="qid=$id&pid=$pic&c=$cc";
	//$var=simple_crypt($key,$xy,$action='encrypt');
	if($typ=="fav")
	{
		header("location:$backurl");
	}
	else
	{
		header("location:$backurl");
	}
	
}
if(isset($_REQUEST["flg"]) && ($_REQUEST["flg"] ?? '')=="del")
{
	
	$cid=($_REQUEST['cid'] ?? '');
	$c=($_REQUEST['cnt'] ?? '');
	$pid=($_REQUEST['pid'] ?? '');
	$qid=($_REQUEST['qid'] ?? '');
	$sid=($_REQUEST['sid'] ?? '');
	
	$qry="delete from user_comment where id='".$cid."'";
	$typ=($_REQUEST["typ"] ?? '');
	$db->delete($qry);
	$backurl=($_COOKIE["logback"] ?? '');
	if($typ=="fav")
	{
		header("location:$backurl");
	}
	else
	{
		header("location:$backurl");
	}
	
}

if($typ=="fav")
{
    $subqry="";
	if($sid!="")
	  {
		  
		  $subqry.=" and s.id = '".$sid."'";
		  
	  }
	  if($bid!="")
	  {
		  
		  $subqry.=" and  s.b_id='".$bid."'";
		  
	  }
	  
	  if($uni!="")
	  {
		  
		  $subqry.=" and  p1.university='".$uni."'";
		  
	  }
	  if($yid!="")
	  {
		  $subqry.="and p1.year='".$yid."'";

	  }
	  
	$que_qry="select q1.id,q1.question,q1.que_no,q1.sub_que,q1.marks,q1.optional,q1.main_que_optional,q1.paper_id,p1.month,p1.year,s1.sem,q1.subject from favorite f1,exm_paper_que q1,exm_paper_ans a1,exm_paper p1,semester s1,subject s,branch b1 where a1.que_id=q1.id and q1.paper_id=p1.id and f1.qid=q1.id and p1.term=s1.id and s.b_id=b1.id and q1.subject=s.id and  p1.iscomplete='y' and f1.uid='".$userid."'".$subqry;

}


$res_que=$db->select($que_qry);
$total_que=mysqli_num_rows($res_que);
?>

<link rel="stylesheet" href="prettify.css" />
<script src="run_prettify.js"></script>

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
 	line-height: 1.0rem !important;
    border-width:0px !important;
    border-style: solid !important;
    font-family: font_lato  !important;
}
h5{
	color:#3f51b5; !important;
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
				if($typ=="fav")
				{
					$title="Favourite";
					?>
                     <h3 class="uppercase text-start">Favourites</h3>
                    <?php
				}
				else
				{
					$title="Frequently asked ";
				?>
                  <h3 class="uppercase text-start">Frequently Asked</h3>
                  <?php
				}
				?>
                  <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                      <span><a data-animated-link="fadeOut" href="#" title="Okab Theme Demo" class="trail-begin">Home</a>
                      </span>
                      <span class="sep">\</span>
                      
                      <span><a data-animated-link="fadeOut" href="<?php echo ($_COOKIE["backurl"] ?? '');?>" title="Shortcodes"><?php echo $title?>Questions</a>
                      </span>
                      <span class="sep">\</span>
                      <span>
                      <span class="trail-end">Alternate Answers</span>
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
                    <?php
                    if($typ=="fav")
                    {
					?>
                    	<a class="prev" href="javascript: prev_btn()" id="prev" name="prev">
                        <span class="slit-wrap">
                        <i class="fa fa-angle-left"></i>
                        </span>
                       
                        </a>
					<?php
                    }
					else
					{
					?>
                    
                    	<a class="prev" href="javascript: prev_btn_freq()" id="prev" name="prev">
                        <span class="slit-wrap">
                        <i class="fa fa-angle-left"></i>
                        </span>
                       
                        </a>
                    <?php
					}
					?>
                    
                    <!--! PREVIOUS -->
                    <!-- NEXT -->
                    <?php
					if($typ=="fav")
					{
					?>
                    	<a  class="next" href="javascript: next_btn()" id="next" name="next">
                        <span class="slit-wrap">
                        <i class="fa fa-angle-right"></i>
                        </span>
                       
                        </a>
                    <?php
					}
					else
					{
					?>
                        <a  class="next" href="javascript: next_btn_freq()" id="next" name="next">
                        <span class="slit-wrap">
                        <i class="fa fa-angle-right"></i>
                        </span>
                       
                        </a>
                    <?php
					}
					?>
                    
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
                                    <div class="post-meta box" >
                                    	<h5><?php echo $questr."".$ans?>
                                    	<span style="float:right;font-style:italic">
                                    	<?php echo "(".$answer["marks"]?>-Marks)</span> </h5>
                                    </div>
                                    <div class="post-content box" style="padding:0px !important;" id="ans">
                                    	 <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre  class="prettyprint linenums:1" id="mypre" >
											  <?php 
                                                echo $answer["ans"];
                                              ?> 
                                      		</pre>
                                         </body>
                                    </div>
                                    </div>
                                </div>
                                <input type="hidden" name="cnt" id="cnt" value="<?php echo $cnt?>"/>
                                

                                <input type="hidden" name="bid"  id="bid" value="<?php echo $bid?>"/>
                                <input type="hidden" name="uni"  id="uni" value="<?php echo $uni?>"/>
                                <input type="hidden" name="num" id="num" value="<?php echo $total_que?>"/>
                                <!--! POST -->
                                 <div style="text-align:center">
                                <?php
								if($typ=="fav")
								{
								?>
                                     <a href="javascript: first_btn()" class="button stroke" data-direction="down"><< First</a>    
                                     <a href="javascript: last_btn()" class="button stroke" data-direction="down">Last >></a>    
                                <?php
								}
								else
								{
								?>
                                	<a href="javascript: first_btn_freq()" class="button stroke" data-direction="down"><< First</a>    
                           			 <a href="javascript: last_btn_freq()" class="button stroke" data-direction="down">Last >></a>    
                                <?php
								}
								?>
                          <button class="icon button stroke" data-direction="down" id="fsbutton" >Go Fullscreen</button>    
                          
                            <!--<button class="icon button stroke" data-direction="down">Go Fullscreen</button>-->
                            <a href="alternate_ans.php?<?php echo $url[1];?>&page=<?php echo $url[0]?>" target="_blank" class="button stroke" data-direction="down">Got a better answer?</a>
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
									
								?>
                                
                                    <li class="panel dima-accordion-group">
                                        <div class="dima-accordion-header">
                                            <a data-animated-link="fadeOut" class="dima-accordion-toggle collapsed" href="#collapse<?php echo $i?>" data-toggle="collapse" data-parent="#accordion"><?php echo "Alternate answer -".($i+1)?><span style="float:right"><div><?php echo "Posted by-".$alternate["userid"]?></span></div><font size="-2" style="float:right"><?php echo $alternate["date"]?></font></a>	
                                        </div>
                                        <div id="collapse<?php echo $i?>" class="dima-accordion-content collapse">
                                            <p class="dima-accordion-inner">
                                            	<body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre  class="prettyprint linenums:1" id="mypre">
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
                                                	 <a data-animated-link="fadeOut" href=""><img src="images/user.png" alt=""> </a>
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
                                                    	<img src="images/Recycle_Bin_Full.png" alt="delete"  style="float:right;width:20px;height:20px"  onClick="delete_this('<?php echo $comment[0];?>','<?php echo $typ?>')"/>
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
                    <input type="hidden" name="papid"  id="papid" value="<?php echo $answer["paper_id"]?>"/>
                    <input type="hidden" name="queid"  id="queid" value="<?php echo $qid?>"/>
                    <input type="hidden" name="sid"  id="sid" value="<?php echo $sid?>"/>
                    <input type="hidden" name="typ"  id="typ" value="<?php echo $typ?>"/>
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
									if($typ=="fav")
									{
										
										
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
										
										
										?>
                                         <a data-animated-link="fadeOut"  data-toggle="tooltip" data-placement="right" title="<?php echo $question["question"]?>" href="freq_fav_answers.php?qid=<?php echo $question[0]?>&pid=<?php echo $question["paper_id"]?>&cnt=<?php echo $j?>&typ=fav&bid=<?php echo $bid?>&uni=<?php echo $uni?>&sid=<?php echo $sid?>" style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:200px;display:inline-block;"><div style="font-size: 14px;height: 25px !important;line-height: 20px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $que_string."".trim($question["question"],'<p></p>')?></div></a>
                                        
                                            <?php
											$qryfav="select *from favorite where qid='".$question[0]."' and uid='".$userid."'";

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
										}
									?>
                                 <?php   
                                if($typ=="freq")
								{
									
									$que_no="";$sub_que="";$opt="";$main_optional="";$marks="";$que_string="";
									$que_no1="";$sub_que1="";$opt1="";$main_optional1="";$marks1="";
									$i=0;
									$j=0;
									$total_que=sizeof($qids);
									for($k=0;$k<sizeof($qids);$k++)
									{
										$que_qry2="select q.* from exm_paper_que q,exm_paper_ans a,exm_paper p where q.paper_id=p.id and a.que_id=q.id and  p.iscomplete='y' and q.id='".$qids[$k]."'";
										//echo $que_qry2;
										$res_que2=$db->select($que_qry2);
										while($question2=mysqli_fetch_array($res_que2))
										{
											$que_no2=$question2["que_no"];
											$sub_que2=$question2["sub_que"];
											$opt2=$question2["optional"];
											$main_optional2=$question2["main_que_optional"];
											
											if($que_no2==$que_no12 && $sub_que2==$sub_que12 && $opt2==$opt12 && $main_optional2==$main_optional12)
											{
												
												$que_string2="(".$sub_que2.") ";
												
												$marks2=$question2["marks"];;
												
											}
											else
											{
												if($question2["sub_que"]!="")
												{
													$que_string2="Q-".$que_no2."(".$sub_que2.") ";
												}
												else 
												{
													$que_string2="Q-".$que_no2." ";
												}
												if($question2["optional"]=="true")
												{
													$que_string2="OR".$que_string2;
												}
												$marks2=$question2["marks"];
											}
											
											if($que_no2==$que_no12 && $question2["main_que_optional"]=="true" && $i==0 )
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
										
									
										?>
                                         <a data-animated-link="fadeOut"  data-toggle="tooltip" data-placement="right" title="<?php echo $question2["question"]?>" href="freq_fav_answers.php?qid=<?php echo $question2[0]?>&pid=<?php echo $question2["paper_id"]?>&cnt=<?php echo $j?>&typ=freq&bid=<?php echo $bid?>&uni=<?php echo $uni?>&sid=<?php echo $sid?>" style="text-overflow: ellipsis !important;white-space: nowrap !important;overflow:hidden;width:200px;display:inline-block;"><div style="font-size: 14px;height: 25px !important;line-height: 20px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $que_string2."".trim($question2["question"],'<p></p>')?></div></a>
                                       
                                            <?php
											$qryfav2="select *from favorite where qid='".$question2[0]."' and uid='".$userid."'";
											//echo $qryfav;
											$resfav2=$db->select($qryfav2);
											$numfav2=mysqli_num_rows($resfav2);
											$rowfav2=mysqli_fetch_array($resfav2);
											if(isset($_SESSION["userid"]))
											{
												$userid=$userid;
											}
											else
											{
												$userid="not";
											}
											if($question2[0]==$rowfav2[1])
											{
											?>
                                           
                                       <span style="float:right;text-align:center" ><div id="fav<?php echo $j?>"><input type='image' src='images/heart.png' name='fav' id='fav' width='20' height='20' onClick="addfav(false,'<?php echo $question2[0]?>','<?php echo $j?>','<?php echo $userid?>')" /></div><font style="font-style:italic;margin-right:2%"><?php echo $marks2?>-Marks</font></span>
		                                    
                                            <?php	
											}
											else
											{
											?>
                                            
                                            <span style="float:right;text-align:center" ><div id="fav<?php echo $j?>"><input type='image' src='images/heart_outline-512.png' name='fav' id='fav' width='20' height='20' onClick="addfav(true,'<?php echo $question2[0]?>','<?php echo $j?>','<?php echo $userid?>')" /></div><font style="font-style:italic"><?php echo $marks2?>-Marks</font></span>
                                           
		                                   
                                            <?php
											}
											?>
                                           
                                             </li>    
                                        <?php
										
										$que_no12=$question2["que_no"];
										$sub_que12=$question2["sub_que"];
										$opt12=$question2["optional"];
										$main_optional12=$question2["main_que_optional"];
										$j++;
										}
									}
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
		
		
		var c=+$('#cnt').val();
	
		c+=1;
		//alert(c);
		var total_que=<?php echo $total_que?>;
	
		//alert(total_que);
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
	
	 var bid=document.getElementById('bid').value;
	 var uni=document.getElementById('uni').value;
		
	 var cnt_url=<?php echo $cnt?>;
	var sid=document.getElementById('sid').value;

	
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=fav&sid="+sid,
			success: function(resp){
		
			
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			$('#papid').val(data[5]);
		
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

	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
		var sid=document.getElementById('sid').value;

	
	var cnt_url=<?php echo $cnt?>;
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=fav&sid="+sid,
			success: function(resp){
	
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			$('#papid').val(data[5]);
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
	

	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	var sid=document.getElementById('sid').value;
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=fav&sid="+sid,
			success: function(resp){

			var data=resp.split('~');
			alert(resp);
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			$('#papid').val(data[5]);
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
	// alert(c);
	 c-=1;
	// alert(c);
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	var sid=document.getElementById('sid').value;
	 $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=fav&sid="+sid,
			success: function(resp){
			//alert(resp);
			var data=resp.split('~');
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);
			$('#queid').val(data[4]);
			$('#papid').val(data[5]);	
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


	
			}
		 });
	}
}
function delete_this(id,typ)
{
	
	var c=document.getElementById('cnt').value;
	
	var qid=<?php echo $qid?>;
	var sid=document.getElementById('sid').value;
	
	
	var pid=document.getElementById('papid').value;

	if(confirm("Are you sure to delete data?"))
	{
		
		var loc="freq_fav_answers.php?flg=del&cnt="+c+"&cid="+id+"&qid="+qid+"&pid="+pid+"&sid="+sid+"&typ="+typ;
		
		window.location=loc;
	}
}
function prev_btn_freq()
{
	
	 var c=+$('#cnt').val();

		c-=1;
	
	 var bid=document.getElementById('bid').value;
	 var uni=document.getElementById('uni').value;
		
	 var cnt_url=<?php echo $cnt?>;
	var sid=document.getElementById('sid').value;

	
  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=freq&sid="+sid,
			success: function(resp){
		
			
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			$('#papid').val(data[5]);
		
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
function next_btn_freq()
{
	var c=+$('#cnt').val();
	 
	 c+=1;
	
	
	  var bid=document.getElementById('bid').value;
	   var uni=document.getElementById('uni').value;
		var sid=document.getElementById('sid').value;
	
	
	var cnt_url=<?php echo $cnt?>;
	
	
		 $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=freq&sid="+sid,
			
			
			success: function(resp){
		//	alert(resp);
			var data=resp.split('~');
			
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			//alert(c);
			$('#papid').val(data[5]);
			$('#full').html('');
			$('#full').append(data[3]);
			 $('#prev').show();
			$('#first').show();
			var total=<?php echo $total_que?>;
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
function first_btn_freq()
{
	 var c=0;
	
	
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	var sid=document.getElementById('sid').value;
	  $.ajax({
			
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=freq&sid="+sid,
			success: function(resp){
			
			var data=resp.split('~');
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			//alert(c);
			$('#papid').val(data[5]);
			
			 $('#prev').hide();
			 $('#next').show();
			 $('#last').show();
			
			PR.prettyPrint();
			}
		});
		$('#li'+cnt).css('background-color','transparent');
		
		$('#li'+c).css('background-color',"aliceblue");
}
function last_btn_freq()
{
	 var c=<?php echo $total_que?>;
	
	 c-=1;
	
	   var bid=document.getElementById('bid').value;
	    var uni=document.getElementById('uni').value;
	 var cnt=document.getElementById('cnt').value;
	 var sid=document.getElementById('sid').value;
	 $.ajax({
			 
			type:"POST",
			url:"action.php",
			data:"next="+c+"&uni="+uni+"&bid="+bid+"&typ=freq&sid="+sid,
			success: function(resp){
			//alert(resp);
			var data=resp.split('~');
			$('#data1').html('');
			$('#data1').append(data[0]);
			$('#alternate').html('');
			$('#alternate').append(data[1]);
			$('#data2').html('');
			$('#data2').append(data[2]);
			$('#cnt').val(c);	
			$('#queid').val(data[4]);
			//alert(c);
			$('#papid').val(data[5]);
			$('#next').hide();
			$('#prev').show();
			$('#first').show();
			
			PR.prettyPrint();
			}
		});
		$('#li'+cnt).css('background-color','transparent');
		
		$('#li'+c).css('background-color',"aliceblue");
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
		  closeOnCancel: false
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

	//alert(fsElement);

if (window.fullScreenApi.supportsFullScreen) {
	//fsStatus.innerHTML = 'YES: Your browser supports FullScreen';
	//fsStatus.className = 'fullScreenSupported';
	
	// handle button click
	fsButton.addEventListener('click', function() {
		
		//alert(1);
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
			
				$('.prettyprint').height('500');
				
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
