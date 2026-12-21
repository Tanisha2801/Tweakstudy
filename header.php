<?php
include("db_connect.php");
$db = new DB_Connect();
$cn = $db->con1; // some pages use $cn (mysqli link)
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
date_default_timezone_set("Asia/kolkata");
?>
<!DOCTYPE html>
<!--[if lt IE 7]>
<html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>
<html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>
<html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<meta content="utf-8" http-equiv="encoding">
    <title>Tweak study</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <meta name="apple-mobile-web-app-status-bar-style" content="black"/>
    
    <link rel="stylesheet" data-them="" href="css/styles.css">
    <link rel="stylesheet" type="text/css" href="js/specific/revolution-slider/css/settings.css" media="screen"/>
    <!--[if IE]>
    <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <!--[if lt IE 9]>
    <script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
    <![endif]-->
    <!-- Googl Font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:100,400,600,700,300" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,300italic,400italic" rel="stylesheet"
          type="text/css">
    <link rel="shortcut icon" href="images/32.png" type="image/x-icon"/>
    <link rel="apple-touch-icon" href="images/32.png" type="image/x-icon"/>
    <script src="js/core/jquery-2.1.1.min.js"></script>
    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

    <script>
        (adsbygoogle = window.adsbygoogle || []).push({
            google_ad_client: "ca-pub-9737429250261815",
            enable_page_level_ads: true
        });
    </script>
    <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-166758469-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-166758469-1');
</script>


</head>
<body class="responsive">

<!-- LOADING -->
<div class="all_content">
    <!-- Dima-loading -->
    <div class="dima-loading">
        <span class="loading-top"></span>
        <span class="loading-bottom"></span>
        <span class="spin-2"><p>LOADING</p>
                </span><!--<a href="#" class="load-close">X</a>-->
    </div>
    <!--! Dima-loading -->
    <!-- HEADER -->
    <header role="banner">
        <!-- DESKTOP MENU -->
        <div class="dima-navbar-wrap desk-nav dima-navbar-fixed-top-active">
            <div class="dima-navbar dima-navbar-center fix-one">
                <div class="clearfix dima-nav-fixed"></div>
                <div class="container">
                    <!-- Nav bar button -->
                    <a class="dima-btn-nav" href="#"><i class="fa fa-bars"></i></a>
                    <!-- LOGO -->
                    <div class="logo">
                        <h1>
                            <a data-animated-link="fadeOut" href="index.php" title="Tweak Study">
                                <span class="vertical-middle"></span>
                                <img style="max-height: 105px;!important" src="tsrough.png" alt="Tweakstudy Logo"
                                     title="Tweak Study">
                            </a>
                        </h1>
                    </div>
                    <!-- MENU -->
                    <nav role="navigation" class="clearfix">
                        <ul class="dima-nav  ">
                            <li class="sub-icon">
                                <a data-animated-link="fadeOut" href="index.php">HOME</a>
                            </li>

                            <li class="sub-icon menu-item-has-children">
                                <a data-animated-link="fadeOut" href="#">Subjects</a>
                                <ul class="sub-menu nav-menu  ">


                                    <?php
                                    $sublist = "select a1.id,a1.que_id,ep.subject,s1.id,s1.name from exm_paper e,exm_paper_ans a1,exm_paper_que ep,subject s1,upload_paper up where e.id=ep.paper_id and e.iscomplete='y' and s1.id=e.sub_id and a1.que_id=ep.id and ep.subject=s1.id and e.id=up.exm_paper_id group by s1.id
";
                                    $subexec = $db->select($sublist);
                                    while ($subrow = mysqli_fetch_array($subexec)) {
                                        ?>
                                        <li><a data-animated-link="fadeOut"
                                               href="subjectpaper.php?sid=<?php echo $subrow[3] ?>"><?php echo str_replace('_', '+', str_replace('*', '\'', $subrow[4])); ?></a>
                                        </li>

                                        <?php
                                    }
                                    ?>


                                </ul>

                            </li>

                            <li class="dima-mega-menu col-4  menu-full-width">
                                <a data-animated-link="fadeOut" href="feedback.php">Feedback</a>

                            </li>


                            <li class="dima-mega-menu col-4  menu-full-width">
                                <a data-animated-link="fadeOut" href="#"> About us</a>

                            </li>
                            <li class="dima-mega-menu col-4  menu-full-width">
                                <a data-animated-link="fadeOut" href="contactus.php">Contact us</a>

                            </li>
                            <?php if (isset($_SESSION["login"])) {
                                ?>

                                <li class="dima-mega-menu col-4  menu-full-width">
                                    <a data-animated-link="fadeOut" href="logout.php">Logout</a>

                                </li>
                                <!--
												<li class="dima-mega-menu col-4  menu-full-width">
													 <li><a data-animated-link="fadeOut" href="#"><i class="fa fa-user"></i><?php echo ($_SESSION["user"] ?? '') ?></a>
													
												</li>-->

                                <?php
                            } else {
                                ?>
                                <li class="dima-mega-menu col-4  menu-full-width">
                                <a style="padding-left:0px!important;" data-animated-link="fadeOut" href="login.php">/  Login</a> <a style="padding-right:0px!important;" data-animated-link="fadeOut" href="register.php">Register</a>
                                </li>

                            <?php }
                            ?>


                        </ul>
                    </nav>
                </div>
                <!-- container -->
            </div>
            <div class="clear-nav"></div>
        </div>
        <!--! DESKTOP MENU -->
        <!-- PHONE MENU -->
        <div class="dima-navbar-wrap mobile-nav">
            <div class="dima-navbar fix-one">
                <div class="clearfix dima-nav-fixed"></div>
                <div class="container">
                    <!-- Nav bar button -->
                    <a class="dima-btn-nav" href="#"><i class="fa fa-bars"></i></a>
                    <!-- LOGO -->
                    <div class="logo">
                        <h1>
                            <a data-animated-link="fadeOut" href="index.html" title="PixelDima.com logo">
                                <span class="vertical-middle"></span>
                                <img src="tsrough.png" alt="PixelDima Logo" title="PixelDima">
                            </a>
                        </h1>
                    </div>
                    <!-- MENU -->
                    <nav role="navigation" class="clearfix">
                        <ul class="dima-nav  ">
                            <li>
                                <a data-animated-link="fadeOut" href="index.php">HOME</a>

                            </li>
                            <li class="sub-icon menu-item-has-children">
                                <a data-animated-link="fadeOut" href="#">SUBJECTS</a>
                                <ul class="sub-menu nav-menu  ">

                                    <?php
                                    $sublist = "select a1.id,a1.que_id,ep.subject,s1.id,s1.name from exm_paper e,exm_paper_ans a1,exm_paper_que ep,subject s1,upload_paper up where e.id=ep.paper_id and e.iscomplete='y' and s1.id=e.sub_id and a1.que_id=ep.id and ep.subject=s1.id and e.id=up.exm_paper_id group by s1.id
";
                                    $subexec = $db->select($sublist);
                                    while ($subrow = mysqli_fetch_array($subexec)) {
                                        ?>
                                        <li>
                                            <a data-animated-link="fadeOut"
                                               href="subjectpaper.php?sid=<?php echo $subrow[3] ?>"><?php echo str_replace('_', '+', str_replace('*', '\'', $subrow[4])); ?></a>
                                        </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </li>
                            <li>
                                <a data-animated-link="fadeOut" href="feedback.php">FEEDBACK</a>

                            </li>
                            <li>
                                <a data-animated-link="fadeOut" href="">ABOUT US</a>

                            </li>
                            <li>
                                <a data-animated-link="fadeOut" href="contactus">CONTACT US</a>

                            </li>

                            <?php if (isset($_SESSION["login"])) {
                                ?>

                                <li>
                                    <a data-animated-link="fadeOut" href="logout.php">Logout</a>

                                </li>
                                <!--
												<li class="dima-mega-menu col-4  menu-full-width">
													 <li><a data-animated-link="fadeOut" href="#"><i class="fa fa-user"></i><?php echo ($_SESSION["user"] ?? '') ?></a>
													
												</li>-->

                                <?php
                            } else {
                                ?>
                                <li>
                                    <a data-animated-link="fadeOut" href="login.php">Login</a>

                                </li>
                                <li>
                                    <a data-animated-link="fadeOut" href="register.php">Register</a>

                                </li>

                            <?php }
                            ?>


                        </ul>
                    </nav>
                </div>
                <!-- container -->
                <div id="search-box">
                    <div class="container">
                        <form>
                            <input type="text" placeholder="Start Typing...">
                        </form>
                        <div id="close">
                            <a data-animated-link="fadeOut" href="#">
                                <i class="di-close"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- !PHONE MENU -->
    </header>

    <style>
        .container {
            /*margin: 0 2% auto 2% !important; */
        }

        .title_container.start-style .page-section-content {
            padding: 20px !important;
        }

        h3 {
            color: #FFFFFF !important;
            word-wrap: break-word;
            width: 75%;

            line-height: 1em !important;

        }
    </style>
    <div class="dima-main">
        <?php
        if (isset($_REQUEST["msg"])) {
            if (($_REQUEST["msg"] ?? '') == "in") {
                ?>
                <div class="dima-alert dima-alert-success fade in">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <em class="header-alert">Success :</em>
                    <p>Answer inserted successfully.</p>
                </div>
                <?php
            }

            if (($_REQUEST["msg"] ?? '') == "error_forgot") {
                ?>
                <div id="contactError" class="dima-alert dima-alert-error">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <i class="fa fa-times "></i>
                    <h4 class="header-alert">Error!</h4>
                    <p> Invalid Username/Password.</p>
                </div>
                <?php
            }
            if (($_REQUEST["msg"] ?? '') == "success") {
                ?>
                <div class="dima-alert dima-alert-success fade in">
                    <button type="button" class="close" data-dismiss="alert">×</button>

                    <p> Thank You for your Feedback!</p>
                </div>

                <?php
            }
            if (($_REQUEST["msg"] ?? '') == "contact") {
                ?>
                <div class="dima-alert dima-alert-success fade in">
                    <button type="button" class="close" data-dismiss="alert">×</button>

                    <p> Your Message Delivered Successfully!</p>
                </div>


                <?php
            }
            if (($_REQUEST["msg"] ?? '') == "pass") {
                ?>
                <div class="dima-alert dima-alert-success fade in">
                    <button type="button" class="close" data-dismiss="alert">×</button>

                    <p> Password sent to your registered Email address.</p>
                </div>

                <?php
            }

            if (($_REQUEST["msg"] ?? '') == "reg") {
                ?>
                <div class="dima-alert dima-alert-success fade in" style="text-align:center">
                    <button type="button" class="close" data-dismiss="alert">×</button>

                    <p> You are registered successfully!</p>
                </div>


                <?php
            }
        }

        ?>
		
			


			