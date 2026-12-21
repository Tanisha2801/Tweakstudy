<?php
include("header.php");
error_reporting(0);


if(($_REQUEST["btnsubmit"] ?? '')<>"")
{
	extract($_REQUEST);
	$cname = str_replace('\'', '*', ($_REQUEST["cname"] ?? ''));
	
    $mode=($_REQUEST["mode"] ?? '');
	if($mode=='insert')
	{
			echo     $str="insert into college values(NULL,'".htmlentities($cname)."')";

				if($db->insert($str))
				{
					header("location:college.php?msg= College Added successfully");
				}
				else
				{
					//header("location:college.php?msg1=Data Already Exist..");
				}

				
	}
	else if($mode=='update')
	{
		
		$str="update college set cname='".htmlentities($cname)."' where id='".($_REQUEST["Areaid"] ?? '')."'";
				//echo $str;
				 //exit();
		if($db->update($str))
				{
					header("location:college.php?msg= College Updated successfully");
				}
				else
				{
			    	header("location:college.php?msg1=Data Already Exist..");
				}
				
		
	}			
	
}

if(($_REQUEST["btnupdate"] ?? '')<>"")
{
	$cname = str_replace('\'', '*', ($_REQUEST["cname"] ?? ''));
	//$code = ($_REQUEST["Area_code"] ?? '');
	
			 $str="update college set cname='".htmlentities($cname)."' where id='".($_REQUEST["Areaid"] ?? '')."'";
				//echo $str;
				 //exit();
		if($db->update($str))
				{
					header("location:college.php?msg= College Updated successfully");
				}
				else
				{
					header("location:college.php?msg1=Data Already Exist..");
				}
	
}
if(($_REQUEST["flg"] ?? '')=="del")
{
			extract($_REQUEST);
	
			 $str="delete from college where id ='".($_REQUEST["c_id"] ?? '')."'";
			
			 $res=$db->delete($str);
				 if($res==1)
				 {
			 header("location:college.php?msg=College Deleted successfully");
			 }
			 else
			 {
			 header("location:college.php?msg1=You Can't Delete This College");
			 }
				
				
	
}

?>

 
      <script type="text/javascript">

	function deletedata(a_id)
	{

		if(confirm("Are you sure to delete data?"))
		{	var loc="college.php?flg=del&c_id="+a_id;
			
			window.location=loc;
		}
		
	}
	
	function editdata(c_id,c_name)
	{				
		$('#Areaid').val(c_id);
		$('#cname').val(c_name.replace("*", "'"));
		$('#mode').val('update');
		
	//	$(".select2-chosen").text(stname);
		
		$('#btnsubmit').addClass('hidden');
		$('#btnupdate').removeClass('hidden');
		$('#cname').focus();
				 
	}
	
	
	function resetdata()
	{
		
	window.location="college.php";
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
                                            <label for="cname" class="control-label col-lg-2">College name*</label>
                                            <div class="col-lg-9 col-md-8">
                                                <input class=" form-control" id="cname" name="cname" type="text" required />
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
									College Name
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
							
							$qr="Select * from college order by id DESC ";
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