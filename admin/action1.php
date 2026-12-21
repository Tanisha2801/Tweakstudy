<?php
include("../db_connect.php");
include_once __DIR__ . "/auth_check.php";
$db=new DB_Connect();
date_default_timezone_set('Asia/Calcutta');
$date=date("d/m/Y");
if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='resetcnt')
{
	$x= ($_REQUEST["usr"] ?? '');
	$qury="update reg set warning_count='0' where id='".$x."'";
	$html='';
	$html1='';
	if($db->update($qury))
	{
		$html.='Reset';
		$qury1="select id,status from reg where id='".$x."'";
		//echo $qury1;
		$m=$db->select($qury1);
		$n=mysqli_fetch_array($m);
		//echo $n[1]."hi";
		if($n[1]=='block')
		{
			$qury2="update reg set status='unblock' where id='".$x."'";

			$db->update($qury2);
			
			$html1.='unblock';
		}
		else
		{
			$html1.="block";
		}
	}
	else
	{
		$html.='not';
	}
		echo $html.':'.$html1;	
}

if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='reason')
{
	$x = ($_REQUEST["usr"] ?? '');
	$y = ($_REQUEST["rsn"] ?? '');
	$z = "warning";
	$a=($_REQUEST["cnt"] ?? '')+1;
	$msg="";
	$Query = "insert into notification values(NULL,'".$x."','".$z."','".$y."','no','".$date."')";

	
	$qry1="update reg set status='unblock',warning_count='".$a."'where id='".$x."'";// if warning count exceeds limit given by admin

$db->update($qry1);
	$html='';
	if($db->update($Query))
	{

		/*$url="https://tweakstudy.com/notification_android.php?msg=".urlencode($y)."&title=".urlencode("You have a Warning")."&uid=".$x;
	
			$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch,CURL_POST,false);
		curl_setopt($ch,CURL_POSTFIELDS,$DATA);
		curl_setopt($ch,CURL_RETURNTRANSFER,1);
		$r=curl_exec($ch);
		*/
		$html.=$a;
	}
	else
	{
		$html.='not';
	}
	
	 $qry2="select id,warning_count from reg where id='".$x."'";
	$q=$db->select($qry2);
	$r=mysqli_fetch_array($q);
	
	 $qry3="select id,warning_cnt from admin";
	$s=$db->select($qry3);
	$t=mysqli_fetch_array($s);
	
	if($r[1]>$t[1])
	{
		 $qry4="update reg set status='block' where id='".$x."'";
		//echo $qry4;
		$u=$db->update($qry4);
		$msg="block";
	}
	echo $html.':'.$msg;
}?>
<?php if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='block')
{
	$x = ($_REQUEST["usr"] ?? '');
	$y = htmlentities(["blk"]);
	$qq="select id,status from reg where id='".$x."' ";
	$res=$db->select($qq);
	$row1=mysqli_fetch_array($res);
	$html='';
	if($row1[1]=="unblock")
	{
			
		$z = "block";
		$Query = "insert into notification values(NULL,'".$x."','".$z."','".$y."','no','".$date."')";

		$qry="update reg set status='".$z."' where id='".$x."'";
		$db->update($qry);
		/*$url="https://tweakstudy.com/notification_android.php?msg=".urlencode($y)."&title=".urlencode("You are BOLOCKED from Tweak Study!")."&uid=".$x."&status=block";
	
			$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch,CURL_POST,false);
		curl_setopt($ch,CURL_POSTFIELDS,$DATA);
		curl_setopt($ch,CURL_RETURNTRANSFER,1);
		$r=curl_exec($ch);*/
			$html.="unblock";
	}
	else
	{
		$z = "unblock";
		$Query = "insert into notification values(NULL,'".$x."','".$z."','".$y."','no','".$date."')";

		$qry="update reg set status='".$z."',warning_count='0' where id='".$x."'";
		$db->update($qry);
/*	$url="https://tweakstudy.com/notification_android.php?msg=".urlencode($y)."&title=".urlencode("You are Unblocked")."&uid=".$x;
	
			$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch,CURL_POST,false);
		curl_setopt($ch,CURL_POSTFIELDS,$DATA);
		curl_setopt($ch,CURL_RETURNTRANSFER,1);
		$r=curl_exec($ch);*/
			$html.="block";
		
		
	}
		echo $html;
}
if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='getPaper')
{
	$x = ($_REQUEST["sub"] ?? '');	
	$HTML="";
	$Query = "select * from exm_paper where sub_id='".$x."'";
	$Result =$db->select($Query);
	$HTML.="<option value=''>Please Select Paper</option>"	;
	while($Row = mysqli_fetch_array($Result))
	{		
		$HTML.="<option value='".$Row[0]."'>".$Row[1]." [".$Row[4]."/".$Row[3]."]"."</option>";
	}
	echo $HTML;		
}
if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='getpp1')
{
	$x = ($_REQUEST["sub"] ?? '');
	$y = ($_REQUEST["pap"] ?? '');	
	$HTML="";
	$Query = "select * from exm_paper where sub_id='".$x."' and id!='".$y."'";
	$Result = $db->select($Query);

$Query1 = "select * from exm_paper where sub_id='".$x."' and id='".$y."'";
	$Result1 =$db->select($Query1);
	$Row1=mysqli_fetch_array($Result1);

	$HTML.="<option value='".$Row1[0]."'>".$Row1[1]." [".$Row1[4]."/".$Row1[3]."]"."</option>";
	while($Row = mysqli_fetch_array($Result))
	{		
		$HTML.="<option value='".$Row[0]."'>".$Row[1]." [".$Row[4]."/".$Row[3]."]"."</option>";
	}
	echo $HTML;		
}?>