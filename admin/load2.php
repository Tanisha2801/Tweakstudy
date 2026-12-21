<?php
include("../db_connect.php");
include_once __DIR__ . "/auth_check.php";
$db = new DB_Connect();
$cn = $db->con1;

if(mysqli_real_escape_string($cn,($_GET["action"] ?? ''))=="ins")
{

	$ans=($_REQUEST["ans"] ?? '');

	$qry="insert into exm_paper_ans values('','','".$ans."','')";
	mysqli_query($cn,$qry);

}
?>