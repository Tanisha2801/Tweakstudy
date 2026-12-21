<?php
include("header.php");
?>
<?php

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);	
	
	$que = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
	$ans = str_replace('\'', '*', ($_REQUEST["answer"] ?? ''));	
		
	if($mode=='insert')
	{
		$str="INSERT INTO user_que_ans (`id`, `que_id`, `ans`) VALUES (NULL, '".$que."', '".$ans."')";				
	  	if(mysqli_query($cn,$str))
				{
					header("location:user_que_ans.php?msg=in");
				}
				else
				{
					header("location:user_que_ans.php?msg1=already");
				}

	}
	else if($mode=='update')
	{
			$str="update user_que_ans set que_id='".$que."', ans='".$ans."' where id='".($_REQUEST["answerId"] ?? '')."'";
		if(mysqli_query($cn,$str))
				{
					header("location:user_que_ans.php?msg=up");
				}
				else
				{
					header("location:user_que_ans.php?msg1=already");
				}

	}

}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	
	
	$que = str_replace('\'', '*', ($_REQUEST["question"] ?? ''));
	$ans = str_replace('\'', '*', ($_REQUEST["answer"] ?? ''));
	
	$str="update user_que_ans set que_id='".$que."', ans='".$ans."' where id='".($_REQUEST["answerId"] ?? '')."'";
		if(mysqli_query($cn,$str))
				{
					header("location:user_que_ans.php?msg=up");
				}
				else
				{
					header("location:user_que_ans.php?msg1=already");
				}


}
if(($_REQUEST["flg"] ?? '')=="del")
{
	extract($_REQUEST);
	$str="delete from user_que_ans  where id='".($_REQUEST["aid"] ?? '')."'";
	//echo $str;
			 $res=mysqli_query($cn,$str);
				 if($res==1)
				 {
	header("location:user_que_ans.php?msg=del");								
	}
	else
	{
	header("location:user_que_ans.php?msg1=not");								
	}
}

?> 
<script type="text/javascript">	
	function deletedata(aid)
	{
		if(confirm("Are you sure to DELETE Question?"))
		{	var loc="ExamPaperAns.php?flg=del&aid="+aid;			
			window.location=loc;
		}		
	}	
	function editdata(aid,sid,pid,que,ans)
	{
	
			
//		ans1=replaceAllstr(ans,"@",'"');
		$('#answerId').val(aid);
		
		$('#subject').val(sid);
	$('#paper').val(pid);
		$('#question').val(que.replace("*", "'"));		
		$('#answer').val(ans.replace("*", "'"));		
		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');		
		$('#question').focus();
	}	
	function replaceAllstr(str, find1, replace1) {
  		var i = str.indexOf(find1);
  		if (i > -1)
		{
			str = str.replace(find1, replace1); 
			i = i + replace.length;
			var st2 = str.substring(i);
			if(st2.indexOf(find1) > -1)			
			{
				str = str.substring(0,i) + replaceAllstr(st2, find1, replace1);
			}       
  		}
  		return str;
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
			ExamPaper Answers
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
	                                <label for="subject" class="control-label col-lg-2">Subject*</label>
                                	<div class="col-lg-9 col-md-8">  
                                    <select name="subject" id="subject" class="form-control  "  onChange="get_user_Topic();" required>
                            			<option value="">Please Select Subject</option>
<?php
											$qr="select e1.id,s1.id,s1.name from subject s1,user_que e1 where e1.sub_id=s1.id";
											$res=mysqli_query($cn,$qr);
											while($row=mysqli_fetch_row($res))
											{
?>
				                                <option value="<?php echo $row[1] ?>"><?php echo str_replace('*', '\'', $row[2]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                                        
                                                                      
<!--                        			<input type="text" class=" form-control" id="sub" name="sub"   required onChange="get_topic(this.value)" />
                                    <input type="hidden" id="subj" name="subj" />	-->
                    				</div>
                                </div>
                              
                                   <div class="form-group " >
	                                <label for="paper" class="control-label col-lg-2">topic*</label>
                                	<div class="col-lg-9 col-md-8">                                
                        			<select name="paper" id="paper" class="form-control  "  required onChange="get_user_que(this.value)">
                            			<option value="">Please Select topic</option>
<?php
											$qr="select e1.id,t1.id,t1.topic_name from topic t1,user_que e1 where e1.topic_id=t1.id";
											$res=mysqli_query($cn,$qr);
											while($row=mysqli_fetch_row($res))
											{
?>
				                                <option value="<?php echo $row[1] ?>"><?php echo str_replace('*', '\'', $row[2]) ?></option>           
<?php						  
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
											$qr="select * from user_que ";
											$res=mysqli_query($cn,$qr);
											while($row=mysqli_fetch_row($res))
											{
?>
				                               <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[3]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                <div class="form-group ">
                                	<label for="answer" class="control-label col-lg-2">Answer*</label>
                                    <div class="col-lg-10">
                                    	<textarea class=" form-control" id="answer" name="answer" minlength="2" type="text" rows="16" required ></textarea>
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
		<div class="row">
        	<div class="row">
            	<div class="col-sm-12">
                	<section class="panel">
                          <!--  <header class="panel-heading ">
                                Convertable Data Table
                                <span class="tools pull-right">
                                    <a class="fa fa-repeat box-refresh" href="javascript:;"></a>
                                    <a class="t-close fa fa-times" href="javascript:;"></a>
                                </span>
                            </header>-->
                    	<table class="table convert-data-table data-table">
                            <thead>
                            	<tr>
                                	<th>
                                    	Serial No.
                                	</th>
                                    <th>
										Subject
        	                        </th>
                                    <th>
										Paper
        	                        </th>
	                                <th>	
										Question
        	                        </th>
                                    <th>
										Answer
        	                        </th>
                                    <th>
										Month
        	                        </th>
                                    <th>
										Year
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
								$qr="select ans.id,que.id,sub.name,paper.name,que.question,ans.ans,paper.month,paper.year,paper.id,sub.id from exm_paper_ans as ans,subject as sub,exm_paper as paper,exm_paper_que as que where ans.que_id=que.id and que.paper_id=paper.id and paper.sub_id=sub.id";
								//echo  $qr;
								$result=mysqli_query($cn,$qr);
								$i=1;
								while($row=mysqli_fetch_array($result))
								{						
?>                            
                            	<tr>
                                	<td>
										<?php echo $i ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[2]) ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[3]) ?>
                                	</td>
                                	<td>
										<?php echo str_replace('*', '\'', $row[4]) ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', substr($row[5],0,25)) ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[6]) ?>
                                	</td>
                                    <td>
										<?php echo str_replace('*', '\'', $row[7]) ?>
                                	</td>
                                                                        
                               		<td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[9] ?>','<?php echo $row[8] ?>','<?php echo $row[1] ?>','<?php echo  str_replace('"', '&quot;', $row[5]) ?>')" >Edit</a></td>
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
    
    <script type="text/javascript">
	
	function get_user_Topic(val)
	{
		
		var sub =  document.getElementById("subject").value;
	//	alert(sub);
		
		data = "sub="+sub;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=get_user_topic",
			data:data,
			
			success: function(resu){
			
			var st =resu.split(':');
			$('#topic').html('');
			$('#topic').html(resu);
			/*$('#topic').html('');
			$('#topic').html(st[1]);*/
		
			
			}
		});
	}
	
	function get_user_que()
	{
		var sid =  document.getElementById("sub").value;
		var topic =  document.getElementById("topic").value;
		//alert(pid);
		
		data = "sid="+sid+"&tid="+topic;
		$.ajax({
			
			
			type:"POST",
			url:"load.php?action=get_user_que",
			data:data,
			
			success: function(resp){
	//		alert(resp);
			
			$('#question').html('');
			$('#question').html(resp);
			/*$('#topic').html('');
			$('#topic').html(st[1]);*/
		
			
			}
		});
	}
	
	
	
	
	
	
	
	
	</script>
    
    
    
                                         			              
<?php
	include("footer.php");
?>