<?php
include("header.php");
$userid=($_SESSION["userid"] ?? '');

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);	
	
	$que = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
	$ans = str_replace('\'', '*', ($_REQUEST["noise"] ?? ''));	
	$sid=($_REQUEST['subject'] ?? '');
	$pid=($_REQUEST['paper'] ?? '');
	$uni=($_REQUEST['uni'] ?? '');
    $mode=($_REQUEST["mode"] ?? '');
	$_SESSION["subject"]=$sid;
	$_SESSION["pap"]=$pid;
	$_SESSION["univ"]=$uni;
		
	if($mode=='insert')
	{
		
		
		$str="INSERT INTO `exm_paper_ans`  VALUES (NULL, '".$que."', '".$ans."','".$userid."')";	
			

	  	if($db->insert($str))
				{
					header("location:exmpaperans.php?msg=in");
				}
				else
				{
					header("location:exmpaperans.php?msg1=already");
				}

	}
	else if($mode=='update')
	{
			$str="update exm_paper_ans set que_id='".$que."', ans='".$ans."' where id='".($_REQUEST["answerId"] ?? '')."'";
		if($db->update($str))
				{
					header("location:exmpaperans.php?msg=up");
				}
				else
				{
					header("location:exmpaperans.php?msg1=already");
				}

	}

}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	
	
	$que = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
	$ans = str_replace('\'', '*', ($_REQUEST["noise"] ?? ''));
	
	$str="update exm_paper_ans set que_id='".$que."', ans='".$ans."' where id='".($_REQUEST["answerId"] ?? '')."'";
		if($db->update($str))
				{
					header("location:exmpaperans.php?msg=up");
				}
				else
				{
					header("location:exmpaperans.php?msg1=already");
				}


}
if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from exm_paper_ans  where id='".($_REQUEST["aid"] ?? '')."'";

			 $res=$db->delete($str);
				 if($res==1)
				 {
	header("location:exmpaperans.php?msg= Answer Deleted Successfully.");								
	}
	else
	{
	header("location:exmpaperans.php?msg1=You Can't Delete This Answer.");								
	}
}

?>

<script type="text/javascript">	
	function deletedata(aid)
	{
		if(confirm("Are you sure to DELETE Question?"))
		{	var loc="exmpaperans.php?flg=del&aid="+aid;			
			window.location=loc;
		}		
	}	
	function editdata(aid,sid,pid,que,ans)
	{
	
			

		$('#answerId').val(aid);
		
		$('#subject').val(sid);
		$('#paper').val(pid);
		$('#question').val(que);		

		$("#noise").attr("class","widgEditor");
		$('#noise').val(ans);

		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');		
		$('#question').focus();
	}	
	
	function getPaperTopic()
	{
		
		var sub1 =  document.getElementById("subject").value;
		var uni=document.getElementById("uni").value;
		
		
		document.getElementById('sbid').value=sub1;
		
		data = "sub="+sub1+"&uni="+uni;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=getPaper",
			data:data,
			
			success: function(resu){
			
			var st =resu.split(':');
			
			$('#paper').html('');
			$('#paper').html(resu);
			$('#question').html('');
			$('#question').html(st[1]);
			
			
			}
		});
	}
	
	
	function get_que()
	{
		
		var pid =  document.getElementById("paper").value;
		
		var sid=document.getElementById("subject").value;
		
		data = "pid="+pid+"&sid="+sid;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=get_que",
			data:data,
			
			success: function(resp){
		
			
			$('#question').html('');
			$('#question').html(resp);
			
			
			}
		});
	}
	
	</script>
<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script src="ckeditor/ckeditor.js"></script>
	<script src="ckeditor/init-editor.js"></script>
<div class="page-head">
        <h3 class="m-b-less">
			Exam Paper Answers
            <a href="que_ans_grid.php" style="float: right"><i class="icon-grid"> </i>View Grid</a>
        </h3>
                <!--<span class="sub-title">Welcome to Static Table</span>-->             
	</div>
            <!-- page head end-->

            <!--body wrapper start-->
	<div class="wrapper">
		<div class="row">
        	<div class="col-lg-12">
            	<section class="panel">          
					<div class="panel-body">
                    	<div class=" form">
                        	<form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="">
                            
                            	<div class="form-group ">
	                                <label for="subject" class="control-label col-lg-2"> University*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="uni" id="uni" class="form-control  " required  onChange="getPaperTopic();">
                            			<option value="">Please Select University</option>
<?php
											$qr="select * from university";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if(isset($_SESSION["univ"]))
												{
													if(($_SESSION["univ"] ?? '')==$row[0])
													{
													?>
                  				                       <option value="<?php echo $row[0] ?>" selected="selected"><?php echo str_replace('*', '\'', $row[1]) ?></option>                   
													<?php
													}
													else
													{
													?>
           									           <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>                                         
                                                    <?php
													}

												}
												else
												{
												?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>           
                                                <?php    
												}

											}						 
?>                                                         
                        				</select>
                    				</div>
                                 </div>
                            
								    <div class="form-group ">
	                                <label for="subject" class="control-label col-lg-2">Subject*</label>
                                	<div class="col-lg-9 col-md-8">  
                                    
                                     <select name="subject" id="subject" class="form-control " onChange="getPaperTopic();" required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select * from subject";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if(isset($_SESSION["subject"]))
												{
													if(($_SESSION["subject"] ?? '')==$row[0])
													{
													?>
                            						<option value="<?php echo $row[0] ?>" selected="selected"><?php 
													echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
													 ?></option>
                                                    <?php
													}
													else
													{
													?>
                      								<option value="<?php echo $row[0] ?>"><?php 
													echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
													 ?></option>
                                                    <?php
													}

												}
												else
												{
												?>
                                                <option value="<?php echo $row[0] ?>"><?php 
												echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
												 ?></option>
                                                <?php
												}

											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                              
                                   <div class="form-group " >
	                                <label for="paper" class="control-label col-lg-2">Exam Paper*</label>
                                	<div class="col-lg-9 col-md-8">                                
                                   
                        			<select name="paper" id="paper" class="form-control  "  required onChange="get_que(this.value)">
                            			<option value="">Please Select Exam Paper</option>
<?php
											
											$qr="select p1.*,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.sub_id='".($_SESSION["subject"] ?? '')."' and p1.university='".($_SESSION["univ"] ?? '')."'";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if($row[4]=="01")
												{
													$month="Jan";
												}
												else if($row[4]=="02")
												{
													$month="Feb";
												}
												else if($row[4]=="03")
												{
													$month="March";
												}
												else if($row[4]=="04")
												{
													$month="April";
												}
												else if($row[4]=="05")
												{
													$month="May";
												}else if($row[4]=="06")
												{
													$month="June";
												}else if($row[4]=="07")
												{
													$month="July";
												}
												else if($row[4]=="08")
												{
													$month="Aug";
												}
												else if($row[4]=="09")
												{
													$month="Sep";
												}
												else if($row[4]=="10")
												{
													$month="Oct";
												}else if($row[4]=="11")
												{
													$month="Nov";
												}else if($row[4]=="12")
												{
													$month="Dec";
												}
												
												if(isset($_SESSION["pap"]))
												{
													if(($_SESSION["pap"] ?? '')==$row[0])
													{
														
													?>
                                                    <option value="<?php echo $row[0] ?>" selected="selected"><?php echo str_replace('*', '\'', $row[1]).'-'.$row[8].'-'.$month.' '.$row[3]?></option>           
                                                    <?php
													}
													else
													{
													?>
                                                    <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]).'-'.$row[8].'-'.$month.' '.$row[3]?></option>           
                                                    <?php
													}
												
												}
												else
												{
												?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) .'-'.$row[8].'-'.$month.' '.$row[3]?></option>           
                                                <?php
												}
												

											}						 
									
?>                                                         
                        				</select>
                                      
                    				</div>
                                </div>
                                
                                 
                                <div class="form-group ">
	                                <label for="question" class="control-label col-lg-2">Question*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="question" id="question" class="form-control  " required>
                            			<option value="">Please Select Question</option>
<?php
											if(isset($_SESSION["pap"]))
											{
												
												$qr="select id,question,que_no,sub_que,marks,optional from exm_paper_que where  paper_id='".($_SESSION["pap"] ?? '')."' and id not in (select que_id from exm_paper_ans )";
												
											}
											else
											{
											$qr="select id,question,que_no,sub_que,marks,optional from exm_paper_que where  id not in (select que_id from exm_paper_ans )";
											}
										
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if($row[5]=="true")
												{
												?>
                                                <option value="<?php echo $row[0] ?>"><?php echo $row[2].'('.$row[3].')OR- '.str_replace('*', '\'', $row[1])?>-<font style='float:right'><?php echo $row[4] ?></option>           
											<?php
												}
												else
												{
												?>
    	<option value="<?php echo $row[0] ?>"><?php echo $row[2].'('.$row[3].')- '.str_replace('*', '\'', $row[1])?>-<font style='float:right'><?php echo $row[4] ?></option>                                                       
                                                <?php
												}
?>
	
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                <input type="hidden" name="sbid" id="sbid" value="<?php echo ($_SESSION["subject"] ?? '')?>"/>
                               <div class="form-group ">
	                       				 <label for="name" class="control-label col-lg-2">Image*</label>         
                                	<div class="col-lg-9 col-md-8">      
                                <iframe src="imgupload.php?typ=ans" style="border:none" id="imgfrm"> 
                                	 
                                </iframe>
                                </div></div>
                               
                                <div class="form-group ">
                                	<label for="answer" class="control-label col-lg-2">Answer*</label>
                                  
                                    <div class="col-lg-10" id="ans">
                                    	<textarea id="editor" name="noise"    minlength="2" type="text" rows="16" required ></textarea>
                                        <input type="hidden" id="answerId" name="answerId" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                    </div>
                                   
								</div>
                                
                                <div class="form-group">
                                	<div class="col-lg-offset-2 col-lg-10">
                                    <button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" type="submit"> Save </button>
                                       
                                        <button class="btn btn-success hidden"  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                        <button class="btn btn-default" type="reset">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
					</div>
				</section>
			</div>
		</div>

	</div>        
<script>
	initSample();
</script>
 <script type="text/javascript">

	
	$(document).ready(function(e) {

    });

	function get_code(val)
	{

		if(val=="java")
		{
			
		CKEDITOR.config.allowedContent = true;	
		var html="<body onload='prettyPrint()'><pre class='prettyprint linenums:1'>test</body></pre>";
CKEDITOR.instances['answer'].setData(html);
 $('.ckcontent pre').addClass('prettyprint');
  $('.ckcontent pre').addClass('linenums:1');
		
	}
	if(val=="html")
	{
		
		CKEDITOR.config.allowedContent = true;
		var html="<xmp class='prettyprint' id='htmlXmp'>test1</xmp>";
		CKEDITOR.instances['answer'].setData(html);
		 $('.ckcontent xmp').addClass('prettyprint');
		  		
	}
	 if(val=="php")
	{
		
		//alert(val);
		
		//	CKEDITOR.config.contentsCss = '/mycustom.css';
		CKEDITOR.config.allowedContent = true;
		var html="<code class='prettyprint'> &lt;?php test2 ?&gt;";
		CKEDITOR.instances['answer'].setData(html);
		 $('.ckcontent code').addClass('prettyprint');
	
	}
	
	}
	
	</script>
	<script>
	
	//CKEDITOR.config.contentsCss = '/mycustom.css';
	//CKEDITOR.replace( 'answer' );
	//CKEDITOR.config.allowedContent = true;

            

/*CKEDITOR.instances.answer.insertHtml('<p>abcd</p>');
//CKEDITOR.instances['answer'].inserHTml('<p>abcds</p>');
//CKEDITOR.instances['answer'].setData('abcd');
//CKEDITOR.instances.answer.insertHtml('<p>This is a new paragraph.</p>');
CKEDITOR.instances.wysiwyg.insertHtml('<p>hello</p>');
document.getElementById('cke_1_contents').innerHTML('abnc');


	
		
	*/
	</script>
    
 

   
    
                                         			              
<?php
	include("footer.php");
?>