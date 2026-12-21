<?php
include("../db_connect.php");
include_once __DIR__ . "/auth_check.php";
$obj=new DB_Connect();

if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? ''))=='getPT')
{

	$x = ($_REQUEST['sub'] ?? '');
	$uni=($_REQUEST["uni"] ?? '');	
	$HTML="";
	
	$sql="select p1.id,p1.name,p1.year,p1.month,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.sub_id='".$x."' and p1.university='".$uni."'";	
	
	$res=$obj->select($sql);
	$check=mysqli_num_rows($res);	
	if($check > 0)
	{
		if($check==1)
		{
			$row=mysqli_fetch_array($res);
			if($row[3]=="01")
				{
					$month="Jan";
				}
				else if($row[3]=="02")
				{
					$month="Feb";
				}
				else if($row[3]=="03")
				{
					$month="March";
				}
				else if($row[3]=="04")
				{
					$month="April";
				}
				else if($row[3]=="05")
				{
					$month="May";
				}else if($row[3]=="06")
				{
					$month="June";
				}else if($row[3]=="07")
				{
					$month="July";
				}
				else if($row[3]=="08")
				{
					$month="Aug";
				}
				else if($row[3]=="09")
				{
					$month="Sep";
				}
				else if($row[3]=="10")
				{
					$month="Oct";
				}else if($row[3]=="11")
				{
					$month="Nov";
				}else if($row[3]=="12")
				{
					$month="Dec";
				}
			$HTML.="<option value='".$row[0]."'>".str_replace('*', '\'', $row[1]).'-'.$row[4].'-'.$month." ".$row[2]."</option>";
		}
		else
		{
			$HTML.="<option value=''>Please Select Paper</option>";
			while($row=mysqli_fetch_array($res))
			{
				if($row[3]=="01")
				{
					$month="Jan";
				}
				else if($row[3]=="02")
				{
					$month="Feb";
				}
				else if($row[3]=="03")
				{
					$month="March";
				}
				else if($row[3]=="04")
				{
					$month="April";
				}
				else if($row[3]=="05")
				{
					$month="May";
				}else if($row[3]=="06")
				{
					$month="June";
				}else if($row[3]=="07")
				{
					$month="July";
				}
				else if($row[3]=="08")
				{
					$month="Aug";
				}
				else if($row[3]=="09")
				{
					$month="Sep";
				}
				else if($row[3]=="10")
				{
					$month="Oct";
				}else if($row[3]=="11")
				{
					$month="Nov";
				}else if($row[3]=="12")
				{
					$month="Dec";
				}
				$HTML.="<option value='".$row[0]."'>".str_replace('*', '\'', $row[1]).'-'.$row[4].'-'.$month." ".$row[2]."</option>";
			}
		}		
	}
	else
	{
		$HTML.="<option value=''>No Subject Found</option>";
	}
	
	$HTML.=":";
	$sql1="select id,topic_name from topic where sub_id='".$x."'" ;
	
	$res1=$obj->select($sql1);
	$check1=mysqli_num_rows($res1);
	if($check1 > 0)
	{
		if($check1==1)
		{
			$row1=mysqli_fetch_array($res1);
			$HTML.="<option value='".$row1[0]."'>".str_replace('*', '\'', $row1[1])."</option>";
		}
		else
		{
			$HTML.="<option value=''>Please Select Topic</option>";
			while($row1=mysqli_fetch_array($res1))
			{
				$HTML.="<option value='".$row1[0]."'>".str_replace('*', '\'', $row1[1])."</option>";
			}
		}	
		
	}
	else
	{
		$HTML.="<option value=''>No Topic Found</option>";
	}
	$HTML.=":".$x;
	echo $HTML;
	
}


if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? ''))=='fetch_sub')
{
	
	$x = ($_REQUEST['pid'] ?? '');	
	
	//echo $x;
			
	$sql="select e1.id,s1.name,s1.id from exm_paper e1,subject s1 where e1.sub_id=s1.id and e1.id='".$x."'" ;
	
	$res=$obj->select($sql);
	$check=mysqli_num_rows($res);
	if($check > 0)
	{
		$HTML="";
		
			
			while($row=mysqli_fetch_array($res))
			{
				$s=str_replace('*', '\'', $row[1]);
				
				$HTML.=$s;
				
				$id=$row[2];
			}
		
	 $HTML.=":";
		
		$sql1="select s1.id,t1.id,t1.topic_name from subject s1,topic t1 where t1.sub_id=s1.id and t1.sub_id='".$id."'" ;
	//echo $sql1;
	$res1=$obj->select($sql1);
	$check1=mysqli_num_rows($res1);
	if($check1 > 0)
	{
				
			$HTML.="<option value=''>Please Select Topic</option>";
			while($row1=mysqli_fetch_array($res1))
			{
				$HTML.="<option value='".$row1[1]."'>".str_replace('*', '\'', $row1[2])."</option>";
			}
		echo $HTML.":".$id;
	}
	else
	{
		echo "<option value=''>No Topic Found</option>";
	}
	
	}
	else
	{
		echo "No Subject Found";
	}	
}




if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? ''))=='getPaper')
{
	
	$x = ($_REQUEST['sub'] ?? '');
	$uni=($_REQUEST["uni"] ?? '');
	//echo $x;
	//$y=($_REQUEST['typ'] ?? '');		
	$HTML="";
		
		
		$sql="select p1.id,p1.name,p1.year,p1.month,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.sub_id='".$x."' and p1.university='".$uni."'";	
		
		$res=$obj->select($sql);
		$check=mysqli_num_rows($res);	
		if($check > 0)
		{
			
			
				$HTML.="<option value=''>Please Select Paper</option>";
				while($row=mysqli_fetch_array($res))
				{
					if($row[3]=="01")
				{
					$month="Jan";
				}
				else if($row[3]=="02")
				{
					$month="Feb";
				}
				else if($row[3]=="03")
				{
					$month="March";
				}
				else if($row[3]=="04")
				{
					$month="April";
				}
				else if($row[3]=="05")
				{
					$month="May";
				}else if($row[3]=="06")
				{
					$month="June";
				}else if($row[3]=="07")
				{
					$month="July";
				}
				else if($row[3]=="08")
				{
					$month="Aug";
				}
				else if($row[3]=="09")
				{
					$month="Sep";
				}
				else if($row[3]=="10")
				{
					$month="Oct";
				}else if($row[3]=="11")
				{
					$month="Nov";
				}else if($row[3]=="12")
				{
					$month="Dec";
				}
		
			
			
			
			
					$HTML.="<option value='".$row[0]."'>".str_replace('*', '\'', $row[1]).'-'.$row[4].'-'.$month." ".$row[2]."</option>";
				
				}		
		}
		else
		{
			$HTML.="<option value=''>No Subject Found</option>";
		}
	
		$HTML.=":";

	
	echo $HTML;
		
	
	
	
}
if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? '')=='get_que'))
{
	
	$pid = ($_REQUEST['pid'] ?? '');
	$sid=($_REQUEST['sid'] ?? '');		
	$cnt=0;
		$sql1="select id,question,que_no,sub_que,marks,optional,main_que_optional from exm_paper_que where paper_id='".$pid."' and subject='".$sid."' and id not in(select que_id from exm_paper_ans ) order by que_no,main_que_optional,sub_que,optional,id" ;

	
		$res1=$obj->select($sql1);
		$check1=mysqli_num_rows($res1);
		if($check1 > 0)
		{
			
				$HTML.="<option value=''>Please Select Question</option>";
				while($row1=mysqli_fetch_array($res1))
				{
					$temp=$row1[2].$row1[6];
					if($row1[5]=="true")
					{	
						
							$HTML.="<option value='".$row1[0]."'>".$row1[2].'('.$row1[3].')OR- '.str_replace('*', '\'', $row1[1])."-<i style='font-wight:600'>".$row1[4]."</i></option>";
						
							
					}
					else
					{	
						if($row1[6]=="true"  && strcmp($temp,$temp2)!=0)
						{
							$HTML.="<option value='' disabled='disabled'>--- OR ---</option>";
							$cnt++;
						}
						
						
					$HTML.="<option value='".$row1[0]."'>".$row1[2].'('.$row1[3].')'.str_replace('*', '\'', $row1[1])."-<i>".$row1[4]."</i></option>";
						
					}
					$temp2=$row1[2].$row1[6];
				}
			
		}
		else
		{
			$HTML.="<option value=''>No Question Found</option>";
		}
		
		echo $HTML;
	
	
}



if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? '')=='get_sub_que'))
{
	
	$rad = ($_REQUEST['rad'] ?? '');
	$pid = ($_REQUEST['pid'] ?? '');
	$val = ($_REQUEST['val'] ?? '');
	$main_option=($_REQUEST['mainopt'] ?? '');
	
	$HTML="";
	
		$sql1="select id,question,optional from exm_paper_que where paper_id='".$pid."'and optional='".$rad."'and que_no='".$val."'" ;

		$res1=$obj->select($sql1);
		$check1=mysqli_num_rows($res1);
		$sub=array('a','b','c','d','e','f','g','h','i','j','k','l');
		if($check1 > 0)
		{
			
			$HTML=$sub[$check1];

		}
		else
		{
			
			$HTML=$sub[0];
		}
		if($main_option=="true")
		{
			$HTML="a";
		}
		
		echo $HTML;
	
	
}


if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? '')=='get_user_que'))
{
	
	$sid = ($_REQUEST['sid'] ?? '');
	$tid = ($_REQUEST['tid'] ?? '');
			
	
		$sql1="select id,que_id from user_que where sub_id='".$sid."' and topic_id='".$tid."'" ;
		//echo $sql1;
		$res1=$obj->select($sql1);
		$check1=mysqli_num_rows($res1);
		if($check1 > 0)
		{
			
				$HTML.="<option value=''>Please Select Question</option>";
				while($row1=mysqli_fetch_array($res1))
				{
					$HTML.="<option value='".$row1[0]."'>".str_replace('*', '\'', $row1[3])."</option>";
				}
			
		}
		else
		{
			$HTML.="<option value=''>No Question Found</option>";
		}
		
		echo $HTML;
	
	
}


if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? '')=='get_user_topic'))
{
	
	$sid = ($_REQUEST['sid'] ?? '');
	
			
	
		$sql1="select e1.id,t1.id,t1.topic_name from topic t1,user_que e1 where e1.topic_id=t1.id";
		//echo $sql1;
		$res1=$obj->select($sql1);
		$check1=mysqli_num_rows($res1);
		if($check1 > 0)
		{
			
				$HTML.="<option value=''>Please Select Question</option>";
				while($row1=mysqli_fetch_array($res1))
				{
					$HTML.="<option value='".$row1[0]."'>".str_replace('*', '\'', $row1[3])."</option>";
				}
			
		}
		else
		{
			$HTML.="<option value=''>No Question Found</option>";
		}
		
		echo $HTML;
	
	
}


if(mysqli_real_escape_string($obj->con1,($_GET['action'] ?? '')=='notification'))
{

	$notify="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.ans,u1.qid,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks,u1.status from user_answer u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where q1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.qid=q1.id and u1.status='1'";

	$resnot=$obj->select($notify);
	$numnot=mysqli_num_rows($resnot);
	$HTML="";
	$HTML1="";
	if($numnot>0)
	{
		
		$HTML=$numnot;
		
		
	}
	
	$HTML1.='<h5 class="title yellow">
                                You have '.$numnot.' New Notification
                            </h5>
                            <a href="user_comment.php" class="btn-warning btn-view-all">View all</a>
                        </div>
                        <div class="notification-list-scroll sidebar" >
                            <div class="notification-list mail-list not-list">';
							if($numnot>0)
							{
							
							 $HTML1.='<strong>Alternative answers</strong>';
						
						$c=0;
                        	while($respnotify=mysqli_fetch_array($resnot))
							{
						                        
                               
                                $HTML1.='<a href="user_comment.php?aid='.$respnotify[10].'&cnt='.$c.'" class="single-mail">
                                    <span class="icon bg-success">
                                        <i class="fa fa-comments-o"></i>
                                    </span>
                                    <strong>'.$respnotify[2].'</strong>

                                    <p>
                                        <small>Posted by:'.$respnotify[7].'</small>
                                    </p>
                                    
                                    <span class="un-read tooltips" data-original-title="Mark as Read" data-toggle="tooltip" data-placement="left">
                                        <i class="fa fa-circle"></i>
                                    </span>
                                </a>';
                               
                           
                       
						$c++;
							}
							}
						
						
                        
                        $HTML1.=' </div>
                        </div>';
	
	
	
	
	
	echo $HTML.'~'.$HTML1;
	
}

if(mysqli_real_escape_string($obj->con1,($_GET["action"] ?? ''))=="approve")
{
	$id=($_POST["uid"] ?? '');
	$checked=($_POST["check"] ?? '');
	$pr=($_POST["pr"] ?? '');
	
	if($checked=="true")
	{
		$HTML="";
		
			$approve="update user_answer set status='0' where id='".$id."'";
			$resp=$obj->update($approve);
	}
	else
	{
	$approve="update user_answer set status='1' where id='".$id."'";
	
			$resp=$obj->update($approve);
			
			
			
		
	}
	
	
	
	echo $HTML;
}

if(mysqli_real_escape_string($obj->con1,($_GET["action"] ?? ''))=="approve2")
{
	
	$id=($_POST["qid"] ?? '');
	$checked=($_POST["check"] ?? '');
	$pr=($_POST["pr"] ?? '');
	$ans=($_POST["ans"] ?? '');
	$post=($_POST["post"] ?? '');
	$date=($_POST["date"] ?? '');
	
	$qry="select * from user_answer where id='".$ans."'";
	//echo $qry;
	$resqry=$obj->select($qry);
	$rowqry=mysqli_fetch_array($resqry);
	
	
	if($checked=="true")
	{
		$HTML="";
		
			$approve="update user_answer set status='0' where id='".$ans."'";
			//echo $approve;
			$resp=$obj->select($approve);
		
		
				
			
	}
	else
	{
	$approve="update user_answer set status='1' where id='".$ans."'";
			$resp=$obj->update($approve);
			$HTML="";
			if($resp=='1')
			{
				echo "done";
				
			}
			else
			{
				
			}
				
		
	}
	
	
	
	echo $HTML;
}

if(mysqli_real_escape_string($obj->con1,($_GET["action"] ?? ''))=="get_branch")
{
	$uni=($_REQUEST["uni"] ?? '');
	$html="";
	$branchqry="select * from branch where uni_id='".$uni."'";
	
	$res_branch=$obj->select($branchqry);
	if(mysqli_num_rows($res_branch)>0)
	{
		while($row=mysqli_fetch_array($res_branch))
		{	
  	
			$html.="<option value=$row[0]>".str_replace('*', '\'', $row[1])."</option>";
  
		}
	}
	else
	{
		$html.="<option value=''>No data found</option>";
	}
	
	echo $html;
}
if(mysqli_real_escape_string($obj->con1,($_GET["action"] ?? ''))=="get_subjects")
{
	$branch=($_REQUEST["branch"] ?? '');
	$html="";
	$branchqry="select * from subject where b_id='".$branch."'";
	
	$res_branch=$obj->select($branchqry);
	if(mysqli_num_rows($res_branch)>0)
	{
		
		while($row=mysqli_fetch_array($res_branch))
		{
	  
			$html.="<option value=$row[0]>".str_replace('_', '+', $row[1])."</option>";
	  
		}
	}
	else
	{
		$html.="<option value=''>No data Found</option>";
	}
	echo $html;
}
if(mysqli_real_escape_string($obj->con1,($_GET["action"] ?? ''))=="edit_branch")
{
	$uni=($_REQUEST["uni"] ?? '');
	$subj=($_REQUEST["subj"] ?? '');
	$html="";
	$branchqry="select * from branch where uni_id='".$uni."'";
	$res_branch=$obj->select($branchqry);
	$subject_branchqry="select b1.* from branch b1,university u1,subject s1 where s1.b_id=b1.id and b1.uni_id=u1.id and u1.id='".$uni."' and s1.id='".$subj."'";
	$res_subject=$obj->select($subject_branchqry);
	$subject_branch=mysqli_fetch_array($res_subject);
	if(mysqli_num_rows($res_branch)>0)
	{
		while($row=mysqli_fetch_array($res_branch))
		{	
  			if($subject_branch[0]==$row[0])
			{
				$html.="<option value=$row[0] selected='selected'>".str_replace('*', '\'', $row[1])."</option>";
			}
			else
			{
				$html.="<option value=$row[0]>".str_replace('*', '\'', $row[1])."</option>";
			}
  
		}
	}
	else
	{
		$html.="<option value=''>No data found</option>";
	}
	
	echo $html;
}
?>