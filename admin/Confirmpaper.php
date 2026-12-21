<?php
include("header.php");

$userid=($_SESSION["userid"] ?? '');




if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);
	$type =  ($_REQUEST["type"] ?? '');
	$s_id=($_REQUEST["subject"] ?? '');
	$p_id=($_REQUEST["paper"] ?? '');
	$scheme=  ($_REQUEST["scheme"] ?? '');
    $mode=($_REQUEST["mode"] ?? '');
	   	
	if($mode=='insert')
	{
			 $str="update exm_paper set iscomplete='".$scheme."' where id='".$p_id."' and sub_id='".$s_id."'";
		
				if($db->select($str))
				{
					header("location:Confirmpaper.php?msg= Information Added successfully");
				}
				else
				{
					header("location:Confirmpaper.php?msg1=Information Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		 $str="update exm_paper set iscomplete='".$scheme."' where id='".$p_id."' and sub_id='".$s_id."'";

		if($db->select($str))
				{
					header("location:Confirmpaper.php?msg= Information Updated successfully");
				}
				else
				{
					header("locationConfirmpaper.php?msg1=Information Already Exist..");
				}
				
		
	}			
	
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{

	$id=($_REQUEST["Areaid"] ?? '');	

	
	$type =  ($_REQUEST["type"] ?? '');
	$s_id=($_REQUEST["subject"] ?? '');
	$p_id=($_REQUEST["paper"] ?? '');
	$scheme=  ($_REQUEST["scheme"] ?? '');
	
	
			 $str="update exm_paper set iscomplete='".$scheme."' where id='".$p_id."' and sub_id='".$s_id."'";

		        if($db->update($str))
				{
					header("location:Confirmpaper.php?msg= Information Updated successfully");
				}
				else
				{
					header("location:Confirmpaper.php?msg1=Information Already Exist..");
				}
	
}
if(($_REQUEST["flg"] ?? '')=="del")
{
			extract($_REQUEST);
	
			 $str="delete from cost where id ='".($_REQUEST["c_id"] ?? '')."'";
			
			 $res=$db->delete($str);
				 if($res==1)
				 {
			 header("location:cost.php?msg=Cost Deleted successfully");
			 }
			 else
			 {
			 header("location:cost.php?msg1=You Can't Delete This Cost");
			 }
				
				
	
}

?>

 
      <script type="text/javascript">

	function deletedata(a_id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="cost.php?flg=del&c_id="+a_id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(a_id,a_status,s_id)
	{				
		
		
		$('#subject').val(s_id);
		$('#Areaid').val(a_id);		
		getpap1(s_id,a_id);				
		$('#scheme').val(a_status);		
		$('#mode').val('update');
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');
		$('#type').focus();
				 
	}
	
	
	function resetdata()
	{
		
	window.location="status.php";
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
					Cost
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

                                       
                                       
                                        <div class="form-group">
                                         
									    <label class="control-label col-lg-2">Subject*</label>

                    <div class="col-lg-9 col-md-8">
                    
                        <select name="subject" id="subject"  onChange="getPaper();"class="form-control" required>
                            <option value="">Select Subject </option>
                            <?php
							$qr="select * from subject";
							$res=$db->select($qr);
							while($row=mysqli_fetch_row($res))
							{
							?>
  <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]) ?></option>
                           
                          <?php
						  
						  }
						 
						  ?>

                            </optgroup>
                        </select>
                  
												<input type="hidden" id="Areaid" name="Areaid" value="" >
                                                <input type="hidden" id="mode" name="mode" value="insert" >
                  					   </div>
									   </div>
                                       
                                        <div class="form-group">
                                         
									    <label class="control-label col-lg-2">Paper*</label>

                    <div class="col-lg-9 col-md-8">
                    
                        <select name="paper" id="paper" class="form-control" disabled required>
                            <option value="">Please Select Paper</option>
                            <?php
							$qr="select * from exm_paper";
							$res=$db->select($qr);
							while($row=mysqli_fetch_row($res))
							{
							?>
                
                
                
              <option value="<?php echo $row[0] ?>"><?php echo str_replace('*', '\'', $row[1]." [".$row[4]."/".$row[3]."]") ?></option>
                           
                          <?php
						  
						  }
						 
						  ?>

                            </optgroup>
                        </select>
                  
                  					   </div>
									   </div>
                                       <div class="form-group">
                                         
									    <label class="control-label col-lg-2">Complete*</label>

                    <div class="col-lg-9 col-md-8">
                    
                        <select name="scheme" id="scheme" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="y">Yes</option>
                            <option value="n">No</option>
                          
                            </optgroup>
                        </select>
                  			 </div>
							 </div>
                                            <div class="form-group">
                                            <div class="col-lg-offset-2 col-lg-10">     
                                                <button class="btn btn-success" value="submit" id="btnsubmit" name="btnsubmit" type="submit"> Save </button>
                                                <button class="btn btn-success hidden"  value="update" id="btnupdate" name="btnupdate" type="submit" >Update</button>
                                                <button class="btn btn-default" type="button" onclick="resetdata()">Cancel</button>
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
									Paper[Month/Year]
                                </th>
								<th>
									Subject[Code]
                                </th>
                                <th>
									Complete                                
                                </th>
								
								<th>
                                    Edit
                                </th>
                                
                               
                            </tr>
                            </thead>
                            <tbody>
                       <?php
						   $qr="select ex.id,ex.name,ex.sub_id,ex.year,ex.month,sub.id,sub.name,sub.sub_code,ex.iscomplete from exm_paper as ex,subject as sub where ex.sub_id=sub.id";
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
								<?php echo $row[1]." [".$row[4]."/".$row[3]."]"; ?>
                                </td>
								<td>
								<?php echo $row[6]." [".$row[7]."]"; ?>
                                </td>
                                <td>
								<?php if ($row[8]=='y')
										{
											echo "Yes";
										}
									  else
									    {
											echo "No";  
									    }
								
								 ?>
                                </td>
                                
 			<td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[8] ?>','<?php echo $row[5] ?>')" >Edit</a></td>
  				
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
<script>                
function getpap1(s_id,a_id)
{

	var dataStr = 'sub='+s_id+'&pap='+a_id;

	$.ajax({
		type: "POST",
		url: "action1.php?action=getpp1",
		data: dataStr,
		cache: false,
		success: function(result){
			
			//var spl = result.split(":");
			document.getElementById("paper").disabled=false;
			document.getElementById("paper").innerHTML=result;
		}
	});
		
		
		}
function getPaper()
{	
	var sd = document.getElementById("subject").value;

	var dataStr = 'sub='+sd;
	$.ajax({
		type: "POST",
		url: "action1.php?action=getPaper",
		data: dataStr,
		cache: false,
		success: function(result){
			

			document.getElementById("paper").disabled=false;
			document.getElementById("paper").innerHTML=result;
		}
	});
}                
</script>
             
			
               

<?php
include("footer.php");
?>