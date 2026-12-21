<?php
include("db_connect.php");
$db= new DB_Connect();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$date=date("d/m/Y");
$usrid=($_SESSION["userid"] ?? '');

if(mysqli_real_escape_string($db->con1,($_REQUEST['action'] ?? ''))=='checkUserExist')
{
	$user=($_REQUEST["user"] ?? '');
	$a="";	
	//echo $user;
	$check_user="select userid from reg where userid='".$user."'";
	$exec_user= $db->select($check_user);
	//echo $check_user;
//	$row_count=mysqli_fetch_array($exec_user);
	if(mysqli_num_rows($exec_user)>0)
	{
		$a="exist";
	}
	echo $a;
}

if(mysqli_real_escape_string($db->con1,($_GET['action'] ?? '')=="help"))
{
	
	$score=($_POST["score"] ?? '');
	$score1=($_POST["score1"] ?? '');
	$score2=($_POST["score2"] ?? '');
	
//	$usrid=($_SESSION["userid"] ?? '');

	$qr1="select * from feedback where uid='".$usrid."'";
	$res=$db->select($qr1);
	$num=mysqli_num_rows($res);
	if($num>0)
	{
		$uqry="update feedback set help='".$score2."' where uid='".$usrid."'";
		$db->update($uqry);
		
		
	}
	else
	{	
		$uique="insert into feedback values(NULL,'".$usrid."','".$score."','".$score1."','".$score2."','".$date."')";
		$db->insert($uique);
		

	
	}
	
	//echo $html;
}
if(mysqli_real_escape_string($db->con1,($_GET['action'] ?? '')=="content"))
{
	
	$score=($_POST["score"] ?? '');
	$score1=($_POST["score1"] ?? '');
	$score2=($_POST["score2"] ?? '');
	


	$qr1="select * from feedback where uid='".$usrid."'";
	$res=$db->select($qr1);
	$num=mysqli_num_rows($res);
	if($num>0)
	{
		$uqry="update feedback set content='".$score1."' where uid='".$usrid."'";
		$db->update($uqry);
		
		
	}
	else
	{
		
	$uique="insert into feedback values(NULL,'".$usrid."','".$score."','".$score1."','".$score2."','".$date."')";
	$db->insert($uique);
	echo $uique;
	}
	
//	echo $html;
}
if(mysqli_real_escape_string($db->con1,($_GET['action'] ?? '')=="UI"))
{
	
	$score=($_POST["score"] ?? '');
	$score1=($_POST["score1"] ?? '');
	$score2=($_POST["score2"] ?? '');

	$qr1="select * from feedback where uid='".$usrid."'";
	$res=$db->select($qr1);
	$num=mysqli_num_rows($res);
	if($num>0)
	{
		$uqry="update feedback set ui='".$score."' where uid='".$usrid."'";
		$db->update($uqry);
		
		
	}
	else
	{
		
		$uique="insert into feedback values(NULL,'".$usrid."','".$score."','".$score1."','".$score2."','".$date."')";
		$db->insert($uique);
		
		echo $uique;
	}
	

}


if (($_GET["action"] ?? '') === "login_with_facebook")
{
    // Only a POST with a Facebook access token is accepted. The server verifies it with Facebook.
    header('Content-Type: text/plain; charset=utf-8');
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("2");
    }
    require_once __DIR__ . '/fb_verify.php';
    $fb = fb_verify_token($_POST["access_token"] ?? '');
    if (!$fb) {
        echo "2";
        exit;
    }

    $con = $db->con1;
    $stmt = mysqli_prepare($con, "SELECT id, status FROM reg WHERE userid = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $fb['id']);
    mysqli_stmt_execute($stmt);
    $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($found) {
        if (($found['status'] ?? '') === 'block') {   // blocked users stay blocked
            echo "2";
            exit;
        }
        $reg_id = $found['id'];
        if ($fb['picture'] !== '') {                   // Facebook picture links expire, keep it fresh
            $upd = mysqli_prepare($con, "UPDATE reg SET image = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "si", $fb['picture'], $reg_id);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
        }
    } else {
        $ins = mysqli_prepare($con, "INSERT INTO `reg` (`id`, `fname`, `lname`, `userid`, `password`, `dob`, `email`, `clg_name`, `contact_no`, `image`, `device_id`, `warning_count`, `status`, `gender`, `confirmed`, `type`) VALUES (NULL, ?, ?, ?, '', '', ?, '', '', ?, 'web', '0', 'unblock', '', 'yes', 'facebook')");
        mysqli_stmt_bind_param($ins, "sssss", $fb['first_name'], $fb['last_name'], $fb['id'], $fb['email'], $fb['picture']);
        $ok = mysqli_stmt_execute($ins);
        $reg_id = mysqli_insert_id($con);
        mysqli_stmt_close($ins);
        if (!$ok || !$reg_id) {
            echo "2";
            exit;
        }
    }

    session_regenerate_id(true);
    $_SESSION["login"]  = "true";
    $_SESSION["userid"] = $reg_id;
    $_SESSION["user"]   = trim($fb['first_name'] . ' ' . $fb['last_name']);

    echo (($_COOKIE["logback"] ?? '') !== '') ? "back" : "1";
}
?>
