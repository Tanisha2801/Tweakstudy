<?php
include("header.php");
echo $userid=isset($_SESSION['userid'])?($_SESSION["userid"] ?? ''):"";
$urldata=$_SERVER["REQUEST_URI"];
$url=explode("?",$urldata);
$cookie_name = "logback";
$cookie_value = $url[0];
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_REQUEST["submit_feedback"]) && ($_REQUEST["submit_feedback"] ?? '')<>"")
{

        if(isset($_SESSION['userid']))
		{
		$uid = $userid;
		$feed=($_REQUEST['typ'] ?? '');
		$msg=($_REQUEST['message'] ?? '');		
		$msgquery="insert into msg values(NULL,'".$feed."','".$msg."','".$userid."')";
		$db->insert($msgquery);
		$qry1="SELECT * FROM `reg` WHERE id='".$userid."'";	


	 			 $res1=$db->select($qry1);
	 			 $num=mysqli_num_rows($res1);
	  			$row=mysqli_fetch_array($res1);
	            $subject=$feed." from: " .$row["fname"];
		
		header("location:mail.php?msg=".urlencode($msg."<br>Username: ".$row["userid"]."<br>Email: ".$row["email"])."&type=feedback&subject=".urlencode($subject)."&name=".urlencode("Feedback Inquiry"));

		}
		else
		{
				header("location:feedback.php?msg=login");
					
		}
		
}

?>

<style>

.star1 img,.star1 a img{
    width: 2.5% !important;
  
}

.functions .demo {
  margin-bottom: 10px;
}

.functions .item {
  background-color: #FEFEFE;
  border-radius: 4px;
  display: inline-block;
  margin-bottom: 5px;
  padding: 5px 10px;
}
/*img1
{
	height:20px !important;
	width:20px !important;
}*/

.functions .item a {
  border: 1px solid #CCC;
  margin-left: 10px;
  padding: 5px;
  text-decoration: none;
}
.functions .item input {
  display: inline-block;
  margin-left: 2px;
  padding: 5px 6px;
  width: 120px;
}

.functions .item label {
  display: inline-block;
  font-size: 1.1em;
  font-weight: bold;
}

.hint {
  text-align: center;
  width: 160px
}

div.hint {
  font-size: 1.4em;
  height: 46px;
  margin-top: 15px;
  padding: 7px
}

.one1 {
    margin-bottom: 0px;
    text-align: center;
    padding: 40px 0px;
    border-bottom-width: 1px;
    border-style: solid;
}

.td1 {
    
   border-width: 0px; !important;
   font-family:Verdana, Geneva, sans-serif;
   font-size:16px;
}
</style>

    <script src="dist/sweetalert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="dist/sweetalert.css">
    <script>

        function showalert()
        {
            swal({
                    title: "Please Login/Register!",

                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    confirmButtonText: "Login",
                    cancelButtonText: "Register",
                    cancelButtonColor: "#3085d6",
                    closeOnConfirm: false,
                    closeOnCancel: true
                },
                function(isConfirm){
                    if (isConfirm) {
                        window.location="login.php";
                    } else {
                        window.location="register.php";
                    }
                });
        }
    </script>
<?php
if(isset($_REQUEST["msg"]) && ($_REQUEST["msg"] ?? '')=="login")
{
    echo "<script>showalert()</script>";
}

?>


  	<link rel="stylesheet" href="lib/jquery.raty.css">
<script src="vendor/jquery.js"></script><script src="lib/jquery.raty.js"></script>
<section class="title_container start-style">
<div class="page-section-content overflow-hidden">
                                            <div class="container page-section ">
                                              <h2 class="uppercase text-start">Feedback</h2>
                                   
                                               <div class=" dima-breadcrumbs breadcrumbs-end text-end">
                                                    <span><a data-animated-link="fadeOut" href="index.php" class="trail-begin">Home</a>
                                                    </span>
                                                    <span class="sep">\</span>
                                                    <span><a data-animated-link="fadeOut" href="#" title="">Feedback</a>
                                                    </span>
                                                    
                                                </div>
                                            </div>
                                        </div>
 </section>  
 <section class="section ">
                    <div class="page-section-content overflow-hidden">
                        <div class="container"> 
 
  <form id="" class="form-small form text-center" method="post" action="">
                           
                            <article>
            	<div class="body">
               <i class="td1"> Do you like User Interface?</i>
                <div class="clear"></div>
                   <div class="star1" id="half">
                   </div>
                   <div class="clear"></div>  
                <i class="td1"> Do you satisfied with the content?</i>     
                      <div class="clear"></div>
                     <div class="star1" id="half1">
                   </div>
                    <div class="clear"></div>
                <i class="td1"> Is this website helpful?</i> 
                 <div class="clear"></div>    
                     <div class="star1" id="half2">
                   </div>

                </div>
                </article>
                <div class="clear"></div>
                           <input type="radio" name="typ" id="typ2" value="feedback" class="wpcf7-form-control "/>Feedback
                            		<input type="radio" name="typ" id="typ1" value="bug" class="wpcf7-form-control "/>Report Bug
                            <div class="clear"></div>
                          
                            <div style="margin-left:25%!important; margin-right:25%!important;" class="field">
                                <textarea id="message" name="message"  class="textarea" placeholder="Message" required></textarea>
                            </div>
                            <input type="submit" id="submit_feedback" name="submit_feedback" value="SEND" class="button small fill uppercase" />
                           <!-- <input type="submit" id="submit" name="submit" value="SEND" class=" no-rounded button small fill">-->
                        </form>    
                        </div>
  </div>
 </section>



	<script type="text/javascript">


 $.fn.raty.defaults.path = 'images';

  $(function() {
    $('#default').raty();

$('#score').raty({ score: 3 });

$('#halfShow-true').raty({ score: 3.26 });

$('#halfShow-false').raty({
  halfShow : false,
  score    : 3.26
});

$('#round').raty({
  round : { down: .26, full: .6, up: .76 },
  score : 3.26
});
$('#half').raty({
  half  : true,
  hints : [['bad 1/2', 'bad'], ['poor 1/2', 'poor'], ['regular 1/2', 'regular'], ['good 1/2', 'good'], ['gorgeous 1/2', 'gorgeous']],
   click: function(score, evt) {
	  
	 if(score>0 && score<0.5)
	 {
		 score=0.5;
		 
		 
	 }
	 else if(score >0.5 && score<1)
	 {
		 score=1;
		 
	 }
 	 else if(score >1 && score<1.5)
	 {
		 score=1.5;
		 
	 }

	 else if(score >1.5 && score<2)
	 {
		 score=2;
		 
	 }

	 else if(score >2 && score<2.5)
	 {
		 score=2.5;
		 
	 }

	 else if(score >2.5 && score<3)
	 {
		 score=3;
		 
	 }

	 else if(score >3 && score<3.5)
	 {
		 score=3.5;
		 
	 }

	 else if(score >3.5 && score<4)
	 {
		 score=4;
		 
	 }

	 else if(score >4 && score<4.5)
	 {
		 score=4.5;
		 
	 }

	 else if(score >4.5 && score<5)
	 {
		 score=5;
		 
	 }

    $.ajax({
			
			type:"POST",
			url:"ajaxdata1.php?action=UI",
			data:"score="+score,
			success: function(resp){
			//prettyPrint();
			}
		});
   
   }
  
});



$('#half1').raty({
  half  : true,
  hints : [['bad 1/2', 'bad'], ['poor 1/2', 'poor'], ['regular 1/2', 'regular'], ['good 1/2', 'good'], ['gorgeous 1/2', 'gorgeous']],
   click: function(score1, evt) {
	  
	 if(score1>0 && score1<0.5)
	 {
		 score1=0.5;
		 
		 
	 }
	 else if(score1 >0.5 && score1<1)
	 {
		 score1=1;
		 
	 }
 	 else if(score1 >1 && score1<1.5)
	 {
		 score1=1.5;
		 
	 }

	 else if(score1 >1.5 && score1<2)
	 {
		 score1=2;
		 
	 }

	 else if(score1 >2 && score1<2.5)
	 {
		 score1=2.5;
		 
	 }

	 else if(score1 >2.5 && score1<3)
	 {
		 score1=3;
		 
	 }

	 else if(score1 >3 && score1<3.5)
	 {
		 score1=3.5;
		 
	 }

	 else if(score1 >3.5 && score1<4)
	 {
		 score1=4;
		 
	 }

	 else if(score1 >4 && score1<4.5)
	 {
		 score1=4.5;
		 
	 }

	 else if(score1 >4.5 && score1<5)
	 {
		 score1=5;
		 
	 }
 //  alert('ID: ' + this.id + "\nscore1: " + score1 + "\nevent: " + evt.type);
    $.ajax({
			
			
			type:"POST",
			url:"ajaxdata1.php?action=content",
			data:"score1="+score1,
			success: function(resp){
			//alert(resp);
			
						
			//prettyPrint();
			}
		});
   }
  
});

$('#half2').raty({
  half  : true,
  hints : [['bad 1/2', 'bad'], ['poor 1/2', 'poor'], ['regular 1/2', 'regular'], ['good 1/2', 'good'], ['gorgeous 1/2', 'gorgeous']],
   click: function(score2, evt) {
	  
	 if(score2>0 && score2<0.5)
	 {
		 score2=0.5;
		 
		 
	 }
	 else if(score2 >0.5 && score2<1)
	 {
		 score2=1;
		 
	 }
 	 else if(score2 >1 && score2<1.5)
	 {
		 score2=1.5;
		 
	 }

	 else if(score2 >1.5 && score2<2)
	 {
		 score2=2;
		 
	 }

	 else if(score2 >2 && score2<2.5)
	 {
		 score2=2.5;
		 
	 }

	 else if(score2 >2.5 && score2<3)
	 {
		 score2=3;
		 
	 }

	 else if(score2 >3 && score2<3.5)
	 {
		 score2=3.5;
		 
	 }

	 else if(score2 >3.5 && score2<4)
	 {
		 score2=4;
		 
	 }

	 else if(score2 >4 && score2<4.5)
	 {
		 score2=4.5;
		 
	 }

	 else if(score2 >4.5 && score2<5)
	 {
		 score2=5;
		 
	 }
 //  alert('ID: ' + this.id + "\nscore2: " + score2 + "\nevent: " + evt.type);
    $.ajax({
			
			
			type:"POST",
			url:"ajaxdata1.php?action=help",
			data:"score2="+score2,
			success: function(resp){
			//alert(resp);
			
						
			//prettyPrint();
			}
		});
   }
  
});


 $('#starHalf').raty({
   half     : true,
   path     : null,
   starHalf : 'images/star3.png',
   starOff  : 'images/star2.png',
   starOn   : 'images/star1.png'
 });

$('#click').raty({
  click: function(score, evt) {
   //  alert('ID: ' + this.id + "\nscore: " + score + "\nevent: " + evt.type);
  }
 });

 $('#click-prevent').raty({
  click: function(score, evt) {
     alert('Score will not change.')
   }
 });


$('#functions').raty({
  cancel     : true,
  cancelOff  : 'cancel-off.png',
  cancelOn   : 'cancel-on.png',
  path       : 'images',
  precision  : true,
  starHalf   : 'star3.png',
  starOff    : 'star2.png',
  starOn     : 'star1.png',
  target     : '#functions-hint',
  targetKeep : true,
  click: function(score, evt) {
   // alert('ID: ' + this.id + "\nscore: " + score + "\nevent: " + evt.type);
  },
  hints: [
    ['bad 1'      , 'bad 2'      , 'bad 3'      , 'bad 4'      , 'bad 5'      , 'bad 6'      , 'bad 7'      , 'bad 8'      , 'bad 9'      , 'bad'      ], 
    ['poor 1'     , 'poor 2'     , 'poor 3'     , 'poor 4'     , 'poor 5'     , 'poor 6'     , 'poor 7'     , 'poor 8'     , 'poor 9'     , 'poor'     ], 
    ['regular 1'  , 'regular 2'  , 'regular 3'  , 'regular 4'  , 'regular 5'  , 'regular 6'  , 'regular 7'  , 'regular 8'  , 'regular 9'  , 'regular'  ], 
    ['good 1'     , 'good 2'     , 'good 3'     , 'good 4'     , 'good 5'     , 'good 6'     , 'good 7'     , 'good 8'     , 'good 9'     , 'good'     ], 
    ['gorgeous 1' , 'gorgeous 2' , 'gorgeous 3' , 'gorgeous 4' , 'gorgeous 5' , 'gorgeous 6' , 'gorgeous 7' , 'gorgeous 8' , 'gorgeous 9' , 'gorgeous' ]
  ]
});


  });
 
 </script>

  <?php
include "footer.php";
?>