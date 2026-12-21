<?php
include("header.php");

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);
	$bname = str_replace('\'', '*', ($_REQUEST["bname"] ?? ''));
	$uid= str_replace('\'', '*', ($_REQUEST["uni_id"] ?? ''));
	//$code=  ($_REQUEST["Area_code"] ?? '');

	if($mode=='insert')
	{
			echo  $str="insert into branch values(NULL,'".htmlentities($bname)."','".$uid."')";

				if($db->select($str))
				{
					header("location:branch.php?msg= Branch Added successfully");
				}
				else
				{
					header("location:branch.php?msg1=Data Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		$str="update branch set b_name='".htmlentities($bname)."', uni_id='".$uid."' where id='".($_REQUEST["Areaid"] ?? '')."'";
				//echo $str;
				 //exit();
		        if($db->update($str))
				{
					header("location:branch.php?msg= Branch Updated successfully");
				}
				else
				{
			    	header("location:branch.php?msg1=Data Already Exist..");
				}
				
		
	}			
	
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	$bname = str_replace('\'', '*', ($_REQUEST["bname"] ?? ''));
	//$code = ($_REQUEST["Area_code"] ?? '');
	$uid= str_replace('\'', '*', ($_REQUEST["uni_id"] ?? ''));
			 $str="update branch set b_name='".htmlentities($bname)."',uni_id='".$uid."' where id='".($_REQUEST["Areaid"] ?? '')."'";
				//echo $str;
				 //exit();
		if($db->update($str))
				{
					header("location:branch.php?msg= Branch Updated successfully");
				}
				else
				{
					header("location:branch.php?msg1=Data Already Exist..");
				}
	
}
if(($_REQUEST["flg"] ?? '')=="del")
{
			extract($_REQUEST);
	
			 $str="delete from branch where id ='".($_REQUEST["c_id"] ?? '')."'";
			
			 $res=$db->delete($str);
				 if($res==1)
				 {
			 header("location:branch.php?msg=Branch Deleted successfully");
			 }
			 else
			 {
			 header("location:branch.php?msg1=You Can't Delete This Branch");
			 }
				
				
	
}

?>

 
      <script type="text/javascript">

	function deletedata(a_id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="branch.php?flg=del&c_id="+a_id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(c_id,b_name,uid)
	{				
		$('#Areaid').val(c_id);
		$('#bname').val(b_name.replace("*", "'"));
		$('#uni_id').val(uid);
		$('#mode').val('update');
		
	//	$(".select2-chosen").text(stname);
		
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');
		$('#cname').focus();
				 
	}
	
	
	function resetdata()
	{
		
	window.location="branch.php";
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
				Branch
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
	                                <label for="branch" class="control-label col-lg-2">University*</label>
                                	<div class="col-lg-10">
                                   <!-- <div class="col-lg-9 col-md-8">    -->                            
                        			<select name="uni_id" id="uni_id" class="form-control  " required>
                            			<option  selected="selected" value="">Please Select University </option>
<?php
											$qr="select * from university";
											$res=$db->select($qr);
											while($row=mysqli_fetch_row($res))
											{
?>
				                                <option value="<?php echo $row[0] ?>"><?php
												echo str_replace('*', '\'', $row[1]);
												// echo str_replace('*', '\'', $row[1]) ?></option>           
<?php						  
											}						 
?>                                                         
                        				</select>
                    				</div>
                                </div>
                                        
                                        
                                        <div class="form-group ">
                                            <label for="cname" class="control-label col-lg-2">Branch*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="bname" name="bname" type="text" required />
                                                <input type="hidden" id="Areaid" name="Areaid" value="" >
                                                <input type="hidden" id="mode" name="mode" value="insert" >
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
									University
                                </th>
                                <th>
									Branch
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
							
							$qr="Select * from branch order by id DESC ";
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
								<?php //echo str_replace('*', '\'', $row[1]) 
										$uniquery="select * from university where id='".$row[2]."'";
										$uni_Result=$db->select($uniquery);
										$uni_row=mysqli_fetch_array($uni_Result);
										echo str_replace('*', '\'', $uni_row[1])		
								?>
                                </td>
                                <td>
								<?php echo str_replace('*', '\'', $row[1]) ?>
                                </td>
								
                                  <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>','<?php echo $row[2] ?>')" >Edit</a></td>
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