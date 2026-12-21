<?php
//include("conn.php");
include "../db_connect.php";
$db= new DB_Connect();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("location:index.php?msg=Please login");
	exit;
}
if(($_REQUEST["username"] ?? '')<>"")
{	
	$str="Select * from admin where userid='".str_replace('\'', '*', ($_REQUEST["username"] ?? ''))."' and password='".str_replace('\'', '*', ($_REQUEST["password"] ?? ''))."' ";
	
	$result=$db->select($str);
	$row=mysqli_fetch_array($result);
	$rowcnt=mysqli_num_rows($result);
	
	if($rowcnt>0)
	{
		
		$uname=$row[1];
		$pass=$row[2];
		
	
		if((($_REQUEST["username"] ?? '')==str_replace('*', '\'', $uname)) && (($_REQUEST["password"] ?? '')==str_replace('*', '\'',$pass)))
		{
			session_start();
			$_SESSION["login"]="true";
			$_SESSION["user"] = str_replace('*', '\'', $uname);		
			$_SESSION["userid"]=$row[0];
			header("location:home.php");
		}
		else
		{
		    		header("location:index.php?msg=Please Enter USERNAME and PASSWORD in Correct Format...");
		}
	}
	else
	{	


	header("location:index.php?msg=UserName/Password is WRONG...");
	}
}
else
{

	header("location:index.php?msg=UserName/Password is WRONG...");
}
?>