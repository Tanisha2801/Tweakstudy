<?php
include("admin/webservice_connect.php");
$obj=new DB_Connect;
$id=($_REQUEST["qid"] ?? '');
$date=date("d/m/Y");
$qry="select * from(select q.id,q.question,q.que_no,q.sub_que,q.marks,q.optional,q.paper_id from exm_paper_que as q where  q.id in (select que_id from exm_paper_ans ) order by q.sub_que)as tbl order by tbl.que_no"; 	

$qres=$obj->select($qry);
$qrow=mysqli_num_rows($qres);
?>

<link rel='stylesheet' href='css/cform.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/tp_twitter_plugin.css' type='text/css' media='screen' />
<link rel='stylesheet' href='rs-plugin/css/settings.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/style.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/prettyPhoto.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/owl.carousel.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/owl.theme.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/jquery.ui.all.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/responsive.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/skins/green/images.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/style-colors.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/style-2.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/exo.css' type='text/css' media='all' />
<link rel='stylesheet' href='css/fontawesome.css' type='text/css' media='all' />
<link rel="stylesheet" href="css/custom.css" media="all" />

<script src="js/run_prettify.js"></script>
<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script type="text/javascript" src="source/jquery.fancybox.js?v=2.1.5"></script>
<!--
<?php
if(isset($_REQUEST["mode"]))
{
	if(($_REQUEST["mode"] ?? '')=="Night")
	{
	?>
	<link rel='stylesheet' href='prettify/atelier-sulphurpool-light.css' type='text/css' media='all' />
	<link rel='stylesheet' href='prettify/atelier-sulphurpool-light.min.css' type='text/css' media='all' />
	<?php
	}
	else
	{
	?>
	<link rel='stylesheet' href='prettify/tomorrow-night-bright.css' type='text/css' media='all' />
	<link rel='stylesheet' href='prettify/tomorrow-night-bright.css' type='text/css' media='all' />
	<?php
	}
}
else
{
?>
<link rel='stylesheet' href='prettify/tomorrow-night-bright.css' type='text/css' media='all' />
<link rel='stylesheet' href='prettify/tomorrow-night-bright.css' type='text/css' media='all' />
<?php
}

?>

-->
<style>

  html, body {
   height: 100%;
}

pre.prettyprint {
    padding: 2px;
    border: none !important;
	
}


ol{
	list-style-type:none  !important; 
}


ol.linenums { margin-top: 0; margin-bottom: 0 } 
li.L0,
li.L1,
li.L2,
li.L3,
li.L5,
li.L6,
li.L7,
li.L8 { list-style-type:none  ;  }
 Alternate shading for lines 
li{ background: #FFF  !important;
list-style-type:none } 


#htmlXmp{
	margin:0px !important;
	padding:0px !important;

}

ol, ul.square, ul.circle, ul.disc {
    margin-left:0px !important;
}

code, pre {
    background: none !important
}
Wrapper {
   height:100% !important;
}
pre.prettyprint{
    width: auto;
    overflow: visible;
    
	display:block;


}
#data
{
		height:100% !important;
}
#fill,#Content
{
	height:100% !important;
}


@font-face {
    font-family: "font_lato";
    src: url("fonts_lato/Lato-Regular.ttf") format("truetype");
}
pre {
    background:none !important;
    padding:0px 0px 0px !important;
   
    white-space: none !important;
 line-height: none !important;
    border-width:0px !important;
    border-style: solid !important;
    font-family: font_lato  !important;
}

</style>

<div id="Content">
	<div class="content_wrapper clearfix">
   
			<div class="sections_group" >
				<div class="section " style="padding:20px 0; font-family:font_lato !important">
					<div class="section_wrapper clearfix" >
						<div class="items_group clearfix">
                       
                            <?php
							$que="select q1.id,q1.question,q1.que_no,q1.sub_que,q1.optional,q1.marks,p1.month,p1.year,s1.sem,q1.main_que_optional from exm_paper_que q1,exm_paper p1,semester s1 where q1.paper_id=p1.id and p1.term=s1.id and q1.id='".($_REQUEST['qid'] ?? '')."'";
							//echo $que;
							$resque=$obj->select($que);
							$que_res=mysqli_fetch_array($resque);
							if($que_res[6]=="01")
							{
								$month="Jan";
							}
							else if($que_res[6]=="02")
							{
								$month="Feb";
							}
							else if($que_res[6]=="03")
							{
								$month="March";
							}
							else if($que_res[6]=="04")
							{
								$month="April";
							}
							else if($que_res[6]=="05")
							{
								$month="May";
							}else if($que_res[6]=="06")
							{
								$month="June";
							}else if($que_res[6]=="07")
							{
								$month="July";
							}
							else if($que_res[6]=="08")
							{
								$month="Aug";
							}
							else if($que_res[6]=="09")
							{
								$month="Sep";
							}
							else if($que_res[6]=="10")
							{
								$month="Oct";
							}else if($que_res[6]=="11")
							{
								$month="Nov";
							}else if($que_res[6]=="12")
							{
								$month="Dec";
							}
							
							$qry="select * from exm_paper_ans where que_id='".($_REQUEST['qid'] ?? '')."'";
							$resp=$obj->select($qry);	
							$row=mysqli_fetch_array($resp);
							?>
															
						<div class="desc"  id="fill" class="fancybox"  style="text-align:justify;">
							<p>
                                <body  onLoad="if(window.prettyPrint){prettyPrint()}">
                                    <div id="data">
										
										<?php
											if($que_res[4]=="true" || $que_res[9]=="true")
											{
												echo "<font color='#000000' >Q-".$que_res["que_no"].' ('.$que_res["sub_que"].')- optional '.$que_res[1];							
											}
											else
											{
												echo "<font color='#000000'>Q-".$que_res["que_no"].' ('.$que_res["sub_que"].')'.$que_res[1];
											}
											
											echo "<i>( ".$que_res[5]." marks) </i>" .$month."-".$que_res[7]."-".$que_res[8]."</font>";											
											?>
										<pre id="data12" class="prettyprint linenums:1" >
                                            <h5> Answer:<br></h5>
											<?php
											echo $row[2];
											?>
                                           
                    		            </pre>
                                             
                                    </div>
                                </body>
							</p>                                            
						</div>
                        <input type="hidden" name="cnt" id="cnt" value="<?php echo ($_REQUEST['c'] ?? '')?>"/>
                        <input type="hidden" name="p_id"  id="p_id" value="<?php echo ($_REQUEST["pid"] ?? '')?>"/>
						<input type="hidden" name="num" id="num" value="<?php echo $qrow?>"/>										 
                        </div>
                    </div>
								 
				</div>
			</div>
						
	<div class="sections_group" id="se2">
        <div class="section the_content">
			<div class="section " style="padding:20px 0; background-color:">
				<div class="section_wrapper clearfix">
					<div class="items_group clearfix">
					    <div class="column one-third1 article_box">			
							<div id="ans">
                           
							 <?php
								 $qe="select a1.*,r1.userid from user_ans a1,reg r1 where a1.posted_by=r1.id and a1.status='0' and a1.que_id='".$id."'";
								 //echo $qe;
								 $rqe=$obj->select($qe);
								  $numqe=mysqli_num_rows($rqe);
								 if($numqe>0)
								 {
                         ?>
                                    <h4> Alternative Answers</h4>
                                       <hr class="com1">
                               
									<div class="column one faq">
										<div class="mfn-acc faq open1st">
                                  
										  <?php    
										   
										   while($rowqe=mysqli_fetch_array($rqe))
										   {
											?>
											  
												<div class="question">
													<h5><?php echo $que_res[1]?></h5>
													<div class="answer">
														
														<body onLoad="if(window.prettyPrint){prettyPrint()}">
														<pre id="data12" class="prettyprint linenums:1" >
														<?php 
															echo $rowqe[2];
														?>
														</pre>
														</body>
														<i style="float:right">Posted By: <font color="#0066CC"><?php echo $rowqe[6];?></font></i>
													</div>
												</div>
													<?php
										   }
									   }
									  
									   ?>
										</div>
									</div>
							</div>
						</div>	
					</div>
				</div>
			</div>
		</div>	
	</div>
	</div>
</div>
					
				

		
        
        
                        
   <script type="text/javascript">
	$(document).ready(function() {

		$(".fancybox").fancybox({
		width: 1000,
    height: 1000,
		});
		
	
	});
</script>               
                  
                  
 <script type="text/javascript">
 
 </script>   
 	</div>

<script type='text/javascript' src='js/jquery/jquery.js'></script>
<script type='text/javascript' src='js/jquery/jquery-migrate.min.js'></script>
<script type='text/javascript' src='rs-plugin/js/jquery.themepunch.tools.min.js'></script>
<script type='text/javascript' src='rs-plugin/js/jquery.themepunch.revolution.min.js'></script>
<script type='text/javascript' src='js/jquery.form.min.js'></script>

<script type='text/javascript' src='js/contact-form.js'></script>
<script type='text/javascript' src='js/jquery/ui/core.min.js'></script>
<script type='text/javascript' src='js/jquery/ui/widget.min.js'></script>
<script type='text/javascript' src='js/jquery/ui/mouse.min.js'></script>
<script type='text/javascript' src='js/jquery/ui/sortable.min.js'></script>
<script type='text/javascript' src='js/jquery/ui/tabs.min.js'></script>
<script type='text/javascript' src='js/jquery/ui/accordion.min.js'></script>
<script type='text/javascript' src='js/owl-carousel/owl.carousel.min.js'></script>
<script type='text/javascript' src='js/jquery.swiper.min.js'></script>
<script type='text/javascript' src='js/jquery.plugins.js'></script>
<script type='text/javascript' src='js/mfn.menu.js'></script>
<script type='text/javascript' src='js/mfn.fsa.js'></script>
<script type='text/javascript' src='js/scripts.js'></script>




<script>
jQuery(document).ready(function($) {

	$('#configurator .control').click(function(e){
		e.preventDefault();
		if ($('#configurator').hasClass('active')){
			$('#configurator').removeClass('active').animate({ 'left':-192 },500);
		} else {
			$('#configurator').addClass('active').animate({ 'left':-1 },500);
		}
	});
	$('#configurator .select-layout a').click(function(e){
		e.preventDefault();
		var newClass = $(this).attr('class');
		$('body')
			.removeClass('layout-full-width')
			.addClass(newClass);
		$(this)
			.parent().addClass('active')
			.siblings().removeClass('active');
		if( newClass == 'layout-boxed' ){
			$('html').css('background-color','#2F313A');
		}
	});
	
	$('#configurator .select-header a').click(function(e){
		e.preventDefault();
		var newClass = $(this).attr('class');
		$('body')
			.removeClass('header-mt header-mb header-mr header-mo')
			.addClass(newClass);
		$(this)
			.parent().addClass('active')
			.siblings().removeClass('active');
	});

	$('#configurator .select-image a').click(function(e){
		e.preventDefault();
		var image = $(this).attr('class');
		var image_attr = $(this).attr('data-rel');
		
		if( image ){
			image = 'url("images/configurator/bg/' + image + '") ' + image_attr;
		}
		
		$('html').css('background','none').css('background',image);

		$('body').removeClass('layout-full-width').addClass('layout-boxed');
	});

	$('#configurator .select-color a').click(function(e){
		e.preventDefault();
		var value = $(this).attr('class');
		if( value != 'default' ){
			$('#configurator .inp-color').attr('name','mfn-c');
		}
		$('#configurator .inp-color').val(value);
		$('#config').submit();
	});

});
</script>	



<script>
//<![CDATA[
window.mfn_slider_vertical	= { autoplay:0 	};
window.mfn_slider_offer 		= { autoPlay:0 	};
window.mfn_slider_portfolio 	= { autoPlay:0 };
//]]>
</script>