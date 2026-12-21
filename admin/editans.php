<?php
include("header.php");
$aid=($_REQUEST["aid"] ?? '');

$qryans="select ans.id,sub.id as subid,sub.name,paper.id as pid,paper.name,que.id as qid,que.question,ans.ans,paper.month,paper.year,paper.id,sub.id,paper.university from exm_paper_ans as ans,subject as sub,exm_paper as paper,exm_paper_que as que where ans.que_id=que.id and que.paper_id=paper.id and paper.sub_id=sub.id and ans.id='".$aid."'";

$resans=$db->select($qryans);

$rowans=mysqli_fetch_array($resans) ?: array_fill(0, 30, '');

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	
	
	$que = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
	$ans = str_replace('\'', '*', ($_REQUEST["noise"] ?? ''));
	
	
	$selimageqry="select * from image_upload where qid_aid='".$aid."' and typ='ans'";
	
	$resimg=$db->select($selimageqry);
	
	while($rowimg=mysqli_fetch_array($resimg))
	{
		if(strpos($ans,$rowimg[3])==false)
		{
			
			unlink($rowimg[3]);
			$delimg="delete from image_upload where qid_aid='".$aid."' and image='".$rowimg[3]."'";
			$db->select($delimg);
		}
		
		
	
			}
	
	
	
	
	$str="update exm_paper_ans set que_id='".$que."', ans='".$ans."' where id='".$aid."'";

	if($db->update($str))
	{

		header("location:que_ans_grid.php?msg=up");
	}
	else
	{
		header("location:que_ans_grid.php?msg1=already");
	}
		
				


}
?>




<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script src="ckeditor/ckeditor.js"></script>
	<script src="ckeditor/init-editor.js"></script>

<div class="page-head">
        <h3 class="m-b-less">
			Exam Paper Answers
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
                        			<select name="uni" id="uni" class="form-control  " required>
                            			<option value="">Please Select University</option>
<?php
											$qr="select * from university";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												
												
												if($rowans[12]==$row[0])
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
?>                                                         
                        				</select>
                    				</div>
                                 </div>
                                  <div class="form-group ">
	                                <label for="subject" class="control-label col-lg-2">Subject*</label>
                                	<div class="col-lg-9 col-md-8">  
                                    <select name="subject" id="subject" class="form-control"  onChange="getPaperTopic();" required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select * from subject";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if($row[0]==$rowans[1])
												{
													
												
?>											<option value="<?php echo $row[0] ?>" selected><?php 
											echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
											//echo str_replace('*', '\'', $row[1]) ?></option>           
<?php						  					}
												else
												{
													?>
                                            <option value="<?php echo $row[0] ?>" ><?php echo str_replace('*', '\'', $row[1]) ?></option>           
													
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
											$qr="select p1.*,s1.sem from exm_paper p1,semester s1  where p1.term=s1.id and p1.sub_id='".$rowans[1]."'";
											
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
										
												
				                                if($row[0]==$rowans[3])
												{
													
												
?>											<option value="<?php echo $row[0] ?>" selected><?php echo str_replace('*', '\'', $row[1]).'-'.$row[9].'-'.$month.' '.$row[3] ?></option>           
<?php						  					}
												else
												{
													?>
                                            <option value="<?php echo $row[0] ?>" ><?php echo str_replace('*', '\'', $row[1]).'-'.$row[9].'-'.$month.' '.$row[3] ?></option>           
													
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
											$qr="select id,question,que_no,sub_que,marks,optional,main_que_optional from exm_paper_que where subject='".$rowans[1]."' and paper_id='".$rowans[3]."' order by id,que_no,sub_que";
											$res=$db->select($qr);
											
											while($row=mysqli_fetch_row($res))
											{
												
												
												if($row[0]==$rowans[5])
												{
													if($row[5]=="true")
													{
														?>
                                                        	<option value="<?php echo $row[0] ?>" selected><?php echo $row[2].'('.$row[3].')OR- '.str_replace('*', '\'', $row[1]) ?></option>    
                                                        
                                                         
                                                         <?php   
														
													}
													else
													{
														if($row[6]=="true" )
														{
															?>
															<option value="" disabled="disabled">---OR---</option>
                                                            	
                                                            <?php
															$cnt++;
														}
														?>
                                                        <option value="<?php echo $row[0] ?>" selected><?php echo $row[2].'('.$row[3].')- '.str_replace('*', '\'', $row[1]) ?></option>    
                                                        
                                                            <?php
														
													}
													}
												else
												{
													if($row[5]=="true")
													{
														?>
                                                        <option value="<?php echo $row[0] ?>" ><?php echo $row[2].'('.$row[3].')OR- '.str_replace('*', '\'', $row[1]) ?></option>         
                                                       <?php
														
													
													}
													else
													{
														
														if($row[6]=="true" )
														{
															
															?>
															<option value="" disabled="disabled">---OR---</option>
                                                            	
                                                            <?php
															$cnt++;
														}
														?>
														
                                                        <option value="<?php echo $row[0] ?>" ><?php echo $row[2].'('.$row[3].')- '.str_replace('*', '\'', $row[1]) ?></option>           
                                                        
												<?php
													}
												
												}           
						  				
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                               
                               <input type="hidden" name="sbid" id="sbid" value="<?php echo $rowans[1]?>"/>
                               <div class="form-group ">
	                       				 <label for="name" class="control-label col-lg-2">Image*</label>         
                                	<div class="col-lg-9 col-md-8">      
                                <iframe src="imgupload.php?typ=ans&id=<?php echo $aid?>" style="border:none" id="imgfrm"> 
                                	 
                                </iframe>
                                </div></div>
                                <div class="form-group ">
                                	<label for="answer" class="control-label col-lg-2">Answer*</label>
                                  
                                    <div class="col-lg-10" id="ans">
                                    	<textarea id="editor" name="noise"   minlength="2" type="text" rows="16" required><?php echo htmlspecialchars($rowans[7])?></textarea>
                                        <input type="hidden" id="answerId" name="answerId" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                    </div>
                                   
								</div>
                                
                                <div class="form-group">
                                	<div class="col-lg-offset-2 col-lg-10">
                                    
                                       
                                        <button class="btn btn-success "  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                        <button class="btn btn-default" type="reset" onClick="document.location.href='exmpaperans.php'">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
					</div>
				</section>
			</div>
		</div>

 <script type="text/javascript">

	function getPaperTopic()
	{
		var sub1 =document.getElementById('subject').value;
		document.getElementById('sbid').value=sub1;
		var uni=document.getElementById('uni').value;

		data = "sub="+sub1+"&uni="+uni;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=getPaper",
			data:data,
			
			success: function(resu){
			
			var st =resu.split(':');
			$('#paper').html('');
			$('#paper').html(resu);

			}
		});
	}
	
	function get_que()
	{
		var pid =  document.getElementById("paper").value;

		var sid= document.getElementById("subject").value;
		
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
<script>
	initSample();
</script>
<?php
include("footer.php");
?>