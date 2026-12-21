<?php
include("header.php");

if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	$mode = ($_REQUEST["mode"] ?? '');
	$sem_id=($_REQUEST["sem_id"] ?? '');
	$semname = str_replace('\'', '*', ($_REQUEST["sem"] ?? ''));
	   	
	if($mode=='insert')
	{
			 $sem_query="insert into semester values(NULL,'".htmlentities($semname)."')";

				if($db->insert($sem_query))
				{
					header("location:semester.php?msg= Semester Added successfully");
				}
				else
				{
					header("location:semester.php?msg1=Data Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		$updt_sem="update semester set sem='".htmlentities($semname)."' where id='".$sem_id."'";

		if($db->update($updt_sem))
				{
					header("location:semester.php?msg= Semester Updated successfully");
				}
				else
				{
			    	header("location:semester.php?msg1=Data Already Exist..");
				}
				
		
	}			
	
}


if(($_REQUEST["flg"] ?? '')=="del")
{
		//	extract($_REQUEST);
			$deleteid=($_REQUEST["c_id"] ?? '');
			$str="delete from semester where id ='".$deleteid."'";
			$res=$db->delete($str);
			if($res==1)
			{
				header("location:semester.php?msg=Semester Deleted successfully");
			}
			else
			{
				header("location:semester.php?msg1=You Can't Delete This Semester");
			}

}

?>

 
      <script type="text/javascript">

	function deletedata(id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="semester.php?flg=del&c_id="+id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(c_id,semname) {

        $('#sem_id').val(c_id);
        $('#sem').val(semname.replace("*", "'"));
        $('#mode').val('update');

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
                                            <label for="cname" class="control-label col-lg-2">Semester*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="sem" name="sem" type="text" required />
                                                <input type="hidden" id="sem_id" name="sem_id" value="" >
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
                        
                                    <table class="table convert-data-table data-table">
                            <thead>
                            <tr>
                                <th>
                                    Serial No.
                                </th>
                                <th>
									Semester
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
							
							$qr="Select * from semester order by id DESC ";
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
								<?php echo str_replace('*', '\'', $row[1]) ?>
                                </td>
                                  <td><a href="javascript: editdata('<?php echo $row[0] ?>','<?php echo $row[1] ?>')" >Edit</a></td>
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