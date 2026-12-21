<?php
include("header.php");



if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
     extract($_REQUEST);

	$topic = implode(',',($_REQUEST["topic"] ?? []));
	
	$subject =($_REQUEST["subject"] ?? '');

	$que=str_replace('\'', '*', ($_REQUEST["noise"] ?? ''));
	$que1=ltrim($que,"<p>");
	$que2=rtrim($que1,"</p>");
	$paper=($_REQUEST["paper"] ?? '');
	$que_no=($_REQUEST["que_no"] ?? '');
	$image=$_FILES["img1"]["name"];
	$sub_que=htmlentities(($_REQUEST["sub_que"] ?? ''));
	$marks=htmlentities(($_REQUEST["marks"] ?? ''));
	//echo $image;exit();
	
	if(($_REQUEST['opt'] ?? '')!="")
	{
		
		$option=($_REQUEST["opt"] ?? '');	
		//echo "bbbbb";
		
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
	
	$_SESSION["subj"]=$subject;
	$_SESSION["paper"]=$paper;
	$_SESSION["uni"]=($_REQUEST["uni"] ?? '');
	
			
				 	$str="INSERT INTO  exm_paper_que VALUES (NULL,'".$paper."','".$que."','".$subject."','".$topic."','".$que_no."','".$sub_que."','".$marks."','".$option."','".$optmain."')";
				
		
	  			if($res=$db->insert($str))
				{
			
				
				header("location:ExamPaperQue.php?msg=up");
				}
				else
				{
					header("location:ExamPaperQue.php");
				}
		
		

	

}


if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from exm_paper_que  where id='".($_REQUEST["t_id"] ?? '')."'";

			 $res=$db->delete($str);
   if($res==1)
   {
	header("location:ExamPaperQue.php?msg=del");								
	}
	else
	{
	header("location:ExamPaperQue.php?msg1=not");								
	}
}


?> 

<!--<script src="//cdn.ckeditor.com/4.4.7/standard/ckeditor.js"></script>-->
<script type="text/javascript" src="lib/jquery-1.10.1.min.js"></script>
<script src="ckeditor/ckeditor.js"></script>
	<script src="ckeditor/init-editor.js"></script>
<style type="text/css" media="all">
	
	
	.icheckbox_square-blue, .iradio_square-blue {
    display: inline-block;
    vertical-align: middle;
    margin: 0px;
    padding: 0px;
    width: 22px;
    height: 22px;
    background: transparent url("blue.png") no-repeat scroll 0% 0%;
    border: medium none;
    cursor: pointer;
}
td{
	
	 white-space: nowrap !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
}
</style>



<script type="text/javascript">	
	function deletedata(tid)
	{
		if(confirm("Are you sure to DELETE data?"))
		{	var loc="ExamPaperQue.php?flg=del&t_id="+tid;			
			window.location=loc;
		}		
	}	
	function editdata(tid,pid,sid,tname,que,que_no,sub_que,opt,marks)
	{				
		//alert(tid+","+sid+","+tname);
		$('#queId').val(tid);
		$('#paper').val(pid);
		
		$('#subject').val(sid);
		$('#topic').val(tname.replace("*", "'"));			
		$('#que').val(que);
		$('#que_no').val(que_no);
		$('#sub_que').val(sub_que);

		if(opt=="true")
		{

				document.getElementById('optional').innerHTML="";
				document.getElementById('optional').innerHTML='<label for="opt" class="control-label col-lg-2">Optional*</label><div class="col-lg-10" style="float:left"><label class="col-lg-2 control-label" onclick="javascript: change()" for="opt">No</label><div class="col-lg-1"><input type="checkbox" name="opt" value="true" id="opt" class="js-switch-secondary" onchange="javascript: check1data(this.val)" data-switchery="true" style="display: none;"><span class="switchery switchery-default" style="box-shadow: rgb(254, 194, 0) 0px 0px 0px 16px inset; border-color: rgb(254, 194, 0); transition: border 0.4s, box-shadow 0.4s, background-color 1.2s; -webkit-transition: border 0.4s, box-shadow 0.4s, background-color 1.2s; background-color: rgb(254, 194, 0);"><small style="left: 20px; transition: left 0.2s; -webkit-transition: left 0.2s; background-color: rgb(255, 255, 255);"></small></span></div><label style="text-align:left;" class="col-lg-2 control-label" for="opt">yes</label></div>				';
					
			
		}
		else
		{
			document.getElementById('optional').innerHTML="";
				document.getElementById('optional').innerHTML='<div class="form-group " id="optional"><label for="opt" class="control-label col-lg-2">Optional*</label><div class="col-lg-10" style="float:left"><label class="col-lg-2 control-label" for="opt">No</label><div class="col-lg-1"><input type="checkbox" name="opt" value="true" id="opt" class="js-switch-secondary" onchange="javascript: check1data(this.val)" data-switchery="true" style="display: none;"><span class="switchery switchery-default" style="box-shadow: rgb(255, 135, 135) 0px 0px 0px 0px inset; border-color: rgb(255, 135, 135); transition: border 0.4s, box-shadow 0.4s; -webkit-transition: border 0.4s, box-shadow 0.4s; background-color: rgb(255, 135, 135);"><small style="left: 0px; transition: left 0.2s; -webkit-transition: left 0.2s; background-color: rgb(255, 255, 255);"></small></span></div><label style="text-align:left;" class="col-lg-2 control-label" for="opt">yes</label></div></div>';
			
			}

		$('#marks').val(marks);
		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');		
		$('#topicName').focus();
	}	
	
	function showimg(url)
	{
		document.getElementById("pimg").src="uploads/"+url;	
		document.getElementById('light').style.visibility='visible';
 		document.getElementById('fade').style.visibility='visible';
	}	
	function closeimg()
	{
	 	document.getElementById('light').style.visibility='hidden';
 		document.getElementById('fade').style.visibility='hidden';
	}	
</script>
   <div class="page-head">
        <h3 class="m-b-less">
			Exam Paper Question
			<a href="questions_grid.php" style="float: right"><i class="icon-grid"> </i>View Grid</a>
        </h3>

	</div>
            <!-- page head end-->

            <!--body wrapper start-->
	<div class="wrapper">
		<div class="row">
        	<div class="col-lg-12">
            	<section class="panel">          
					<div class="panel-body">
                    	<div class=" form">
                        	<form class="cmxform form-horizontal tasi-form" id="commentForm" method="post" action="" enctype="multipart/form-data">
								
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
												if(isset($_SESSION["uni"]))
												{
													if(($_SESSION["uni"] ?? '')==$row[0])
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
												?>
                                                
                                                <?php
												}
												else
												{
												?>
				                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>                                                           
                                                <?php
												}
?>

<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                 </div>
                                <div class="form-group ">
	                                <label for="subject" class="control-label col-lg-2">Subject*</label>
                                	<div class="col-lg-9 col-md-8">  
                                    
                             
                                    
                                    <select name="subject" id="subject" class="form-control  "  onChange="getPaperTopic();" required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select * from subject";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												if(isset($_SESSION["subj"]))
												{
													if(($_SESSION["subj"] ?? '')==$row[0])
													{
													
												?>
                                                	<option value="<?php echo $row[0] ?>" selected="selected"><?php
													//echo "check";
													echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
													// echo str_replace('*', '\'', $row[1]) ?></option>           
                                                <?php
													}
													else
													{
													?>	
                                                    <option value="<?php echo $row[0] ?>"><?php //echo str_replace('*', '\'', $row[1])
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
                                 
                                    <select name="paper" id="paper" class="form-control  "  onChange="fetch_sub(this.value)"required >
                            			<option value="">Please Select Exam Paper</option>
<?php
											$qr="select p1.*,s1.sem from exm_paper p1,semester s1 where p1.term=s1.id and p1.sub_id='".($_SESSION["subj"] ?? '')."' and p1.university='".($_SESSION["uni"] ?? '')."'";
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
												
												if(isset($_SESSION["paper"]))
												{
													if(($_SESSION["paper"] ?? '')==$row[0])
													{
													?>
													<option value="<?php echo $row[0] ?>" selected="selected"><?php echo str_replace('*', '\'', $row[1]).'-'.$row[9]."-".$month." ".$row[3]?></option>           		
													<?php	
													}
													else
													{
													?>
                                                    <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]).'-'.$row[9]."-".$month." ".$row[3]?></option>               

                                                    <?php														
													}
												}
												else
												{
													?>
                                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) .'-'.$row[9]."-".$month." ".$row[3]?></option>               
                                                <?php    
												}
												?>
									
				                                
<?php						  					
											}						 
?>                                                         
                        				</select>
                                      
                    				               
                               
                                </div>
                                </div>
                                           
                                
                                <div class="form-group ">
	                                <label for="topic" class="control-label col-lg-2">Topic*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="topic[]" id="topic" class="form-control  " required multiple="multiple">
                            			<option value="">Please Select Topic</option>
<?php
											if(isset($_SESSION["subj"]))
											{
												$qr="select * from topic where sub_id='".($_SESSION["subj"] ?? '')."'";
											}
											else
											{
												$qr="select * from topic";
											}
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
												
?>
				                                <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[2]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                  
                                </div>
                                <input type="hidden" name="sbid" id="sbid" value="<?php echo ($_SESSION["subj"] ?? '')?>"/>
								<div class="form-group ">
	                       				 <label for="name" class="control-label col-lg-2">Image*</label>
                                	<div class="col-lg-9 col-md-8">      
                                <iframe src="imgupload.php?typ=que" style="border:none" id="imgfrm"> 
                                	 
                                </iframe>
                                </div></div>
                                
                                <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Question*</label>
                                    <div class="col-lg-10"  >
                       	<textarea id="editor" name="noise"   required ></textarea>
                                        <input type="hidden" id="queId" name="queId" value="" >
                                        <input type="hidden" id="mode" name="mode" value="insert" >
                                    </div>
								</div>
                               
                                <div class="form-group " >
								<label for="opt" class="control-label col-lg-2"> Main question optional*</label>
                                    <div class="col-lg-10" style="float:left" >
                                    <label class="col-lg-2 control-label" for="opt1"></label>
                                    <div class="col-lg-1"><input type="checkbox"  name="opt_main" class="iCheck-blue"  id="opt_main" onChange="javascript: check1data(this.val)"/>
                                    
                                    </div>
                                    <label class="col-lg-2 control-label" for="opt_main">yes</label>
                                    </div>					
								</div>
                                
                                
                                
                                 <div class="form-group ">
                   	<label for="que_no" class="control-label col-lg-2">Question No</label>
                                    <div class="col-lg-10">
                       	<select  class=" form-control" id="que_no" name="que_no"     onChange="get_sub_que(this.value)" required>
                        
                        <option value="">Select Question No</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        
                        
                        </select>
                                        
                                    </div>
								</div>
                                
                                 <div class="form-group " id="optional">
								<label for="opt" class="control-label col-lg-2"> Sub question optional*</label>
                                <div class="col-lg-10" style="float:left" >
								<label class="col-lg-2 control-label" for="opt">No</label>
								<div class="col-lg-1"><input type="checkbox"  name="opt" value="true" id="opt" class="js-switch-secondary" 
onChange="javascript: check1data(this.val)"/></div>
								<label style="text-align:left;" class="col-lg-2 control-label" for="opt">yes</label>
								</div>					
							</div>
                                
                                 <div class="form-group ">
                   	<label for="sub_que" class="control-label col-lg-2">Sub Question</label>
                                    <div class="col-lg-10">
                                    
                                    <input type="text" class=" form-control" name="sub_que" id="sub_que"  />
                                    

                                        
                                    </div>
								</div>
                                
                                 <div class="form-group ">
	                                <label for="marks" class="control-label col-lg-2">Marks</label>

                                	<div class="col-lg-9 col-md-8">
										<input type="text" name="marks" id="marks" pattern="\d*"/>                                  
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


    
    
    <script type="text/javascript"> 
   	$(document).ready(function(e) {
	
		
	});	
	
	
	function getPaperTopic()
	{
		var sub1 =  document.getElementById("subject").value;
		var uni=document.getElementById("uni").value;
		document.getElementById('sbid').value=sub1;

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

		var a=" <option value='0'>Select Question No</option><option value='1'>1</option><option value='2'>2</option><option value='3'>3</option><option value='4'>4</option><option value='5'>5</option><option value='6'>6</option><option value='7'>7</option><option value='8'>8</option>";
		

	}
	
	function change()
	{
		
		document.getElementById("opt").checked;
	}
	
	
	
	function get_sub_que(val)
	
	{
		
		var rad=document.getElementById("opt").checked ;
		var main_option=document.getElementById("opt_main").checked;
		

	var pid=document.getElementById('paper').value;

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