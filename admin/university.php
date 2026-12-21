<?php
include("header.php");


if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	$mode = ($_REQUEST["mode"] ?? '');
	$uni_id=($_REQUEST["uni_id"] ?? '');
	$uniname = str_replace('\'', '*', ($_REQUEST["uniname"] ?? ''));
	$abrv= str_replace('\'', '*', ($_REQUEST["abbrv"] ?? ''));
	//$code=  ($_REQUEST["Area_code"] ?? '');
	   	
	if($mode=='insert')
	{
			 $uni_query="insert into university values(NULL,'".htmlentities($abrv)."','".htmlentities($uniname)."')";
				//echo $str;
				 //exit();
				if($db->insert($uni_query))
				{
					header("location:university.php?msg= University Added successfully");
				}
				else
				{
					header("location:university.php?msg1=Data Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		$updt_uni="update university set full_name='".htmlentities($uniname)."',abv='".htmlentities($abrv)."' where id='".$uni_id."'";
				//echo $str;
				 //exit();
		if($db->update($updt_uni))
				{
					header("location:university.php?msg= University Updated successfully");
				}
				else
				{
			    	header("location:university.php?msg1=Data Already Exist..");
				}
				
		
	}			
	
}


if(($_REQUEST["flg"] ?? '')=="del")
{

			$deleteid=($_REQUEST["c_id"] ?? '');
			$str="delete from university where id ='".$deleteid."'";

			$res=$db->delete($str);
			if($res==1)
			{
				header("location:university.php?msg=College Deleted successfully");
			}
			else
			{
				header("location:university.php?msg1=You Can't Delete This University");
			}

}

?>

 
      <script type="text/javascript">

	function deletedata(id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="university.php?flg=del&c_id="+id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(c_id,uniname,abbrv)
	{				
		$('#uni_id').val(c_id);
		$('#uniname').val(uniname.replace("*", "'"));
		$('#abbrv').val(abbrv.replace("*", "'"));
		$('#mode').val('update');
		

	}
	
	
	function resetdata()
	{
		
	window.location="university.php";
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
				College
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
                                            <label for="cname" class="control-label col-lg-2">University*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="uniname" name="uniname" type="text" required />
                                                <input type="hidden" id="uni_id" name="uni_id" value="" >
                                                <input type="hidden" id="mode" name="mode" value="insert" >
											</div>									
                                        </div>
                                        
                                        <div class="form-group ">
                                            <label for="cname" class="control-label col-lg-2">Abbreviation*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="abbrv" name="abbrv" type="text" required />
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
									University 
                                </th>
								<th>
									Abbreviation 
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
							
							$qr="Select * from university order by id DESC ";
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
								<?php echo str_replace('*', '\'', $row[2]) ?>
                                </td>
								<td>
								<?php echo str_replace('*', '\'', $row[1]) ?>
                                </td>
                                  <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[2] ?>','<?php echo $row[1] ?>')" >Edit</a></td>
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