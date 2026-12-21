<?php
//include("conn.php");
//error_reporting(0);
include "../db_connect.php";
$db= new DB_Connect();
$cn = $db->con1; // many admin pages use $cn (mysqli link)
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php


if (!isset($_SESSION["login"]) || ($_SESSION["login"] ?? '') != "true")
{
	header('location:index.php?msg=Please Login');
	exit; // stop here so the page content is not sent to logged-out visitors
}

?>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="author" content="Mosaddek" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
<style>
table
{
text-align:center;

}
 thead th{
 text-align:center;
}




</style>

<link rel="shortcut icon" href="../images/32.png" type="image/x-icon"/>
    <title>Tweak Study </title>



<!--bootstrap picker-->
    <link rel="stylesheet" type="text/css" href="js/bootstrap-datepicker/css/datepicker.css"/>
    
    <!--right slidebar-->
    <link href="css/slidebars.css" rel="stylesheet">


    <!--jquery-ui-->
    <link href="js/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet" />



	<!--Select2-->
    <link href="css/select2.css" rel="stylesheet">
    <link href="css/select2-bootstrap.css" rel="stylesheet">


    <!--common style-->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet">
    
     <!--Data Table-->
    <link href="js/data-table/css/jquery.dataTables.css" rel="stylesheet">
    <link href="js/data-table/css/dataTables.tableTools.css" rel="stylesheet">
    <link href="js/data-table/css/dataTables.colVis.min.css" rel="stylesheet">
    <link href="js/data-table/css/dataTables.responsive.css" rel="stylesheet">
    <link href="js/data-table/css/dataTables.scroller.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->

    <!-- Placed js at the end of the document so the pages load faster -->
    <script src="js/jquery-1.10.2.min.js"></script>

    <!--jquery-ui-->
    <script src="js/jquery-ui/jquery-ui-1.10.1.custom.min.js"
            type="text/javascript"></script>
    <script>
        setInterval(notify, 30000); // was every 100 ms (10 requests per second per open page)
        $(function(){ notify(); });


        function notify()
        {

            $.ajax({
                type: "POST",
                url: "load.php?action=notification",
                //data: data,
                cache: false,
                success: function(result){
                    //alert(result);
                    var res=result.split('~');
                    if(result)
                    {
                        $('#nt').html('');
                        //	$('#noti').html('');
                        $('#nt').append(res[0]);
                        //$('#noti').append(res[1]);
                    }
                    else
                    {
                        $('#nt').hide();
                    }

                }

            });


        }


    </script>
</head>

<!--<body onLoad="if(window.prettyPrint){prettyPrint()}" class="sticky-header">-->
<body  class="sticky-header">
    <section>
        <!-- sidebar left start-->
        <div class="sidebar-left sticky-sidebar">
            <!--responsive view logo start-->
            <div class="logo dark-logo-bg visible-xs-* visible-sm-*">
                <a href="#">
                    <!--<img src="img/logo-icon.png" alt="">-->
                    <i class="fa fa-home"></i>
                    <span class="brand-name"> </span>
                </a>
            </div>
            <!--responsive view logo end-->
            <div class="sidebar-left-info">
                <!-- visible small devices start-->
                <div class=" search-field">  </div>
                <!-- visible small devices end-->
                <!--sidebar nav start-->
                <ul class="nav nav-pills nav-stacked side-navigation">
  <!--              	<li class="active"><a href="index-2.html"><i class="fa fa-home"></i> <span>Dashboard</span></a></li>-->
               		<li><h3 class="navigation-title">Masters</h3></li>
                    <li class="menu-list active"><a href="#"><i class="fa fa-tasks"></i> <span>Master Forms</span></a>
                        <ul class="child-list">
	                        <li><a href="branch.php">Branch</a></li>
                            <li><a href="subject.php">Subject</a></li>
                             <li><a href="topic.php">Topic</a></li>
                             <li><a href="college.php">College</a></li>
                             <li><a href="other_college.php">Other college</a></li>
                             <li><a href="status.php">Status</a></li>
                             <li><a href="type.php">Type</a></li>
                             <li><a href="block.php">Block</a></li
                             ><li><a href="university.php">University </a></li>
                              <li><a href="semester.php">Term </a></li>
                             <li><a href="ExamPaper.php">Exam paper </a></li>
                             <li><a href="ExamPaperQue.php">Exam paper Question</a></li>
                              <li><a href="exmpaperans.php">Exam paper Answers</a></li>
                             <!-- <li><a href="user_que_ans.php">Users Question Answers</a></li>
                              <li><a href="user_comment.php">Users Answers</a></li>-->
                              <li><a href="Confirmpaper.php">Is compelete</a></li>
                              <li><a href="view_user.php">Manage user</a></li>
                              <li><a href="notify.php">Send Notification</a></li>
                           
                            
                        </ul>
                        
                    </li>
                        
            </div>
        </div>
        <!-- sidebar left end-->
        <!-- body content start-->
        <div class="body-content" >
            <!-- header section start-->
            <div class="header-section">
                <!--logo and logo icon start-->
                <div class="logo dark-logo-bg hidden-xs hidden-sm">
                    <a href="home.php">
                       
                        <i class="fa fa-home"></i>
                        <span class="brand-name">Tweak Study </span>
                    </a>
                </div>
                <div class="icon-logo dark-logo-bg hidden-xs hidden-sm">
                    <a href="home.php">                       
                        <i class="fa fa-home"></i>
                    </a>
                </div>
                <!--logo and logo icon end-->
                <!--toggle button start-->
                <a class="toggle-btn"><i class="fa fa-outdent"></i></a>
                    <ul class="notification-menu">
             <li>
                    <a href="javascript:notify();" class="btn btn-default dropdown-toggle info-number" data-toggle="dropdown">
                        <i class="fa fa-bell-o"></i>
                        <span class="badge bg-warning"><div id="nt"> </div></span>
                    </a>

                    <div class="dropdown-menu dropdown-title " id="noti">

                        <div class="title-row">
                        
    <?php                  
//	$notify="select u1.id,p1.name,r1.userid,u1.date from user_ans u1,reg r1,exm_paper p1 where u1.posted_by=r1.id and u1.paper_topic_id=p1.id and u1.status='1'";
$notify="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.ans,u1.qid,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks,u1.status from user_answer u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where q1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.qid=q1.id and u1.status='1'";
	//echo $notify;

	$resnot=$db->select($notify);
	$numnot=mysqli_num_rows($resnot);
	
	?>
                            <h5 class="title yellow">
                                You have <?php echo $numnot?> New Notification
                            </h5>
                            <a href="user_comment.php" class="btn-warning btn-view-all">View all</a>
                        </div>
                        <div class="notification-list-scroll sidebar" >
                            <div class="notification-list mail-list not-list">
                        <?php
							
						
							if($numnot>0)
							{
							
						?>	
                        
							
								 <strong>Alternative answers</strong>				
						<?php
						$c=0;
                        	while($respnotify=mysqli_fetch_array($resnot))
							{
						?>
                        
                               
                                <a href="user_comment.php?aid=<?php echo $respnotify[10] ?>&cnt=<?php echo $c?>" class="single-mail">
                                    <span class="icon bg-success">
                                        <i class="fa fa-comments-o"></i>
                                    </span>
                                    <strong><?php echo $respnotify[2]?></strong>

                                    <p>
                                        <small>Posted by:<?php echo $respnotify[7]?></small>
                                    </p>
                                    
                                    <span class="un-read tooltips" data-original-title="Mark as Read" data-toggle="tooltip" data-placement="left">
                                        <i class="fa fa-circle"></i>
                                    </span>
                                </a>
                               
                           
                        <?php
						$c++;
							}
							}
							
					
						?>
                        
                         </div>
                        </div>
                    </div>
                </li>
                </ul>
             <!--toggle button end-->
				
                <!--right notification start-->
                <div class="right-notification">
                    <ul class="notification-menu">
                        <li>
                            <a href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                <img src="img/icon-leader.png" alt="">
                                Admin
                                <span class=" fa fa-angle-down"></span>
                            </a>
                            <ul class="dropdown-menu dropdown-usermenu purple pull-right">
                                <li><a href="ChangePD.php">  Change Password</a></li>
                                                               
                               
                                <li><a href="logout.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                            </ul>
                        </li>                       
                    </ul>
              
                <!--right notification end-->
                </div>
            </div>
            <!-- header section end-->
            
            
<?php
if(isset($_REQUEST["msg"])) {
    if (($_REQUEST["msg"] ?? '') == "in") {

        ?>
        <div class="alert alert-success fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Data Added Successfully


        </div>
        <?php
    }
    if (($_REQUEST["msg"] ?? '') == "up") {

        ?>
        <div class="alert alert-success fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Data updated successfully


        </div>
        <?php
    }


    if (($_REQUEST["msg1"] ?? '') == "sel") {

        ?>
        <div class="alert alert-dismissable alert-danger fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Please select image


        </div>
        <?php
    }


    if (($_REQUEST["msg1"] ?? '') == "already") {

        ?>
        <div class="alert alert-dismissable alert-danger fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Data already exists


        </div>
        <?php
    }
    if (($_REQUEST["msg1"] ?? '') == "not") {

        ?>
        <div class="alert alert-dismissable alert-danger fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> You cannot delete this data


        </div>
        <?php
    }
    if (($_REQUEST["msg"] ?? '') == "del") {

        ?>
        <div class="alert alert-success fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Data deleted successfully


        </div>
        <?php
    }


    if (($_REQUEST["msg"] ?? '') == "changed") {

        ?>
        <div class="alert alert-success fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">

                <i class="fa fa-times"></i>
            </button>
            <strong>

                Message :

            </strong> Your password has been successfully changed..


        </div>
        <?php
    }
    if (($_REQUEST["msg1"] ?? '') == "notmatch") {

        ?>
        <div class="alert alert-dismissable alert-danger fade in">

            <button class="close close-sm" type="button" data-dismiss="alert">
                <i class="fa fa-times"></i>

            </button>
            <strong>

                Message :

            </strong> Your old password doesn't matched..!


        </div>
        <?php
    }
}
?>

