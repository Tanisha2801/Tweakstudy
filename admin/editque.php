<?php
include("header.php");
$qid=($_REQUEST["qid"] ?? '');

$qrypap="select * from exm_paper_que where id='".$qid."'";

$resppap=$db->select($qrypap);
$rowpap=mysqli_fetch_array($resppap) ?: array_fill(0, 30, '');

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	
	
	$topic = implode(',',($_REQUEST["topic"] ?? []));
	$subject =($_REQUEST["subject"] ?? '');
	$que=str_replace('\'', '*', ($_REQUEST["que"] ?? ''));
    $que1=ltrim($que,"<p>");
    $que2=rtrim($que1,"</p>");
	$paper=($_REQUEST["paper"] ?? '');
	$que_no=($_REQUEST["que_no"] ?? '');
	
	$sub_que=htmlentities(($_REQUEST["sub_que"] ?? ''));
	$marks=htmlentities(($_REQUEST["marks"] ?? ''));

	if(($_REQUEST['opt'] ?? '')!="")
	{	
		$option=($_REQUEST["opt"] ?? '');	
	}
	else
	{
		$option="false";
	}
	if(isset($_REQUEST["opt_main"]))
	{
		$optmain="true";
	}
	else
	{
		$optmain="false";
	}
	
	echo $selimageqry="select * from image_upload where qid_aid='".$qid."' and typ='que'";
	
	$resimg=$db->select($selimageqry);
	
	while($rowimg=mysqli_fetch_array($resimg))
	{
		if(strpos($que2,$rowimg[3])==false)
		{
		
			unlink($rowimg[3]);
		echo	$delimg="delete from image_upload where qid_aid='".$qid."' and image='".$rowimg[3]."'";
			$db->delete($delimg);

		}
	
	}
	
	

	
$str="update exm_paper_que set paper_id='".$paper."',question='".$que."',subject='".$subject."', topic='".$topic."',que_no='".$que_no."',sub_que='".$sub_que."',marks='".$marks."',optional='".$option."',main_que_optional='".$optmain."' where id='".$qid."'";	

	if($db->update($str))
				{
					header("location:questions_grid.php?msg=up");
				}
				else
				{
					header("location:questions_grid.php?msg1=already");
				}
}


?> 

<!--<script src="//cdn.ckeditor.com/4.4.7/standard/ckeditor.js"></script>-->
<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script src="ckeditor/ckeditor.js"></script>
	<script src="ckeditor/init-editor.js"></script>




<?php

?>
   <div class="page-head">
        <h3 class="m-b-less">
			Exam Paper Question 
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
												
												$qryuni="select university from exm_paper where id='".$rowpap[1]."'";
												$resuni=$db->select($qryuni);
												$rowuni=mysqli_fetch_array($resuni);
												if($rowuni[0]==$row[0])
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
                                    
                              <?php
							  	
									
									?>
									  <select name="subject" id="subject" class="form-control  "  onChange="getPaperTopic();" required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select * from subject";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												
												if($row[0]==$rowpap[3])
												{
													
?>
				                                <option value="<?php echo $row[0] ?>" selected="selected"><?php 
												echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
												//echo str_replace('*', '\'', $row[1]) ?></option>           
    											<?php
                                                }
                                                else
                                                {
													?>
											                                              	
				                                <option value="<?php echo $row[0] ?>" ><?php 
												echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
												//echo str_replace('*', '\'', $row[1]) ?></option>  
											<?php		
                                                }
					  
											}						 
?>                                                         
                        				</select>

                    				</div>
                                </div>
                                
                                <div class="form-group ">
	                                <label for="paper" class="control-label col-lg-2">Exam Paper*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="paper" id="paper" class="form-control"  onChange="fetch_sub(this.value)"required>
                            			<option value="">Please Select Exam Paper</option>
<?php
											$qr="select p1.*,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.sub_id='".$rowpap[3]."' ";
										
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
												
												
												if($row[0]==$rowpap[1])
												{
											
?>													
				                                <option value="<?php echo $row[0] ?>" selected="selected"><?php echo str_replace('*', '\'', $row[1]).'-'.$row[9]."-".$month." ".$row[3] ?></option>           
<?php						  					}
												else
												{
													?>
                                                     <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1].'-'.$row[9]."-".$month." ".$row[3]) ?></option>           
													 <?php
												}

											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                
                                
                                <div class="form-group ">
	                                <label for="topic" class="control-label col-lg-2">Topic*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="topic[]" id="topic" class="form-control  " multiple="multiple" required>
                            			<option value="">Please Select Topic</option>
<?php
											$qr="select * from topic";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{

												$multitopic=str_replace('"', '\'', $row[2]);
												$testarray=explode(",",$rowpap[4]);
												if(in_array($row[0],$testarray,TRUE))
													{
														
														?>
                                                        <option value="<?php echo $row[0]?>" selected><?php echo $multitopic?> </option>
                                                        <?php
													}
													else
													{
														
														?>
                                                       <option value="<?php echo $row[0]?>"><?php echo $multitopic?> </option> 
                                                        <?php
													}

												
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                 <input type="hidden" name="sbid" id="sbid" value="<?php echo $rowpap[3]?>"/>
                                <div class="form-group ">
	                       				 <label for="name" class="control-label col-lg-2">Image*</label>         
                                	<div class="col-lg-9 col-md-8">      
                                <iframe src="imgupload.php?typ=que&id=<?php echo $qid?>" style="border:none" id="imgfrm"> 
                                	 
                                </iframe>
                                </div></div>
								
                                <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Question*</label>
                                    <div class="col-lg-10">
                       	<textarea  id="editor" name="que"  required  value=""><?php echo htmlspecialchars($rowpap[2])?></textarea>
                                        <input type="hidden" id="queId" name="queId" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                    </div>
								</div>
								
                                
                                
                                <div class="form-group " >
								<label for="opt" class="control-label col-lg-2"> Main question optional*</label>
                                    <div class="col-lg-10" style="float:left" >
                                    <label class="col-lg-2 control-label" for="opt1"></label>
                                    <?php
										if($rowpap[9]=="true")
										{
										?>
                                    		<div class="col-lg-1"><input type="checkbox"  name="opt_main" class="iCheck-blue"  id="opt_main"  checked="checked"/>    
                                       <?php 
										}
										else
										{
										?>
                                        <div class="col-lg-1"><input type="checkbox"  name="opt_main" class="iCheck-blue"  id="opt_main" />
                                        <?php
										}
                                    ?>
                                    
                                    
                                    </div>
                                    <label class="col-lg-2 control-label" for="opt_main">yes</label>
                                    </div>					
								</div>
                                 <div class="form-group ">
                   	<label for="que_no" class="control-label col-lg-2">Question No</label>
                                    <div class="col-lg-10">
                       	<select  class=" form-control" id="que_no" name="que_no"     onChange="get_sub_que(this.value)" required>
                       
					
                 
               <?php $a_col = array("1","2","3","4","5","6","7","8");
               

		   		for($i=0;$i<sizeof($a_col);$i++)
				{

					if($rowpap[5]==$a_col[$i])
									{?>
                                    <option selected value="<?php echo $a_col[$i] ?>"><?php echo $a_col[$i] ?></option>
									<?php }
									
                                    else
                                    {
                                    ?>
                                    <option  value="<?php echo $a_col[$i] ?>"><?php echo $a_col[$i] ?></option>
									<?php }
				}?>
                
                                    </select> 

                                    </div>
								</div>
                                
                                <div class="form-group " id="optional">
								<label for="opt" class="control-label col-lg-2">Sub question optional*</label>
                                <div class="col-lg-10" style="float:left" >
								<label class="col-lg-2 control-label" for="opt">No</label>
                                <?php
								if($rowpap[8]=="true")
								{
									
								?>
								<div class="col-lg-1"><input type="checkbox"  name="opt" value="true" id="opt" class="js-switch-secondary" 
onChange="javascript: check1data(this.val)" checked="checked"/></div>

								<?php
                                }
								else
								{
									?>
                                    <div class="col-lg-1"><input type="checkbox"  name="opt" value="true" id="opt" class="js-switch-secondary" 
onChange="javascript: check1data(this.val)"/></div>

								<?php
								}
								?>
								<label style="text-align:left;" class="col-lg-2 control-label" for="opt">yes</label>
								</div>
					
							</div>
                                
                                 <div class="form-group ">
                   	<label for="sub_que" class="control-label col-lg-2">Sub Question</label>
                                    <div class="col-lg-10">
                                    
            <input type="text" class=" form-control" name="sub_que" id="sub_que"  value="<?php echo $rowpap[6]?>" />
                                    
                     
                                        
                                    </div>
								</div>
                                
                                 <div class="form-group ">
	                                <label for="marks" class="control-label col-lg-2">Marks</label>

                                	<div class="col-lg-9 col-md-8">
                                    
                                    
                                    
                    <input type="text" name="marks" id="marks" pattern="\d*" value="<?php echo $rowpap[7]?>"/>                                  
                                                                    </div>
                                                               </div>
                                
                                
                                                                                 
                            	<div class="form-group">
                                	<div class="col-lg-offset-2 col-lg-10">
                                    	
                                        <button class="btn btn-success "  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                        <button class="btn btn-default" type="reset" onClick="document.location.href='questions_grid.php'">Cancel</button>
                                    </div>
                                </div>
                            </form>
							 </div>   
                        </div>
					</div>
				</section>
			</div>
		</div>

	</div>                                             			              
    
    
    
    <script type="text/javascript"> 
    
	function getPaperTopic()
	{
		var sub1 =  document.getElementById("subject").value;
		document.getElementById('sbid').value=sub1;
		//alert(sub);
		var uni=document.getElementById("uni").value;
		data = "sub="+sub1+"&uni="+uni;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=getPT",
			data:data,
			
			success: function(resu){
			
			var st =resu.split(':');
			$('#paper').html('');
			$('#paper').html(st[0]);
			$('#topic').html('');
			$('#topic').html(st[1]);
		
			
			}
		});
	}
	
	
	function check1data(val)
	{
		//alert(val);
		var a=" <option value=''>Select Question No</option><option value='1'>1</option><option value='2'>2</option><option value='3'>3</option><option value='4'>4</option><option value='5'>5</option><option value='6'>6</option><option value='7'>7</option><option value='8'>8</option>";
		
		document.getElementById("que_no").innerHTML="";
		document.getElementById("que_no").innerHTML=a;
		
		
	}
	
	function change()
	{

		document.getElementById("opt").checked;
	}
	
	
	function get_sub_que(val)
	
	{
		
		var rad=document.getElementById("opt").checked ;
		var pid=document.getElementById('paper').value;
		var main_option=document.getElementById("opt_main").checked;
	
		
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=get_sub_que",
			data:"rad="+rad+"&pid="+pid+"&val="+val+"&mainopt="+main_option,
			success: function(resp){

			$('#sub_que').html('');
			
			$('#sub_que').val(resp);
			
			}
		});
		
	}
	
	
    function fetch_sub(val)
	{
		
		
		
		var data='pid='+val;
		var z="";
 		//alert(data);
		
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=fetch_sub",
			data:data,
			success: function(resp){

				var x=resp.split(':');

			
			$('#sub').html('');
			$('#sub').val(x[0]);
			$('#topic').html('');
			$('#topic').append(x[1]);
			$('#subj').val(x[2]);
			}
		});

	}
	

	initSample();
</script>
    
<?php
	include("footer.php");
?>