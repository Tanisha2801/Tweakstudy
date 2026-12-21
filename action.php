<?php
include "db_connect.php";
$db= new DB_Connect();
session_start();
$userid=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$sid=isset($_REQUEST["sid"])?($_REQUEST["sid"] ?? ''):"";
$pid=isset($_REQUEST["pid"])?($_REQUEST["pid"] ?? ''):"";
$uni=isset($_REQUEST["uid"])?($_REQUEST["uid"] ?? ''):"";
$bid=isset($_REQUEST["bid"])?($_REQUEST["bid"] ?? ''):"";
$yid=isset($_REQUEST["yid"])?($_REQUEST["yid"] ?? ''):"";
$typ=isset($_REQUEST["typ"])?($_REQUEST["typ"] ?? ''):"";
$tid=isset($_REQUEST["tid"])?($_REQUEST["tid"] ?? ''):"";
$c=isset($_POST["next"])?($_POST["next"] ?? ''):"";
$qids=isset($_SESSION["qids"])?($_POST["qids"] ?? ''):"";

?>
	<link rel="stylesheet" data-them="" href="css/styles.css">
        <link rel="stylesheet" type="text/css" href="js/specific/revolution-slider/css/settings.css" media="screen" />
        <!--[if IE]>
        <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <!--[if lt IE 9]>
        <script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
        <![endif]-->
        <!-- Googl Font -->
        <link href="css/open_sans.css" rel="stylesheet" type="text/css">
        <link href="css/latin_css.css" rel="stylesheet" type="text/css">
        <link rel="shortcut icon" href="images/32.png" type="image/x-icon" />
        <link rel="apple-touch-icon" href="images/32.png" type="image/x-icon" />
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
  
    white-space: none !important;
 	line-height: none !important;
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
pre p,pre ul,pre li{
 font-size: 0.875rem !important;
line-height: 1.0rem !important;
letter-spacing: 0.01em !important;
word-spacing: 0.01em !important;
}
</style>
        <?php
        	$html="";
			$html1="";
			$html2="";$full="";
            $subqry="";
			if($tid!="")
			{
			
				if($tid!="" && $uni=="" && $bid=="")
				{
				$queqry="select q.*,s.sem,p.month,p.year,u.abv,a.ans from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id limit $c,1";
				}
				else if($tid!="" && $uni!="" && $bid=="")
				{
				$queqry="select q.*,s.sem,p.month,p.year,u.abv,a.ans from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id limit $c,1";
				}
				else if($tid!="" && $uni=="" && $bid!="")
				{
				$queqry="select q.*,s.sem,p.month,p.year,b.b_name,a.ans from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,branch b,subject sub,upload_paper up where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and  p.iscomplete='y' and p.term=s.id and q.paper_id=up.exm_paper_id   group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id limit $c,1";
				
				}
				else if($tid!="" && $uni!="" && $bid!="")
				{
				$queqry="select q.*,s.sem,p.month,p.year,u.abv,a.ans from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id and q.topic='".$tid."' and q.topic=t.id  and sub.id=q.subject and sub.b_id='".$bid."' and sub.b_id =b.id and p.university='".$uni."' and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id  group by q.id order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id limit $c,1";
				}
			}
			else if($typ=="normal")
			{
				
				$queqry="select q1.*,a1.id,a1.ans from exm_paper_que q1,exm_paper_ans a1 where a1.que_id=q1.id and q1.paper_id='".$pid."' group by q1.id order by q1.que_no,q1.main_que_optional,q1.sub_que,q1.optional,q1.id limit $c,1";
			}
			else if($typ=="fav")
			{
				
				if($sid!="")
				  {
					  
					  $subqry.=" and s.id = '".$sid."'";
					  
				  }
				  if($bid!="")
				  {
					  
					  $subqry.=" and  s.b_id='".$bid."' ";
					  
				  }
				  
				  if( $uni!="")
				  {
					  
					  $subqry.=" and  p1.university='".$uni."'";
					  
				  }
				   if($yid!="" )
				  {
					  $subqry.="and p1.year='".$yid."'";
			
				  }
				  
				$queqry="select q1.id,q1.question,q1.que_no,q1.sub_que,q1.marks,q1.optional,q1.main_que_optional,q1.paper_id,p1.month,p1.year,s1.sem,a1.ans from favorite f1,exm_paper_que q1,exm_paper_ans a1,exm_paper p1,semester s1,subject s,branch b1 where a1.que_id=q1.id and q1.paper_id=p1.id and f1.qid=q1.id and p1.term=s1.id and s.b_id=b1.id and q1.subject=s.id and f1.uid='".$userid."'".$subqry." limit $c,1";
			}
			else if($typ=="freq")
			{
				
				$queqry="select q.*,a.* from exm_paper_que q,exm_paper_ans a where a.que_id=q.id and q.id='".$qids[$c]."'";
			}
			else if($typ=="imp_sub")
			{
				
					if($sid!="")
					{
					  
					  $subqry.=" and q.subject = '".$sid."'";
					  
				  }
				  if($bid!="")
				  {
					  
					  $subqry.=" and  sub.b_id='".$bid."'";
					  
				  }
				  
				  if($uni!="")
				  {
					  
					  $subqry.=" and  p.university='".$uni."'";
					  
				  }
				  
				  if($tid!="")
				  {
					  $subqry.="and q.topic='".$tid."'";
				  }
				  $queqry="select q.*,s.sem,p.month,p.year,u.abv from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id and q.topic=t.id  and sub.id=q.subject  and sub.b_id =b.id  and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id ".$subqry." group by q.id order by q.id";
			}
			else if($typ=="imp_year")
			{
				
				if($sid!="")
				  {
					  
					  $subqry.=" and q.subject = '".$sid."'";
					  
				  }
				  if($bid!="")
				  {
					  
					  $subqry.=" and  sub.b_id='".$bid."'";
					  
				  }
				  
				  if($uni!="")
				  {
					  
					  $subqry.=" and  p.university='".$uni."'";
					  
				  }
				  if($yid!="")
				  {
					  $subqry.="and p.year='".$yid."'";
			
				  }
				  if($tid!="")
				  {
					  $subqry.="and q.topic='".$tid."'";
				  }
				   $queqry="select q.*,s.sem,p.month,p.year,u.abv,q.paper_id from exm_paper_que as q,exm_paper_ans a, topic t, exm_paper p,semester s,university u,branch b,subject sub,upload_paper up  where a.que_id=q.id  and q.topic=t.id and sub.id=q.subject and sub.b_id =b.id  and p.university =u.id and p.iscomplete='y' and p.term=s.id  and q.paper_id=up.exm_paper_id ".$subqry." group by q.id order by q.id";
			}
			
						
			$queresp=$db->select($queqry);
			$answer=mysqli_fetch_array($queresp);
										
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
       		$ans=trim($answer["question"],"<p></p>");
			
			
					$html='<div class="post-meta box"><h5>'.$questr.$ans.'<span style="float:right">
                                    	 '.trim($answer["marks"],"<p></p>").'</span> </h5>
                                    </div>
                                    <div class="post-content box" style="padding:0px !important;" id="ans">
                                    	 <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre class="prettyprint linenums:1" id="mypre">'.$answer["ans"].'
									 
                                      		</pre>
                                         </body>
                                    </div>';
			
			
			$alternate_qry="select ua.*,q1.question,r1.userid from user_answer ua,exm_paper_que q1,reg r1 where ua.qid=q1.id and ua.posted_by=r1.id and qid='".$answer[0]."' and ua.status=1";
								//echo $alternate_qry;
								$res_alternate=$db->select($alternate_qry);
								$i=0;
								if(mysqli_num_rows($res_alternate)>0)
								{
									
									$html1='<section class="dima-author-box box clearfix">
                                    
                                    <div class="dima-author-info">
                                      <div class="dima-container float-start" style="width:100%">
                              
                                
                                <ul class="dima-accordion" id="accordion" >';
									while($alternate=mysqli_fetch_array($res_alternate))
									{
										$alternate_que1=trim($alternate["question"],"<p>");
										$alternate_que2=trim($alternate_que1,"</p>");;
							
                                
                                   $html1.='<li class="panel dima-accordion-group">
                                        <div class="dima-accordion-header">
                                            <a data-animated-link="fadeOut" class="dima-accordion-toggle collapsed" href="#collapse'.$i.'" data-toggle="collapse" data-parent="#accordion">Alternate answer -'.($i+1).'<span style="float:right"><div>Posted by-'.$alternate["userid"].'</span></div><font size="-2" style="float:right">'.$alternate["date"].'</font></a>
                                        </div>
                                        <div id="collapse'.$i.'" class="dima-accordion-content collapse">
                                            <p class="dima-accordion-inner">
                                            	<body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                         	<pre  class="prettyprint linenums:1" >'.$alternate["ans"].'</pre>
                                         </body>
                                            
                                            </p>
                                        </div>
                                    </li>';
                                   
									$i++;
										}
								$html1.='     
                                </ul>
                            </div></div></section>';		
									
									
								}
        
        			$comqry="select u1.*,r1.userid,r1.image,r1.type,r1.id from user_comment u1,reg r1 where u1.posted_by=r1.id and  que_id='".$answer[0]."' order by u1.id DESC";
							
								$cmt=$db->select($comqry);
								$numcmt=mysqli_num_rows($cmt);
						
						
						if($numcmt>0)
						{
							  $html2.='<h5 class="h-comment">
							  <span>
							  <small>('.$numcmt.')</small>COMMENTS</span>
							  </h5>
							  <ol class="dima-comment" >';
							  
							  while($comment=mysqli_fetch_array($cmt))
							  {
							  
							  
							   $html2.='<li>
									  <div class="content-comment">
										  <div class="dima-comment-img hidden-xsd ">';
										 
										  if($comment[9]!="")
										  {
										  
											if($comment["type"]=="facebook")
											{
										   
												$html2.='<a data-animated-link="fadeOut" href=""><img src="'.$comment[9].'" alt=""> </a>';
										  
											}
											else
											{
												$html2.='<a data-animated-link="fadeOut" href=""><img src="images/'.$comment[9].'" alt=""> </a>';
										   
											}
										  }
										  else
										  {
											  $html2.='<a data-animated-link="fadeOut" href=""><img src="images/user.png" alt=""> </a>';
										  
										  }
									  
										  $html2.='</div>
										  <div class="dima-comment-entry">
											  <ul class="user-comment-titel">
												  <li><a data-animated-link="fadeOut" href=""><h6>'.$comment[8].'</h6></a>
												  </li>
												  <li>
												  <time class="comment-time">'.$comment[4].'</time>
											  </li>
										  </ul>
										  <section class="comment-content">
											  <p>'.$comment[5].'</p>';
											  if($comment[11]==$user)
													{
														$html2.='<img src="images/Recycle_Bin_Full.png" alt="delete"  style="float:right;width:20px;height:20px"  onClick="delete_this('.$comment[0].')"/>';
													}
													
										 $html2.='</section>
									  </div>
								  </div>
							  </li>';
							  
							  }
                                                           
                $html2.='</ol>';
               
									}
				$full='<a data-lightbox="ajax" href="temp/fullscreen.php?qid='.$answer[0].'" class="button stroke " data-direction="down">Full Screen</a>';
		$qid=$answer[0];
		$pid=$answer["paper_id"];
        echo $html.'~'.$html1.'~'.$html2.'~'.$full.'~'.$qid.'~'.$pid.'~';
?><script src="js/core/jquery-2.1.1.min.js"></script>
           
            <script src="js/core/load.js"></script>
            <script src="js/core/jquery.easing.1.3.js"></script>
            <script src="js/core/modernizr-2.8.2.min.js"></script>
            <script src="js/core/imagesloaded.pkgd.min.js"></script>
            <script src="js/core/respond.src.js"></script>
            <script src="js/libs.min.js"></script>           
            <script src="js/maps.js"></script>
            <script src="js/specific/gmap3.min.js"></script>
            <script src="js/map.js"></script>
            <script src="js/main.js"></script>
            <!--rachna-->