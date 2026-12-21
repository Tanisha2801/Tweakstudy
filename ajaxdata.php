<?php
include "db_connect.php";
$db=new DB_Connect();
session_start();
$user=isset($_SESSION["userid"])?($_SESSION["userid"] ?? ''):"";
$date=date("d/m/Y");
?>
 <link rel="stylesheet" data-them="" href="css/styles.css">

        <link href="css/open_sans.css" rel="stylesheet" type="text/css">
        <link href="css/latin_css.css" rel="stylesheet" type="text/css">
        <link rel="shortcut icon" href="images/32.png" type="image/x-icon" />
        <link rel="apple-touch-icon" href="images/32.png" type="image/x-icon" />
        <style>
		.page-section-content {
  			  padding: 0.25em 0;
		}
		h5{
	color:#3f51b5 !important;
	}
		</style>
<?php
if(mysqli_real_escape_string($db->con1,($_GET['action'] ?? ''))=='get_filtered_data')
{
	$univ=($_REQUEST["univ"] ?? '');
	$branch=($_REQUEST["branch"] ?? '');
	$subjects_html="";
	$years_html="";
	
	if($univ!="" && $branch!="")
	{
		
		$subject_qry="select s1.* from subject s1,branch b1,university u1,exm_paper p1,upload_paper up,exm_paper_que q,exm_paper_ans a where s1.b_id=b1.id and b1.uni_id=u1.id and p1.sub_id=s1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id and p1.iscomplete='y' and u1.id='".$univ."' and b1.id='".$branch."' group by s1.id";
		$year_qry="select p1.id,p1.year from exm_paper p1,subject s1,university u1,branch b1,upload_paper up,exm_paper_que q,exm_paper_ans a where p1.sub_id=s1.id and p1.university=u1.id and s1.b_id=b1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id and p1.iscomplete='y' and u1.id='".$univ."' and b1.id='".$branch."' group by p1.year order by p1.year DESC";
	}
	else if($branch=="" && $univ!="")
	{
		
		$subject_qry="select s1.* from subject s1,exm_paper p1,university u1,upload_paper up,exm_paper_que q,exm_paper_ans a where p1.sub_id=s1.id and p1.university=u1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id and p1.iscomplete='y' and u1.id='".$univ."' group by s1.id";
		$year_qry="select p1.id,p1.year from exm_paper p1,subject s1,university u1,upload_paper up,exm_paper_que q,exm_paper_ans a  where p1.sub_id=s1.id and p1.university=u1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id  and p1.iscomplete='y' and u1.id='".$univ."' group by p1.year order by p1.year DESC";
	}
	else if($univ=="" && $branch!="")
	{
		
		$subject_qry="select s1.* from subject s1,branch b1,exm_paper p1,upload_paper up,exm_paper_que q,exm_paper_ans a where p1.sub_id=s1.id and s1.b_id=b1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id  and p1.iscomplete='y' and b1.id='".$branch."' group by s1.id";

		$year_qry="select p1.id,p1.year from exm_paper p1,subject s1,university u1,branch b1,upload_paper up,exm_paper_que q,exm_paper_ans a where p1.sub_id=s1.id and b1.uni_id=u1.id and s1.b_id=b1.id and up.exm_paper_id=p1.id and q.paper_id=p1.id and a.que_id=q.id and p1.iscomplete='y' and b1.id='".$branch."' group by p1.year order by p1.year DESC";
	}
	
	$res_subject=$db->select($subject_qry);
	$res_year=$db->select($year_qry);
	if($num_subject=mysqli_num_rows($res_subject)>0)
	{
		$i=0;
		while($subject=mysqli_fetch_array($res_subject))
		{
			
			if($i%4==0 & $i>0)
			{
				
				$subjects_html.='<article role="article" class="isotope-item post ok-md-3 ok-xsd-12 ok-sd-6 "><div class="post-img ">
								 <div style="width:350px;height:650px">
                                <!-- SHARE WIDGET -->
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>-->
       									     <!-- tweak_frequent_fav_question -->
                                           <!-- <ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054"></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                                <!--! SHARE WIDGET -->
                                </div>
	  						</div>	
					  
					  
					 </article>';
			$i++;
			}
			else
			{
				$subjects_html.='<article role="article" class="isotope-item post ok-md-3 ok-xsd-12 ok-sd-6 "><div class="post-img ">';
					  if($subject[3]=="")
					  {
						$subjects_html.='<a href="subjectpaper.php?sid='.$subject[0].'&uni='.$univ.'&bid='.$branch.'"><img src="admin/images/pragma.jpg" alt="Pragma"></a>';
					  }
					  else
					  {
						$subjects_html.='<a href="subjectpaper.php?sid='.$subject[0].'&uni='.$univ.'&bid='.$branch.'"><img src="admin/images/'.$subject[3].'" alt="'.$subject[1].'"></a>';
					  }
					  
					  $subjects_html.='</div><div class="post-meta box"><ul><h6><a data-animated-link="fadeOut"  href="subjectpaper.php?sid='.$subject[0].'&uni='.$univ.'&bid='.$branch.'">'.str_replace("_","+","$subject[1]").'</a></h6></ul></div></article>';
			$i++;
				
			}
			
							 
		 }
	}
	else
	{
		$subjects_html.='<article role="article" class="isotope-item post ok-md-3 ok-xsd-12 ok-sd-6 " style="min-height:400px;margin-left:30%;width:30%">
		<div class="no-box features-start" >
                                        <div class="features-content" >
                                            <h2 class="features-title" style="color:#f63643;!important">No data found</h2>
                                           
                                        </div></div></article>
                                   ';
	}
	 
	 
	 $years_html.='<div class="boxed-protfolio">';
						
						$i=0;
						$dima=array('75','100','111');
							
						$color=array("#2196f3","#ff5733","#00bcd4","#e91e63","#cddc39","#3f51b5","#c51162","#ffc107","#673ab7","#880e4f","#009688");
						
					if($num_years=mysqli_num_rows($res_year)>0)
					{		
                        while($year=mysqli_fetch_array($res_year))
                        {
							
							if($i%4==0 && $i>0)
							{
								$years_html.='<!-- WORK (1) --><div class="isotope-item ok-md-3 ok-xsd-12 ok-sd-6 Graphics Prints"><!--! POST -->
								<div style="width:350px;height:650px">
                                <!-- SHARE WIDGET -->
											<!--<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>-->
       									     <!-- tweak_frequent_fav_question -->
                                            <!--<ins class="adsbygoogle"
                                                 style="display:inline-block;width:300px;height:600px"
                                                 data-ad-client="ca-pub-2667121031908084"
                                                 data-ad-slot="4428881054   "></ins>
                                            <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                            </script>-->
                                <!--! SHARE WIDGET -->
                                </div>
								</div>';
								
								
							}
							else
							{
								if($i>=sizeof( $color))
							{
								$i=0;
							}
							$random_class=array_rand($dima,1);
						
					
                    $years_html.='<!-- WORK (1) --><div class="isotope-item ok-md-3 ok-xsd-12 ok-sd-6 Graphics Prints"><a href="yearpaper.php?yid='.$year[1].'&bid='.$branch.'&uni='.$univ.'" style="color:#FFF"><div class="work-item "><div class="dima-masonry-'.$dima[$random_class].'" style="background-color:'.$color[$i].';"><div style="color:#FFF;font-family:Arial Black, Gadget, sans-serif;display:table-cell;vertical-align: middle;position: absolute;top: 50%;text-align: center;width: 100%;font-size:large">'. $year[1].' Paper list</div></div></div></a></div><!--! WORK (1) -->';
							$years_html.='<!--! POST --></div>';	
							}
							
							
                                    
                       
						 $i++;
                        }
                        
   					
					}
					else
					{
						$years_html.='<div class="isotope-item ok-md-3 ok-xsd-12 ok-sd-6 Graphics Prints"><div class="no-box features-start" style="min-height:400px;margin-left:20%;width:100%">
                                       
                                       <div class="no-box features-start" >
                                       
                                        
                                        <div class="features-content" >
                                            <h2 class="features-title" style="color:#f63643;!important">No data found</h2>
                                           
                                        </div></div></div>';
					}
  echo $subjects_html.'~'.$years_html;
}

if(mysqli_real_escape_string($db->con1,($_GET['action'] ?? ''))=='addfav')
{
	$qid=($_REQUEST["qid"] ?? '');
	$flag=($_REQUEST["flg"] ?? '');

	
	$j=($_REQUEST["j"] ?? '');
	
	$html="";$html2="";
	if($flag=="true")
	{
		
		$favqry="insert into favorite values(NULL,'".$qid."','".$user."','".$date."')";
	    $db->insert($favqry);
	
	$html='<input type="image" src="images/heart.png" name="fav" id="fav" width="20" height="20" onClick="addfav(false,'.$qid.','.$j.')" />';
		
	$html2="1";	
	}
	else
	{
		
		$favqry="delete from  favorite where qid='".$qid."'";
	    $db->delete($favqry);
	
	$html='<input type="image" src="images/heart_outline-512.png" name="fav" id="fav" width="20" height="20" onClick="addfav(true,'.$qid.','.$j.')" />';
		$html2="0";
	}
	echo $html.'~'.$html2.'~';
	
}
?>
 <!-- 1)Important in all pages -->
            <script src="js/core/jquery-2.1.1.min.js"></script>

            <script src="js/core/load.js"></script>
            <script src="js/core/jquery.easing.1.3.js"></script>

            <script src="js/core/imagesloaded.pkgd.min.js"></script>
            <script src="js/core/respond.src.js"></script>
            <script src="js/libs.min.js"></script>
            <script src="js/specific/mediaelement/mediaelement-and-player.min.js"></script>



            <script type="text/javascript" src="js/specific/revolution-slider/js/jquery.themepunch.tools.min.js"></script>
            <script type="text/javascript" src="js/specific/revolution-slider/js/jquery.themepunch.revolution.min.js"></script>
            <script src="js/main.js"></script>
            <!--! FOOTER -->
            
            <!--rachna -->