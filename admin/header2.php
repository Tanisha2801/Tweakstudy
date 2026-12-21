<?php
include("../db_connect.php");
session_start();
ob_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
<?php

if(($_SESSION["login"] ?? '')!="true")
{
	header('location:index.php?msg=Please Login');
}

?>
    <meta charset="utf-8">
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
<script>
setInterval(notify, 30000);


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
									
									
										
									//document.getElementById('btnsubmit').focus();
									
									}
									
							});
		
	
}


</script>
<link rel="shortcut icon" href="upload/favi.png">
    <title>Tweak Study</title>

    <!--easy pie chart-->
    <link href="js/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />

    <!--vector maps -->
    <link rel="stylesheet" href="js/vector-map/jquery-jvectormap-1.1.1.css">

<!--bootstrap picker-->
    <link rel="stylesheet" type="text/css" href="js/bootstrap-datepicker/css/datepicker.css"/>
    
    <!--right slidebar-->
    <link href="css/slidebars.css" rel="stylesheet">

    <!--switchery-->
    <link href="js/switchery/switchery.min.css" rel="stylesheet" type="text/css" media="screen" />

    <!--jquery-ui-->
    <link href="js/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet" />

    <!--iCheck-->
    <link href="js/icheck/skins/all.css" rel="stylesheet">

    <link href="css/owl.carousel.css" rel="stylesheet">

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
</head>

<body  class="sticky-header">
    <section>
        <!-- sidebar left start-->
        <div class="sidebar-left sticky-sidebar">
            <!--responsive view logo start-->
            <div class="logo dark-logo-bg visible-xs-* visible-sm-*">
                <a href="#">
                    <!--<img src="img/logo-icon.png" alt="">-->
                    <i class="fa fa-home"></i>
                    <span class="brand-name">Tweak Study </span>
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
                    <li class="menu-list"><a href="#"><i class="fa fa-tasks"></i> <span>Master Forms</span></a>
                        <ul class="child-list">
                            <li><a href="subject.php">Subject</a></li>
                             <li><a href="topic.php">Topic</a></li>
                             <li><a href="college.php">College</a></li>
                             <li><a href="other_college.php">Other college</a></li>
                             <li><a href="status.php">Status</a></li>
                             <li><a href="type.php">Type</a></li>
                             <li><a href="block.php">Block</a></li>
                            <!-- <li><a href="cost.php">Cost</a></li>-->
                             <li><a href="university.php">University </a></li>
                              <li><a href="semester.php">Term </a></li>
                             <li><a href="ExamPaper.php">Exam paper </a></li>
                             <li><a href="ExamPaperQue.php">Exam paper Question</a></li>
                              <li><a href="exmpaperans.php">Exam paper Answers</a></li>
                              <!--<li><a href="user_que_ans.php">Users Question Answers</a></li>
                              <li><a href="user_comment.php">Users comment</a></li>-->
                           	 <li><a href="Confirmpaper.php">Is compelete</a></li>
                              <li><a href="notify.php">Send Notification</a></li>
                            
                        </ul>
                        
                    </li>
             <!--       <li class="menu-list"><a href="javascript:;"><i class="fa fa-th-list"></i> <span>Stock Details</span></a>
                    	<ul class="child-list">
                        	<li><a href="batch.php">Add Stock Batch</a></li>
                            <li><a href="Inhouse.php">View Current Stock</a></li>
                            <li><a href="material_consuption.php">Batch History</a></li>
                            <li><a href="manual_deduct.php">Check Manual Deduction</a></li>
                        </ul>
                    </li>
                    
                    <li><h3 class="navigation-title">Invoices</h3></li>
                    <li class="menu-list1"><a href="Invoice.php"><i class="fa fa-book"></i> <span>New Invoice</span></a></li>
                    <li class="menu-list1"><a href="Uncomplete.php"><i class="fa fa-book"></i> <span>Incomplete Invoices</span></a></li>                                        
                    <li><h3 class="navigation-title">Extra</h3></li>
                   <li class="menu-list1"><a href="#"><i class="fa fa-file-text"></i> <span>Print Pages</span></a></li>
                    <li class="menu-list1"><a href="productionreport.php"><i class="fa fa-file-text"></i> <span>Print Invoices</span></a></li>     -->                  
                </ul>
                <!--sidebar nav end-->                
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
                        <span class="brand-name">Tweak Study</span>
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
$notify="select soham1+soham2 as count from (SELECT count(*) as soham1 FROM user_ans u1,reg r1 where u1.posted_by =r1.id and u1.status='1') as tb1, (SELECT count(*) as soham2 FROM user_answer u2 ,reg r1 where u2.posted_by=r1.id) as tb2";
	//echo $notify;
	$resnot=mysqli_query($cn,$notify);
	$numnot=mysqli_fetch_array($resnot);
	
	?>
                            <h5 class="title yellow">
                                You have <?php echo $numnot[0]?> New Notification
                            </h5>
                            <a href="user_comment.php" class="btn-warning btn-view-all">View all</a>
                        </div>
                        <div class="notification-list-scroll sidebar" >
                            <div class="notification-list mail-list not-list">
                        <?php
							
							$cmtqry1="select u1.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,r1.userid,u1.date,u1.ans,u1.que_id,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks from user_ans u1,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where q1.paper_id=p1.id and p1.sub_id=s1.id and u1.posted_by=r1.id and u1.que_id=q1.id and u1.status='1'";
	//echo $cmtqry1;
	$respcmt1=mysqli_query($cn,$cmtqry1);
	$nums=mysqli_num_rows($respcmt1);
							if($nums>0)
							{
							
						?>
                        
							
								 <strong>Alternative answers</strong>				
						<?php
						$c=0;
                        	while($respnotify=mysqli_fetch_array($respcmt1))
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
							$qrycoins="select u2.id,p1.id,p1.name,s1.id,s1.name,p1.year,p1.month,u2.posted_by,r1.userid,u2.date,u2.ans,u2.qid,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks from user_answer u2,exm_paper p1,subject s1,reg r1,exm_paper_que q1 where  p1.sub_id=s1.id and u2.posted_by=r1.id and u2.qid=q1.id and q1.paper_id=p1.id";
	//echo $qrycoins;
	$rescn=mysqli_query($cn,$qrycoins);
	$num=mysqli_num_rows($rescn);
					if($num>0)
					{
						
						?>
                        <strong>Coin answers</strong>
                        <?php
						$c=0;
						while($respnotify1=mysqli_fetch_array($rescn))
							{
						?>
                        
                        
                         
                                <a href="user_comment.php?aid=<?php echo $respnotify1[11] ?>&cnt=<?php echo $c;?>" class="single-mail">
                                    <span class="icon bg-success">
                                        <i class="fa fa-comments-o"></i>
                                    </span>
                                    <strong><?php echo $respnotify1[2]?></strong>

                                    <p>
                                        <small>Posted by:<?php echo $respnotify1[8]?></small>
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
                                <li><a  data-toggle="modal" href="#forgotPass" >  Change Account Year</a></li>                               
                               
                                <li><a href="logout.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                            </ul>
                        </li>                       
                    </ul>
              
                <!--right notification end-->
                </div>
            </div>
            <!-- header section end-->
            
            <!-- Modal -->
              <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="forgotPass" class="modal fade">
                  <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                              <h4 class="modal-title">Change Account Year...</h4>
                          </div>
                          <div class="modal-body">
                              <p>Enter Your New Account Year</p>
                              <input type="text" id="acy" name="acy" placeholder="Account Year..." autocomplete="off" class="form-control placeholder-no-fix">

                          </div>
                          <div class="modal-footer">
                              <button data-dismiss="modal" class="btn btn-default " type="button">Cancel</button>
                              <button data-dismiss="modal" class="btn btn-success" onClick="changeAC();" type="button">Update</button>
                          </div>
                      </div>
                  </div>
              </div>
              <!-- modal -->
<?php
if(($_REQUEST["msg"] ?? '')=="in")
{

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
if(($_REQUEST["msg"] ?? '')=="up")
{

?>
<div class="alert alert-success fade in">

    <button class="close close-sm" type="button" data-dismiss="alert">

        <i class="fa fa-times"></i>
    </button>
    <strong>

Message : 

    </strong> Data Updated Successfully


</div>
<?php
}


if(($_REQUEST["msg1"] ?? '')=="sel")
{

?>
<div class="alert alert-dismissable alert-danger fade in">

    <button class="close close-sm" type="button" data-dismiss="alert">

        <i class="fa fa-times"></i>
    </button>
    <strong>

Message : 

    </strong> please Select image


</div>
<?php
}


if(($_REQUEST["msg1"] ?? '')=="already")
{

?>
<div class="alert alert-dismissable alert-danger fade in">

    <button class="close close-sm" type="button" data-dismiss="alert">

        <i class="fa fa-times"></i>
    </button>
    <strong>

Message : 

    </strong> Data Already Exists


</div>
<?php
}
if(($_REQUEST["msg1"] ?? '')=="not")
{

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
if(($_REQUEST["msg"] ?? '')=="del")
{

?>
<div class="alert alert-success fade in">

    <button class="close close-sm" type="button" data-dismiss="alert">

        <i class="fa fa-times"></i>
    </button>
    <strong>

Message : 

    </strong> Data Deleted Successfully


</div>
<?php
}
?>
<?php
	if(($_REQUEST["msg1"] ?? '')<>"")
{
?>
<div class="alert alert-dismissable alert-danger fade in">
    <button class="close close-sm" type="button" data-dismiss="alert">
        <i class="fa fa-times"></i>
    </button>
<!--    <strong>
Message : 
    </strong>
<?php echo ($_REQUEST["msg1"] ?? '') ?>
</div>-->
<?php
}
?>

<script type="text/javascript">
function changeAC()
{
	var acyr = document.getElementById("acy").value;
//	document.getElementsByClassName("modal-backdrop").style.opacity="0";
	document.getElementById("forgotPass").style.display="none";
	
	
	var dataString = 'accyear='+acyr ;
	$.ajax({
		type: "POST",
		url: "Action.php?action=changeyr",
		data: dataString,
		cache: false,
		success: function(result){
					alert(result);
//					var res=result;
	//				alert(res);					
		}
	});

}
</script>