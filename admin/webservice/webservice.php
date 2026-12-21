<?php
error_reporting(E_All);
include("webservice_connect.php");
require_once __DIR__ . '/../../mail_lib.php';

if($_REQUEST['action']=="Login")
{
		getloginjson($_REQUEST['email'],$_REQUEST['password']);
}
else if($_REQUEST['action']=="signup")
{
	  $uid = $_REQUEST['uid'];
	  $pwd = $_REQUEST['pwd'];
	  $gender = $_REQUEST['gender'];
	  $fname=$_REQUEST['fname'];
	  $lname=$_REQUEST['lname'];
	  $bdate=$_REQUEST['bdate'];
	  //$others=$_REQUEST['others'];
	  $email=$_REQUEST['email'];
	  $clg=$_REQUEST['clg'];
	  $contact=$_REQUEST['contact'];
	  $device=$_REQUEST['device'];
      $type = $_REQUEST["type"];
	  if($_REQUEST["image"]!="")
      {
        $img=$_REQUEST["image"];
      }
      else
      {
        $img=$uid.".jpg";
      }
	  if($type=="facebook")
      {
            facebookSignUpJson("INSERT INTO `reg` (`id`, `fname`, `lname`, `userid`, `password`, `dob`, `email`, `clg_name`, `contact_no`, `image`, `device_id`, `warning_count`, `status`,gender,confirmed,`type`) VALUES (NULL, '".$fname."', '".$lname."', '".$uid."', '".$pwd."', '".$bdate."', '".$email."','".$clg."' ,'".$contact."', '".$img."', '".$device."', '0', 'unblock','".$gender."','yes','".$type."') ","select * from reg where userid='".$uid."'");	
      }
      else
      {
         // echo "INSERT INTO `reg` (`id`, `fname`, `lname`, `userid`, `password`, `dob`, `email`, `clg_name`, `contact_no`, `image`, `device_id`, `warning_count`, `status`,gender,confirmed,`type`) VALUES (NULL, '".$fname."', '".$lname."', '".$uid."', '".$pwd."', '".$bdate."', '".$email."','".$clg."' ,'".$contact."', '".$img."', '".$device."', '0', 'unblock','".$gender."','yes','".$type."') ";
            getinsertjson("INSERT INTO `reg` (`id`, `fname`, `lname`, `userid`, `password`, `dob`, `email`, `clg_name`, `contact_no`, `image`, `device_id`, `warning_count`, `status`,gender,confirmed,`type`) VALUES (NULL, '".$fname."', '".$lname."', '".$uid."', '".$pwd."', '".$bdate."', '".$email."','".$clg."' ,'".$contact."', '".$img."', '".$device."', '0', 'unblock','".$gender."','yes','".$type."') ");    
      }
}
else if($_REQUEST["action"]=="getProfile")
{
    $uid= $_REQUEST["uid"];
    getProfile("select * from reg where id = '".$uid."'");
}
else if($_REQUEST["action"]=="updateProfile")
{
    $uid = $_REQUEST['uid'];
    $id = $_REQUEST['id'];
	  $gender = $_REQUEST['gender'];
	  $fname=$_REQUEST['fname'];
	  $lname=$_REQUEST['lname'];
	  $bdate=$_REQUEST['bdate'];
	  //$others=$_REQUEST['others'];
	  $email=$_REQUEST['email'];
	  $clg=$_REQUEST['clg'];
	  $contact=$_REQUEST['contact'];
      $type = $_REQUEST["type"];
  if($type=='facebook')
  {
      $image = "https://tweakstudy.com/uploads/profilePics/".$uid.".jpg";
  }
  else
  {
      $image = $uid.".jpg";
  }
  if($_REQUEST["imageStatus"]=="yes")
  {
    $query="update reg set fname='".$fname."',lname='".$lname."',dob = '".$bdate."',email='".$email."',clg_name='".$clg."',contact_no='".$contact."',image='".$image."',gender='".$gender."' where id='".$id."'";
  }
  else
  {
      $query="update reg set fname='".$fname."',lname='".$lname."',dob = '".$bdate."',email='".$email."',clg_name='".$clg."',contact_no='".$contact."',gender='".$gender."' where id='".$id."'";
  }
  
    getupdatejson($query);
}
else if($_REQUEST["action"]=="changePassword")
{
    $id = $_REQUEST["id"];
    $old = $_REQUEST["old"];
    $password = $_REQUEST["password"];
    changePasswordJson($id,$old,$password);
}
else if($_REQUEST["action"]=="forgetpassword")
{
	$user = $_REQUEST["username"];
	forgetpassword($user);
//	smtpmailer($host,$mailFromName,$mailFrom,$mailPassword,$mailSubject,$message,$mailTo,$mailCC,$filePath)
}
else if($_REQUEST['action']=="subject")
{
	  $sub = $_REQUEST['subject'];
	  $sub=str_replace("'","*",$sub);
	  if($_REQUEST['branch']=='')
	  {
	  $query = "SELECT id,name,sub_code,CONCAT('https://tweakstudy.com/admin/images/',image) as image FROM `subject` WHERE name like '%".$sub."%'  order by name";		  
	  }
	  else
	  {
	  $query = "SELECT id,name,sub_code,CONCAT('https://tweakstudy.com/admin/images/',image) as image FROM `subject` WHERE name like '%".$sub."%' and b_id='".$_REQUEST['branch']."' order by name";		  
	  }	  

	  getSubjectjson($query);
 }
else if($_REQUEST["action"]=="getbranch")
{
		$UniId = $_REQUEST["uid"];
		$query="select * from branch where uni_id = '".$UniId."'";
		getjson($query);
}
else if($_REQUEST["action"]=="getuniversity")
{
	$query="select * from university where id in (select distinct(uni_id) from branch)";
	getjson($query);
}
else if($_REQUEST['action']=="paper")
{
    $sub_id = $_REQUEST["sid"];
	$query = "SELECT p.* FROM exm_paper p,subject s where p.sub_id=s.id and s.id=".$sub_id." and p.iscomplete='y' order by p.name" ;
    getPaperJson($query);
 }
else if($_REQUEST['action']=="recentpaper")
{
  
      $sub_id = $_REQUEST['sid'];
$query = "SELECT p.* FROM exm_paper p,subject s where p.sub_id=s.id and s.id=".$sub_id." and p.iscomplete='y' order by p.id" ;

	  getPaperJson($query);
 }
else if ($_REQUEST['action'] == "topics")
{
	  $sub_id = $_REQUEST['id'];	 
      $query1 = "SELECT t.*,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que where t.sub_id=s.id and que.topic=t.id and s.id=".$sub_id." group by t.id order by topic_name";
	  getjson($query1);
 }
else if ($_REQUEST['action'] == "imp_topics")
{
      $sub_id = $_REQUEST['id'];	 
      $query1 = "SELECT t.*,count(que.id) as 'noOfQuestion' FROM topic t,subject s,exm_paper_que que,exm_paper_ans ans where t.sub_id=s.id and ans.que_id = que.id and que.topic=t.id and s.id=".$sub_id." group by t.id order by noOfQuestion desc";
	  getjson($query1);
 }
else if ($_REQUEST['action'] == "topicquestion")
{
	$uid=$_REQUEST['u_id'];
    $tid=$_REQUEST['t_id'];
    $sub_id = $_REQUEST['s_id'];
      
     $query = "select que.*,paper.month,paper.year ,paper.name as 'exampaper'
from exm_paper_ans as ans,exm_paper_que as que,exm_paper as paper,topic as t 
where ans.que_id = que.id and que.topic=t.id and que.paper_id = paper.id and que.topic='".$tid."'" ;
    
	  getjsonquestion($query,$uid);
 }
else if($_REQUEST['action']=='oldpaperquestion'){
	  $uid=$_REQUEST['u_id'];
	  $sub_id = $_REQUEST['s_id'];
	  $pid=$_REQUEST['p_id'];
	  $pnm=str_replace("'","*",$pnm);
	  	  
	  $query = "select q.*,e.month,e.year,e.name as 'exampaper' from exm_paper_que as q,exm_paper_ans a,exm_paper as e where e.id=q.paper_id and paper_id=e.id and e.id='".$pid."' and e.sub_id=".$sub_id." and a.que_id=q.id and q.id=a.que_id group by q.id  order by q.que_no,q.main_que_optional,q.sub_que,q.optional
" ;
//echo $query;
	  getjsonquestion($query,$uid);
  }
  else if($_REQUEST['action']=='paperquestion'){
      $uid=$_REQUEST['u_id'];
	  $sid = $_REQUEST['s_id'];
	  $pid=$_REQUEST['p_id'];
	  $pnm=str_replace("'","*",$pnm);
	  
	  
	  $query = "select q.*,e.month,e.year,e.name as 'exampaper' from exm_paper_que as q,exm_paper_ans a,exm_paper as e where e.id=q.paper_id and paper_id=e.id and e.id='".$pid."' and e.sub_id=".$sid." and a.que_id=q.id and q.id=a.que_id group by q.id  order by q.que_no,q.main_que_optional,q.sub_que,q.optional,q.id" ;
//echo $query;
	  getAllJsonQuestion($query,$uid);
  }
  else if($_REQUEST["action"]=="getSearchQuestion")
  {
  	$sid = $_REQUEST["sid"];
  	$search = $_REQUEST["search"];
  $uid = $_REQUEST["uid"];
  	$query = "select q.*,e.month,e.year,e.name as 'exampaper' from exm_paper_que as q,exm_paper_ans a,exm_paper as e where e.id=q.paper_id and e.sub_id=".$sid." and a.que_id=q.id and q.question like '%".$search."%' order by q.question";
  	//echo $query;
  	getjsonquestion($query,$uid);
  }
else if($_REQUEST["action"]=="setfavorite")
{
    $uid = $_REQUEST['uid'];
    $qid = $_REQUEST['qid'];
    date_default_timezone_set("Asia/Kolkata"); 
    $date= date("d-m-Y");
    $query = "INSERT INTO favorite ( `qid`, `uid`, `dt`) VALUES ( '".$qid."', '".$uid."', '".$date."')";
    getfavjson($query);
}
  else if($_REQUEST["action"]=="unsetfavorite")
  {
        $uid = $_REQUEST['uid'];
        $qid = $_REQUEST['qid'];
        $query = "delete from favorite where qid='".$qid."' and uid='".$uid."'";
        getdeletejson($query);
  }
  else if($_REQUEST["action"]=="getfavoritequestion")
  {
        $uid=$_REQUEST["uid"];
        $sid=$_REQUEST["sid"];
        $query="select que.*,paper.month,paper.year ,paper.name as 'exampaper' from exm_paper_que que,exm_paper_ans ans,favorite f,exm_paper paper where que.id = ans.que_id and que.paper_id = paper.id and f.qid = que.id and f.uid ='".$uid."' and que.subject='".$sid."'";
        getjsonquestion($query,$uid);
  }
  else if($_REQUEST["action"]=="checkfavorite")
  {
      $uid=$_REQUEST["uid"];
        $qid=$_REQUEST["qid"];
        $query="select * from favorite where qid='".$qid."' and uid='".$uid."'";
        checkDataJson($query);
 }
else if($_REQUEST["action"]=="frequentquestion")
{
    $sid=$_REQUEST["sid"];$uid = $_REQUEST["uid"];
	getFrequentQuestion($sid,80,$uid);
}
else if($_REQUEST["action"]=="checkUsernameExists")
{
    $User = $_REQUEST["uid"];
    checkDataExistsinTable("reg","userid",$User);
}
else if($_REQUEST["action"]=="checkEmailIfExists")
{
    $eid = $_REQUEST["eid"];
    checkDataExistsinTable("reg","email",$eid);
}
else if($_REQUEST["action"]=="uploadProfilePic")
{
    $uid = $_REQUEST["uid"];
   $imageName = $_FILES["myFile"]["name"];
   $imagePath = $_FILES["myFile"]["tmp_name"];
    require_once __DIR__ . '/../../upload_check.php';
    $uid = ts_safe_name($uid, 'user');
    $ext = ts_upload_image($imagePath);
    $response=array();
    $product = array();
	$response["data"]= array();
    if($ext && move_uploaded_file($imagePath,"../../uploads/profilePics/".$uid.".".$ext))
    {
        $product["value"]="success";
        $product["image_path"]="https://tweakstudy.com/uploads/profilePics/".$uid.".".$ext;
    }
    else
    {
        $product["value"]="failed";
    }
    array_push($response["data"], $product);  
    echo str_replace('\/','/',json_encode($response));
}

function changePasswordJson($id,$old,$pass)
{
    $response=array();
    $product = array();
    $response["data"]= array();
	$obj=new DB_Connect;
	$result=$obj->select("select * from reg where id='".$id."' and password = '".$old."'");
    if(mysqli_num_rows($result)>0)
    {
        if($obj->update("update reg set password = '".$pass."' where id = '".$id."'"))
        {
            $product["value"]="success";
        }
        else
        {
            $product["value"]="fail";
        }
    }
    else
    {
        $product["value"]="wrong";
    }
    array_push($response["data"], $product); 
    echo str_replace('\/','/',json_encode($response));
}
function forgetpassword($user)
{
	$query="select * from reg where userid = '".$user."'";	
	$response=array();
	$subResponse= array();
	$response["data"]= array();
	$obj=new DB_Connect;
	$result = $obj->select($query);
	if(mysqli_num_rows($result))
	{
		$row = mysql_Fetch_array($result);
		
		$message = "Hi, ".$row["fname"]." ".$row["lname"];
		$message .= "<br>Your password is : ".$row["password"];
	
		if(smtpmailer("smtp.gmail.com","tweakstudyapp@gmail.com","Tweak Study","Pragma@jay596","Forget Password",$message,$row["email"],"",""))
		{
			$subResponse["status"]="valid";
		}
		else
		{
			$subResponse["status"]="invalid";
		}
	}
	else
	{
		$subResponse["status"]="notfound";
	}
	array_push($response["data"], $subResponse); 
	echo str_replace('\/','/',json_encode($response));	
}
function getProfile($query)
{
    $response=array();
    $product = array();
	$response["data"]= array();
	$obj=new DB_Connect;
	$result=$obj->select($query);
    $NoOfRows = mysqli_num_rows($result);
    if($NoOfRows>0)
    {
        $row = mysqli_fetch_array($result);
        $fields_num = mysqli_num_fields($result);
        for($i=0;$i<$fields_num;$i++)
    	{
			  $product[mysqli_field_name_at($result,$i)]= htmlspecialchars(str_replace("*","'",$row[$i]));
		}
        if($row["type"]=="facebook")
        {
            $product["imagePath"]=$row["image"];
        }
        else
        {
            $product["imagePath"]=htmlspecialchars("https://tweakstudy.com/uploads/profilePics/").$row["image"];
        }
         array_push($response["data"], $product);  
    }
    echo str_replace('\/','/',json_encode($response));
}
function checkDataExistsinTable($table,$column,$data)
{
    $response=array();
	$product = array();
	$response["data"]= array();
	$obj=new DB_Connect;
    $query="select * from ".$table." where ".$column."='".$data."'";
	$result=$obj->select($query);
	$NoOfRows = mysqli_num_rows($result);
    if($NoOfRows>0)
    {
        $product["value"]="exists";
    }
    else
    {
        $product["value"]="no";
    }
    array_push($response["data"], $product);  
	echo str_replace('\/','/',json_encode($response));
  }
function getSubjectjson($query)
{
    $response=array();
	$product = array();
	$response["data"]= array();
	$obj=new DB_Connect;
	$result=$obj->select($query);
	$fields_num = mysqli_num_fields($result);
	while($row=mysqli_fetch_array($result))
	{
	    for($i=0;$i<$fields_num;$i++)
		{
		    $product[mysqli_field_name_at($result,$i)]= htmlspecialchars(str_replace("_","+",str_replace("*","'",$row[$i])));
		}
		array_push($response["data"], $product);
    }
	echo str_replace('\/','/',json_encode($response));
  }
function getPaperJson($query)
{	
    $response=array();
	  $product = array();
	  $response["data"]= array();
	  $obj=new DB_Connect;
	  $result=$obj->select($query);
	  $fields_num = mysqli_num_fields($result);
	  while($row=mysqli_fetch_array($result))
	  {
		$query2 = "select * from upload_paper where exm_paper_id='".$row["id"]."'";
		$result2=$obj->select($query2);
		$row2 = mysqli_fetch_array($result2);
		  for($i=0;$i<$fields_num;$i++)
		  {
			  $product[mysqli_field_name_at($result,$i)]= htmlspecialchars(str_replace("*","'",$row[$i]));             
		  }
			if(mysqli_num_rows($result2)>0)
			{
						$product["dlink"]="https://tweakstudy.com/admin/upload/papers/".$row["sub_id"]."/".rawurlencode($row2["link"]);
			}
			else
			{
					$product["dlink"]="";
			}
		  array_push($response["data"], $product);
	  }
	  
	  
	echo str_replace('\/','/',json_encode($response));
  }
function getjson($query)
  {
		
	
  $response=array();
	  $product = array();
	  $response["data"]= array();
	  $obj=new DB_Connect;
	  $result=$obj->select($query);
	  $fields_num = mysqli_num_fields($result);
	  while($row=mysqli_fetch_array($result))
	  {
		  for($i=0;$i<$fields_num;$i++)
		  {
			  $product[mysqli_field_name_at($result,$i)]= htmlspecialchars(str_replace("*","'",$row[$i]));
		  }
		   
		  array_push($response["data"], $product);
	  }
	  
	  
	echo str_replace('\/','/',json_encode($response));
  }
function getloginjson($email,$pass)
  {
	
 $query = "SELECT * FROM `reg` WHERE userid='".$email."' and password='".$pass."'";
	 
	
  $response=array();
	  $product = array();
	  $response["data"]= array();
	  $obj=new DB_Connect;
	  $result=$obj->select($query);

	  
	  $fields_num = mysqli_num_fields($result);
	  $rows =mysqli_num_rows($result);
	  if($rows>0)
	  {
		  $row=mysqli_fetch_array($result);
			if(stripslashes($email)==$row['userid'] && stripslashes($pass)==$row['password'])
			{
				if($row['confirmed']=='yes')
				{
					if($row['status']=='unblock')
					{
					  $status['value']="valid";	
					  $status['id']=$row[0];
                      $status['email']=$row["email"];
                      $status['userid']=$row["userid"];
                     if($row["type"]=="facebook")
                     {
                         $status["image"] = $row["image"];
                     }
                     else
                     {
                         $status["image"]=htmlspecialchars("https://tweakstudy.com/uploads/profilePics/").$row["image"];
                     }
					}
					else
					{
						$status['value']="block";	
					}
				}
				else
				{
					$status['value']="notconfirm";	
				}
			}
			else
			{
		        $status['value']="invalid";					
			}
		
	  }
	  else
	  {
		    $status['value']="invalid";	
	  }
		   
		  array_push($response["data"], $status);
	  
	  
	echo str_replace('\/','/',json_encode($response));
  }
  function checkDataJson($query)
  {
      $response=array();
       $response["data"]= array();
	  $obj=new DB_Connect;
  		
	  $result=$obj->select($query);
	
	  if(mysqli_num_rows($result)>0)
		{
	  $status['value']="y";	

			
		}
		else
		{
						
			 $status['value']="n";

		
		}
	   array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
function getFrequentQuestion($sid,$minimumMatch,$uid)
{
    $response=array();
	$product = array();
	$response["data"]= array();
	$obj=new DB_Connect;
	$topicQuery="select * from topic where sub_id = '".$sid."'";
	$topicResult = $obj->select($topicQuery);
	if(mysqli_num_rows($topicResult)>0)
	{
		$idsArray= array();
		while($topicRow = mysqli_fetch_array($topicResult))
		{
			$firstQuery = "select que.*,paper.month,paper.year ,paper.name as 'exampaper' from exm_paper_ans as ans,exm_paper_que as que,exm_paper as paper,topic as t where ans.que_id = que.id and que.topic=t.id and que.paper_id = paper.id and que.topic = '".$topicRow["id"]."'";
			$firstResult = $obj->select($firstQuery);
			if(mysqli_num_rows($firstResult)>1)
			{
				while($firstRow = mysqli_fetch_array($firstResult))
				{
					if(!in_array($firstRow["id"],$idsArray))
					{					
						$secondQuery = "select que.*,paper.month,paper.year ,paper.name as 'exampaper' from exm_paper_ans as ans,exm_paper_que as que,exm_paper as paper,topic as t where ans.que_id = que.id and que.topic=t.id and que.paper_id = paper.id and que.topic = '".$topicRow["id"]."' and que.id!='".$firstRow["id"]."'";
						$secondResult = $obj->select($secondQuery);
						if(mysqli_num_rows($secondResult)>1)
						{
							while($secondRow = mysqli_fetch_array($secondResult))
							{
								if(!in_array($secondRow["id"],$idsArray))
								{
									
									similar_text($firstRow["question"],$secondRow["question"],$percentage);
									if($percentage>$minimumMatch && $percentage<100)
									{
										if(!in_array($firstRow["id"],$idsArray))
										{
											$idsArray[] = $firstRow["id"];
											$Id = $firstRow["id"];$PaperId = $firstRow["paper_id"];$Question = $firstRow["question"];$Subject = $firstRow["subject"];$Topic = $firstRow["topic"];$QueNo = $firstRow["que_no"];$SubQue = $firstRow["sub_que"];$Marks = $firstRow["marks"];$Optional = $firstRow["optional"];$MainOptional = $firstRow["main_que_optional"];$Month=$firstRow["month"];$Year=$firstRow["year"];$ExamPaper = $firstRow["exampaper"];
											$product["id"]= htmlspecialchars(str_replace("*","'",$Id));
											$product["paper_id"]= htmlspecialchars(str_replace("*","'",$PaperId));
											$product["question"]= htmlspecialchars(str_replace("*","'",$Question));
											$product["subject"]= htmlspecialchars(str_replace("*","'",$Subject));
											$product["topic"]= htmlspecialchars(str_replace("*","'",$Topic));
											$product["que_no"]= htmlspecialchars(str_replace("*","'",$QueNo));
											$product["sub_que"]= htmlspecialchars(str_replace("*","'",$SubQue));
											$product["marks"]= htmlspecialchars(str_replace("*","'",$Marks));
											$product["optional"]= htmlspecialchars(str_replace("*","'",$Optional));
											$product["main_que_optional"]= htmlspecialchars(str_replace("*","'",$MainOptional));
											$product["month"]= htmlspecialchars(str_replace("*","'",$Month));
											$product["year"]= htmlspecialchars(str_replace("*","'",$Year));
											$product["exampaper"]= htmlspecialchars(str_replace("*","'",$ExamPaper));
											$query1="SELECT * FROM `favorite` WHERE qid=".$Id." and uid=".$uid;
											$result1 = $obj->select($query1);
											if(mysqli_num_rows($result1)>0)
											{
												$product["fav"]="y";
											}else
											{
												$product["fav"]="n";
											}
											array_push($response["data"], $product);
											
										}
										if(!in_array($secondRow["id"],$idsArray))
										{	
											$idsArray[] = $secondRow["id"];
											$Id = $secondRow["id"];$PaperId = $secondRow["paper_id"];$Question = $secondRow["question"];$Subject = $secondRow["subject"];$Topic = $secondRow["topic"];$QueNo = $secondRow["que_no"];$SubQue = $secondRow["sub_que"];$Marks = $secondRow["marks"];$Optional = $secondRow["optional"];$MainOptional = $secondRow["main_que_optional"];$Month=$secondRow["month"];$Year=$secondRow["year"];$ExamPaper = $secondRow["exampaper"];
											$product["id"]= htmlspecialchars(str_replace("*","'",$Id));
											$product["paper_id"]= htmlspecialchars(str_replace("*","'",$PaperId));
											$product["question"]= htmlspecialchars(str_replace("*","'",$Question));
											$product["subject"]= htmlspecialchars(str_replace("*","'",$Subject));
											$product["topic"]= htmlspecialchars(str_replace("*","'",$Topic));
											$product["que_no"]= htmlspecialchars(str_replace("*","'",$QueNo));
											$product["sub_que"]= htmlspecialchars(str_replace("*","'",$SubQue));
											$product["marks"]= htmlspecialchars(str_replace("*","'",$Marks));
											$product["optional"]= htmlspecialchars(str_replace("*","'",$Optional));
											$product["main_que_optional"]= htmlspecialchars(str_replace("*","'",$MainOptional));
											$product["month"]= htmlspecialchars(str_replace("*","'",$Month));
											$product["year"]= htmlspecialchars(str_replace("*","'",$Year));
											$product["exampaper"]= htmlspecialchars(str_replace("*","'",$ExamPaper));
											$query1="SELECT * FROM `favorite` WHERE qid=".$Id." and uid=".$uid;
											$result1 = $obj->select($query1);
											if(mysqli_num_rows($result1)>0)
											{
												$product["fav"]="y";
											}else
											{
												$product["fav"]="n";
											}
											array_push($response["data"], $product);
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
	echo str_replace('\/','/',json_encode($response));	
}
   function getinsertjson($query)
  {
     
	  //include("db_connect.php");
	
	  $response=array();
	   $response["data"]= array();
	  $obj=new DB_Connect;
  		
	  $result=$obj->insert_id($query);
	
	  if($result)
		{
    	  $status['value']="valid";	
    	  $status['id']=$result;

			
		}
		else
		{
						
			 $status['value']="invalid";

		
		}
	   array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
  
   function getfavjson($query)
  {
     
	  //include("db_connect.php");
	
	  $response=array();
	   $response["data"]= array();
	  $obj=new DB_Connect;
  		
	  $result=$obj->insert($query);
	
	  if($result)
		{
    	  $status['value']="valid";	
    

			
		}
		else
		{
						
			 $status['value']="invalid";

		
		}
	   array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
  function getupdatejson($query)
  {
      //include("db_connect.php");
	
	  $response=array();
	   $response["data"]= array();
	  $obj=new DB_Connect;
 
	
	  if($obj->update($query))
		{
	  $status['value']="valid";	

			
		}
		else
		{
						
			 $status['value']="invalid";

		
		}
	   array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
function facebookSignUpJson($query,$query2)
  {
      //include("db_connect.php");
	
	  $response=array();
	   $response["data"]= array();
	  $obj=new DB_Connect;
  		
    $result2 = $obj->select($query2);
    if(mysqli_num_rows($result2)>0)
    {
        $row = mysqli_fetch_array($result2);
        $status['value']="valid";
      $status['id']=$row["id"];
    }
    else
    {
	  $result=$obj->insert_id($query);
	
	  if($result)
		{
	  $status['value']="valid";
      $status['id']=$result;

			
		}
		else
		{
						
			 $status['value']="invalid";
            $status['id']="";
		
		}
	  
    }
     array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
 function getdeletejson($query)
  {
      //include("db_connect.php");
	
	  $response=array();
	   $response["data"]= array();
	  $obj=new DB_Connect;
  		
	  $result=$obj->delete($query);
	
	  if($result)
		{
	  $status['value']="valid";		
		}
		else
		{					
			 $status['value']="invalid";

		}
	   array_push($response["data"],$status);
	echo str_replace('\/','/',json_encode($response));
  }
function getAllJsonQuestion($query,$uid)
{
    $response=array();
    $product = array();
	$response["data"]= array();
	$obj=new DB_Connect;
	$res_que=$obj->select($query);	
	
	$Id1="";$PaperId1="";$Question1="";$Subject1="";$Topic1="";$QueNo1="";$SubQue1="";$Marks1="";$Optional1="";$MainOptional1="";$Month1="";$Year1="";$ExamPaper1="";;
	$Id="";$PaperId="";$Question="";$Subject="";$Topic="";$QueNo="";$SubQue="";$Marks="";$Optional="";$MainOptional="";$Month="";$Year="";$ExamPaper="";$flag=false;$QuestionString="";
	if(mysqli_num_rows($res_que))
	{
		$cnt=0;
		while($Row=mysqli_fetch_array($res_que))
		{												
			$Id = $Row["id"];$PaperId = $Row["paper_id"];$Question = $Row["question"];$Subject = $Row["subject"];$Topic = $Row["topic"];$QueNo = $Row["que_no"];$SubQue = $Row["sub_que"];$Marks = $Row["marks"];
			$Optional = $Row["optional"];$MainOptional = $Row["main_que_optional"];$Month=$Row["month"];$Year=$Row["year"];$ExamPaper = $Row["exampaper"];
			
			if($QueNo==$QueNo1 && $SubQue==$SubQue1 && $Optional==$Optional1 && $MainOptional==$MainOptional1)
			{
				$QuestionString="";		
			}
			else
    		{
				if($SubQue!="")
				{
					$QuestionString="Q-".$QueNo."(".$SubQue.") ";
				}
				else 
				{
					$QuestionString="Q - ".$QueNo." ";
				}				
				if($Optional=="true")
				{
					$QuestionString="OR <br>".$QuestionString;
				}
			}
			
			if($QueNo==$QueNo1 && $MainOptional=="true" && $cnt==0 )
			{
				$QuestionString= " OR <br> ".$QuestionString;
				$cnt++;
			}
			if($QueNo!=$QueNo1)
			{
				$cnt=0;
			}
			
			$product["id"]= htmlspecialchars(str_replace("*","'",$Id));
			$product["paper_id"]= htmlspecialchars(str_replace("*","'",$PaperId));
			$product["question"]= $QuestionString.htmlspecialchars(str_replace("*","'",$Question));
			$product["subject"]= htmlspecialchars(str_replace("*","'",$Subject));
			$product["topic"]= htmlspecialchars(str_replace("*","'",$Topic));
			$product["que_no"]= htmlspecialchars(str_replace("*","'",$QueNo));
			$product["sub_que"]= htmlspecialchars(str_replace("*","'",$SubQue));
			$product["marks"]= htmlspecialchars(str_replace("*","'",$Marks));
			$product["optional"]= htmlspecialchars(str_replace("*","'",$Optional));
			$product["main_que_optional"]= htmlspecialchars(str_replace("*","'",$MainOptional));
			$product["month"]= htmlspecialchars(str_replace("*","'",$Month));
			$product["year"]= htmlspecialchars(str_replace("*","'",$Year));
			$product["exampaper"]= htmlspecialchars(str_replace("*","'",$ExamPaper));
			$query1="SELECT * FROM `favorite` WHERE qid=".$Id." and uid=".$uid;
			$result1 = $obj->select($query1);
			if(mysqli_num_rows($result1)>0)
			{
				$product["fav"]="y";
			}else
			{
				$product["fav"]="n";
			}
			array_push($response["data"], $product);				
           
			$Id1=$Id;$PaperId1=$PaperId;$Question1=$Question;$Subject1=$Subject;$Topic1=$Topic;$QueNo1=$QueNo;$SubQue1=$SubQue;$Marks1=$Marks;$Optional1=$Optional;$MainOptional1=$MainOptional;$Month1=$Month;$Year1=$Year;$ExamPaper1=$ExamPaper;$QuestionString="";
		}
	}
	echo str_replace('\/','/',json_encode($response));	
}

function getjsonquestion($query,$uid)
  {
		
	
  $response=array();
	  $product = array();
	  $response["data"]= array();
	  $obj=new DB_Connect;
	  $result=$obj->select($query);
	  $fields_num = mysqli_num_fields($result);
	  while($row=mysqli_fetch_array($result))
	  {
		  for($i=0;$i<$fields_num;$i++)
		  {
			  $product[mysqli_field_name_at($result,$i)]= addslashes(htmlspecialchars(str_replace("*","'",$row[$i])));
		  }
					$query1="SELECT * FROM `favorite` WHERE qid=".$row["id"]." and uid=".$uid."";
                    //echo $query1;
					  $result1=$obj->select($query1);

						  if($row1=mysqli_fetch_array($result1))
						  {
							if(mysqli_num_rows($result1)>0)
							{
								 $product["fav"]="y";
							}
							else
							{
								 $product["fav"]="n";
							}
							 
						  }
						  else
						  {
							  $product["fav"]="n";
						  }
		   
		  array_push($response["data"], $product);
	  }
	  
	  
	echo str_replace('\/','/',json_encode($response));
  }
  
function smtpmailer($host,$mailFrom,$mailFromName,$mailPassword,$mailSubject,$message,$mailTo,$mailCC,$filePath)
{	
		$mail = new \PHPMailer\PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPAuth = true; 
		$mail->SMTPSecure = 'ssl'; 
		$mail->SMTPKeepAlive = true;
		$mail->Mailer = "smtp";
	//	$mail->Host = gethostbyname($host);
		$mail->Host = $host;	
		$mail->Port = 465;  
		$mail->Username = $mailFrom;
		$mail->Password = $mailPassword;
		$mail->IsHTML(true);		
		$mail->SMTPDebug = 0;
		$mail->From=$mailFrom;
		$mail->FromName=$mailFromName ;
		$mail->Sender=$mailFrom;
		$mail->AddReplyTo($mailFrom, $mailFromName);
		$mail->Subject = $mailSubject;
		$mail->Body = $message;
                if($filePath!="")
                {
		    $mail->AddAttachment($filePath);
                }
		$mail->AddAddress($mailTo);
		if($mailCC!="")
		{
                	$mail->AddCC($mailCC);
                }
		if(!$mail->Send())
		{						
			return false;
		}
		else
		{
			return true;
		}
}
?>