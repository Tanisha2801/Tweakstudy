<?php
include("header.php");

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);	
	//$Sname = str_replace('+', '_', str_replace('\'', '*', ($_REQUEST["subjectName"] ?? '')));
	$topic = str_replace('\'', '*', ($_REQUEST["topicName"] ?? ''));
	//$topic = str_replace('+', '_',str_replace('\'', '*', ($_REQUEST["topicName"] ?? '')));
	$subject = str_replace('\'', '*', ($_REQUEST["subject"] ?? ''));
    $mode=($_REQUEST["mode"] ?? '');
	
	
	if($mode=='insert')
	{
		$str="INSERT INTO `topic` (`sub_id`, `topic_name`) VALUES ( '".$subject."', '".htmlentities($topic)."')";				
		//echo $str;
	  	if($db->insert($str))
				{
					header("location:topic.php?msg=in");
				}
				else
				{
					header("location:topic.php?msg1=already");
				}

	}
	else if($mode=='update')
	{
			$str="update topic set sub_id='".$subject."', topic_name='".htmlentities($topic)."' where id='".($_REQUEST["topicId"] ?? '')."'";
		if($db->update($str))
				{
					header("location:topic.php?msg=up");
				}
				else
				{
					header("location:topic.php?msg1=already");
				}

	}

}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	//$topic = str_replace('+', '_',str_replace('\'', '*', ($_REQUEST["topicName"] ?? '')));
	$topic = str_replace('\'', '*', ($_REQUEST["topicName"] ?? ''));
	$subject = str_replace('\'', '*', ($_REQUEST["subject"] ?? ''));
	
	$str="update topic set sub_id='".$subject."', topic_name='".htmlentities($topic)."' where id='".($_REQUEST["topicId"] ?? '')."'";
	
	if($db->update($str))
				{
					header("location:topic.php?msg=up");
				}
				else
				{
					header("location:topic.php?msg1=already");
				}
}
if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from topic  where id='".($_REQUEST["t_id"] ?? '')."'";
	//echo $str;
			 $res=$db->delete($str);

				 if($res==1)
				 {
	header("location:topic.php?msg=del");								
	}
	else
	{
	header("location:topic.php?msg1=not");								
	}
}

?> 
<script type="text/javascript">	
	function deletedata(tid)
	{
		if(confirm("Are you sure to DELETE data?"))
		{	var loc="topic.php?flg=del&t_id="+tid;			
			window.location=loc;
		}		
	}	
	function editdata(tid,sid,tname)
	{				
		//alert(tid+","+sid+","+tname);
		$('#topicId').val(tid);
		$('#topicName').val(tname.replace("*", "'"));		
		$('#subject').val(sid);		
		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');		
		$('#topicName').focus();
	}	
	function resetdata()
	{		
		window.location="adcity.php";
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
			Topic 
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
	                                <label for="subject" class="control-label col-lg-2">Subject Name*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="subject" id="subject" class="form-control  " required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select * from subject";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
?>
				                                <option value="<?php echo $row[0] ?>"><?php
												echo str_replace('_', '+', str_replace('*', '\'', $row[1]));
												// echo str_replace('*', '\'', $row[1]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                <div class="form-group ">
                                	<label for="name" class="control-label col-lg-2">Topic Name*</label>
                                    <div class="col-lg-10">
                                    	<input class=" form-control" id="topicName" name="topicName" minlength="2" type="text" required />
                                        <input type="hidden" id="topicId" name="topicId" value="" >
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
		<div class="row">
        	<div class="row">
            	<div class="col-sm-12">
                	<section class="panel">
                          
                    	<table class="table convert-data-table data-table">
                            <thead>
                            	<tr>
                                	<th>
                                    	Serial No.
                                	</th>
	                                <th>
										Subject Name
        	                        </th>
                                    <th>
										Topic Name
        	                        </th>									                                  
                        	        <th>
                                    Edit
                                </th>
                                <th>
									Delete
                                </th>
                               
	                            </tr>
                            </thead>
                            <tbody>
<?php
								$qr="select t.id,s.id,s.name,t.topic_name from topic as t,subject as s where s.id=t.sub_id";
								$result=$db->select($qr);
								$i=1;
								while($row=mysqli_fetch_array($result))
								{						
?>                            
                            	<tr>
                                	<td>
										<?php echo $i ?>
                                	</td>
                                	<td>
										<?php
										echo str_replace('_', '+', str_replace('*', '\'', $row[2]));
										//echo str_replace('*', '\'', $row[2]) ?>
                                	</td>
                                    <td>
										<?php
										//echo str_replace('_', '+', str_replace('*', '\'', $row[3]));
										 echo str_replace('*', '\'', $row[3]) ?>
                                	</td>
                                                                        
                               		<td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>','<?php echo $row[3] ?>')" >Edit</a></td>
							   		<td ><a href="javascript: deletedata('<?php echo $row[0] ?>')" >Delete</a></td>
                            	</tr>
<?php
						   		$i++;
								}
?>                           
							</tbody>
						</table>
					</div>
				</div>
			</section>
		</div>
	</div>                                             			              
<?php
	include("footer.php");
?>